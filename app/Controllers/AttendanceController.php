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
        $absenceMonitor = $this->attendance->absenceMonitor((int) $student['absence_count']);
        $attendanceLocked = $this->attendance->hasUnreadAnnouncements($teacherId);
        return $this->render('teacher/attendance', [
            'pageTitle' => 'Student attendance',
            'activePage' => 'attendance',
            'student' => $student,
            'summary' => $this->attendance->getTodaySummary($teacherId, (int) $student['section_id']),
            'attendanceAllowed' => (int) $student['attendance_allowed_today'] === 1,
            'attendanceLocked' => $attendanceLocked,
            'absenceMonitor' => $absenceMonitor,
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
        if ($result['status'] === 'unread_announcements') {
            set_flash('warning', 'Attendance was not changed. Mark all announcements as read before recording or changing attendance.');
            return $this->redirect('/teacher/students/' . $studentId . '/attendance');
        }
        if ($result['status'] !== 'saved') {
            $message = match ($result['status']) {
                'invalid' => 'Select a valid attendance status.',
                'not_found' => 'This student is not in one of your sections.',
                'outside_schedule' => 'Attendance is unavailable because today is outside this class period or is not a scheduled class day.',
                default => 'We could not save attendance right now. Please try again.',
            };
            if ($result['status'] === 'error') {
                set_flash('error', $message);
            } else {
                set_flash('error', $message);
                Session::flash('errors', ['status' => [$message]]);
            }
            Session::flash('old', ['status' => is_string($request->input('status')) ? $request->input('status') : '']);

            return $this->redirect('/teacher/students/' . $studentId . '/attendance');
        }

        set_flash('success', 'Attendance saved successfully.');
        return $this->redirect('/teacher/students/' . $studentId . '/attendance');
    }

    public function delete(Request $request): Response
    {
        $teacherId = (int) Auth::user()['id'];
        $studentId = $this->routeId($request);
        if ($studentId === null) {
            return Response::html(View::render('errors/404', ['pageTitle' => 'Student not found'], 'layouts/main'), 404);
        }

        $result = $this->attendance->deleteToday($teacherId, $studentId);
        if ($result['status'] === 'unread_announcements') {
            set_flash('warning', 'Attendance was not changed. Mark all announcements as read before recording or changing attendance.');
            return $this->redirect('/teacher/students/' . $studentId . '/attendance');
        }
        if ($result['status'] !== 'deleted') {
            $message = $result['status'] === 'not_found'
                ? 'No attendance record exists for this student today.'
                : 'We could not delete attendance right now. Please try again.';
            set_flash('error', $message);
            return $this->redirect('/teacher/students/' . $studentId . '/attendance');
        }

        set_flash('success', 'Attendance record deleted successfully.');
        return $this->redirect('/teacher/students/' . $studentId . '/attendance');
    }

    public function history(Request $request): Response
    {
        $teacherId = (int) Auth::user()['id'];
        $studentId = $this->routeId($request);
        $history = $studentId === null ? null : $this->attendance->getStudentHistory($teacherId, $studentId);
        if ($history === null) {
            return Response::html(View::render('errors/404', ['pageTitle' => 'Student not found'], 'layouts/main'), 404);
        }

        return $this->render('teacher/attendance-history', [
            'pageTitle' => 'Attendance history',
            'activePage' => 'attendance',
            'student' => $history['student'],
            'records' => $history['records'],
        ], 'layouts/teacher');
    }

    private function routeId(Request $request): ?int
    {
        $value = filter_var($request->route('student'), FILTER_VALIDATE_INT);
        return $value !== false && $value > 0 ? $value : null;
    }
}
