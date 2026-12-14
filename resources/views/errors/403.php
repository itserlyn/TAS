<?php
/**
 * Safe, styled page displayed when a request is not permitted.
 */
?>
<main class="grid min-h-screen place-items-center px-5 py-12">
    <section class="surface-card w-full max-w-lg p-8 text-center sm:p-12">
        <p class="font-[Manrope] text-sm font-extrabold tracking-[.2em] text-blue-600">403</p>
        <h1 class="mt-3 font-[Manrope] text-2xl font-extrabold text-slate-950">Access denied</h1>
        <p class="mt-3 text-sm leading-6 text-slate-500">You do not have permission to view this page.</p>
        <a class="btn-primary mt-7" href="<?= escape(url('/')) ?>">Return to the home page</a>
    </section>
</main>
