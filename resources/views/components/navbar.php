<?php
/**
 * Public-page navigation with a compact mobile menu.
 */
use App\Core\Auth;
use App\Core\View;
$currentUser = Auth::user();
?>
<header class="border-b border-slate-100 bg-white">
    <nav class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4 sm:px-8" aria-label="Main navigation">
        <?= View::component('brand') ?>
        <button type="button" class="btn-ghost md:hidden" data-mobile-menu-toggle aria-expanded="false" aria-controls="publicNav">Menu</button>
        <div id="publicNav" class="hidden items-center gap-3 md:flex">
            <?php if ($currentUser !== null): ?>
                <span class="text-sm text-slate-500"><?= escape($currentUser['name'] ?? 'Account') ?></span>
            <?php else: ?>
                <a class="btn-ghost" href="<?= escape(url('/login')) ?>">Log in</a>
                <a class="btn-primary py-2" href="<?= escape(url('/register')) ?>">Create account</a>
            <?php endif; ?>
        </div>
    </nav>
</header>
