<?php
/**
 * Validates student form data and delegates all persistence to StudentRepository.
 */

declare(strict_types=1);

namespace App\Services;

use App\Repositories\StudentRepository;
use Closure;
use PDOException;
use RuntimeException;

final class StudentService
{
    private const SEX_VALUES = ['Male', 'Female'];

    public function __construct(private Closure $repositoryFactory)
    {
    }

    public function getSection(int $teacherId, int $sectionId): ?array
    {
        return ($this->repositoryFactory)()->getSection($teacherId, $sectionId);
    }

    public function getStudents(int $teacherId, int $sectionId): array
    {
        return ($this->repositoryFactory)()->getStudents($teacherId, $sectionId);
    }

    public function getStudent(int $teacherId, int $sectionId, int $studentId): ?array
    {
        return ($this->repositoryFactory)()->getStudent($teacherId, $sectionId, $studentId);
    }

    public function create(int $teacherId, int $sectionId, array $input): array
    {
        return $this->save(fn (array $student): bool => ($this->repositoryFactory)()->create($teacherId, $sectionId, $student), $input);
    }

    public function update(int $teacherId, int $sectionId, int $studentId, array $input): array
    {
        return $this->save(fn (array $student): bool => ($this->repositoryFactory)()->update($teacherId, $sectionId, $studentId, $student), $input);
    }

    public function delete(int $teacherId, int $sectionId, int $studentId): ?bool
    {
        try {
            return ($this->repositoryFactory)()->delete($teacherId, $sectionId, $studentId);
        } catch (PDOException | RuntimeException $exception) {
            error_log('Student delete failed: ' . $exception->getMessage());
            return null;
        }
    }

    private function save(Closure $persist, array $input): array
    {
        $student = [];
        foreach (['first_name', 'middle_name', 'last_name', 'sex', 'age', 'contact_number'] as $field) {
            $value = $input[$field] ?? '';
            $student[$field] = is_string($value) ? trim($value) : '';
        }

        $errors = [];
        foreach (['first_name' => 100, 'middle_name' => 100, 'last_name' => 100, 'contact_number' => 20] as $field => $limit) {
            if ($field !== 'middle_name' && $student[$field] === '') {
                $errors[$field][] = ucfirst(str_replace('_', ' ', $field)) . ' is required.';
            } elseif ($student[$field] !== '' && $this->length($student[$field]) > $limit) {
                $errors[$field][] = ucfirst(str_replace('_', ' ', $field)) . " must be {$limit} characters or fewer.";
            }
        }

        if (!in_array($student['sex'], self::SEX_VALUES, true)) {
            $errors['sex'][] = 'Choose Male or Female.';
        }

        if ($student['age'] === '' || filter_var($student['age'], FILTER_VALIDATE_INT) === false) {
            $errors['age'][] = 'Enter a valid age.';
        } elseif ((int) $student['age'] < 1 || (int) $student['age'] > 255) {
            $errors['age'][] = 'Age must be between 1 and 255.';
        } else {
            $student['age'] = (int) $student['age'];
        }

        if ($student['contact_number'] !== '' && preg_match('/^\+?[0-9()\s.-]{7,20}$/', $student['contact_number']) !== 1) {
            $errors['contact_number'][] = 'Enter a valid contact number.';
        }

        if ($errors !== []) {
            return ['errors' => $errors];
        }

        try {
            if (!$persist($student)) {
                return ['errors' => ['_form' => ['We could not find this student or section. Refresh and try again.']]];
            }
        } catch (PDOException | RuntimeException $exception) {
            error_log('Student save failed: ' . $exception->getMessage());
            return ['errors' => ['_form' => ['We could not save the student right now. Please try again.']]];
        }

        return ['errors' => []];
    }

    private function length(string $value): int
    {
        return function_exists('mb_strlen') ? mb_strlen($value) : strlen($value);
    }
}
