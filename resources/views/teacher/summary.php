<?php
/**
 * Presents a monthly, section-scoped student attendance and performance report.
 */
$pageTitle = 'Monthly attendance report';
$activePage = 'summary';
$sections = $sections ?? [];
$report = $report ?? null;
$selectedSection = (int) ($selectedSection ?? 0);
$selectedMonth = (int) ($selectedMonth ?? date('n'));
$selectedYear = (int) ($selectedYear ?? date('Y'));
$selectionError = $selectionError ?? '';
$noRecords = (bool) ($noRecords ?? false);
$monthNames = [
    1 => 'January',
    2 => 'February',
    3 => 'March',
    4 => 'April',
    5 => 'May',
    6 => 'June',
    7 => 'July',
    8 => 'August',
    9 => 'September',
    10 => 'October',
    11 => 'November',
    12 => 'December',
];
$currentYear = (int) date('Y');
?>
<div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
    <div>
        <p class="text-sm text-slate-500">Student attendance and performance</p>
        <h1 class="page-heading mt-1">Monthly report</h1>
        <p class="page-description">Review attendance for one section and month.</p>
    </div>
    <?php if ($report !== null && !$noRecords): ?>
        <a class="btn-secondary report-actions" href="<?= escape(url('/teacher/summary/pdf?section=' . $selectedSection . '&month=' . $selectedMonth . '&year=' . $selectedYear)) ?>">
            Generate PDF
        </a>
    <?php endif; ?>
</div>

<?php if ($sections === []): ?>
    <section class="surface-card mt-7 p-6 sm:p-8">
        <p class="text-sm text-slate-600">Create a section before generating an attendance report.</p>
    </section>
