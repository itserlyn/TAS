<?php
/**
 * Loads teacher pages that can be backed by existing read-only repository operations.
 */

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Core\View;
use App\Repositories\TeacherDashboardRepository;
use App\Repositories\UserRepository;
use App\Core\Database;
use App\Services\AttendanceService;
use InvalidArgumentException;

final class TeacherPagesController extends Controller
{
    public function __construct(
        private TeacherDashboardRepository $repository,
        private AttendanceService $attendance
    )
    {
    }

    public function sections(): Response
    {
        return $this->render('teacher/sections', [
            'pageTitle' => 'My sections',
            'activePage' => 'sections',
            'sections' => $this->repository->getTeacherSections((int) Auth::user()['id']),
        ], 'layouts/teacher');
    }

    public function section(Request $request): Response
    {
        $sectionId = filter_var($request->route('section'), FILTER_VALIDATE_INT);
        $teacherId = (int) Auth::user()['id'];
        $section = $sectionId === false ? null : $this->repository->getSection($teacherId, (int) $sectionId);

        if ($section === null) {
            return Response::html(View::render('errors/404', ['pageTitle' => 'Section not found']), 404);
        }

        $students = $this->repository->getStudents($teacherId, (int) $section['id']);
        foreach ($students as &$student) {
            $student['name'] = trim($student['first_name'] . ' ' . ($student['middle_name'] ?? '') . ' ' . $student['last_name']);
            $student['initials'] = strtoupper(substr($student['first_name'], 0, 1) . substr($student['last_name'], 0, 1));
            $student['status'] = $student['attendance_status'] ?? 'Unrecorded';
        }
        unset($student);

        return $this->render('teacher/section-detail', [
            'pageTitle' => $section['grade_level'] . ' · ' . $section['section_name'],
            'activePage' => 'sections',
            'section' => $section,
            'students' => $students,
        ], 'layouts/teacher');
    }

    public function announcements(): Response
    {
        return $this->render('teacher/announcements', [
            'pageTitle' => 'Announcements',
            'activePage' => 'announcements',
            'announcements' => $this->repository->getAnnouncements(),
        ], 'layouts/teacher');
    }

    public function attendance(Request $request): Response
    {
        $sections = $this->repository->getTeacherSections((int) Auth::user()['id']);
        return $this->render('teacher/attendance-sections', [
            'pageTitle' => 'Attendance',
            'activePage' => 'attendance',
            'sections' => $sections,
        ], 'layouts/teacher');
    }

    public function summary(Request $request): Response
    {
        $teacherId = (int) Auth::user()['id'];
        $sections = $this->repository->getTeacherSections($teacherId);
        $selectedSection = filter_var($request->query('section'), FILTER_VALIDATE_INT);
        $selectedSection = $selectedSection !== false && $selectedSection > 0
            ? $selectedSection
            : (int) ($sections[0]['id'] ?? 0);
        $month = filter_var($request->query('month'), FILTER_VALIDATE_INT);
        $year = filter_var($request->query('year'), FILTER_VALIDATE_INT);
        $selectionError = '';

        $monthMissing = $request->query('month') === null;
        $yearMissing = $request->query('year') === null;
        if (
            (!$monthMissing && ($month === false || $month < 1 || $month > 12))
            || (!$yearMissing && ($year === false || $year < 2000 || $year > 2100))
        ) {
            $month = (int) date('n');
            $year = (int) date('Y');
            $selectionError = 'Select a valid month and year.';
        } elseif ($monthMissing || $yearMissing) {
            $month = $monthMissing ? (int) date('n') : (int) $month;
            $year = $yearMissing ? (int) date('Y') : (int) $year;
        }

        $report = null;
        if ($selectedSection > 0) {
            try {
                $report = $this->attendance->getMonthlyReport($teacherId, $selectedSection, $year, $month);
            } catch (InvalidArgumentException $exception) {
                $selectionError = $exception->getMessage();
            }
        }

        if ($selectedSection > 0 && $report === null) {
            return $this->notFound('Section not found');
        }

        return $this->render('teacher/summary', [
            'pageTitle' => 'Monthly attendance report',
            'activePage' => 'summary',
            'sections' => $sections,
            'report' => $report,
            'selectedSection' => $selectedSection,
            'selectedMonth' => $month,
            'selectedYear' => $year,
            'selectionError' => $selectionError,
        ], 'layouts/teacher');
    }

    private function notFound(string $title): Response
    {
        return Response::html(View::render('errors/404', ['pageTitle' => $title], 'layouts/main'), 404);
    }

    public function profile(): Response
    {
        $user = Auth::user();
        $profile = (new UserRepository(Database::getConnection()))->getTeacherProfile((int) $user['id']);
        if ($profile === null) {
            return Response::html(View::render('errors/404', ['pageTitle' => 'Profile not found']), 404);
        }

        return $this->render('teacher/profile', [
            'pageTitle' => 'My profile',
            'activePage' => 'profile',
            'profile' => $profile,
        ], 'layouts/teacher');
    }

    public function password(): Response
    {
        return $this->render('teacher/password', [
            'pageTitle' => 'Change password',
            'activePage' => 'profile',
        ], 'layouts/teacher');
    }
}
