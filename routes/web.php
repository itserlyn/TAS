<?php
/**
 * Registers public, authentication, and role-protected application routes.
 */

declare(strict_types=1);

use App\Controllers\AdminPagesController;
use App\Controllers\AuthController;
use App\Controllers\AttendanceController;
use App\Controllers\SectionController;
use App\Controllers\StudentController;
use App\Controllers\TeacherDashboardController;
use App\Controllers\TeacherPagesController;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Core\Router;
use App\Core\View;
use App\Middleware\AdminMiddleware;
use App\Middleware\AuthMiddleware;
use App\Middleware\CsrfMiddleware;
use App\Middleware\GuestMiddleware;
use App\Middleware\TeacherMiddleware;
use App\Repositories\AdminDashboardRepository;
use App\Repositories\TeacherDashboardRepository;
use App\Repositories\SectionRepository;
use App\Repositories\StudentRepository;
use App\Repositories\AttendanceRepository;
use App\Services\AttendanceService;
use App\Services\SectionService;
use App\Services\StudentService;

return static function (Router $router): void {
    $guest = [GuestMiddleware::class];
    $teacher = [AuthMiddleware::class, TeacherMiddleware::class];
    $admin = [AuthMiddleware::class, AdminMiddleware::class];
    $csrf = [CsrfMiddleware::class];

    $router->get('/', static fn (): Response => Response::html(
        View::render('pages/home', ['pageTitle' => 'Teacher Attendance Tracking System'])
    ), name: 'home');

    $router->get('/login', [AuthController::class, 'loginForm'], $guest, 'login');
    $router->post('/login', static fn (Request $request): Response => (new AuthController())->login($request), [...$guest, ...$csrf], 'login.submit');
    $router->get('/register', [AuthController::class, 'registerForm'], $guest, 'register');
    $router->post('/register', static fn (Request $request): Response => (new AuthController())->register($request), [...$guest, ...$csrf], 'register.submit');
    $router->post('/logout', static fn (): Response => (new AuthController())->logout(), [...$teacher, CsrfMiddleware::class], 'logout.teacher');
    $router->post('/admin/logout', static fn (): Response => (new AuthController())->logout(), [...$admin, CsrfMiddleware::class], 'logout.admin');
    $router->get('/forgot-password', static fn (): Response => Response::html(
        View::render('auth/forgot-password', ['pageTitle' => 'Password help'], 'layouts/auth')
    ), $guest, 'password.request');

    $router->get('/teacher/dashboard', static fn (): Response => (new TeacherDashboardController(
        new TeacherDashboardRepository(Database::getConnection())
    ))->index(), $teacher, 'teacher.dashboard');

    $router->get('/teacher/sections', static fn (): Response => (new TeacherPagesController(
        new TeacherDashboardRepository(Database::getConnection()),
        new AttendanceService(static fn (): AttendanceRepository => new AttendanceRepository(Database::getConnection()))
    ))->sections(), $teacher, 'teacher.sections');
    $router->get('/teacher/sections/create', static fn (): Response => (new SectionController(
        new SectionService(static fn (): SectionRepository => new SectionRepository(Database::getConnection()))
    ))->createForm(), $teacher, 'teacher.sections.create');
    $router->post('/teacher/sections', static fn (Request $request): Response => (new SectionController(
        new SectionService(static fn (): SectionRepository => new SectionRepository(Database::getConnection()))
    ))->store($request), [...$teacher, ...$csrf], 'teacher.sections.store');
    $router->get('/teacher/sections/{section}/edit', static fn (Request $request): Response => (new SectionController(
        new SectionService(static fn (): SectionRepository => new SectionRepository(Database::getConnection()))
    ))->editForm($request), $teacher, 'teacher.sections.edit');
    $router->put('/teacher/sections/{section}', static fn (Request $request): Response => (new SectionController(
        new SectionService(static fn (): SectionRepository => new SectionRepository(Database::getConnection()))
    ))->update($request), [...$teacher, ...$csrf], 'teacher.sections.update');
    $router->get('/teacher/sections/{section}', static fn (Request $request): Response => (new StudentController(
        new StudentService(static fn (): StudentRepository => new StudentRepository(Database::getConnection())),
        new AttendanceService(static fn (): AttendanceRepository => new AttendanceRepository(Database::getConnection()))
    ))->section($request), $teacher, 'teacher.sections.show');
    $router->get('/teacher/sections/{section}/students/create', static fn (Request $request): Response => (new StudentController(
        new StudentService(static fn (): StudentRepository => new StudentRepository(Database::getConnection())),
        new AttendanceService(static fn (): AttendanceRepository => new AttendanceRepository(Database::getConnection()))
    ))->createForm($request), $teacher, 'teacher.students.create');
    $router->post('/teacher/sections/{section}/students', static fn (Request $request): Response => (new StudentController(
        new StudentService(static fn (): StudentRepository => new StudentRepository(Database::getConnection())),
        new AttendanceService(static fn (): AttendanceRepository => new AttendanceRepository(Database::getConnection()))
    ))->store($request), [...$teacher, ...$csrf], 'teacher.students.store');
    $router->get('/teacher/sections/{section}/students/{student}/edit', static fn (Request $request): Response => (new StudentController(
        new StudentService(static fn (): StudentRepository => new StudentRepository(Database::getConnection())),
        new AttendanceService(static fn (): AttendanceRepository => new AttendanceRepository(Database::getConnection()))
    ))->editForm($request), $teacher, 'teacher.students.edit');
    $router->put('/teacher/sections/{section}/students/{student}', static fn (Request $request): Response => (new StudentController(
        new StudentService(static fn (): StudentRepository => new StudentRepository(Database::getConnection())),
        new AttendanceService(static fn (): AttendanceRepository => new AttendanceRepository(Database::getConnection()))
    ))->update($request), [...$teacher, ...$csrf], 'teacher.students.update');
    $router->delete('/teacher/sections/{section}/students/{student}', static fn (Request $request): Response => (new StudentController(
        new StudentService(static fn (): StudentRepository => new StudentRepository(Database::getConnection())),
        new AttendanceService(static fn (): AttendanceRepository => new AttendanceRepository(Database::getConnection()))
    ))->delete($request), [...$teacher, ...$csrf], 'teacher.students.delete');
    $router->get('/teacher/students/{student}/attendance', static fn (Request $request): Response => (new AttendanceController(
        new AttendanceService(static fn (): AttendanceRepository => new AttendanceRepository(Database::getConnection()))
    ))->show($request), $teacher, 'teacher.attendance.student');
    $router->post('/teacher/students/{student}/attendance', static fn (Request $request): Response => (new AttendanceController(
        new AttendanceService(static fn (): AttendanceRepository => new AttendanceRepository(Database::getConnection()))
    ))->save($request), [...$teacher, ...$csrf], 'teacher.attendance.student.save');
    $router->delete('/teacher/students/{student}/attendance', static fn (Request $request): Response => (new AttendanceController(
        new AttendanceService(static fn (): AttendanceRepository => new AttendanceRepository(Database::getConnection()))
    ))->delete($request), [...$teacher, ...$csrf], 'teacher.attendance.student.delete');
    $router->get('/teacher/students/{student}/attendance/history', static fn (Request $request): Response => (new AttendanceController(
        new AttendanceService(static fn (): AttendanceRepository => new AttendanceRepository(Database::getConnection()))
    ))->history($request), $teacher, 'teacher.attendance.student.history');
    $router->get('/teacher/summary/pdf', static fn (Request $request): Response => (new TeacherPagesController(
        new TeacherDashboardRepository(Database::getConnection()),
        new AttendanceService(static fn (): AttendanceRepository => new AttendanceRepository(Database::getConnection()))
    ))->monthlyPdf($request), $teacher, 'teacher.summary.pdf');
    $router->get('/teacher/attendance', static fn (Request $request): Response => (new TeacherPagesController(
        new TeacherDashboardRepository(Database::getConnection()),
        new AttendanceService(static fn (): AttendanceRepository => new AttendanceRepository(Database::getConnection()))
    ))->attendance($request), $teacher, 'teacher.attendance');
    $router->get('/teacher/summary', static fn (Request $request): Response => (new TeacherPagesController(
        new TeacherDashboardRepository(Database::getConnection()),
        new AttendanceService(static fn (): AttendanceRepository => new AttendanceRepository(Database::getConnection()))
    ))->summary($request), $teacher, 'teacher.summary');
    $router->get('/teacher/announcements', static fn (): Response => (new TeacherPagesController(
        new TeacherDashboardRepository(Database::getConnection()),
        new AttendanceService(static fn (): AttendanceRepository => new AttendanceRepository(Database::getConnection()))
    ))->announcements(), $teacher, 'teacher.announcements');
    $router->post('/teacher/announcements/{announcement}/read', static fn (Request $request): Response => (new TeacherPagesController(
        new TeacherDashboardRepository(Database::getConnection()),
        new AttendanceService(static fn (): AttendanceRepository => new AttendanceRepository(Database::getConnection()))
    ))->markAnnouncementRead($request), [...$teacher, ...$csrf], 'teacher.announcements.read');
    $router->get('/teacher/profile', static fn (): Response => (new TeacherPagesController(
        new TeacherDashboardRepository(Database::getConnection()),
        new AttendanceService(static fn (): AttendanceRepository => new AttendanceRepository(Database::getConnection()))
    ))->profile(), $teacher, 'teacher.profile');
    $router->get('/teacher/profile/password', static fn (): Response => (new TeacherPagesController(
        new TeacherDashboardRepository(Database::getConnection()),
        new AttendanceService(static fn (): AttendanceRepository => new AttendanceRepository(Database::getConnection()))
    ))->password(), $teacher, 'teacher.profile.password');

    $router->get('/admin/dashboard', static fn (): Response => (new AdminPagesController(
        new AdminDashboardRepository(Database::getConnection()),
        new TeacherDashboardRepository(Database::getConnection())
    ))->dashboard(), $admin, 'admin.dashboard');
    $router->get('/admin/teachers', static fn (): Response => (new AdminPagesController(
        new AdminDashboardRepository(Database::getConnection()),
        new TeacherDashboardRepository(Database::getConnection())
    ))->teachers(), $admin, 'admin.teachers');
    $router->post('/admin/teachers/{teacher}/status', static fn (Request $request): Response => (new AdminPagesController(
        new AdminDashboardRepository(Database::getConnection()),
        new TeacherDashboardRepository(Database::getConnection())
    ))->setTeacherStatus($request), [...$admin, ...$csrf], 'admin.teachers.status');
    $router->delete('/admin/teachers/{teacher}', static fn (Request $request): Response => (new AdminPagesController(
        new AdminDashboardRepository(Database::getConnection()),
        new TeacherDashboardRepository(Database::getConnection())
    ))->deleteTeacher($request), [...$admin, ...$csrf], 'admin.teachers.delete');
    $router->get('/admin/teachers/{teacher}', static fn (Request $request): Response => (new AdminPagesController(
        new AdminDashboardRepository(Database::getConnection()),
        new TeacherDashboardRepository(Database::getConnection())
    ))->teacherDetail($request), $admin, 'admin.teachers.show');
    $router->get('/admin/announcements', static fn (): Response => (new AdminPagesController(
        new AdminDashboardRepository(Database::getConnection()),
        new TeacherDashboardRepository(Database::getConnection())
    ))->announcements(), $admin, 'admin.announcements');
    $router->get('/admin/announcements/create', static fn (): Response => (new AdminPagesController(
        new AdminDashboardRepository(Database::getConnection()),
        new TeacherDashboardRepository(Database::getConnection())
    ))->createAnnouncement(), $admin, 'admin.announcements.create');
    $router->post('/admin/announcements', static fn (Request $request): Response => (new AdminPagesController(
        new AdminDashboardRepository(Database::getConnection()),
        new TeacherDashboardRepository(Database::getConnection())
    ))->publishAnnouncement($request), [...$admin, ...$csrf], 'admin.announcements.publish');
};
