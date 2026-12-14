<?php
/**
 * Presents a labeled metric inside the shared dashboard card style.
 */
$label = $label ?? '';
$value = $value ?? '—';
$description = $description ?? '';
?>
<section class="surface-card p-5" aria-label="<?= escape($label) ?>">
    <p class="text-sm font-medium text-slate-500"><?= escape($label) ?></p>
    <p class="mt-3 font-[Manrope] text-3xl font-extrabold text-slate-900"><?= escape($value) ?></p>
    <?php if ($description !== ''): ?><p class="mt-1 text-xs text-slate-500"><?= escape($description) ?></p><?php endif; ?>
</section>
