<?php
/**
 * Validates attendance statuses and coordinates secure repository operations.
 */

declare(strict_types=1);

namespace App\Services;

use Closure;
use DateTimeImmutable;
use InvalidArgumentException;
use PDOException;
use RuntimeException;

final class AttendanceService
{
    public const STATUSES = ['Present', 'Absent', 'Late'];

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

    public function hasUnreadAnnouncements(int $teacherId): bool
    {
        return ($this->repositoryFactory)()->hasUnreadAnnouncements($teacherId);
    }

    public function addAbsenceMonitoring(array $students): array
    {
        foreach ($students as &$student) {
            $count = (int) ($student['absence_count'] ?? 0);
            $monitor = $this->absenceMonitor($count);
            $student['absence_count'] = $count;
            $student['absence_status'] = $monitor['status'];
            $student['absence_tone'] = $monitor['tone'];
            $student['absence_warning'] = $monitor['warning'];
        }
        unset($student);

        return $students;
    }

    public function absenceMonitor(int $count): array
    {
        if ($count >= 10) {
            return [
                'status' => 'Critical',
                'tone' => 'bg-red-100 text-red-800 border-red-200',
                'warning' => 'Absence limit reached',
            ];
        }

        if ($count >= 8) {
            return [
                'status' => 'Red',
                'tone' => 'bg-red-50 text-red-700 border-red-200',
                'warning' => '',
            ];
        }

        if ($count >= 4) {
            return [
                'status' => 'Yellow',
                'tone' => 'bg-amber-50 text-amber-700 border-amber-200',
                'warning' => '',
            ];
        }

        return [
            'status' => 'Green',
            'tone' => 'bg-green-50 text-green-700 border-green-200',
            'warning' => '',
        ];
    }

    public function saveToday(int $teacherId, int $studentId, mixed $status): ?array
    {
        if (!is_string($status) || !in_array($status, self::STATUSES, true)) {
            return ['status' => 'invalid'];
        }

        try {
            $repository = ($this->repositoryFactory)();
            $saveStatus = $repository->saveToday($teacherId, $studentId, $status);
            if ($saveStatus !== 'saved') {
                return ['status' => $saveStatus];
            }
        } catch (PDOException | RuntimeException $exception) {
            error_log('Attendance save failed: ' . $exception->getMessage());
            return ['status' => 'error'];
        }

        return ['status' => 'saved'];
    }

    public function deleteToday(int $teacherId, int $studentId): ?array
    {
        try {
            $repository = ($this->repositoryFactory)();
            $deleteStatus = $repository->deleteToday($teacherId, $studentId);
            if ($deleteStatus !== 'deleted') {
                return ['status' => $deleteStatus];
            }
        } catch (PDOException | RuntimeException $exception) {
            error_log('Attendance delete failed: ' . $exception->getMessage());
            return ['status' => 'error'];
        }

        return ['status' => 'deleted'];
    }

