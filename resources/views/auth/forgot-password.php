<?php
/**
 * Explains the current password recovery limitation without implying a reset was sent.
 */
use App\Core\View;
?>
<section class="surface-card p-6 text-center sm:p-9">
    <h1 class="font-[Manrope] text-2xl font-extrabold tracking-tight text-slate-950">Password recovery</h1>
    <p class="mt-3 text-sm leading-6 text-slate-500">Password recovery has not been enabled yet. Contact the system administrator for help with your account.</p>
    <a class="btn-primary mt-6" href="<?= escape(url('/login')) ?>">Back to sign in</a>
</section>
