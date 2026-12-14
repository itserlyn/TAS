<?php
/**
 * Safe, styled page displayed when no route matches the request.
 */
?>
<main class="grid min-h-screen place-items-center px-5 py-12">
    <section class="surface-card w-full max-w-lg p-8 text-center sm:p-12">
        <p class="font-[Manrope] text-sm font-extrabold tracking-[.2em] text-blue-600">404</p>
        <h1 class="mt-3 font-[Manrope] text-2xl font-extrabold text-slate-950">We couldn’t find that page</h1>
        <p class="mt-3 text-sm leading-6 text-slate-500">The link may be incorrect, or the page may have moved.</p>
        <a class="btn-primary mt-7" href="<?= escape(url('/')) ?>">Return to the home page</a>
    </section>
</main>
