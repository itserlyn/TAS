<?php
/**
 * Reads and writes students only through sections owned by the requesting teacher.
 */

declare(strict_types=1);

namespace App\Repositories;

use PDO;

final class StudentRepository
{
    public function __construct(private PDO $connection)
    {
    }

    public function getSection(int $teacherId, int $sectionId): ?array
    {
        $statement = $this->connection->prepare(
            'SELECT id, grade_level, section_name, subject, day_of_week,
                    start_date, end_date, start_time, end_time,
                    DATEDIFF(end_date, start_date) + 1 AS duration_days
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
            'SELECT students.id, students.section_id, students.student_lrn,
                    students.first_name, students.middle_name,
                    students.last_name, students.sex, students.age, students.contact_number,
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
             WHERE sections.teacher_id = :teacher_id
               AND sections.id = :section_id
             ORDER BY students.last_name, students.first_name'
        );
        $statement->execute(['teacher_id' => $teacherId, 'section_id' => $sectionId]);

        return $statement->fetchAll();
    }

    public function getStudent(int $teacherId, int $sectionId, int $studentId): ?array
    {
        $statement = $this->connection->prepare(
            'SELECT students.id, students.section_id, students.student_lrn,
                    students.first_name, students.middle_name,
                    students.last_name, students.sex, students.age, students.contact_number
             FROM students
             INNER JOIN sections ON sections.id = students.section_id
             WHERE sections.teacher_id = :teacher_id
               AND sections.id = :section_id
               AND students.id = :student_id
             LIMIT 1'
        );
        $statement->execute([
            'teacher_id' => $teacherId,
            'section_id' => $sectionId,
            'student_id' => $studentId,
        ]);
        $student = $statement->fetch();

        return is_array($student) ? $student : null;
    }

    public function studentLrnExists(string $studentLrn, ?int $excludeStudentId = null): bool
    {
        $sql = 'SELECT EXISTS (
                    SELECT 1
                    FROM students
                    WHERE student_lrn = :student_lrn';
        $parameters = ['student_lrn' => $studentLrn];
        if ($excludeStudentId !== null) {
            $sql .= ' AND id <> :exclude_student_id';
            $parameters['exclude_student_id'] = $excludeStudentId;
        }
        $sql .= ' LIMIT 1
                )';

        $statement = $this->connection->prepare($sql);
        $statement->execute($parameters);

        return (int) $statement->fetchColumn() === 1;
    }

    public function create(int $teacherId, int $sectionId, array $student): bool
    {
        $statement = $this->connection->prepare(
            'INSERT INTO students (
                section_id, student_lrn, first_name, middle_name, last_name, sex, age, contact_number
             )
             SELECT sections.id, :student_lrn, :first_name, :middle_name, :last_name, :sex, :age, :contact_number
             FROM sections
             WHERE sections.id = :section_id AND sections.teacher_id = :teacher_id'
        );
        $statement->execute([
            'student_lrn' => $student['student_lrn'],
            'first_name' => $student['first_name'],
            'middle_name' => $student['middle_name'] !== '' ? $student['middle_name'] : null,
            'last_name' => $student['last_name'],
            'sex' => $student['sex'],
            'age' => $student['age'],
            'contact_number' => $student['contact_number'] !== '' ? $student['contact_number'] : null,
            'section_id' => $sectionId,
            'teacher_id' => $teacherId,
        ]);

        return $statement->rowCount() === 1;
    }

    public function update(int $teacherId, int $sectionId, int $studentId, array $student): bool
    {
        $statement = $this->connection->prepare(
            'UPDATE students
             INNER JOIN sections ON sections.id = students.section_id
             SET students.first_name = :first_name,
                 students.student_lrn = :student_lrn,
                 students.middle_name = :middle_name,
                 students.last_name = :last_name,
                 students.sex = :sex,
                 students.age = :age,
                 students.contact_number = :contact_number
             WHERE students.id = :student_id
               AND students.section_id = :section_id
               AND sections.teacher_id = :teacher_id'
        );
        $statement->execute([
            'student_lrn' => $student['student_lrn'],
            'first_name' => $student['first_name'],
            'middle_name' => $student['middle_name'] !== '' ? $student['middle_name'] : null,
            'last_name' => $student['last_name'],
            'sex' => $student['sex'],
            'age' => $student['age'],
            'contact_number' => $student['contact_number'] !== '' ? $student['contact_number'] : null,
            'student_id' => $studentId,
            'section_id' => $sectionId,
            'teacher_id' => $teacherId,
        ]);

        return $statement->rowCount() > 0
            || $this->getStudent($teacherId, $sectionId, $studentId) !== null;
    }

    public function delete(int $teacherId, int $sectionId, int $studentId): bool
    {
        $statement = $this->connection->prepare(
            'DELETE students
             FROM students
             INNER JOIN sections ON sections.id = students.section_id
             WHERE students.id = :student_id
               AND students.section_id = :section_id
               AND sections.teacher_id = :teacher_id'
        );
        $statement->execute([
            'student_id' => $studentId,
            'section_id' => $sectionId,
            'teacher_id' => $teacherId,
        ]);

        return $statement->rowCount() === 1;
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
}
