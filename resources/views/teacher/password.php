<?php
/**
 * Explains that password changes are not currently available.
 */
use App\Core\View;

$pageTitle = 'Change password';
$activePage = 'profile';
?>
<a href="<?= escape(url('/teacher/profile')) ?>" class="inline-flex items-center gap-2 text-sm font-medium text-slate-500 hover:text-blue-600">← Back to profile</a>
<div class="mt-4"><p class="text-sm text-slate-500">Account security</p><h1 class="mt-1 font-[Manrope] text-3xl font-extrabold tracking-tight text-slate-950">Change password</h1></div>
<section class="surface-card mt-6 max-w-2xl p-5 sm:p-8">
    <?= View::component('alert', ['type' => 'info', 'message' => 'Password changes are not enabled yet. Contact the administrator if you need help with your account.', 'dismissible' => false]) ?>
</section>
