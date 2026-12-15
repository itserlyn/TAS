<?php
/**
 * Administrator overview backed by persisted teacher-account and announcement data.
 */
use App\Core\View;

$pageTitle = 'Admin overview';
$activePage = 'dashboard';
$overview = $overview ?? ['teacher_count' => 0, 'active_teacher_count' => 0, 'announcement_count' => 0];
$teachers = $teachers ?? [];
?>
<div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
    <div><p class="text-sm text-slate-500">Account and communication overview</p><h1 class="mt-1 font-[Manrope] text-3xl font-extrabold tracking-tight text-slate-950">Administrator dashboard</h1><p class="mt-2 text-sm text-slate-500">Manage teacher accounts and announcements.</p></div>
    <a class="btn-primary" href="<?= escape(url('/admin/announcements/create')) ?>">＋ New announcement</a>
</div>
<section class="mt-7 grid gap-4 sm:grid-cols-3">
    <?php foreach ([
        ['Teacher accounts', $overview['teacher_count'], 'Registered teacher accounts'],
        ['Active teachers', $overview['active_teacher_count'], 'Accounts with active status'],
        ['Announcements', $overview['announcement_count'], 'Published announcements'],
    ] as [$label, $value, $note]): ?>
        <article class="surface-card p-5"><p class="text-sm font-medium text-slate-500"><?= escape($label) ?></p><p class="mt-4 font-[Manrope] text-3xl font-extrabold text-slate-950"><?= escape((string) $value) ?></p><p class="mt-1 text-xs text-slate-500"><?= escape($note) ?></p></article>
    <?php endforeach; ?>
</section>
<section class="surface-card mt-6 overflow-hidden">
    <div class="flex flex-col gap-3 border-b border-slate-100 p-5 sm:flex-row sm:items-center sm:justify-between">
        <div><h2 class="font-[Manrope] text-base font-bold text-slate-900">Teacher accounts</h2><p class="mt-1 text-xs text-slate-500">Account details and status</p></div>
        <div class="flex w-full flex-col gap-2 sm:w-auto sm:flex-row"><label class="relative block w-full sm:max-w-xs"><span class="sr-only">Search teachers</span><input class="field-control" type="search" placeholder="Search teachers…" data-filter-input="teacherRows"></label><a class="btn-secondary w-full sm:w-auto" href="<?= escape(url('/admin/teachers')) ?>">View all</a></div>
    </div>
    <?php if ($teachers === []): ?>
        <div class="p-8"><?= View::component('empty-state', ['title' => 'No teacher accounts', 'message' => 'Teacher accounts will appear here after teachers register.']) ?></div>
    <?php else: ?>
        <div class="table-scroll overflow-x-auto"><table class="w-full min-w-[650px] text-left"><thead class="table-head"><tr><th class="px-5 py-3">Teacher</th><th class="px-5 py-3">Email</th><th class="px-5 py-3">Status</th><th class="px-5 py-3 text-right">Action</th></tr></thead><tbody id="teacherRows">
            <?php foreach ($teachers as $teacher): ?>
                <?php $teacherName = trim($teacher['first_name'] . ' ' . ($teacher['middle_name'] ?? '') . ' ' . $teacher['last_name']); ?>
                <tr class="table-row" data-filter-text="<?= escape($teacherName . ' ' . $teacher['email']) ?>">
                    <td class="table-cell font-semibold text-slate-800"><?= escape($teacherName) ?></td>
                    <td class="table-cell"><?= escape($teacher['email']) ?></td>
                    <td class="table-cell"><?= escape(ucfirst($teacher['status'])) ?></td>
                    <td class="table-cell text-right"><a class="inline-flex min-h-11 items-center px-2 font-semibold text-blue-600" href="<?= escape(url('/admin/teachers/' . $teacher['id'])) ?>">View</a></td>
                </tr>
            <?php endforeach; ?>
        </tbody></table></div>
    <?php endif; ?>
</section>
