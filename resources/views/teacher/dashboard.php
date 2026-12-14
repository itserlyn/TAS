<?php
/**
 * Teacher overview populated only with values supplied by the database repository.
 */
use App\Core\View;

$pageTitle = 'Your dashboard';
$activePage = 'dashboard';
$stats = $stats ?? [];
$sections = $sections ?? [];
$attendanceSummary = $attendanceSummary ?? ['total' => 0, 'recorded' => 0, 'present' => 0, 'late' => 0, 'unrecorded' => 0, 'percentage' => 0];
$latestAnnouncement = $latestAnnouncement ?? null;
$statTones = [
    'blue' => 'bg-blue-50 text-blue-600',
    'violet' => 'bg-violet-50 text-violet-600',
    'green' => 'bg-green-50 text-green-600',
    'amber' => 'bg-amber-50 text-amber-600',
];
?>
<div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
    <div><p class="text-sm font-medium text-slate-500"><?= escape(date('l, F j, Y')) ?></p><h1 class="mt-1 font-[Manrope] text-2xl font-extrabold tracking-tight text-slate-950 sm:text-3xl">Welcome, <?= escape($teacherName ?? 'Teacher') ?></h1><p class="mt-2 text-sm text-slate-500">Your teaching workspace at a glance.</p></div>
    <a class="btn-primary shrink-0" href="<?= escape(url('/teacher/sections/create')) ?>"><span class="text-lg leading-none">+</span> Create section</a>
</div>

<section class="mt-7 grid gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Your statistics">
    <?php foreach ($stats as $stat): ?>
        <article class="surface-card p-5 transition duration-200 hover:-translate-y-0.5 hover:shadow-lg">
            <div class="flex items-start justify-between"><span class="text-sm font-medium text-slate-500"><?= escape($stat['label']) ?></span><span class="grid h-10 w-10 place-items-center rounded-xl <?= escape($statTones[$stat['tone']] ?? $statTones['blue']) ?> text-lg"><?= escape($stat['icon']) ?></span></div>
            <p class="mt-4 font-[Manrope] text-3xl font-extrabold tracking-tight text-slate-950"><?= escape((string) $stat['value']) ?></p>
            <p class="mt-1 text-xs text-slate-500"><?= escape($stat['note']) ?></p>
        </article>
    <?php endforeach; ?>
</section>

<section class="mt-9">
    <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div><h2 class="font-[Manrope] text-lg font-bold text-slate-900">Your sections</h2><p class="mt-1 text-sm text-slate-500">Sections belonging to your teacher account.</p></div>
        <?php if ($sections !== []): ?>
            <label class="relative block w-full sm:max-w-xs"><span class="sr-only">Search sections</span><span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-400">⌕</span><input class="field-control pl-9" type="search" placeholder="Search your sections…" data-filter-input="sectionCards"></label>
        <?php endif; ?>
    </div>
    <?php if ($sections === []): ?>
        <?= View::component('empty-state', ['title' => 'No sections yet', 'message' => 'Create your first section to start organizing your students and attendance.']) ?>
    <?php else: ?>
        <div id="sectionCards" class="grid gap-4 md:grid-cols-2 2xl:grid-cols-3">
            <?php foreach ($sections as $section): ?>
                <article class="section-filter-card group surface-card overflow-hidden transition duration-200 hover:-translate-y-1 hover:shadow-lg" data-filter-text="<?= escape($section['grade_level'] . ' ' . $section['section_name'] . ' ' . $section['subject']) ?>">
                    <div class="h-1.5 bg-gradient-to-r from-blue-500 to-indigo-400"></div>
                    <div class="p-5">
                        <div class="flex items-start justify-between"><div><span class="rounded-lg bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700"><?= escape($section['grade_level']) ?></span><h3 class="mt-3 font-[Manrope] text-lg font-bold text-slate-900"><?= escape($section['section_name']) ?></h3></div><span class="text-xs text-slate-400"><?= escape($section['day_of_week']) ?></span></div>
                        <p class="mt-1 text-sm text-slate-500"><?= escape($section['subject']) ?></p>
                        <div class="mt-5 space-y-3 border-t border-slate-100 pt-4 text-xs text-slate-500">
                            <p class="flex items-center gap-2"><span class="text-slate-400">◷</span><?= escape(substr($section['start_time'], 0, 5)) ?>–<?= escape(substr($section['end_time'], 0, 5)) ?></p>
                            <p class="flex items-center gap-2"><span class="text-slate-400">♙</span><?= escape((string) $section['student_count']) ?> students</p>
                        </div>
                        <a class="btn-primary mt-5 w-full py-2" href="<?= escape(url('/teacher/sections/' . $section['id'])) ?>">Open section <span aria-hidden="true">→</span></a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <a href="<?= escape(url('/teacher/sections/create')) ?>" class="group mt-4 flex items-center justify-center gap-2 rounded-xl border border-dashed border-slate-300 bg-white px-4 py-3 text-sm font-semibold text-slate-600 transition hover:border-blue-300 hover:bg-blue-50/50 hover:text-blue-700"><span class="text-lg">+</span> Create a section</a>
