<?php
/**
 * Displays announcements currently stored by administrators.
 */
use App\Core\View;

$pageTitle = 'Announcements';
$activePage = 'announcements';
$announcements = $announcements ?? [];
?>
<div><p class="text-sm text-slate-500">Updates from your administrator</p><h1 class="mt-1 font-[Manrope] text-3xl font-extrabold tracking-tight text-slate-950">Announcements</h1><p class="mt-2 text-sm text-slate-500">Published notices and information for teachers.</p></div>
<?php if (array_filter($announcements, static fn (array $announcement): bool => (int) $announcement['is_read'] !== 1) !== []): ?>
    <div class="mt-5 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900" role="status">
        You have unread announcements. Mark every announcement as read before recording or changing attendance.
    </div>
<?php endif; ?>
<?php if ($announcements === []): ?>
    <div class="mt-7"><?= View::component('empty-state', ['title' => 'No announcements', 'message' => 'There are no announcements to show right now.']) ?></div>
<?php else: ?>
    <div class="mt-8 max-w-3xl">
        <?php foreach ($announcements as $index => $announcement): ?>
            <?php $author = trim($announcement['first_name'] . ' ' . $announcement['last_name']); ?>
            <article class="relative pb-7 pl-10 last:pb-0">
                <?php if ($index < count($announcements) - 1): ?><span class="absolute bottom-0 left-[17px] top-10 w-px bg-slate-200" aria-hidden="true"></span><?php endif; ?>
                <span class="absolute left-0 top-1 grid h-9 w-9 place-items-center rounded-full border-4 border-canvas bg-blue-100 text-[10px] font-bold text-blue-700"><?= escape(strtoupper(substr($announcement['first_name'], 0, 1) . substr($announcement['last_name'], 0, 1))) ?></span>
                <div class="surface-card p-5 sm:p-6">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="text-xs text-slate-400"><?= escape(date('F j, Y · g:i A', strtotime($announcement['created_at']))) ?></span>
                        <?php if ((int) $announcement['is_read'] === 1): ?>
                            <span class="status-badge status-present">Read</span>
                        <?php else: ?>
                            <span class="status-badge status-unrecorded">Unread</span>
                        <?php endif; ?>
                    </div>
                    <h2 class="mt-3 font-[Manrope] text-base font-bold text-slate-900"><?= escape($announcement['title']) ?></h2>
                    <p class="mt-2 whitespace-pre-line text-sm leading-6 text-slate-600"><?= escape($announcement['message']) ?></p>
                    <div class="mt-5 flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-4">
                        <span class="text-xs text-slate-500">Posted by <strong class="font-semibold text-slate-700"><?= escape($author) ?></strong></span>
                        <?php if ((int) $announcement['is_read'] !== 1): ?>
                            <form action="<?= escape(url('/teacher/announcements/' . $announcement['id'] . '/read')) ?>" method="post">
                                <input type="hidden" name="_token" value="<?= escape(csrf_token()) ?>">
                                <button class="btn-primary py-2" type="submit">Mark as Read</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
