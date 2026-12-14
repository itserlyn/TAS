<?php
/**
 * Shows the teacher-owned section, today's attendance totals, and student roster.
 */
use App\Core\View;

$pageTitle = $pageTitle ?? 'Section';
$activePage = 'sections';
$students = $students ?? [];
$attendanceSummary = $attendanceSummary ?? ['Present' => 0, 'Late' => 0, 'Absent' => 0, 'Excused Absence' => 0];
$recordedToday = array_sum($attendanceSummary);
?>
<a href="<?= escape(url('/teacher/sections')) ?>" class="inline-flex items-center gap-2 text-sm font-medium text-slate-500 hover:text-blue-600">← Back to sections</a>
<div class="mt-4 flex flex-col justify-between gap-5 sm:flex-row sm:items-start">
    <div><div class="flex flex-wrap items-center gap-2"><span class="rounded-lg bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700"><?= escape($section['grade_level']) ?></span><span class="text-xs text-slate-400">Section overview</span></div><h1 class="mt-3 font-[Manrope] text-3xl font-extrabold tracking-tight text-slate-950"><?= escape($section['section_name']) ?></h1><p class="mt-1 text-sm text-slate-500"><?= escape($section['subject']) ?> · <?= escape($section['day_of_week']) ?> · <?= escape(substr($section['start_time'], 0, 5)) ?>–<?= escape(substr($section['end_time'], 0, 5)) ?></p></div>
    <a class="btn-primary" href="<?= escape(url('/teacher/sections/' . $section['id'] . '/students/create')) ?>">＋ Add Student</a>
</div>
<section class="mt-6 grid gap-4 sm:grid-cols-2">
    <article class="surface-card p-4"><p class="text-xs text-slate-500">Total Students</p><p class="mt-1 text-2xl font-extrabold text-slate-900"><?= escape((string) count($students)) ?></p></article>
    <article class="surface-card p-4"><p class="text-xs text-slate-500">Attendance Recorded Today</p><p class="mt-1 text-2xl font-extrabold text-slate-900"><?= escape((string) $recordedToday) ?></p></article>
</section>
<section class="surface-card mt-6 overflow-hidden">
    <div class="flex flex-col gap-4 border-b border-slate-100 p-5 sm:flex-row sm:items-center sm:justify-between">
        <div><h2 class="font-[Manrope] text-base font-bold text-slate-900">Students</h2><p class="mt-1 text-xs text-slate-500">Search by first or last name within this section.</p></div>
        <?php if ($students !== []): ?>
            <label class="relative block w-full sm:max-w-xs"><span class="sr-only">Search students</span><span class="absolute inset-y-0 left-3 flex items-center text-slate-400">⌕</span><input class="field-control pl-9" type="search" placeholder="Search students…" data-filter-input="studentRows"></label>
        <?php endif; ?>
    </div>
    <?php if ($students === []): ?>
        <div class="p-8"><?= View::component('empty-state', ['title' => 'No students in this section', 'message' => 'Add the first student to start managing this section roster.']) ?></div>
    <?php else: ?>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[980px] text-left">
                <thead class="table-head"><tr><th class="px-5 py-3">Student</th><th class="px-5 py-3">Sex / Age</th><th class="px-5 py-3">Contact number</th><th class="px-5 py-3">Attendance today</th><th class="px-5 py-3 text-right">Actions</th></tr></thead>
                <tbody id="studentRows">
                    <?php foreach ($students as $student): ?>
                        <?php $studentPath = '/teacher/sections/' . $section['id'] . '/students/' . $student['id']; ?>
                        <tr class="table-row" data-filter-text="<?= escape($student['first_name'] . ' ' . $student['last_name']) ?>">
                            <td class="table-cell"><div class="flex items-center gap-3"><span class="grid h-9 w-9 place-items-center rounded-full bg-slate-100 text-xs font-bold text-slate-600"><?= escape($student['initials']) ?></span><span class="font-semibold text-slate-800"><?= escape($student['name']) ?></span></div></td>
                            <td class="table-cell"><?= escape($student['sex']) ?> <span class="text-slate-400">· <?= escape((string) $student['age']) ?></span></td>
                            <td class="table-cell"><?= escape($student['contact_number'] ?: 'Not provided') ?></td>
                            <td class="table-cell"><?= escape($student['attendance_status']) ?></td>
                            <td class="table-cell text-right">
                                <div class="inline-flex items-center gap-3">
                                    <button class="font-semibold text-slate-600 hover:text-blue-600" type="button" data-student-dialog="student-details-<?= escape((string) $student['id']) ?>">View</button>
                                    <a class="font-semibold text-blue-600 hover:text-blue-700" href="<?= escape(url($studentPath . '/edit')) ?>">Edit</a>
                                    <a class="font-semibold text-indigo-600 hover:text-indigo-700" href="<?= escape(url('/teacher/students/' . $student['id'] . '/attendance')) ?>">Attendance</a>
                                    <button
                                        class="font-semibold text-red-600 hover:text-red-700"
                                        type="button"
                                        data-delete-student
                                        data-student-name="<?= escape($student['name']) ?>"
                                        data-delete-action="<?= escape(url($studentPath)) ?>"
                                        aria-haspopup="dialog"
                                        aria-controls="deleteStudentDialog"
                                    >Delete</button>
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
                    'Student ID' => (string) $student['id'],
                    'Section' => $section['grade_level'] . ' · ' . $section['section_name'],
                    'First name' => $student['first_name'],
                    'Middle name' => $student['middle_name'] ?: 'Not provided',
                    'Last name' => $student['last_name'],
                    'Sex' => $student['sex'],
                    'Age' => (string) $student['age'],
                    'Contact number' => $student['contact_number'] ?: 'Not provided',
                    'Attendance today' => $student['attendance_status'],
                ] as $label => $value): ?>
                    <div><dt class="text-xs text-slate-400"><?= escape($label) ?></dt><dd class="mt-1 text-sm font-medium text-slate-800"><?= escape($value) ?></dd></div>
                <?php endforeach; ?>
            </dl>
            <div class="mt-6 flex justify-end"><button class="btn-secondary" type="button" data-dialog-close>Close</button></div>
        </div>
    </dialog>
<?php endforeach; ?>
