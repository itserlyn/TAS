<?php
/**
 * Compact reusable product mark and wordmark.
 */
$compact = $compact ?? false;
?>
<a class="inline-flex items-center gap-3 text-inherit no-underline" href="<?= escape(url('/')) ?>">
    <span class="grid h-10 w-10 place-items-center rounded-2xl bg-blue-600 text-white shadow-lg shadow-blue-600/20" aria-hidden="true">
        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
            <path d="M4 5.5h16M6.5 3v5M17.5 3v5M5 9h14v11H5z"/>
            <path d="m8.5 14 2 2 5-5"/>
        </svg>
    </span>
    <?php if (!$compact): ?>
        <span>
            <span class="block font-[Manrope] text-sm font-extrabold tracking-tight text-slate-900">Attendly</span>
            <span class="block text-[10px] font-medium tracking-wide text-slate-500">TEACHER WORKSPACE</span>
        </span>
    <?php endif; ?>
</a>
