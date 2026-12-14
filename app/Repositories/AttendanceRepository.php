<?php
/**
 * Reads and updates attendance records for students in teacher-owned sections.
 */

declare(strict_types=1);

namespace App\Repositories;

use PDO;

final class AttendanceRepository
{
    public function __construct(private PDO $connection)
    {
    }

    public function getStudentToday(int $teacherId, int $studentId): ?array
    {
        $statement = $this->connection->prepare(
            'SELECT students.id, students.section_id, students.first_name, students.middle_name,
                    students.last_name, students.sex, students.age, students.contact_number,
                    sections.grade_level, sections.section_name, sections.subject,
                    attendance.status AS attendance_status
             FROM students
             INNER JOIN sections ON sections.id = students.section_id
             LEFT JOIN attendance
                ON attendance.student_id = students.id
                AND attendance.section_id = sections.id
                AND attendance.attendance_date = CURRENT_DATE()
             WHERE students.id = :student_id AND sections.teacher_id = :teacher_id
             LIMIT 1'
        );
        $statement->execute(['student_id' => $studentId, 'teacher_id' => $teacherId]);
        $student = $statement->fetch();

        return is_array($student) ? $student : null;
    }

    public function saveToday(int $teacherId, int $studentId, string $status): bool
    {
        $this->connection->beginTransaction();
        try {
            $ownedStudent = $this->connection->prepare(
                'SELECT students.id, sections.id AS section_id
                 FROM students
                 INNER JOIN sections ON sections.id = students.section_id
                 WHERE students.id = :student_id AND sections.teacher_id = :teacher_id
                 FOR UPDATE'
            );
            $ownedStudent->execute(['student_id' => $studentId, 'teacher_id' => $teacherId]);
            $student = $ownedStudent->fetch();
            if (!is_array($student)) {
                $this->connection->rollBack();
                return false;
            }

            $statement = $this->connection->prepare(
                'INSERT INTO attendance (section_id, student_id, attendance_date, attendance_time, status)
                 VALUES (:section_id, :student_id, CURRENT_DATE(), CURRENT_TIME(), :status)
                 ON DUPLICATE KEY UPDATE
                    section_id = VALUES(section_id),
                    attendance_time = CURRENT_TIME(),
                    status = VALUES(status)'
            );
            $statement->execute([
                'section_id' => $student['section_id'],
                'student_id' => $studentId,
                'status' => $status,
            ]);
            $this->connection->commit();

            return true;
        } catch (\Throwable $exception) {
            if ($this->connection->inTransaction()) {
                $this->connection->rollBack();
            }
            throw $exception;
        }
    }

    public function getTodaySummary(int $teacherId, int $sectionId): array
    {
        $statement = $this->connection->prepare(
            'SELECT attendance.status, COUNT(*) AS record_count
             FROM attendance
             INNER JOIN sections ON sections.id = attendance.section_id
             WHERE sections.teacher_id = :teacher_id
               AND sections.id = :section_id
               AND attendance.attendance_date = CURRENT_DATE()
             GROUP BY attendance.status'
        );
        $statement->execute(['teacher_id' => $teacherId, 'section_id' => $sectionId]);
        $summary = ['Present' => 0, 'Late' => 0, 'Absent' => 0, 'Excused Absence' => 0];
        foreach ($statement->fetchAll() as $row) {
            $summary[$row['status']] = (int) $row['record_count'];
        }

        return $summary;
    }
}
