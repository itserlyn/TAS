<?php
/**
 * Validates section input and translates persistence errors for the controller.
 */

declare(strict_types=1);

namespace App\Services;

use App\Repositories\SectionRepository;
use Closure;
use PDOException;
use RuntimeException;

final class SectionService
{
    private const DAYS = [
        'Monday',
        'Tuesday',
        'Wednesday',
        'Thursday',
        'Friday',
        'Saturday',
        'Sunday',
    ];

    public function __construct(private Closure $sectionRepositoryFactory)
    {
    }

    public function create(int $teacherId, array $input): array
    {
        $section = [];
        foreach (['grade_level', 'section_name', 'subject', 'day_of_week', 'start_time', 'end_time'] as $field) {
            $value = $input[$field] ?? '';
            $section[$field] = is_string($value) ? trim($value) : '';
        }

        $errors = [];
        $limits = [
            'grade_level' => 30,
            'section_name' => 100,
            'subject' => 150,
        ];

        foreach ($limits as $field => $limit) {
            if ($section[$field] === '') {
                $errors[$field][] = ucfirst(str_replace('_', ' ', $field)) . ' is required.';
            } elseif ($this->length($section[$field]) > $limit) {
                $errors[$field][] = ucfirst(str_replace('_', ' ', $field)) . " must be {$limit} characters or fewer.";
            }
        }

        if ($section['day_of_week'] === '') {
            $errors['day_of_week'][] = 'Day of the week is required.';
        } elseif (!in_array($section['day_of_week'], self::DAYS, true)) {
            $errors['day_of_week'][] = 'Select a valid day of the week.';
        }

        foreach (['start_time', 'end_time'] as $field) {
            if ($section[$field] === '') {
                $errors[$field][] = ucfirst(str_replace('_', ' ', $field)) . ' is required.';
            } elseif (preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $section[$field]) !== 1) {
                $errors[$field][] = 'Enter a valid time.';
            }
        }

        if (
            !isset($errors['start_time'])
            && !isset($errors['end_time'])
            && $section['start_time'] !== ''
            && $section['end_time'] !== ''
            && $section['start_time'] >= $section['end_time']
        ) {
            $errors['end_time'][] = 'End time must be later than start time.';
        }

        if ($errors !== []) {
            return ['errors' => $errors];
        }

        try {
            $repository = ($this->sectionRepositoryFactory)();
            $repository->create($teacherId, $section);
        } catch (PDOException | RuntimeException $exception) {
            $driverCode = (int) ($exception->errorInfo[1] ?? 0);
            if ($exception->getCode() === '23000' && $driverCode === 1062) {
                return [
                    'errors' => [
                        'section_name' => [
                            'A section with this name, subject, day, and start time already exists in your account.',
                        ],
                    ],
                ];
            }

            error_log('Section creation failed: ' . $exception->getMessage());
            return [
                'errors' => [
                    '_form' => ['We could not save this section right now. Please try again.'],
                ],
            ];
        }

        return ['errors' => []];
    }

    private function length(string $value): int
    {
        return function_exists('mb_strlen') ? mb_strlen($value) : strlen($value);
    }
}