<?php else: ?>
    <form class="surface-card report-controls mt-5 grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-[1fr_180px_140px_auto] sm:items-end" method="get" action="<?= escape(url('/teacher/summary')) ?>">
        <div>
            <label class="field-label" for="section">Section</label>
            <select class="field-control" id="section" name="section" required>
                <?php foreach ($sections as $section): ?>
                    <option value="<?= escape((string) $section['id']) ?>" <?= (int) $section['id'] === $selectedSection ? 'selected' : '' ?>>
                        <?= escape($section['grade_level'] . ' · ' . $section['section_name'] . ' · ' . $section['subject']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label class="field-label" for="month">Month</label>
            <select class="field-control" id="month" name="month" required>
                <?php foreach ($monthNames as $number => $name): ?>
                    <option value="<?= escape((string) $number) ?>" <?= $number === $selectedMonth ? 'selected' : '' ?>><?= escape($name) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label class="field-label" for="year">Year</label>
            <select class="field-control" id="year" name="year" required>
                <?php for ($year = 2000; $year <= $currentYear + 1; $year++): ?>
                    <option value="<?= escape((string) $year) ?>" <?= $year === $selectedYear ? 'selected' : '' ?>><?= escape((string) $year) ?></option>
                <?php endfor; ?>
            </select>
        </div>
        <button type="submit" class="btn-primary">View report</button>
    </form>
    <?php if ($selectionError !== ''): ?>
        <p class="mt-3 rounded-xl border border-red-200 bg-red-50 p-3 text-sm text-red-700" role="alert"><?= escape($selectionError) ?></p>
    <?php endif; ?>
    <?php if ($noRecords): ?>
        <p class="mt-3 rounded-xl border border-amber-200 bg-amber-50 p-3 text-sm text-amber-800" role="alert">
            No attendance records found for the selected month and year.
        </p>
    <?php endif; ?>
<?php endif; ?>

<?php if ($report !== null): ?>
    <?php
    $summary = $report['summary'];
    $section = $report['section'];
    $reportTitle = $monthNames[$selectedMonth] . ' ' . $selectedYear;
    ?>
    <section class="report-header mt-5">
        <p class="text-xs font-semibold uppercase tracking-wide text-blue-600"><?= escape($reportTitle) ?></p>
        <h2 class="mt-1 font-[Manrope] text-xl font-bold text-slate-950"><?= escape($section['grade_level'] . ' · ' . $section['section_name']) ?></h2>
        <p class="mt-1 text-sm text-slate-500"><?= escape($section['subject']) ?> · <?= escape($section['day_of_week']) ?> · <?= escape(date('M j, Y', strtotime($section['start_date']))) ?>–<?= escape(date('M j, Y', strtotime($section['end_date']))) ?></p>
    </section>

    <section class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3 xl:grid-cols-6" aria-label="Monthly attendance summary">
        <?php foreach ([
            ['Total students', count($report['students']), 'text-slate-900'],
            ['Scheduled days', $summary['scheduled_days'], 'text-slate-900'],
            ['Present', $summary['present'], 'text-green-700'],
            ['Absent', $summary['absent'], 'text-red-700'],
            ['Late', $summary['late'], 'text-amber-700'],
            ['Average attendance', $summary['attendance_percentage'] . '%', 'text-blue-700'],
        ] as [$label, $value, $tone]): ?>
            <article class="surface-card p-3">
                <p class="text-xs font-medium text-slate-500"><?= escape($label) ?></p>
                <p class="mt-2 font-[Manrope] text-xl font-extrabold <?= escape($tone) ?>"><?= escape((string) $value) ?></p>
            </article>
        <?php endforeach; ?>
    </section>

    <?php
    $overallSummary = $report['overall_summary'];
    $overallRecordedDays = (int) $overallSummary['recorded_days'];
    $overallPercentage = $overallRecordedDays === 0
        ? 0.0
        : round((($overallSummary['present'] + $overallSummary['late']) / $overallRecordedDays) * 100, 1);
    ?>
    <section class="mt-4 rounded-xl border border-slate-200 bg-slate-50 p-4" aria-label="Overall class-period attendance summary">
        <div class="mb-3">
            <h2 class="font-[Manrope] text-sm font-bold text-slate-900">Overall class-period totals</h2>
            <p class="mt-0.5 text-xs text-slate-500">All valid attendance records from the start through the end of this section.</p>
        </div>
        <div class="grid grid-cols-2 gap-3 sm:grid-cols-5">
            <?php foreach ([
                ['Recorded days', $overallRecordedDays, 'text-slate-900'],
                ['Present', $overallSummary['present'], 'text-green-700'],
                ['Absent', $overallSummary['absent'], 'text-red-700'],
                ['Late', $overallSummary['late'], 'text-amber-700'],
                ['Attendance', $overallPercentage . '%', 'text-blue-700'],
            ] as [$label, $value, $tone]): ?>
                <div><p class="text-[11px] font-medium text-slate-500"><?= escape($label) ?></p><p class="mt-1 font-[Manrope] text-lg font-extrabold <?= escape($tone) ?>"><?= escape((string) $value) ?></p></div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="surface-card mt-4 overflow-hidden">
        <div class="border-b border-slate-100 p-4">
            <h2 class="font-[Manrope] text-base font-bold text-slate-900">Student performance</h2>
            <p class="mt-1 text-xs text-slate-500">Attendance percentage: Present ÷ (Present + Absent + Late).</p>
        </div>
        <?php if ($report['students'] === []): ?>
            <div class="p-6 text-sm text-slate-500">No students are enrolled in this section.</div>
        <?php else: ?>
            <div class="table-scroll overflow-x-auto">
                <table class="compact-table min-w-[1040px]">
                    <thead class="table-head">
                        <tr>
                            <th>Student Name</th>
                            <th>Scheduled Days</th>
                            <th>Present</th>
                            <th>Absent</th>
                            <th>Late</th>
                            <th>Attendance %</th>
                            <th>Overall Absences</th>
                            <th>Absence Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($report['students'] as $student): ?>
                            <tr class="table-row">
                                <td class="table-cell font-semibold text-slate-800"><?= escape($student['name']) ?></td>
                                <td class="table-cell"><?= escape((string) $student['scheduled_days']) ?></td>
                                <td class="table-cell"><?= escape((string) $student['present']) ?></td>
                                <td class="table-cell"><?= escape((string) $student['absent']) ?></td>
                                <td class="table-cell"><?= escape((string) $student['late']) ?></td>
                                <td class="table-cell font-semibold text-slate-800"><?= escape((string) $student['attendance_percentage']) ?>%</td>
                                <td class="table-cell"><?= escape((string) $student['overall_absences']) ?>/10</td>
                                <td class="table-cell">
                                    <span class="status-badge <?= escape($student['absence_tone']) ?>"><?= escape($student['absence_status']) ?></span>
                                    <?php if ($student['absence_warning'] !== ''): ?>
                                        <span class="ml-2 text-[11px] font-semibold text-red-700"><?= escape($student['absence_warning']) ?></span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
<?php endif; ?>
