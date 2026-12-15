<?php
/**
 * Validates section input and translates persistence errors for the controller.
 */

declare(strict_types=1);

namespace App\Services;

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
    ];

    public function __construct(private Closure $sectionRepositoryFactory)
    {
    }

    public function create(int $teacherId, array $input): array
    {
        return $this->save(
            fn (array $section): bool => ($this->sectionRepositoryFactory)()->create($teacherId, $section),
            $input,
            'Section creation failed'
        );
    }

    public function update(int $teacherId, int $sectionId, array $input): array
    {
        return $this->save(
            fn (array $section): bool => ($this->sectionRepositoryFactory)()->update($teacherId, $sectionId, $section),
            $input,
            'Section update failed'
        );
    }

    public function getSection(int $teacherId, int $sectionId): ?array
    {
        return ($this->sectionRepositoryFactory)()->getSection($teacherId, $sectionId);
    }

    private function save(Closure $persist, array $input, string $logMessage): array
    {
        $section = [];
        foreach (['grade_level', 'section_name', 'subject', 'start_time', 'end_time'] as $field) {
            $value = $input[$field] ?? '';
            $section[$field] = is_string($value) ? trim($value) : '';
        }
        $section['day_of_week'] = $this->days($input['day_of_week'] ?? []);
        $section['start_date'] = $this->text($input['start_date'] ?? '');
        $section['end_date'] = $this->text($input['end_date'] ?? '');

        $errors = $this->validate($section);
        if ($errors !== []) {
            return ['errors' => $errors];
        }

        try {
            if (!$persist($section)) {
                return ['errors' => ['_form' => ['We could not find this section. Refresh and try again.']]];
            }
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

            error_log($logMessage . ': ' . $exception->getMessage());
            return ['errors' => ['_form' => ['We could not save this section right now. Please try again.']]];
        }

        return ['errors' => []];
    }

    private function validate(array $section): array
    {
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

        if ($section['day_of_week'] === []) {
            $errors['day_of_week'][] = 'Select at least one class day.';
        } elseif (array_diff($section['day_of_week'], self::DAYS) !== []) {
            $errors['day_of_week'][] = 'Select valid class days from Monday to Friday.';
        }

        foreach (['start_date', 'end_date'] as $field) {
            if ($section[$field] === '') {
                $errors[$field][] = ucfirst(str_replace('_', ' ', $field)) . ' is required.';
            } elseif (!$this->validDate($section[$field])) {
                $errors[$field][] = 'Enter a valid date.';
            }
        }

        if (!isset($errors['start_date']) && !isset($errors['end_date']) && $section['end_date'] < $section['start_date']) {
            $errors['end_date'][] = 'End date must be on or after the start date.';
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
            && $section['start_time'] >= $section['end_time']
        ) {
            $errors['end_time'][] = 'End time must be later than start time.';
        }

        return $errors;
    }

    private function days(mixed $value): array
    {
        if (!is_array($value)) {
            return [];
        }

        $days = [];
        foreach ($value as $day) {
            if (is_string($day) && !in_array($day, $days, true)) {
                $days[] = $day;
            }
        }

        return $days;
    }

    private function text(mixed $value): string
    {
        return is_string($value) ? trim($value) : '';
    }

    private function validDate(string $value): bool
    {
        $date = \DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        return $date !== false && $date->format('Y-m-d') === $value;
    }

    private function length(string $value): int
    {
        return function_exists('mb_strlen') ? mb_strlen($value) : strlen($value);
    }
}
