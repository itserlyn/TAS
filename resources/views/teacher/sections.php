<?php
/**
 * Lists sections assigned to the signed-in teacher.
 */
$pageTitle = 'My sections';
$activePage = 'sections';
$sections = $sections ?? [];
?>
<div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
    <div><p class="text-sm text-slate-500">Your teaching workspace</p><h1 class="mt-1 font-[Manrope] text-3xl font-extrabold tracking-tight text-slate-950">My sections</h1><p class="mt-2 text-sm text-slate-500">Your classes, schedules, and student groups—all together.</p></div>
    <a class="btn-primary" href="<?= escape(url('/teacher/sections/create')) ?>">＋ Create section</a>
</div>
<div class="mt-7 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <p class="text-sm text-slate-500"><strong class="text-slate-800"><?= escape((string) count($sections)) ?></strong> sections</p>
    <label class="relative block w-full sm:max-w-xs"><span class="sr-only">Search sections</span><span class="absolute inset-y-0 left-3 flex items-center text-slate-400">⌕</span><input class="field-control pl-9" type="search" placeholder="Search sections…" data-filter-input="sectionList"></label>
</div>
<div id="sectionList" class="mt-4 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
    <?php foreach ($sections as $section): ?>
        <?php $sectionText = implode(' ', array_map('strval', $section)); ?>
        <article class="section-filter-card group surface-card overflow-hidden transition duration-200 hover:-translate-y-1 hover:shadow-lg" data-filter-text="<?= escape($sectionText) ?>">
            <div class="h-1.5 bg-gradient-to-r from-blue-500 to-indigo-400"></div>
            <div class="p-5">
                <div class="flex items-start justify-between"><span class="rounded-lg bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700"><?= escape($section['grade_level']) ?></span></div>
                <h2 class="mt-4 font-[Manrope] text-xl font-bold text-slate-900"><?= escape($section['section_name']) ?></h2>
                <p class="mt-1 text-sm text-slate-500"><?= escape($section['subject']) ?></p>
                <div class="mt-5 space-y-3 border-t border-slate-100 pt-4 text-xs text-slate-500">
                    <p class="flex gap-2"><span>◷</span><?= escape($section['day_of_week']) ?> · <?= escape(substr($section['start_time'], 0, 5)) ?>–<?= escape(substr($section['end_time'], 0, 5)) ?></p>
                    <p class="flex gap-2"><span>▦</span><?= escape(date('M j, Y', strtotime($section['start_date']))) ?> – <?= escape(date('M j, Y', strtotime($section['end_date']))) ?> · <?= escape((string) $section['duration_days']) ?> days</p>
                    <p class="flex gap-2"><span>♙</span><?= escape((string) $section['student_count']) ?> students</p>
                </div>
                <div class="mt-5 flex gap-2">
                    <a class="btn-primary flex-1 py-2" href="<?= escape(url('/teacher/sections/' . $section['id'])) ?>">Open <span aria-hidden="true">→</span></a>
                    <a class="btn-secondary py-2" href="<?= escape(url('/teacher/sections/' . $section['id'] . '/edit')) ?>">Edit</a>
                </div>
            </div>
        </article>
    <?php endforeach; ?>
    <?php if ($sections === []): ?>
        <div class="surface-card p-6 text-sm text-slate-500 md:col-span-2 xl:col-span-3">You have not created any sections yet.</div>
    <?php endif; ?>
</div>
