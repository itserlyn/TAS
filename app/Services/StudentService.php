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
        $repository = ($this->repositoryFactory)();
        return $this->save(
            fn (array $student): bool => $repository->create($teacherId, $sectionId, $student),
            $input,
            $repository
        );
    }

    public function update(int $teacherId, int $sectionId, int $studentId, array $input): array
    {
        $repository = ($this->repositoryFactory)();
        return $this->save(
            fn (array $student): bool => $repository->update($teacherId, $sectionId, $studentId, $student),
            $input,
            $repository,
            $studentId
        );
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

    private function save(
        Closure $persist,
        array $input,
        StudentRepository $repository,
        ?int $excludeStudentId = null
    ): array
    {
        $student = [];
        foreach (['first_name', 'middle_name', 'last_name', 'sex', 'age', 'contact_number'] as $field) {
            $value = $input[$field] ?? '';
            $student[$field] = is_string($value) ? trim($value) : '';
        }
        $studentLrn = $input['student_lrn'] ?? '';
        $student['student_lrn'] = is_string($studentLrn) ? trim($studentLrn) : '';

        $errors = [];
        if ($student['student_lrn'] === '') {
            $errors['student_lrn'][] = 'Student ID / LRN is required.';
        } elseif ($this->length($student['student_lrn']) > 50) {
            $errors['student_lrn'][] = 'Student ID / LRN must be 50 characters or fewer.';
        } elseif (preg_match('/\A[A-Za-z0-9]+(?:-[A-Za-z0-9]+)*\z/', $student['student_lrn']) !== 1) {
            $errors['student_lrn'][] = 'Use letters and numbers, with single hyphens between groups.';
        }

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
            if ($repository->studentLrnExists($student['student_lrn'], $excludeStudentId)) {
                return ['errors' => ['student_lrn' => ['A student with this Student ID / LRN already exists.']]];
            }

            if (!$persist($student)) {
                return ['errors' => ['_form' => ['We could not find this student or section. Refresh and try again.']]];
            }
        } catch (PDOException $exception) {
            if (
                (int) ($exception->errorInfo[1] ?? 0) === 1062
                && str_contains($exception->getMessage(), 'uq_students_lrn')
            ) {
                return ['errors' => ['student_lrn' => ['A student with this Student ID / LRN already exists.']]];
            }

            error_log('Student save failed: ' . $exception->getMessage());
            return ['errors' => ['_form' => ['We could not save the student right now. Please try again.']]];
        } catch (RuntimeException $exception) {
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
