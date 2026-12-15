<?php
/**
 * Handles student rosters and teacher-owned student CRUD requests.
 */

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Core\View;
use App\Services\AttendanceService;
use App\Services\StudentService;

final class StudentController extends Controller
{
    public function __construct(
        private StudentService $students,
        private AttendanceService $attendance
    ) {
    }

    public function section(Request $request): Response
    {
        $teacherId = (int) Auth::user()['id'];
        $sectionId = $this->routeId($request, 'section');
        $section = $sectionId === null ? null : $this->students->getSection($teacherId, $sectionId);
        if ($section === null) {
            return $this->notFound('Section not found');
        }

        $students = $this->students->getStudents($teacherId, $sectionId);
        $students = $this->attendance->addAbsenceMonitoring($students);
        foreach ($students as &$student) {
            $student['name'] = trim($student['first_name'] . ' ' . ($student['middle_name'] ?? '') . ' ' . $student['last_name']);
            $student['initials'] = strtoupper(substr($student['first_name'], 0, 1) . substr($student['last_name'], 0, 1));
            $student['attendance_status'] = $student['attendance_status'] ?? 'Not recorded';
        }
        unset($student);

        return $this->render('teacher/section-detail', [
            'pageTitle' => $section['grade_level'] . ' · ' . $section['section_name'],
            'activePage' => 'sections',
            'section' => $section,
            'students' => $students,
            'attendanceSummary' => $this->attendance->getTodaySummary($teacherId, $sectionId),
            'attendanceLocked' => $this->attendance->hasUnreadAnnouncements($teacherId),
        ], 'layouts/teacher');
    }

    public function createForm(Request $request): Response
    {
        $teacherId = (int) Auth::user()['id'];
        $sectionId = $this->routeId($request, 'section');
        $section = $sectionId === null ? null : $this->students->getSection($teacherId, $sectionId);
        if ($section === null) {
            return $this->notFound('Section not found');
        }

        return $this->studentForm($section, [], 'Add student');
    }

    public function store(Request $request): Response
    {
        $teacherId = (int) Auth::user()['id'];
        $sectionId = $this->routeId($request, 'section');
        $section = $sectionId === null ? null : $this->students->getSection($teacherId, $sectionId);
        if ($section === null) {
            return $this->notFound('Section not found');
        }

        $input = $this->studentInput($request);
        $result = $this->students->create($teacherId, $sectionId, $input);
        if ($result['errors'] !== []) {
            return $this->formError('/teacher/sections/' . $sectionId . '/students/create', $input, $result['errors']);
        }

        set_flash('success', 'Student added successfully.');
        return $this->redirect('/teacher/sections/' . $sectionId);
    }

    public function editForm(Request $request): Response
    {
        $teacherId = (int) Auth::user()['id'];
        $sectionId = $this->routeId($request, 'section');
        $studentId = $this->routeId($request, 'student');
        $section = $sectionId === null ? null : $this->students->getSection($teacherId, $sectionId);
        $student = $section !== null && $studentId !== null
            ? $this->students->getStudent($teacherId, $sectionId, $studentId)
            : null;
        if ($section === null || $student === null) {
            return $this->notFound('Student not found');
        }

        return $this->studentForm($section, $student, 'Edit student');
    }

    public function update(Request $request): Response
    {
        $teacherId = (int) Auth::user()['id'];
        $sectionId = $this->routeId($request, 'section');
        $studentId = $this->routeId($request, 'student');
        $section = $sectionId === null ? null : $this->students->getSection($teacherId, $sectionId);
        if ($section === null || $studentId === null || $this->students->getStudent($teacherId, $sectionId, $studentId) === null) {
            return $this->notFound('Student not found');
        }

        $input = $this->studentInput($request);
        $result = $this->students->update($teacherId, $sectionId, $studentId, $input);
        if ($result['errors'] !== []) {
            return $this->formError('/teacher/sections/' . $sectionId . '/students/' . $studentId . '/edit', $input, $result['errors']);
        }

        set_flash('success', 'Student updated successfully.');
        return $this->redirect('/teacher/sections/' . $sectionId);
    }

    public function delete(Request $request): Response
    {
        $teacherId = (int) Auth::user()['id'];
        $sectionId = $this->routeId($request, 'section');
        $studentId = $this->routeId($request, 'student');
        if ($sectionId === null || $studentId === null) {
            return $this->notFound('Student not found');
        }

        if ($this->students->getStudent($teacherId, $sectionId, $studentId) === null) {
            return $this->notFound('Student not found');
        }
        if ($this->attendance->hasUnreadAnnouncements($teacherId)) {
            set_flash('warning', 'This student cannot be deleted until all announcements are marked as read, to protect existing attendance records.');
            return $this->redirect('/teacher/sections/' . $sectionId);
        }

        $deleted = $this->students->delete($teacherId, $sectionId, $studentId);
        if ($deleted === null) {
            set_flash('error', 'Unable to delete the student. Please try again.');
            return $this->redirect('/teacher/sections/' . $sectionId);
        }
        if (!$deleted) {
            return $this->notFound('Student not found');
        }

        set_flash('success', 'Student deleted successfully.');
        return $this->redirect('/teacher/sections/' . $sectionId);
    }

    private function studentForm(array $section, array $student, string $title): Response
    {
        return $this->render('teacher/student-form', [
            'pageTitle' => $title,
            'activePage' => 'sections',
            'section' => $section,
            'student' => $student,
            'errors' => Session::flashed('errors', []),
        ], 'layouts/teacher');
    }

    private function studentInput(Request $request): array
    {
        $input = [];
        foreach (['student_lrn', 'first_name', 'middle_name', 'last_name', 'sex', 'age', 'contact_number'] as $field) {
            $input[$field] = $request->input($field);
        }

        return $input;
    }

    private function formError(string $path, array $input, array $errors): Response
    {
        $oldInput = [];
        foreach ($input as $field => $value) {
            $oldInput[$field] = is_string($value) ? trim($value) : '';
        }

        if (isset($errors['_form'])) {
            set_flash('error', $errors['_form'][0]);
            unset($errors['_form']);
        } else {
            set_flash('error', 'Student details were not saved. Review the highlighted fields and try again.');
        }
        Session::flash('errors', $errors);
        Session::flash('old', $oldInput);

        return $this->redirect($path);
    }

    private function routeId(Request $request, string $name): ?int
    {
        $value = filter_var($request->route($name), FILTER_VALIDATE_INT);
        return $value !== false && $value > 0 ? $value : null;
    }

    private function notFound(string $title): Response
    {
        return Response::html(View::render('errors/404', ['pageTitle' => $title], 'layouts/main'), 404);
    }
}
