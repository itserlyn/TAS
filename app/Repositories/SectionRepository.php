<?php
/**
 * Persists section records using prepared PDO statements.
 */

declare(strict_types=1);

namespace App\Repositories;

use PDO;

final class SectionRepository
{
    public function __construct(private PDO $connection)
    {
    }

    public function create(int $teacherId, array $section): bool
    {
        $statement = $this->connection->prepare(
            'INSERT INTO sections (
                teacher_id, grade_level, section_name, subject,
                day_of_week, start_date, end_date, start_time, end_time
            ) VALUES (
                :teacher_id, :grade_level, :section_name, :subject,
                :day_of_week, :start_date, :end_date, :start_time, :end_time
            )'
        );
        $statement->execute([
            'teacher_id' => $teacherId,
            'grade_level' => $section['grade_level'],
            'section_name' => $section['section_name'],
            'subject' => $section['subject'],
            'day_of_week' => implode(',', $section['day_of_week']),
            'start_date' => $section['start_date'],
            'end_date' => $section['end_date'],
            'start_time' => $section['start_time'],
            'end_time' => $section['end_time'],
        ]);

        return $statement->rowCount() === 1;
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

    public function update(int $teacherId, int $sectionId, array $section): bool
    {
        $statement = $this->connection->prepare(
            'UPDATE sections
             SET grade_level = :grade_level,
                 section_name = :section_name,
                 subject = :subject,
                 day_of_week = :day_of_week,
                 start_date = :start_date,
                 end_date = :end_date,
                 start_time = :start_time,
                 end_time = :end_time
             WHERE id = :section_id AND teacher_id = :teacher_id'
        );
        $statement->execute([
            'grade_level' => $section['grade_level'],
            'section_name' => $section['section_name'],
            'subject' => $section['subject'],
            'day_of_week' => implode(',', $section['day_of_week']),
            'start_date' => $section['start_date'],
            'end_date' => $section['end_date'],
            'start_time' => $section['start_time'],
            'end_time' => $section['end_time'],
            'section_id' => $sectionId,
            'teacher_id' => $teacherId,
        ]);

        return $statement->rowCount() > 0
            || $this->getSection($teacherId, $sectionId) !== null;
    }
}
