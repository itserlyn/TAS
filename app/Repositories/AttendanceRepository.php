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
            'SELECT students.id, students.section_id, students.student_lrn,
                    students.first_name, students.middle_name,
                    students.last_name, students.sex, students.age, students.contact_number,
                    sections.grade_level, sections.section_name, sections.subject,
                    sections.day_of_week, sections.start_date, sections.end_date,
                    sections.start_time, sections.end_time,
                    CASE
                        WHEN CURRENT_DATE() BETWEEN sections.start_date AND sections.end_date
                            AND FIND_IN_SET(DAYNAME(CURRENT_DATE()), sections.day_of_week) > 0
                        THEN 1
                        ELSE 0
                    END AS attendance_allowed_today,
                    attendance.status AS attendance_status,
                    (
                        SELECT COUNT(*)
                        FROM attendance AS absence_records
                        WHERE absence_records.student_id = students.id
                          AND absence_records.section_id = sections.id
                          AND absence_records.status = \'Absent\'
                          AND absence_records.attendance_date BETWEEN sections.start_date AND sections.end_date
                          AND FIND_IN_SET(DAYNAME(absence_records.attendance_date), sections.day_of_week) > 0
                    ) AS absence_count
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

    public function saveToday(int $teacherId, int $studentId, string $status): string
    {
        $this->connection->beginTransaction();
        try {
            if ($this->hasUnreadAnnouncements($teacherId)) {
                $this->connection->rollBack();
                return 'unread_announcements';
            }

            $ownedStudent = $this->connection->prepare(
                'SELECT students.id, sections.id AS section_id,
                        CASE
                            WHEN CURRENT_DATE() BETWEEN sections.start_date AND sections.end_date
                                AND FIND_IN_SET(DAYNAME(CURRENT_DATE()), sections.day_of_week) > 0
                            THEN 1
                            ELSE 0
                        END AS attendance_allowed_today
                 FROM students
                 INNER JOIN sections ON sections.id = students.section_id
                 WHERE students.id = :student_id AND sections.teacher_id = :teacher_id
                 FOR UPDATE'
            );
            $ownedStudent->execute(['student_id' => $studentId, 'teacher_id' => $teacherId]);
            $student = $ownedStudent->fetch();
            if (!is_array($student)) {
                $this->connection->rollBack();
                return 'not_found';
            }
            if ((int) $student['attendance_allowed_today'] !== 1) {
                $this->connection->rollBack();
                return 'outside_schedule';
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

            return 'saved';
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
        $summary = ['Present' => 0, 'Absent' => 0, 'Late' => 0];
        foreach ($statement->fetchAll() as $row) {
            $summary[$row['status']] = (int) $row['record_count'];
        }

        return $summary;
    }

    public function hasUnreadAnnouncements(int $teacherId): bool
    {
        $statement = $this->connection->prepare(
            'SELECT EXISTS (
                SELECT 1
                FROM announcements
                WHERE NOT EXISTS (
                    SELECT 1
                    FROM announcement_reads
                    WHERE announcement_reads.announcement_id = announcements.id
                      AND announcement_reads.teacher_id = :teacher_id
                )
                LIMIT 1
             )'
        );
        $statement->execute(['teacher_id' => $teacherId]);

        return (int) $statement->fetchColumn() === 1;
    }

    public function deleteToday(int $teacherId, int $studentId): string
    {
        $this->connection->beginTransaction();
        try {
            if ($this->hasUnreadAnnouncements($teacherId)) {
                $this->connection->rollBack();
                return 'unread_announcements';
            }

            $statement = $this->connection->prepare(
                'DELETE attendance
                 FROM attendance
                 INNER JOIN students ON students.id = attendance.student_id
                 INNER JOIN sections ON sections.id = attendance.section_id
                 WHERE attendance.student_id = :student_id
                   AND attendance.attendance_date = CURRENT_DATE()
                   AND sections.teacher_id = :teacher_id'
            );
            $statement->execute([
                'student_id' => $studentId,
                'teacher_id' => $teacherId,
            ]);
            $result = $statement->rowCount() === 1 ? 'deleted' : 'not_found';
            $this->connection->commit();

            return $result;
        } catch (\Throwable $exception) {
            if ($this->connection->inTransaction()) {
                $this->connection->rollBack();
            }
            throw $exception;
        }
    }

    public function getMonthlyReport(int $teacherId, int $sectionId, string $monthStart, string $monthEnd): ?array
    {
        $sectionStatement = $this->connection->prepare(
            'SELECT id, grade_level, section_name, subject, day_of_week,
                    start_date, end_date, start_time, end_time
             FROM sections
             WHERE id = :section_id AND teacher_id = :teacher_id
             LIMIT 1'
        );
        $sectionStatement->execute([
            'section_id' => $sectionId,
            'teacher_id' => $teacherId,
        ]);
        $section = $sectionStatement->fetch();
        if (!is_array($section)) {
            return null;
        }

        $studentStatement = $this->connection->prepare(
            'SELECT students.id, students.student_lrn,
                    students.first_name, students.middle_name, students.last_name,
                    COUNT(attendance.id) AS recorded_days,
                    SUM(attendance.status = \'Present\') AS present_count,
                    SUM(attendance.status = \'Absent\') AS absent_count,
                    SUM(attendance.status = \'Late\') AS late_count,
                    (
                        SELECT COUNT(*)
                        FROM attendance AS overall_absences
                        WHERE overall_absences.student_id = students.id
                          AND overall_absences.section_id = sections.id
                          AND overall_absences.status = \'Absent\'
                          AND overall_absences.attendance_date BETWEEN sections.start_date AND sections.end_date
                          AND FIND_IN_SET(DAYNAME(overall_absences.attendance_date), sections.day_of_week) > 0
                    ) AS overall_absence_count,
                    (
                        SELECT COUNT(*)
                        FROM attendance AS overall_records
                        WHERE overall_records.student_id = students.id
                          AND overall_records.section_id = sections.id
                          AND overall_records.attendance_date BETWEEN sections.start_date AND sections.end_date
                          AND FIND_IN_SET(DAYNAME(overall_records.attendance_date), sections.day_of_week) > 0
                    ) AS overall_recorded_days,
                    (
                        SELECT COUNT(*)
                        FROM attendance AS overall_present
                        WHERE overall_present.student_id = students.id
                          AND overall_present.section_id = sections.id
                          AND overall_present.status = \'Present\'
                          AND overall_present.attendance_date BETWEEN sections.start_date AND sections.end_date
                          AND FIND_IN_SET(DAYNAME(overall_present.attendance_date), sections.day_of_week) > 0
                    ) AS overall_present_count,
                    (
                        SELECT COUNT(*)
                        FROM attendance AS overall_late
                        WHERE overall_late.student_id = students.id
                          AND overall_late.section_id = sections.id
                          AND overall_late.status = \'Late\'
                          AND overall_late.attendance_date BETWEEN sections.start_date AND sections.end_date
                          AND FIND_IN_SET(DAYNAME(overall_late.attendance_date), sections.day_of_week) > 0
                    ) AS overall_late_count
             FROM students
             INNER JOIN sections ON sections.id = students.section_id
             LEFT JOIN attendance
                ON attendance.student_id = students.id
                AND attendance.section_id = sections.id
                AND attendance.attendance_date >= :month_start
                AND attendance.attendance_date < :month_end
             WHERE sections.teacher_id = :teacher_id
               AND sections.id = :section_id
             GROUP BY students.id, students.student_lrn,
                      students.first_name, students.middle_name, students.last_name
             ORDER BY students.last_name, students.first_name'
        );
        $studentStatement->execute([
            'month_start' => $monthStart,
            'month_end' => $monthEnd,
            'teacher_id' => $teacherId,
            'section_id' => $sectionId,
        ]);

        return [
            'section' => $section,
            'students' => $studentStatement->fetchAll(),
        ];
    }

    public function getStudentHistory(int $teacherId, int $studentId): ?array
    {
        $studentStatement = $this->connection->prepare(
            'SELECT students.id, students.student_lrn,
                    students.first_name, students.middle_name, students.last_name,
                    sections.id AS section_id, sections.grade_level, sections.section_name,
                    sections.subject, sections.day_of_week, sections.start_date,
                    sections.end_date, sections.start_time, sections.end_time
             FROM students
             INNER JOIN sections ON sections.id = students.section_id
             WHERE students.id = :student_id AND sections.teacher_id = :teacher_id
             LIMIT 1'
        );
        $studentStatement->execute([
            'student_id' => $studentId,
            'teacher_id' => $teacherId,
        ]);
        $student = $studentStatement->fetch();
        if (!is_array($student)) {
            return null;
        }

        $historyStatement = $this->connection->prepare(
            'SELECT attendance_date, attendance_time, status
             FROM attendance
             WHERE student_id = :student_id
               AND section_id = :section_id
             ORDER BY attendance_date DESC'
        );
        $historyStatement->execute([
            'student_id' => $studentId,
            'section_id' => $student['section_id'],
        ]);

        return [
            'student' => $student,
            'records' => $historyStatement->fetchAll(),
        ];
    }
}