</section>

<section class="mt-9 grid gap-5 lg:grid-cols-[1.4fr_.8fr]">
    <article class="surface-card p-5 sm:p-6">
        <div class="flex items-center justify-between"><div><h2 class="font-[Manrope] text-base font-bold text-slate-900">Today’s attendance</h2><p class="mt-1 text-xs text-slate-500">Records for students in your sections</p></div><a class="text-xs font-semibold text-blue-600 hover:text-blue-700" href="<?= escape(url('/teacher/summary')) ?>">View report →</a></div>
        <?php if ($attendanceSummary['total'] === 0): ?>
            <div class="mt-5"><?= View::component('empty-state', ['title' => 'No students to summarize', 'message' => 'Attendance summaries will appear after students are added to your sections.']) ?></div>
        <?php else: ?>
            <div class="mt-5 flex items-center gap-5">
                <div class="relative grid h-28 w-28 shrink-0 place-items-center rounded-full" style="background:conic-gradient(#22c55e 0 <?= escape((string) $attendanceSummary['percentage']) ?>%, #e2e8f0 <?= escape((string) $attendanceSummary['percentage']) ?>% 100%)"><div class="grid h-20 w-20 place-items-center rounded-full bg-white"><span class="text-center"><span class="block text-xl font-extrabold text-slate-900"><?= escape((string) $attendanceSummary['percentage']) ?>%</span><span class="block text-[10px] text-slate-500">recorded</span></span></div></div>
                <div class="grid flex-1 grid-cols-2 gap-3 text-xs">
                    <p><span class="mr-2 inline-block h-2 w-2 rounded-full bg-green-500"></span><span class="text-slate-500">Present</span><strong class="float-right text-slate-800"><?= escape((string) $attendanceSummary['present']) ?></strong></p>
                    <p><span class="mr-2 inline-block h-2 w-2 rounded-full bg-amber-500"></span><span class="text-slate-500">Late</span><strong class="float-right text-slate-800"><?= escape((string) $attendanceSummary['late']) ?></strong></p>
                    <p><span class="mr-2 inline-block h-2 w-2 rounded-full bg-red-500"></span><span class="text-slate-500">Absent</span><strong class="float-right text-slate-800"><?= escape((string) $attendanceSummary['absent']) ?></strong></p>
                    <p><span class="mr-2 inline-block h-2 w-2 rounded-full bg-violet-500"></span><span class="text-slate-500">Excused</span><strong class="float-right text-slate-800"><?= escape((string) $attendanceSummary['excused']) ?></strong></p>
                    <p><span class="mr-2 inline-block h-2 w-2 rounded-full bg-slate-300"></span><span class="text-slate-500">Unrecorded</span><strong class="float-right text-slate-800"><?= escape((string) $attendanceSummary['unrecorded']) ?></strong></p>
                </div>
            </div>
        <?php endif; ?>
    </article>
    <article class="surface-card p-5 sm:p-6">
        <div class="flex items-center justify-between"><div><h2 class="font-[Manrope] text-base font-bold text-slate-900">Latest announcement</h2><p class="mt-1 text-xs text-slate-500">Updates from your administrator</p></div></div>
        <?php if ($latestAnnouncement === null): ?>
            <div class="mt-5"><?= View::component('empty-state', ['title' => 'No announcements', 'message' => 'There are no announcements to show right now.']) ?></div>
        <?php else: ?>
            <div class="mt-5 border-l-2 border-blue-100 pl-4"><p class="text-xs text-slate-400"><?= escape($latestAnnouncement['created_at']) ?></p><h3 class="mt-2 text-sm font-bold text-slate-800"><?= escape($latestAnnouncement['title']) ?></h3><p class="mt-2 text-xs leading-5 text-slate-500"><?= escape($latestAnnouncement['message']) ?></p><a class="mt-3 inline-block text-xs font-semibold text-blue-600" href="<?= escape(url('/teacher/announcements')) ?>">Read announcement →</a></div>
        <?php endif; ?>
    </article>
</section>
