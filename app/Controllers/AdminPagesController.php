<?php
/**
 * Loads administrator screens using only administrator-permitted repository data.
 */

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Core\Validator;
use App\Core\View;
use App\Repositories\AdminDashboardRepository;
use App\Repositories\TeacherDashboardRepository;
use PDOException;
use Throwable;

require_once dirname(__DIR__, 2) . '/includes/account-mailer.php';

final class AdminPagesController extends Controller
{
    public function __construct(
        private AdminDashboardRepository $adminRepository,
        private TeacherDashboardRepository $teacherRepository
    ) {
    }

    public function dashboard(): Response
    {
        return $this->render('admin/dashboard', [
            'pageTitle' => 'Admin overview',
            'activePage' => 'dashboard',
            'overview' => $this->adminRepository->getOverview(),
            'teachers' => array_slice($this->adminRepository->getTeachers(), 0, 5),
        ], 'layouts/admin');
    }

    public function teachers(): Response
    {
        return $this->render('admin/teachers', [
            'pageTitle' => 'Teacher accounts',
            'activePage' => 'teachers',
            'teachers' => $this->adminRepository->getTeachers(),
        ], 'layouts/admin');
    }

    public function announcements(): Response
    {
        return $this->render('admin/announcements', [
            'pageTitle' => 'Announcements',
            'activePage' => 'announcements',
            'announcements' => $this->teacherRepository->getAnnouncements(),
            'showEditor' => false,
        ], 'layouts/admin');
    }

    public function createAnnouncement(): Response
    {
        return $this->render('admin/announcements', [
            'pageTitle' => 'New announcement',
            'activePage' => 'announcements',
            'announcements' => $this->teacherRepository->getAnnouncements(),
            'showEditor' => true,
        ], 'layouts/admin');
    }

    public function publishAnnouncement(Request $request): Response
    {
        $title = is_string($request->input('title')) ? trim($request->input('title')) : '';
        $message = is_string($request->input('message')) ? trim($request->input('message')) : '';
        $errors = (new Validator(['title' => $title, 'message' => $message]))->validate([
            'title' => ['required', 'max:200'],
            'message' => ['required'],
        ]);

        if ($errors !== []) {
            set_flash('error', 'Announcement was not published. Review the highlighted fields and try again.');
            $this->validationErrors($errors, ['title' => $title, 'message' => $message]);
            return $this->redirect('/admin/announcements/create');
        }

        $this->adminRepository->createAnnouncement((int) Auth::user()['id'], $title, $message);
        set_flash('success', 'Announcement published successfully.');
        return $this->redirect('/admin/announcements');
    }

    public function teacherDetail(Request $request): Response
    {
        $teacherId = filter_var($request->route('teacher'), FILTER_VALIDATE_INT);
        $teacher = $teacherId === false ? null : $this->adminRepository->getTeacher((int) $teacherId);
        if ($teacher === null) {
            return Response::html(View::render('errors/404', ['pageTitle' => 'Teacher not found']), 404);
        }

        return $this->render('admin/teacher-detail', [
            'pageTitle' => 'Teacher account',
            'activePage' => 'teachers',
            'teacher' => $teacher,
            'sectionCount' => $this->adminRepository->getTeacherSectionCount((int) $teacher['id']),
        ], 'layouts/admin');
    }

    public function setTeacherStatus(Request $request): Response
    {
        $teacherId = filter_var($request->route('teacher'), FILTER_VALIDATE_INT);
        $status = $request->input('status');
        if (
            $teacherId === false
            || $teacherId < 1
            || !is_string($status)
            || !in_array($status, ['active', 'banned'], true)
        ) {
            set_flash('error', 'Select a valid account action.');
            return $this->redirect('/admin/teachers');
        }

        $teacher = $this->adminRepository->getTeacher((int) $teacherId);
        if ($teacher === null) {
            return Response::html(View::render('errors/404', ['pageTitle' => 'Teacher not found']), 404);
        }

        try {
            $changed = $this->adminRepository->setTeacherStatus((int) $teacherId, $status);
        } catch (PDOException $exception) {
            error_log('Teacher account status update failed: ' . $exception->getMessage());
            set_flash('error', 'The account status could not be updated. Please try again.');
            return $this->redirect('/admin/teachers/' . (int) $teacherId);
        }

        if (!$changed) {
            set_flash('info', 'The account status is already up to date.');
            return $this->redirect('/admin/teachers/' . (int) $teacherId);
        }

        if ($status === 'banned') {
            $emailSent = $this->sendAccountNotification($teacher, 'banned');
            set_flash('success', $emailSent
                ? 'Teacher account has been banned and notified via email.'
                : 'Teacher account has been banned.');
            if (!$emailSent) {
                set_flash('warning', 'The account was banned, but its email notification could not be sent. Check the server log.');
            }
        } else {
            set_flash('success', 'Teacher account unbanned successfully.');
        }

        return $this->redirect('/admin/teachers/' . (int) $teacherId);
    }

    public function deleteTeacher(Request $request): Response
    {
        $teacherId = filter_var($request->route('teacher'), FILTER_VALIDATE_INT);
        if ($teacherId === false || $teacherId < 1) {
            return Response::html(View::render('errors/404', ['pageTitle' => 'Teacher not found']), 404);
        }

        try {
            $teacher = $this->adminRepository->deleteTeacher((int) $teacherId);
        } catch (PDOException $exception) {
            error_log('Teacher account deletion failed: ' . $exception->getMessage());
            set_flash('error', 'The account could not be deleted because related records prevent removal.');
            return $this->redirect('/admin/teachers/' . (int) $teacherId);
        }

        if ($teacher === null) {
            return Response::html(View::render('errors/404', ['pageTitle' => 'Teacher not found']), 404);
        }

        $emailSent = $this->sendAccountNotification($teacher, 'deleted');
        set_flash('success', $emailSent
            ? 'Teacher account has been deleted and notified via email.'
            : 'Teacher account has been deleted.');
        if (!$emailSent) {
            set_flash('warning', 'The account was deleted, but its email notification could not be sent. Check the server log.');
        }

        return $this->redirect('/admin/teachers');
    }

    private function sendAccountNotification(array $teacher, string $action): bool
    {
        try {
            \tas_send_account_notification($teacher, $action);
            return true;
        } catch (Throwable $exception) {
            error_log('Teacher account notification email failed: ' . $exception->getMessage());
            return false;
        }
    }
}
