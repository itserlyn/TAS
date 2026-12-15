<?php
/**
 * Displays the database-backed attendance history for one teacher-owned student.
 */
$pageTitle = 'Attendance history';
$activePage = 'attendance';
$records = $records ?? [];
?>
<a href="<?= escape(url('/teacher/students/' . $student['id'] . '/attendance')) ?>" class="inline-flex items-center gap-2 text-xs font-semibold text-slate-500 hover:text-blue-600">← Back to attendance</a>
<div class="mt-3">
    <p class="text-xs font-semibold uppercase tracking-wide text-blue-600">Student record</p>
    <h1 class="page-heading mt-1">Attendance history</h1>
    <p class="page-description"><?= escape($student['name']) ?> · <?= escape($student['grade_level']) ?> · <?= escape($student['section_name']) ?></p>
</div>

<section class="surface-card mt-4 p-4">
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div><p class="info-label">Student ID / LRN</p><p class="mt-1 break-all text-sm font-semibold text-slate-800"><?= escape(trim((string) ($student['student_lrn'] ?? '')) ?: 'Not assigned') ?></p></div>
        <div><p class="info-label">Subject</p><p class="mt-1 text-sm font-semibold text-slate-800"><?= escape($student['subject']) ?></p></div>
        <div><p class="info-label">Class schedule</p><p class="mt-1 text-sm font-semibold text-slate-800"><?= escape(str_replace(',', ', ', $student['day_of_week'])) ?> · <?= escape(substr($student['start_time'], 0, 5)) ?>–<?= escape(substr($student['end_time'], 0, 5)) ?></p></div>
        <div><p class="info-label">Class duration</p><p class="mt-1 text-sm font-semibold text-slate-800"><?= escape(date('M j, Y', strtotime($student['start_date']))) ?> – <?= escape(date('M j, Y', strtotime($student['end_date']))) ?></p></div>
    </div>
</section>

<section class="surface-card mt-4 overflow-hidden">
    <div class="border-b border-slate-100 p-4">
        <h2 class="font-[Manrope] text-base font-bold text-slate-900">Recorded attendance</h2>
        <p class="mt-0.5 text-xs text-slate-500">All saved attendance records for this student in the selected section.</p>
    </div>
    <?php if ($records === []): ?>
        <div class="p-6 text-sm text-slate-500">No attendance records have been saved for this student.</div>
    <?php else: ?>
        <div class="table-scroll overflow-x-auto">
            <table class="compact-table min-w-[560px]">
                <thead class="table-head">
                    <tr>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($records as $record): ?>
                        <?php
                        $statusTone = match ($record['status']) {
                            'Present' => 'status-present',
                            'Absent' => 'status-absent',
                            'Late' => 'status-late',
                            default => 'status-unrecorded',
                        };
                        ?>
                        <tr class="table-row">
                            <td class="table-cell font-semibold text-slate-800"><?= escape(date('M j, Y', strtotime($record['attendance_date']))) ?></td>
                            <td class="table-cell"><?= escape($record['attendance_time'] !== null ? substr($record['attendance_time'], 0, 5) : 'Not recorded') ?></td>
                            <td class="table-cell"><span class="status-badge <?= escape($statusTone) ?>"><?= escape($record['status']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
