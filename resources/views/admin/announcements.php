<?php
/**
 * Lists persisted announcements and provides an administrator publishing form.
 */
use App\Core\View;

$pageTitle = 'Announcements';
$activePage = 'announcements';
$announcements = $announcements ?? [];
$showEditor = $showEditor ?? false;
$errors = $errors ?? [];
?>
<div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end"><div><p class="text-sm text-slate-500">Share updates with teachers</p><h1 class="mt-1 font-[Manrope] text-3xl font-extrabold tracking-tight text-slate-950">Announcements</h1></div>
    <?php if (!$showEditor): ?><a class="btn-primary" href="<?= escape(url('/admin/announcements/create')) ?>">＋ New announcement</a><?php endif; ?>
</div>
<div class="mt-7 grid items-start gap-5 <?= $showEditor ? 'xl:grid-cols-[.9fr_1.1fr]' : '' ?>">
    <?php if ($showEditor): ?>
        <section class="surface-card p-5 sm:p-6">
            <div><h2 class="font-[Manrope] text-base font-bold text-slate-900">Write an announcement</h2><p class="mt-1 text-xs text-slate-500">This update will be visible to teacher accounts.</p></div>
            <form class="mt-5 space-y-4" action="<?= escape(url('/admin/announcements')) ?>" method="post">
                <input type="hidden" name="_token" value="<?= escape(csrf_token()) ?>">
                <div><label class="field-label" for="title">Title</label><input class="field-control" id="title" name="title" value="<?= escape(old('title')) ?>" maxlength="200" required><?php if (isset($errors['title'])): ?><p class="mt-1.5 text-xs text-red-600"><?= escape($errors['title'][0]) ?></p><?php endif; ?></div>
                <div><label class="field-label" for="message">Message</label><textarea class="field-control min-h-44 resize-y" id="message" name="message" required><?= escape(old('message')) ?></textarea><?php if (isset($errors['message'])): ?><p class="mt-1.5 text-xs text-red-600"><?= escape($errors['message'][0]) ?></p><?php endif; ?></div>
                <div class="flex justify-end border-t border-slate-100 pt-4"><button class="btn-primary" type="submit" data-disable-on-submit>Publish announcement <span aria-hidden="true">→</span></button></div>
            </form>
        </section>
    <?php endif; ?>
    <section class="space-y-4">
        <div><h2 class="font-[Manrope] text-base font-bold text-slate-900">Published announcements</h2><p class="mt-1 text-xs text-slate-500">Updates visible to teacher accounts.</p></div>
        <?php if ($announcements === []): ?>
            <?= View::component('empty-state', ['title' => 'No announcements yet', 'message' => 'Published announcements will appear here.']) ?>
        <?php else: ?>
            <?php foreach ($announcements as $announcement): ?>
                <?php $author = trim($announcement['first_name'] . ' ' . $announcement['last_name']); ?>
                <article class="surface-card p-5">
                    <h3 class="font-[Manrope] text-sm font-bold text-slate-900"><?= escape($announcement['title']) ?></h3>
                    <p class="mt-2 whitespace-pre-line text-sm leading-6 text-slate-500"><?= escape($announcement['message']) ?></p>
                    <div class="mt-4 border-t border-slate-100 pt-3 text-xs text-slate-400"><?= escape(date('F j, Y · g:i A', strtotime($announcement['created_at']))) ?> · <?= escape($author) ?></div>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>
</div>
