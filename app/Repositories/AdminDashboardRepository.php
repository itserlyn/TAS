<?php
/**
 * Reads administrator-visible teacher account and announcement summaries.
 */

declare(strict_types=1);

namespace App\Repositories;

use PDO;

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
                    users.email, users.contact_number, users.status, users.created_at,
                    COUNT(DISTINCT sections.id) AS section_count
             FROM users
             LEFT JOIN sections ON sections.teacher_id = users.id
             WHERE users.role = 'teacher' AND users.id = :teacher_id
             GROUP BY users.id, users.first_name, users.middle_name, users.last_name,
                      users.email, users.contact_number, users.status, users.created_at
             LIMIT 1"
        );
        $statement->execute(['teacher_id' => $teacherId]);
        $teacher = $statement->fetch();

        return is_array($teacher) ? $teacher : null;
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
