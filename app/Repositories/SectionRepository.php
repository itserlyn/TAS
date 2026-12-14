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

    public function create(int $teacherId, array $section): void
    {
        $statement = $this->connection->prepare(
            'INSERT INTO sections (
                teacher_id, grade_level, section_name, subject,
                day_of_week, start_time, end_time
            ) VALUES (
                :teacher_id, :grade_level, :section_name, :subject,
                :day_of_week, :start_time, :end_time
            )'
        );
        $statement->execute([
            'teacher_id' => $teacherId,
            'grade_level' => $section['grade_level'],
            'section_name' => $section['section_name'],
            'subject' => $section['subject'],
            'day_of_week' => $section['day_of_week'],
            'start_time' => $section['start_time'],
            'end_time' => $section['end_time'],
        ]);
    }
}
