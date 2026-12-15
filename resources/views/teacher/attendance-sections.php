<?php
/**
 * Lets teachers choose one of their sections before opening student attendance.
 */
use App\Core\View;

$pageTitle = 'Attendance';
$activePage = 'attendance';
$sections = $sections ?? [];
$attendanceLocked = (bool) ($attendanceLocked ?? false);
?>
<div>
    <p class="text-xs font-semibold uppercase tracking-wide text-blue-600"><?= escape(date('l, F j, Y')) ?></p>
    <h1 class="page-heading mt-1">Attendance</h1>
    <p class="page-description">Choose a section to review or update today's student records.</p>
</div>
<?php if ($attendanceLocked): ?>
    <section class="mt-4 rounded-lg border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900" role="alert">
        <p class="font-semibold">Attendance is locked until you read all announcements.</p>
        <p class="mt-1">Mark every announcement as read before recording or changing attendance.</p>
        <a class="mt-2 inline-flex font-semibold text-amber-950 underline hover:text-amber-700" href="<?= escape(url('/teacher/announcements')) ?>">Go to Announcements</a>
    </section>
<?php endif; ?>
<?php if ($sections === []): ?>
    <div class="mt-7"><?= View::component('empty-state', ['title' => 'No sections yet', 'message' => 'Create a section before managing student attendance.']) ?></div>
<?php else: ?>
    <div class="mt-5 grid gap-3 md:grid-cols-2 xl:grid-cols-3">
        <?php foreach ($sections as $section): ?>
            <article class="surface-card p-4">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <span class="rounded-md bg-blue-50 px-2 py-1 text-xs font-semibold text-blue-700"><?= escape($section['grade_level']) ?></span>
                        <h2 class="mt-3 font-[Manrope] text-lg font-bold text-slate-900"><?= escape($section['section_name']) ?></h2>
                        <p class="mt-0.5 text-sm text-slate-500"><?= escape($section['subject']) ?></p>
                    </div>
                    <span class="text-xs font-semibold text-slate-400"><?= escape((string) $section['student_count']) ?> students</span>
                </div>
                <div class="mt-4 grid grid-cols-2 gap-3 border-t border-slate-100 pt-3 text-xs text-slate-500">
                    <div><p class="info-label">Schedule</p><p class="mt-1 font-medium text-slate-700"><?= escape($section['day_of_week']) ?> · <?= escape(substr($section['start_time'], 0, 5)) ?>–<?= escape(substr($section['end_time'], 0, 5)) ?></p></div>
                    <div><p class="info-label">Duration</p><p class="mt-1 font-medium text-slate-700"><?= escape(date('M j', strtotime($section['start_date']))) ?>–<?= escape(date('M j, Y', strtotime($section['end_date']))) ?></p></div>
                </div>
                <a class="btn-primary mt-4 w-full" href="<?= escape(url('/teacher/sections/' . $section['id'])) ?>">Open student attendance <span aria-hidden="true">→</span></a>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
