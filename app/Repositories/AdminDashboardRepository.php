<?php
/**
 * Reads administrator-visible teacher account and announcement summaries.
 */

declare(strict_types=1);

namespace App\Repositories;

use InvalidArgumentException;
use PDO;
use Throwable;

final class AdminDashboardRepository
{
    public function __construct(private PDO $connection)
    {
    }

    public function getOverview(): array
    {
        return [
            'teacher_count' => (int) $this->connection->query(
                "SELECT COUNT(*) FROM users WHERE role = 'teacher'"
            )->fetchColumn(),
            'active_teacher_count' => (int) $this->connection->query(
                "SELECT COUNT(*) FROM users WHERE role = 'teacher' AND status = 'active'"
            )->fetchColumn(),
            'announcement_count' => (int) $this->connection->query(
                'SELECT COUNT(*) FROM announcements'
            )->fetchColumn(),
        ];
    }

    public function getTeachers(): array
    {
        return $this->connection->query(
            "SELECT users.id, users.first_name, users.middle_name, users.last_name,
                    users.email, users.contact_number, users.status,
                    COUNT(DISTINCT sections.id) AS section_count
             FROM users
             LEFT JOIN sections ON sections.teacher_id = users.id
             WHERE users.role = 'teacher'
             GROUP BY users.id, users.first_name, users.middle_name, users.last_name,
                      users.email, users.contact_number, users.status
             ORDER BY users.last_name, users.first_name"
        )->fetchAll();
    }

    public function getTeacher(int $teacherId): ?array
    {
        $statement = $this->connection->prepare(
            "SELECT users.id, users.first_name, users.middle_name, users.last_name,
                    users.email, users.contact_number, users.status, users.created_at
             FROM users
             WHERE users.role = 'teacher' AND users.id = :teacher_id
             LIMIT 1"
        );
        $statement->execute(['teacher_id' => $teacherId]);
        $teacher = $statement->fetch();

        return is_array($teacher) ? $teacher : null;
    }

    public function getTeacherSectionCount(int $teacherId): int
    {
        $statement = $this->connection->prepare(
            'SELECT COUNT(*) FROM sections WHERE teacher_id = :teacher_id'
        );
        $statement->execute(['teacher_id' => $teacherId]);

        return (int) $statement->fetchColumn();
    }

    public function setTeacherStatus(int $teacherId, string $status): bool
    {
        if (!in_array($status, ['active', 'banned'], true)) {
            throw new InvalidArgumentException('Teacher status must be active or banned.');
        }

        $statement = $this->connection->prepare(
            "UPDATE users
             SET status = :new_status
             WHERE id = :teacher_id AND role = 'teacher' AND status <> :current_status"
        );
        $statement->execute([
            'new_status' => $status,
            'teacher_id' => $teacherId,
            'current_status' => $status,
        ]);

        return $statement->rowCount() === 1;
    }

    public function deleteTeacher(int $teacherId): ?array
    {
        $this->connection->beginTransaction();
        try {
            $teacherStatement = $this->connection->prepare(
                "SELECT id, first_name, last_name, email
                 FROM users
                 WHERE id = :teacher_id AND role = 'teacher'
                 LIMIT 1
                 FOR UPDATE"
            );
            $teacherStatement->execute(['teacher_id' => $teacherId]);
            $teacher = $teacherStatement->fetch();
            if (!is_array($teacher)) {
                $this->connection->rollBack();
                return null;
            }

            $deleteStatement = $this->connection->prepare(
                "DELETE FROM users
                 WHERE id = :teacher_id AND role = 'teacher'"
            );
            $deleteStatement->execute(['teacher_id' => $teacherId]);
            if ($deleteStatement->rowCount() !== 1) {
                $this->connection->rollBack();
                return null;
            }

            $this->connection->commit();
            return $teacher;
        } catch (Throwable $exception) {
            if ($this->connection->inTransaction()) {
                $this->connection->rollBack();
            }
            throw $exception;
        }
    }

    public function createAnnouncement(int $adminId, string $title, string $message): void
    {
        $statement = $this->connection->prepare(
            'INSERT INTO announcements (title, message, created_by)
             VALUES (:title, :message, :created_by)'
        );
        $statement->execute([
            'title' => $title,
            'message' => $message,
            'created_by' => $adminId,
        ]);
    }
}
