<?php
/**
 * Friendly empty state used when a list has no matching records.
 */
$title = $title ?? 'Nothing to show yet';
$message = $message ?? 'Items will appear here when they are available.';
?>
<section class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center">
    <span class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-slate-100 text-xl text-slate-400" aria-hidden="true">⌕</span>
    <h2 class="mt-4 font-[Manrope] text-base font-bold text-slate-800"><?= escape($title) ?></h2>
    <p class="mx-auto mt-2 max-w-sm text-sm leading-6 text-slate-500"><?= escape($message) ?></p>
</section>
