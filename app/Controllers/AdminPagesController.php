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
            $this->validationErrors($errors, ['title' => $title, 'message' => $message]);
            return $this->redirect('/admin/announcements/create');
        }

        $this->adminRepository->createAnnouncement((int) Auth::user()['id'], $title, $message);
        Session::flash('messages', [['type' => 'success', 'text' => 'Announcement published.']]);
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
        ], 'layouts/admin');
    }
}
