<?php
/**
 * Shows the teacher-owned section, today's attendance totals, and student roster.
 */
use App\Core\View;

$pageTitle = $pageTitle ?? 'Section';
$activePage = 'sections';
$students = $students ?? [];
$attendanceSummary = $attendanceSummary ?? ['Present' => 0, 'Absent' => 0, 'Late' => 0];
$attendanceLocked = (bool) ($attendanceLocked ?? false);
$recordedToday = array_sum($attendanceSummary);
$scheduleDays = implode(', ', explode(',', $section['day_of_week']));
?>
<a href="<?= escape(url('/teacher/sections')) ?>" class="inline-flex items-center gap-2 text-xs font-semibold text-slate-500 hover:text-blue-600">← Back to sections</a>
<div class="mt-3 flex flex-col justify-between gap-3 sm:flex-row sm:items-start">
    <div>
        <div class="flex flex-wrap items-center gap-2"><span class="rounded-md bg-blue-50 px-2 py-1 text-xs font-semibold text-blue-700"><?= escape($section['grade_level']) ?></span><span class="text-xs text-slate-400">Section overview</span></div>
        <h1 class="page-heading mt-2"><?= escape($section['section_name']) ?></h1>
        <p class="page-description"><?= escape($section['subject']) ?> · <?= escape($section['day_of_week']) ?> · <?= escape(substr($section['start_time'], 0, 5)) ?>–<?= escape(substr($section['end_time'], 0, 5)) ?></p>
    </div>
    <div class="flex flex-wrap gap-2">
        <a class="btn-secondary" href="<?= escape(url('/teacher/sections/' . $section['id'] . '/edit')) ?>">Edit schedule</a>
        <a class="btn-primary" href="<?= escape(url('/teacher/sections/' . $section['id'] . '/students/create')) ?>">＋ Add Student</a>
    </div>
</div>
<?php if ($attendanceLocked): ?>
    <section class="mt-4 rounded-lg border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900" role="alert">
        <p class="font-semibold">Attendance is locked until you read all announcements.</p>
        <p class="mt-1">Mark every announcement as read before recording or changing attendance.</p>
        <a class="mt-2 inline-flex font-semibold text-amber-950 underline hover:text-amber-700" href="<?= escape(url('/teacher/announcements')) ?>">Go to Announcements</a>
    </section>
<?php endif; ?>
<section class="surface-card mt-4 p-4">
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div><p class="info-label">Class days</p><p class="mt-1 text-sm font-semibold text-slate-800"><?= escape($scheduleDays) ?></p></div>
        <div><p class="info-label">Class period</p><p class="mt-1 text-sm font-semibold text-slate-800"><?= escape(date('M j, Y', strtotime($section['start_date']))) ?> – <?= escape(date('M j, Y', strtotime($section['end_date']))) ?></p></div>
        <div><p class="info-label">Duration</p><p class="mt-1 text-sm font-semibold text-slate-800"><?= escape((string) $section['duration_days']) ?> calendar days</p></div>
        <div><p class="info-label">Attendance date</p><p class="mt-1 text-sm font-semibold text-slate-800"><?= escape(date('M j, Y')) ?></p></div>
    </div>
</section>
<section class="mt-4 grid grid-cols-2 gap-3">
    <article class="surface-card p-3"><p class="text-xs text-slate-500">Total Students</p><p class="mt-1 text-xl font-extrabold text-slate-900"><?= escape((string) count($students)) ?></p></article>
    <article class="surface-card p-3"><p class="text-xs text-slate-500">Attendance Recorded Today</p><p class="mt-1 text-xl font-extrabold text-slate-900"><?= escape((string) $recordedToday) ?></p></article>
