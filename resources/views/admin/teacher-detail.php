<?php
/**
 * Displays only the teacher account information available to administrators.
 */
$pageTitle = 'Teacher account';
$activePage = 'teachers';
$teacherName = trim($teacher['first_name'] . ' ' . ($teacher['middle_name'] ?? '') . ' ' . $teacher['last_name']);
$initials = strtoupper(substr($teacher['first_name'], 0, 1) . substr($teacher['last_name'], 0, 1));
$sectionCount = (int) ($sectionCount ?? 0);
?>
<a href="<?= escape(url('/admin/teachers')) ?>" class="inline-flex items-center gap-2 text-sm font-medium text-slate-500 hover:text-blue-600">← Back to teachers</a>
<div class="mt-4 flex items-center gap-4"><span class="grid h-16 w-16 place-items-center rounded-2xl bg-blue-50 font-[Manrope] text-lg font-extrabold text-blue-700"><?= escape($initials) ?></span><div><p class="text-sm text-slate-500">Teacher account</p><h1 class="mt-1 font-[Manrope] text-2xl font-extrabold tracking-tight text-slate-950"><?= escape($teacherName) ?></h1><p class="mt-1 text-sm text-slate-500"><?= escape($teacher['email']) ?></p></div></div>
<section class="surface-card mt-6 p-5 sm:p-7">
    <h2 class="font-[Manrope] text-base font-bold text-slate-900">Account details</h2>
    <dl class="mt-5 grid gap-5 sm:grid-cols-2">
        <div><dt class="text-xs text-slate-400">First name</dt><dd class="mt-1 text-sm font-medium text-slate-800"><?= escape($teacher['first_name']) ?></dd></div>
        <div><dt class="text-xs text-slate-400">Middle name</dt><dd class="mt-1 text-sm font-medium text-slate-800"><?= escape($teacher['middle_name'] ?: 'Not provided') ?></dd></div>
        <div><dt class="text-xs text-slate-400">Last name</dt><dd class="mt-1 text-sm font-medium text-slate-800"><?= escape($teacher['last_name']) ?></dd></div>
        <div><dt class="text-xs text-slate-400">Email address</dt><dd class="mt-1 text-sm font-medium text-slate-800"><?= escape($teacher['email']) ?></dd></div>
        <div><dt class="text-xs text-slate-400">Contact number</dt><dd class="mt-1 text-sm font-medium text-slate-800"><?= escape($teacher['contact_number'] ?: 'Not provided') ?></dd></div>
        <div><dt class="text-xs text-slate-400">Account status</dt><dd class="mt-1 text-sm font-medium text-slate-800"><?= escape(ucfirst($teacher['status'])) ?></dd></div>
        <div><dt class="text-xs text-slate-400">Assigned sections</dt><dd class="mt-1 text-sm font-medium text-slate-800"><?= escape((string) $sectionCount) ?></dd></div>
        <div><dt class="text-xs text-slate-400">Registered</dt><dd class="mt-1 text-sm font-medium text-slate-800"><?= escape(date('F j, Y', strtotime($teacher['created_at']))) ?></dd></div>
    </dl>
    <div class="mt-6 flex flex-wrap gap-2 border-t border-slate-100 pt-5">
        <form action="<?= escape(url('/admin/teachers/' . $teacher['id'] . '/status')) ?>" method="post" data-confirm-message="<?= $teacher['status'] === 'banned' ? 'Unban this teacher account?' : 'Ban this teacher account? The teacher will no longer be able to sign in.' ?>">
            <input type="hidden" name="_token" value="<?= escape(csrf_token()) ?>">
            <input type="hidden" name="status" value="<?= $teacher['status'] === 'banned' ? 'active' : 'banned' ?>">
            <button class="btn-secondary" type="submit"><?= $teacher['status'] === 'banned' ? 'Unban account' : 'Ban account' ?></button>
        </form>
        <form action="<?= escape(url('/admin/teachers/' . $teacher['id'])) ?>" method="post" data-confirm-message="Permanently delete this teacher account and its associated sections, students, and attendance?">
            <input type="hidden" name="_token" value="<?= escape(csrf_token()) ?>">
            <input type="hidden" name="_method" value="DELETE">
            <button class="btn-danger" type="submit">Delete account</button>
        </form>
    </div>
</section>
