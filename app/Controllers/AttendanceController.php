<?php
/**
 * Handles the current-day attendance form for one teacher-owned student.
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

final class AttendanceController extends Controller
{
    public function __construct(private AttendanceService $attendance)
    {
    }

    public function show(Request $request): Response
    {
        $teacherId = (int) Auth::user()['id'];
        $studentId = $this->routeId($request);
        $student = $studentId === null ? null : $this->attendance->getStudentToday($teacherId, $studentId);
        if ($student === null) {
            return Response::html(View::render('errors/404', ['pageTitle' => 'Student not found'], 'layouts/main'), 404);
        }

        $student['name'] = trim($student['first_name'] . ' ' . ($student['middle_name'] ?? '') . ' ' . $student['last_name']);
        return $this->render('teacher/attendance', [
            'pageTitle' => 'Student attendance',
            'activePage' => 'attendance',
            'student' => $student,
            'summary' => $this->attendance->getTodaySummary($teacherId, (int) $student['section_id']),
            'errors' => Session::flashed('errors', []),
        ], 'layouts/teacher');
    }

    public function save(Request $request): Response
    {
        $teacherId = (int) Auth::user()['id'];
        $studentId = $this->routeId($request);
        if ($studentId === null) {
            return Response::html(View::render('errors/404', ['pageTitle' => 'Student not found'], 'layouts/main'), 404);
        }

        $result = $this->attendance->saveToday($teacherId, $studentId, $request->input('status'));
        if ($result['status'] !== 'saved') {
            $message = match ($result['status']) {
                'invalid' => 'Select a valid attendance status.',
                'not_found' => 'This student is not in one of your sections.',
                default => 'We could not save attendance right now. Please try again.',
            };
            if ($result['status'] === 'error') {
                Session::flash('messages', [['type' => 'danger', 'text' => $message]]);
            } else {
                Session::flash('errors', ['status' => [$message]]);
            }
            Session::flash('old', ['status' => is_string($request->input('status')) ? $request->input('status') : '']);

            return $this->redirect('/teacher/students/' . $studentId . '/attendance');
        }

        Session::flash('messages', [['type' => 'success', 'text' => 'Attendance saved successfully.']]);
        return $this->redirect('/teacher/students/' . $studentId . '/attendance');
    }

    private function routeId(Request $request): ?int
    {
        $value = filter_var($request->route('student'), FILTER_VALIDATE_INT);
        return $value !== false && $value > 0 ? $value : null;
    }
}
