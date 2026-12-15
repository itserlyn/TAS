<?php
/**
 * Administrator directory of real teacher accounts.
 */
use App\Core\View;

$pageTitle = 'Teacher accounts';
$activePage = 'teachers';
$teachers = $teachers ?? [];
?>
<div><p class="text-sm text-slate-500">Account administration</p><h1 class="mt-1 font-[Manrope] text-3xl font-extrabold tracking-tight text-slate-950">Teacher accounts</h1><p class="mt-2 text-sm text-slate-500">Review teacher account details and status.</p></div>
<section class="surface-card mt-7 overflow-hidden">
    <div class="flex flex-col gap-3 border-b border-slate-100 p-5 sm:flex-row sm:items-center sm:justify-between">
        <div><h2 class="font-[Manrope] text-base font-bold text-slate-900">All teachers</h2><p class="mt-1 text-xs text-slate-500"><?= escape((string) count($teachers)) ?> accounts</p></div>
        <label class="relative block w-full sm:max-w-xs"><span class="sr-only">Search teacher accounts</span><input class="field-control" type="search" placeholder="Search name or email…" data-filter-input="teacherDirectory"></label>
    </div>
    <?php if ($teachers === []): ?>
        <div class="p-8"><?= View::component('empty-state', ['title' => 'No teacher accounts', 'message' => 'Registered teacher accounts will appear here.']) ?></div>
    <?php else: ?>
        <div class="table-scroll overflow-x-auto">
            <table class="w-full min-w-[760px] text-left">
                <thead class="table-head"><tr><th class="px-5 py-3">Teacher</th><th class="px-5 py-3">Contact number</th><th class="px-5 py-3">Status</th><th class="px-5 py-3 text-right">Actions</th></tr></thead>
                <tbody id="teacherDirectory">
                    <?php foreach ($teachers as $teacher): ?>
                        <?php $name = trim($teacher['first_name'] . ' ' . ($teacher['middle_name'] ?? '') . ' ' . $teacher['last_name']); ?>
                        <tr class="table-row" data-filter-text="<?= escape($name . ' ' . $teacher['email']) ?>">
                            <td class="table-cell"><strong class="block text-slate-800"><?= escape($name) ?></strong><span class="mt-0.5 block text-xs text-slate-400"><?= escape($teacher['email']) ?></span></td>
                            <td class="table-cell"><?= escape($teacher['contact_number'] ?: 'Not provided') ?></td>
                            <td class="table-cell"><?= escape(ucfirst($teacher['status'])) ?></td>
                            <td class="table-cell">
                                <div class="flex flex-wrap items-center justify-end gap-2">
                                    <a class="inline-flex min-h-11 items-center px-2 font-semibold text-blue-600 hover:text-blue-700" href="<?= escape(url('/admin/teachers/' . $teacher['id'])) ?>">View account</a>
                                    <form class="inline-flex" action="<?= escape(url('/admin/teachers/' . $teacher['id'] . '/status')) ?>" method="post" data-confirm-message="<?= $teacher['status'] === 'banned' ? 'Unban this teacher account?' : 'Ban this teacher account? The teacher will no longer be able to sign in.' ?>">
                                        <input type="hidden" name="_token" value="<?= escape(csrf_token()) ?>">
                                        <input type="hidden" name="status" value="<?= $teacher['status'] === 'banned' ? 'active' : 'banned' ?>">
                                        <button class="btn-secondary px-3 py-1.5" type="submit"><?= $teacher['status'] === 'banned' ? 'Unban' : 'Ban' ?></button>
                                    </form>
                                    <form class="inline-flex" action="<?= escape(url('/admin/teachers/' . $teacher['id'])) ?>" method="post" data-confirm-message="Permanently delete this teacher account and its associated sections, students, and attendance?">
                                        <input type="hidden" name="_token" value="<?= escape(csrf_token()) ?>">
                                        <input type="hidden" name="_method" value="DELETE">
                                        <button class="btn-danger px-3 py-1.5" type="submit">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