</section>
<section class="surface-card mt-4 overflow-hidden">
    <div class="flex flex-col gap-3 border-b border-slate-100 p-4 sm:flex-row sm:items-center sm:justify-between">
        <div><h2 class="font-[Manrope] text-base font-bold text-slate-900">Student Attendance List</h2><p class="mt-0.5 text-xs text-slate-500">Search by student name or Student ID / LRN.</p></div>
        <?php if ($students !== []): ?>
            <label class="relative block w-full sm:max-w-xs"><span class="sr-only">Search students</span><span class="absolute inset-y-0 left-3 flex items-center text-slate-400">⌕</span><input class="field-control pl-9" type="search" placeholder="Search students…" data-filter-input="studentRows"></label>
        <?php endif; ?>
    </div>
    <?php if ($students === []): ?>
        <div class="p-8"><?= View::component('empty-state', ['title' => 'No students in this section', 'message' => 'Add the first student to start managing this section roster.']) ?></div>
    <?php else: ?>
        <div class="table-scroll overflow-x-auto">
            <table class="compact-table min-w-[1020px]">
                <thead class="table-head"><tr><th>Student ID / LRN</th><th>Student Name</th><th>Sex / Age</th><th>Contact Number</th><th>Total Absences</th><th>Attendance Status</th><th class="text-right">Actions</th></tr></thead>
                <tbody id="studentRows">
                    <?php foreach ($students as $student): ?>
                        <?php
                        $studentPath = '/teacher/sections/' . $section['id'] . '/students/' . $student['id'];
                        $studentLrn = trim((string) ($student['student_lrn'] ?? ''));
                        $filterText = trim($student['first_name'] . ' ' . ($student['middle_name'] ?? '') . ' ' . $student['last_name'] . ' ' . $studentLrn);
                        ?>
                        <tr class="table-row" data-filter-text="<?= escape($filterText) ?>">
                            <td class="table-cell font-medium text-slate-800"><?= escape($studentLrn !== '' ? $studentLrn : 'Not assigned') ?></td>
                            <td class="table-cell"><div class="flex items-center gap-2"><span class="grid h-8 w-8 place-items-center rounded-full bg-slate-100 text-[11px] font-bold text-slate-600"><?= escape($student['initials']) ?></span><span class="font-semibold text-slate-800"><?= escape($student['name']) ?></span></div></td>
                            <td class="table-cell"><?= escape($student['sex']) ?> <span class="text-slate-400">· <?= escape((string) $student['age']) ?></span></td>
                            <td class="table-cell"><?= escape($student['contact_number'] ?: 'Not provided') ?></td>
                            <td class="table-cell">
                                <div class="flex items-center gap-2">
                                    <span class="font-semibold text-slate-800"><?= escape((string) $student['absence_count']) ?>/10</span>
                                    <span class="status-badge <?= escape($student['absence_tone']) ?>"><?= escape($student['absence_status']) ?></span>
                                    <?php if ($student['absence_warning'] !== ''): ?><span class="text-[11px] font-semibold text-red-700"><?= escape($student['absence_warning']) ?></span><?php endif; ?>
                                </div>
                            </td>
                            <td class="table-cell">
                                <?php
                                $statusTone = match ($student['attendance_status']) {
                                    'Present' => 'status-present',
                                    'Absent' => 'status-absent',
                                    'Late' => 'status-late',
                                    default => 'status-unrecorded',
                                };
                                ?>
                                <span class="status-badge <?= escape($statusTone) ?>"><?= escape($student['attendance_status']) ?></span>
                            </td>
                            <td class="table-cell text-right">
                                <div class="inline-flex items-center gap-1 text-xs">
                                    <button class="inline-flex min-h-11 items-center px-2 font-semibold text-slate-600 hover:text-blue-600" type="button" data-student-dialog="student-details-<?= escape((string) $student['id']) ?>">View</button>
                                    <a class="inline-flex min-h-11 items-center px-2 font-semibold text-blue-600 hover:text-blue-700" href="<?= escape(url($studentPath . '/edit')) ?>">Edit</a>
                                    <?php if ($attendanceLocked): ?>
                                        <span class="cursor-not-allowed text-slate-400" aria-disabled="true">Attendance locked</span>
                                    <?php else: ?>
                                        <a class="inline-flex min-h-11 items-center px-2 font-semibold text-indigo-600 hover:text-indigo-700" href="<?= escape(url('/teacher/students/' . $student['id'] . '/attendance')) ?>">Attendance</a>
                                    <?php endif; ?>
                                    <a class="inline-flex min-h-11 items-center px-2 font-semibold text-slate-600 hover:text-slate-800" href="<?= escape(url('/teacher/students/' . $student['id'] . '/attendance/history')) ?>">History</a>
                                    <?php if ($attendanceLocked): ?>
                                        <span class="cursor-not-allowed text-slate-400" aria-disabled="true" title="Mark all announcements as read to protect existing attendance records.">Delete locked</span>
                                    <?php else: ?>
                                        <button
                                            class="inline-flex min-h-11 items-center px-2 font-semibold text-red-600 hover:text-red-700"
                                            type="button"
                                            data-delete-student
                                            data-student-name="<?= escape($student['name']) ?>"
                                            data-delete-action="<?= escape(url($studentPath)) ?>"
                                            aria-haspopup="dialog"
                                            aria-controls="deleteStudentDialog"
                                        >Delete</button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-5 py-4 text-xs text-slate-500">Showing <?= escape((string) count($students)) ?> students</div>
    <?php endif; ?>
