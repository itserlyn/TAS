<?php
/**
 * Accessible Tailwind alert with consistent status colors.
 */
$type = $type ?? 'info';
$message = $message ?? '';
$dismissible = $dismissible ?? false;
$styles = [
    'success' => 'border-green-200 bg-green-50 text-green-800',
    'warning' => 'border-amber-200 bg-amber-50 text-amber-800',
    'danger' => 'border-red-200 bg-red-50 text-red-800',
    'error' => 'border-red-200 bg-red-50 text-red-800',
    'info' => 'border-blue-200 bg-blue-50 text-blue-800',
];
$style = $styles[$type] ?? $styles['info'];
?>
<div class="mb-4 flex items-start justify-between gap-4 rounded-xl border p-4 text-sm <?= escape($style) ?>" role="alert">
    <span><?= escape($message) ?></span>
    <?php if ($dismissible): ?>
        <button type="button" class="font-bold opacity-60 hover:opacity-100" data-alert-dismiss aria-label="Dismiss message">×</button>
    <?php endif; ?>
</div>
