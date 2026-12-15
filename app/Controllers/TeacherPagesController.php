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
use App\Core\Session;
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
        $teacherId = (int) Auth::user()['id'];
        return $this->render('teacher/announcements', [
            'pageTitle' => 'Announcements',
            'activePage' => 'announcements',
            'announcements' => $this->repository->getTeacherAnnouncements($teacherId),
        ], 'layouts/teacher');
    }

    public function markAnnouncementRead(Request $request): Response
    {
        $announcementId = filter_var($request->route('announcement'), FILTER_VALIDATE_INT);
        if ($announcementId === false || $announcementId < 1) {
            return $this->notFound('Announcement not found');
        }

        $result = $this->repository->markAnnouncementRead(
            (int) Auth::user()['id'],
            (int) $announcementId
        );
        if ($result === 'not_found') {
            return $this->notFound('Announcement not found');
        }

        set_flash('success', 'Announcement marked as read.');
        return $this->redirect('/teacher/announcements');
    }

    public function attendance(Request $request): Response
    {
        $teacherId = (int) Auth::user()['id'];
        $sections = $this->repository->getTeacherSections($teacherId);
        return $this->render('teacher/attendance-sections', [
            'pageTitle' => 'Attendance',
            'activePage' => 'attendance',
            'sections' => $sections,
            'attendanceLocked' => $this->attendance->hasUnreadAnnouncements($teacherId),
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
            'noRecords' => $report !== null && (int) $report['summary']['recorded_days'] === 0,
        ], 'layouts/teacher');
    }

    public function monthlyPdf(Request $request): Response
    {
        $teacherId = (int) Auth::user()['id'];
        $sections = $this->repository->getTeacherSections($teacherId);
        $selectedSection = filter_var($request->query('section'), FILTER_VALIDATE_INT);
        $month = filter_var($request->query('month'), FILTER_VALIDATE_INT);
        $year = filter_var($request->query('year'), FILTER_VALIDATE_INT);

        if (
            $selectedSection === false
            || $selectedSection < 1
            || $month === false
            || $month < 1
            || $month > 12
            || $year === false
            || $year < 2000
            || $year > 2100
        ) {
            set_flash('error', 'Select a valid month and year.');
            return $this->redirect('/teacher/summary');
        }

        $sectionOwned = false;
        foreach ($sections as $section) {
            if ((int) $section['id'] === (int) $selectedSection) {
                $sectionOwned = true;
                break;
            }
        }
        if (!$sectionOwned) {
            return $this->notFound('Section not found');
        }

        try {
            $report = $this->attendance->getMonthlyReport($teacherId, (int) $selectedSection, (int) $year, (int) $month);
        } catch (InvalidArgumentException $exception) {
            set_flash('error', $exception->getMessage());
            return $this->redirect('/teacher/summary');
        }

        if ($report === null) {
            return $this->notFound('Section not found');
        }
        if ((int) $report['summary']['recorded_days'] === 0) {
            set_flash('warning', 'No attendance records found for the selected month and year.');
            $query = http_build_query([
                'section' => (int) $selectedSection,
                'month' => (int) $month,
                'year' => (int) $year,
            ]);
            return $this->redirect('/teacher/summary?' . $query);
        }

        $pdf = $this->buildMonthlyPdf($report, (int) $month, (int) $year);
        $filename = 'monthly-attendance-' . sprintf('%04d-%02d', (int) $year, (int) $month) . '.pdf';
        return Response::download($pdf, $filename, 'application/pdf');
    }

    private function buildMonthlyPdf(array $report, int $month, int $year): string
    {
        $monthNames = [
            1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
            5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
            9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December',
        ];
        $monthName = $monthNames[$month];
        $section = $report['section'];
        $students = $report['students'];
        $summary = $report['summary'];
        $chunks = array_chunk($students, 22);
        if ($chunks === []) {
            $chunks = [[]];
        }
        $pageCount = count($chunks);
        $pages = [];

        foreach ($chunks as $pageIndex => $pageStudents) {
            $commands = [];
            $commands[] = '0.12 0.25 0.52 rg';
            $commands[] = '40 796 515 28 re f';
            $commands[] = 'BT /F2 16 Tf 1 1 1 rg 50 807 Tm (' . $this->pdfText('Monthly Attendance Report') . ') Tj ET';
            $commands[] = 'BT /F1 10 Tf 0.12 0.18 0.27 rg 40 782 Tm (' . $this->pdfText($monthName . ' ' . $year) . ') Tj ET';
            $commands[] = 'BT /F1 9 Tf 0.20 0.20 0.20 rg 40 766 Tm (' . $this->pdfText(
                'Grade ' . $section['grade_level'] . ' - ' . $section['section_name'] . ' | ' . $section['subject']
            ) . ') Tj ET';
            $commands[] = 'BT /F1 8 Tf 0.35 0.35 0.35 rg 40 752 Tm (' . $this->pdfText(
                'Date Generated: ' . date('F j, Y g:i:s A')
            ) . ') Tj ET';

            $columns = [
                ['Student ID / LRN', 40, 110],
                ['Full Name', 150, 140],
                ['Present', 290, 40],
                ['Absent', 330, 40],
                ['Late', 370, 32],
                ['Attendance Days', 402, 78],
                ['Percentage', 480, 75],
            ];
            $tableTop = 720;
            $commands[] = '0.85 0.90 0.96 rg';
            $commands[] = '40 ' . ($tableTop - 20) . ' 515 20 re f';
            foreach ($columns as $column) {
                $commands[] = 'BT /F2 7 Tf 0.12 0.18 0.27 rg 1 0 0 1 ' . ($column[1] + 3) . ' ' . ($tableTop - 13) . ' Tm (' . $this->pdfText($column[0]) . ') Tj ET';
            }

            $rowY = $tableTop - 38;
            foreach ($pageStudents as $rowIndex => $student) {
                $recordedDays = (int) $student['recorded_days'];
                $y = $rowY - ($rowIndex * 18);
                if ($rowIndex % 2 === 1) {
                    $commands[] = '0.97 0.98 1.00 rg';
                    $commands[] = '40 ' . ($y - 2) . ' 515 18 re f';
                }
                $values = [
                    trim((string) ($student['student_lrn'] ?? '')) ?: 'Not assigned',
                    $student['name'],
                    (string) $student['present'],
                    (string) $student['absent'],
                    (string) $student['late'],
                    (string) $recordedDays,
                    number_format((float) $student['attendance_percentage'], 2) . '%',
                ];
                foreach ($columns as $columnIndex => $column) {
                    $text = $values[$columnIndex];
                    $fontSize = $columnIndex === 0
                        ? max(4, min(7, ($column[2] - 6) / max(1, strlen($text) * 0.52)))
                        : 7;
                    $commands[] = 'BT /F1 ' . number_format($fontSize, 2, '.', '') . ' Tf 0.12 0.12 0.12 rg 1 0 0 1 ' . ($column[1] + 3) . ' ' . ($y + 4) . ' Tm (' . $this->pdfText($text) . ') Tj ET';
                }
                $commands[] = '0.75 0.78 0.82 RG 0.5 w';
                $commands[] = '40 ' . ($y - 2) . ' m 555 ' . ($y - 2) . ' l S';
            }

            if ($pageIndex === $pageCount - 1) {
                $summaryY = max(80, $rowY - (count($pageStudents) * 18) - 34);
                $commands[] = '0.12 0.25 0.52 rg';
                $commands[] = '40 ' . ($summaryY + 42) . ' 515 20 re f';
                $commands[] = 'BT /F2 9 Tf 1 1 1 rg 50 ' . ($summaryY + 48) . ' Tm (End-of-Report Attendance Summary) Tj ET';
                $summaryItems = [
                    ['Total Students', (string) count($students)],
                    ['Average Attendance', number_format((float) $summary['attendance_percentage'], 2) . '%'],
                    ['Total Present', (string) $summary['present']],
                    ['Total Absent', (string) $summary['absent']],
                    ['Total Late', (string) $summary['late']],
                ];
                $itemWidth = 103;
                foreach ($summaryItems as $itemIndex => $item) {
                    $x = 40 + ($itemIndex * $itemWidth);
                    $commands[] = '0.97 0.98 1.00 rg';
                    $commands[] = $x . ' ' . ($summaryY - 2) . ' ' . ($itemWidth - 4) . ' 38 re f';
                    $commands[] = 'BT /F1 7 Tf 0.35 0.35 0.35 rg 1 0 0 1 ' . ($x + 5) . ' ' . ($summaryY + 22) . ' Tm (' . $this->pdfText($item[0]) . ') Tj ET';
                    $commands[] = 'BT /F2 11 Tf 0.12 0.18 0.27 rg 1 0 0 1 ' . ($x + 5) . ' ' . ($summaryY + 8) . ' Tm (' . $this->pdfText($item[1]) . ') Tj ET';
                }
            }

            $commands[] = '0.35 0.35 0.35 RG 0.5 w';
            $commands[] = '40 36 m 555 36 l S';
            $commands[] = 'BT /F1 8 Tf 0.35 0.35 0.35 rg 1 0 0 1 40 22 Tm (' . $this->pdfText('Page ' . ($pageIndex + 1) . ' of ' . $pageCount) . ') Tj ET';
            $pages[] = implode("\n", $commands);
        }

        $objects = [];
        $objects[1] = '<< /Type /Catalog /Pages 2 0 R >>';
        $kids = [];
        foreach ($pages as $index => $stream) {
            $pageId = 5 + ($index * 2);
            $contentId = $pageId + 1;
            $kids[] = $pageId . ' 0 R';
        }
        $objects[2] = '<< /Type /Pages /Kids [' . implode(' ', $kids) . '] /Count ' . $pageCount . ' >>';
        $objects[3] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>';
        $objects[4] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>';
        foreach ($pages as $index => $stream) {
            $pageId = 5 + ($index * 2);
            $contentId = $pageId + 1;
            $objects[$pageId] = '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 3 0 R /F2 4 0 R >> >> /Contents ' . $contentId . ' 0 R >>';
            $objects[$contentId] = "<< /Length " . strlen($stream) . " >>\nstream\n" . $stream . "\nendstream";
        }

        $pdf = "%PDF-1.4\n";
        $offsets = [0 => 0];
        $objectIds = array_keys($objects);
        sort($objectIds);
        foreach ($objectIds as $objectId) {
            $offsets[$objectId] = strlen($pdf);
            $pdf .= $objectId . " 0 obj\n" . $objects[$objectId] . "\nendobj\n";
        }
        $xrefOffset = strlen($pdf);
        $maxObjectId = max($objectIds);
        $pdf .= "xref\n0 " . ($maxObjectId + 1) . "\n";
        $pdf .= "0000000000 65535 f \n";
        for ($objectId = 1; $objectId <= $maxObjectId; $objectId++) {
            $pdf .= isset($offsets[$objectId])
                ? sprintf("%010d 00000 n \n", $offsets[$objectId])
                : "0000000000 00000 f \n";
        }
        $pdf .= "trailer\n<< /Size " . ($maxObjectId + 1) . " /Root 1 0 R >>\n";
        $pdf .= "startxref\n" . $xrefOffset . "\n%%EOF";

        return $pdf;
    }

    private function pdfText(string $text): string
    {
        if (function_exists('iconv')) {
            $converted = iconv('UTF-8', 'Windows-1252//IGNORE', $text);
            if (is_string($converted)) {
                $text = $converted;
            }
        }
        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $text);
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