</section>
<dialog id="deleteStudentDialog" class="student-delete-dialog w-[calc(100%-2rem)] max-w-md rounded-2xl border border-slate-200 bg-white p-0 shadow-2xl backdrop:bg-slate-950/50" tabindex="-1" aria-labelledby="deleteStudentTitle" aria-describedby="deleteStudentDescription">
    <div class="p-6 sm:p-7">
        <div class="flex items-start gap-4">
            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-red-50 text-lg font-bold text-red-600" aria-hidden="true">!</span>
            <div class="min-w-0">
                <h2 id="deleteStudentTitle" class="font-[Manrope] text-lg font-bold text-slate-900">Delete Student</h2>
                <p id="deleteStudentDescription" class="mt-2 text-sm leading-6 text-slate-600">Are you sure you want to delete this student?</p>
            </div>
        </div>
        <div class="mt-5 rounded-xl bg-slate-50 p-4">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Student</p>
            <p class="mt-1 break-words text-sm font-semibold text-slate-800" data-delete-student-name></p>
        </div>
        <p class="mt-4 text-sm text-slate-500">This action cannot be undone.</p>
        <form class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end" method="post" data-delete-student-form>
            <input type="hidden" name="_token" value="<?= escape(csrf_token()) ?>">
            <input type="hidden" name="_method" value="DELETE">
            <button class="btn-secondary w-full sm:w-auto" type="button" data-delete-student-cancel autofocus>Cancel</button>
            <button class="btn-danger w-full sm:w-auto" type="submit">Delete Student</button>
        </form>
    </div>
</dialog>
<?php foreach ($students as $student): ?>
    <dialog id="student-details-<?= escape((string) $student['id']) ?>" class="w-[calc(100%-2rem)] max-w-lg rounded-2xl border border-slate-200 p-0 shadow-2xl backdrop:bg-slate-950/40">
        <div class="p-6">
            <div class="flex items-start justify-between gap-4">
                <div><p class="text-xs font-semibold uppercase tracking-wide text-blue-600">Student details</p><h2 class="mt-1 font-[Manrope] text-xl font-bold text-slate-900"><?= escape($student['name']) ?></h2></div>
                <button class="btn-ghost px-2 py-1" type="button" data-dialog-close aria-label="Close student details">×</button>
            </div>
            <dl class="mt-6 grid gap-4 sm:grid-cols-2">
                <?php foreach ([
                    'Student ID / LRN' => trim((string) ($student['student_lrn'] ?? '')) ?: 'Not assigned',
                    'Section' => $section['grade_level'] . ' · ' . $section['section_name'],
                    'First name' => $student['first_name'],
                    'Middle name' => $student['middle_name'] ?: 'Not provided',
                    'Last name' => $student['last_name'],
                    'Sex' => $student['sex'],
                    'Age' => (string) $student['age'],
                    'Contact number' => $student['contact_number'] ?: 'Not provided',
                    'Attendance today' => $student['attendance_status'],
                    'Absences' => $student['absence_count'] . '/10 (' . $student['absence_status'] . ')',
                ] as $label => $value): ?>
                    <div><dt class="text-xs text-slate-400"><?= escape($label) ?></dt><dd class="mt-1 text-sm font-medium text-slate-800"><?= escape($value) ?></dd></div>
                <?php endforeach; ?>
            </dl>
            <div class="mt-6 flex justify-end"><button class="btn-secondary" type="button" data-dialog-close>Close</button></div>
        </div>
    </dialog>
<?php endforeach; ?>
