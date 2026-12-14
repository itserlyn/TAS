<?php
/**
 * Reads teacher-owned dashboard summaries and section details from MySQL.
 */

declare(strict_types=1);

namespace App\Repositories;

use PDO;

final class TeacherDashboardRepository
{
    public function __construct(private PDO $connection)
    {
    }

    public function getOverview(int $teacherId): array
    {
        $sectionCount = $this->connection->prepare(
            'SELECT COUNT(*) FROM sections WHERE teacher_id = :teacher_id'
        );
        $sectionCount->execute(['teacher_id' => $teacherId]);

        $studentCount = $this->connection->prepare(
            'SELECT COUNT(*)
             FROM students AS students
             INNER JOIN sections AS sections ON sections.id = students.section_id
             WHERE sections.teacher_id = :teacher_id'
        );
        $studentCount->execute(['teacher_id' => $teacherId]);

        $attendance = $this->connection->prepare(
            "SELECT
                COUNT(DISTINCT students.id) AS total_students,
                COUNT(DISTINCT attendance.student_id) AS recorded_students,
                SUM(attendance.status = 'Present') AS present_count,
                SUM(attendance.status = 'Late') AS late_count,
                SUM(attendance.status = 'Absent') AS absent_count,
                SUM(attendance.status = 'Excused Absence') AS excused_count
             FROM students AS students
             INNER JOIN sections AS sections ON sections.id = students.section_id
             LEFT JOIN attendance
                ON attendance.student_id = students.id
                AND attendance.section_id = sections.id
                AND attendance.attendance_date = CURRENT_DATE()
             WHERE sections.teacher_id = :teacher_id"
        );
        $attendance->execute(['teacher_id' => $teacherId]);

        $announcementCount = $this->connection->query('SELECT COUNT(*) FROM announcements');

        return [
            'section_count' => (int) $sectionCount->fetchColumn(),
            'student_count' => (int) $studentCount->fetchColumn(),
            'attendance' => $attendance->fetch() ?: [],
            'announcement_count' => (int) $announcementCount->fetchColumn(),
        ];
    }

    public function getSections(int $teacherId): array
    {
        $statement = $this->connection->prepare(
            'SELECT
                sections.id,
                sections.grade_level,
                sections.section_name,
                sections.subject,
                sections.day_of_week,
                sections.start_time,
                sections.end_time,
                COUNT(students.id) AS student_count
             FROM sections
             LEFT JOIN students ON students.section_id = sections.id
             WHERE sections.teacher_id = :teacher_id
             GROUP BY
                sections.id,
                sections.grade_level,
                sections.section_name,
                sections.subject,
                sections.day_of_week,
                sections.start_time,
                sections.end_time
             ORDER BY sections.day_of_week, sections.start_time, sections.section_name'
        );
        $statement->execute(['teacher_id' => $teacherId]);

        return $statement->fetchAll();
    }

    public function getLatestAnnouncement(): ?array
    {
        $statement = $this->connection->query(
            'SELECT announcements.title, announcements.message, announcements.created_at,
                    users.first_name, users.last_name
             FROM announcements
             INNER JOIN users ON users.id = announcements.created_by
             ORDER BY announcements.created_at DESC
             LIMIT 1'
        );
        $announcement = $statement->fetch();

        return is_array($announcement) ? $announcement : null;
    }

    public function getTeacherSections(int $teacherId): array
    {
        return $this->getSections($teacherId);
    }

    public function getSection(int $teacherId, int $sectionId): ?array
    {
        $statement = $this->connection->prepare(
            'SELECT id, grade_level, section_name, subject, day_of_week, start_time, end_time
             FROM sections
             WHERE id = :section_id AND teacher_id = :teacher_id
             LIMIT 1'
        );
        $statement->execute(['section_id' => $sectionId, 'teacher_id' => $teacherId]);
        $section = $statement->fetch();

        return is_array($section) ? $section : null;
    }

    public function getStudents(int $teacherId, int $sectionId): array
    {
        $statement = $this->connection->prepare(
            'SELECT students.id, students.first_name, students.middle_name, students.last_name,
                    students.sex, students.age, students.contact_number,
                    attendance.status AS attendance_status
             FROM students
             INNER JOIN sections ON sections.id = students.section_id
             LEFT JOIN attendance
                ON attendance.student_id = students.id
                AND attendance.section_id = sections.id
                AND attendance.attendance_date = CURRENT_DATE()
             WHERE sections.teacher_id = :teacher_id
               AND sections.id = :section_id
             ORDER BY students.last_name, students.first_name'
        );
        $statement->execute(['teacher_id' => $teacherId, 'section_id' => $sectionId]);

        return $statement->fetchAll();
    }

    public function getAnnouncements(): array
    {
        return $this->connection->query(
            'SELECT announcements.title, announcements.message, announcements.created_at,
                    users.first_name, users.last_name
             FROM announcements
             INNER JOIN users ON users.id = announcements.created_by
             ORDER BY announcements.created_at DESC'
        )->fetchAll();
    }

    public function getAttendanceSummary(int $teacherId): array
    {
        $statement = $this->connection->prepare(
            'SELECT attendance.status, COUNT(*) AS record_count
             FROM attendance
             INNER JOIN sections ON sections.id = attendance.section_id
             WHERE sections.teacher_id = :teacher_id
             GROUP BY attendance.status'
        );
        $statement->execute(['teacher_id' => $teacherId]);

        $summary = [
            'Present' => 0,
            'Late' => 0,
            'Absent' => 0,
            'Excused Absence' => 0,
        ];
        foreach ($statement->fetchAll() as $row) {
            $summary[$row['status']] = (int) $row['record_count'];
        }

        return $summary;
    }
}
