<?php
/**
 * Lets teachers choose one of their sections before opening student attendance.
 */
use App\Core\View;

$pageTitle = 'Attendance';
$activePage = 'attendance';
$sections = $sections ?? [];
?>
<div><p class="text-sm text-slate-500"><?= escape(date('l, F j, Y')) ?></p><h1 class="mt-1 font-[Manrope] text-3xl font-extrabold tracking-tight text-slate-950">Attendance</h1><p class="mt-2 text-sm text-slate-500">Choose one of your sections to review or update today's student records.</p></div>
<?php if ($sections === []): ?>
    <div class="mt-7"><?= View::component('empty-state', ['title' => 'No sections yet', 'message' => 'Create a section before managing student attendance.']) ?></div>
<?php else: ?>
    <div class="mt-7 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
        <?php foreach ($sections as $section): ?>
            <article class="surface-card p-5 transition duration-200 hover:-translate-y-1 hover:shadow-lg">
                <span class="rounded-lg bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700"><?= escape($section['grade_level']) ?></span>
                <h2 class="mt-4 font-[Manrope] text-xl font-bold text-slate-900"><?= escape($section['section_name']) ?></h2>
                <p class="mt-1 text-sm text-slate-500"><?= escape($section['subject']) ?></p>
                <p class="mt-4 text-xs text-slate-500"><?= escape($section['day_of_week']) ?> · <?= escape(substr($section['start_time'], 0, 5)) ?>–<?= escape(substr($section['end_time'], 0, 5)) ?></p>
                <p class="mt-2 text-xs text-slate-500"><?= escape((string) $section['student_count']) ?> students</p>
                <a class="btn-primary mt-5 w-full py-2" href="<?= escape(url('/teacher/sections/' . $section['id'])) ?>">Open student attendance <span aria-hidden="true">→</span></a>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