    public function getMonthlyReport(int $teacherId, int $sectionId, int $year, int $month): ?array
    {
        if ($year < 2000 || $year > 2100 || $month < 1 || $month > 12) {
            throw new InvalidArgumentException('Select a valid month and year.');
        }

        $monthStart = sprintf('%04d-%02d-01', $year, $month);
        $monthEnd = (new DateTimeImmutable($monthStart))->modify('first day of next month')->format('Y-m-d');
        $report = ($this->repositoryFactory)()->getMonthlyReport(
            $teacherId,
            $sectionId,
            $monthStart,
            $monthEnd
        );
        if ($report === null) {
            return null;
        }

        $scheduledDays = $this->scheduledClassDays($report['section'], $monthStart, $monthEnd);
        $students = [];
        $summary = [
            'scheduled_days' => $scheduledDays,
            'recorded_days' => 0,
            'present' => 0,
            'absent' => 0,
            'late' => 0,
            'attendance_percentage' => 0,
        ];

        foreach ($report['students'] as $student) {
            $recordedDays = (int) $student['recorded_days'];
            $present = (int) $student['present_count'];
            $absent = (int) $student['absent_count'];
            $late = (int) $student['late_count'];
            $overallAbsences = (int) $student['overall_absence_count'];
            $overallRecordedDays = (int) $student['overall_recorded_days'];
            $overallPresent = (int) $student['overall_present_count'];
            $overallLate = (int) $student['overall_late_count'];
            $percentage = $recordedDays === 0
                ? 0.0
                : round(($present / $recordedDays) * 100, 2);
            $monitor = $this->absenceMonitor($overallAbsences);

            $students[] = [
                'id' => (int) $student['id'],
                'student_lrn' => $student['student_lrn'] ?? null,
                'name' => trim(preg_replace(
                    '/\s+/',
                    ' ',
                    $student['last_name'] . ', ' . $student['first_name'] . (($student['middle_name'] ?? '') !== '' ? ' ' . $student['middle_name'] : '')
                ) ?? ''),
                'scheduled_days' => $scheduledDays,
                'recorded_days' => $recordedDays,
                'present' => $present,
                'absent' => $absent,
                'late' => $late,
                'attendance_percentage' => $percentage,
                'overall_absences' => $overallAbsences,
                'overall_recorded_days' => $overallRecordedDays,
                'overall_present' => $overallPresent,
                'overall_late' => $overallLate,
                'overall_attendance_percentage' => $overallRecordedDays === 0
                    ? 0.0
                    : round((($overallPresent + $overallLate) / $overallRecordedDays) * 100, 1),
                'absence_status' => $monitor['status'],
                'absence_tone' => $monitor['tone'],
                'absence_warning' => $monitor['warning'],
            ];

            $summary['recorded_days'] += $recordedDays;
            $summary['present'] += $present;
            $summary['absent'] += $absent;
            $summary['late'] += $late;
        }

        $studentCount = count($students);
        $averagePercentage = $studentCount === 0
            ? 0.0
            : round(array_sum(array_column($students, 'attendance_percentage')) / $studentCount, 2);
        $summary['attendance_percentage'] = $averagePercentage;

        return [
            'section' => $report['section'],
            'students' => $students,
            'summary' => $summary,
            'overall_summary' => [
                'recorded_days' => array_sum(array_column($students, 'overall_recorded_days')),
                'present' => array_sum(array_column($students, 'overall_present')),
                'absent' => array_sum(array_column($students, 'overall_absences')),
                'late' => array_sum(array_column($students, 'overall_late')),
            ],
            'month_start' => $monthStart,
        ];
    }

    public function getStudentHistory(int $teacherId, int $studentId): ?array
    {
        $history = ($this->repositoryFactory)()->getStudentHistory($teacherId, $studentId);
        if ($history === null) {
            return null;
        }

        $history['student']['name'] = trim(preg_replace(
            '/\s+/',
            ' ',
            $history['student']['first_name'] . ' ' . ($history['student']['middle_name'] ?? '') . ' ' . $history['student']['last_name']
        ) ?? '');

        return $history;
    }

    private function scheduledClassDays(array $section, string $monthStart, string $monthEnd): int
    {
        $rangeStart = max($monthStart, $section['start_date']);
        $rangeEnd = min(
            (new DateTimeImmutable($monthEnd))->modify('-1 day')->format('Y-m-d'),
            $section['end_date']
        );
        if ($rangeStart > $rangeEnd) {
            return 0;
        }

        $scheduledDays = explode(',', $section['day_of_week']);
        $count = 0;
        $date = new DateTimeImmutable($rangeStart);
        $end = new DateTimeImmutable($rangeEnd);
        while ($date <= $end) {
            if (in_array($date->format('l'), $scheduledDays, true)) {
                $count++;
            }
            $date = $date->modify('+1 day');
        }

        return $count;
    }
}
