<?php
/**
 * Reusable dashboard link card with a clear title and supporting description.
 */
$title = $title ?? '';
$description = $description ?? '';
$href = $href ?? '#';
?>
<a class="surface-card group block p-5 text-inherit no-underline transition duration-200 hover:-translate-y-1 hover:shadow-lg" href="<?= escape($href) ?>">
    <h2 class="font-[Manrope] text-base font-bold text-slate-900"><?= escape($title) ?></h2>
    <p class="mt-2 text-sm leading-6 text-slate-500"><?= escape($description) ?></p>
</a>
