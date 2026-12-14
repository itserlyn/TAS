<?php
/**
 * Loads the authenticated teacher's dashboard from repository-backed database queries.
 */

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Response;
use App\Repositories\TeacherDashboardRepository;

final class TeacherDashboardController extends Controller
{
    public function __construct(private TeacherDashboardRepository $dashboard)
    {
    }

    public function index(): Response
    {
        $user = Auth::user();
        $teacherId = (int) $user['id'];
        $overview = $this->dashboard->getOverview($teacherId);
        $attendance = $overview['attendance'];
        $totalStudents = (int) ($attendance['total_students'] ?? 0);
        $recordedStudents = (int) ($attendance['recorded_students'] ?? 0);
        $presentCount = (int) ($attendance['present_count'] ?? 0);
        $lateCount = (int) ($attendance['late_count'] ?? 0);

        return $this->render('teacher/dashboard', [
            'pageTitle' => 'Your dashboard',
            'activePage' => 'dashboard',
            'teacherName' => $user['name'],
            'teacherInitials' => $this->initials($user['name']),
            'stats' => [
                ['label' => 'My sections', 'value' => $overview['section_count'], 'note' => 'Sections you manage', 'icon' => '▤', 'tone' => 'blue'],
                ['label' => 'My students', 'value' => $overview['student_count'], 'note' => 'Across your sections', 'icon' => '♙', 'tone' => 'violet'],
                ['label' => "Today's attendance", 'value' => $totalStudents === 0 ? '—' : (string) (int) round(($recordedStudents / $totalStudents) * 100) . '%', 'note' => $totalStudents === 0 ? 'No students in your sections yet' : $recordedStudents . ' of ' . $totalStudents . ' recorded', 'icon' => '◷', 'tone' => 'green'],
                ['label' => 'Announcements', 'value' => $overview['announcement_count'], 'note' => 'Published updates', 'icon' => '◇', 'tone' => 'amber'],
            ],
            'attendanceSummary' => [
                'total' => $totalStudents,
                'recorded' => $recordedStudents,
                'present' => $presentCount,
                'late' => $lateCount,
                'absent' => (int) ($attendance['absent_count'] ?? 0),
                'excused' => (int) ($attendance['excused_count'] ?? 0),
                'unrecorded' => max(0, $totalStudents - $recordedStudents),
                'percentage' => $totalStudents === 0 ? 0 : (int) round(($recordedStudents / $totalStudents) * 100),
            ],
            'sections' => $this->dashboard->getSections($teacherId),
            'latestAnnouncement' => $this->dashboard->getLatestAnnouncement(),
        ], 'layouts/teacher');
    }

    private function initials(string $name): string
    {
        $parts = preg_split('/\s+/', trim($name)) ?: [];
        $initials = '';
        foreach (array_slice($parts, 0, 2) as $part) {
            $initials .= strtoupper(substr($part, 0, 1));
        }

        return $initials !== '' ? $initials : 'T';
    }
}
