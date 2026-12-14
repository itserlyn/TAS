<?php
/**
 * Validates attendance statuses and coordinates secure repository operations.
 */

declare(strict_types=1);

namespace App\Services;

use App\Repositories\AttendanceRepository;
use Closure;
use PDOException;
use RuntimeException;

final class AttendanceService
{
    public const STATUSES = ['Present', 'Late', 'Absent', 'Excused Absence'];

    public function __construct(private Closure $repositoryFactory)
    {
    }

    public function getStudentToday(int $teacherId, int $studentId): ?array
    {
        return ($this->repositoryFactory)()->getStudentToday($teacherId, $studentId);
    }

    public function getTodaySummary(int $teacherId, int $sectionId): array
    {
        return ($this->repositoryFactory)()->getTodaySummary($teacherId, $sectionId);
    }

    public function saveToday(int $teacherId, int $studentId, mixed $status): ?array
    {
        if (!is_string($status) || !in_array($status, self::STATUSES, true)) {
            return ['status' => 'invalid'];
        }

        try {
            if (!($this->repositoryFactory)()->saveToday($teacherId, $studentId, $status)) {
                return ['status' => 'not_found'];
            }
        } catch (PDOException | RuntimeException $exception) {
            error_log('Attendance save failed: ' . $exception->getMessage());
            return ['status' => 'error'];
        }

        return ['status' => 'saved'];
    }
}
