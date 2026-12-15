<?php
/**
 * Accessible toast markup shared by server-flashed and client-side messages.
 */
$type = $type ?? 'success';
$message = $message ?? '';
$tones = [
    'success' => ['border-green-200 bg-white text-green-900', 'bg-green-50 text-green-700', '✓'],
    'error' => ['border-red-200 bg-white text-red-900', 'bg-red-50 text-red-700', '!'],
    'warning' => ['border-amber-200 bg-white text-amber-900', 'bg-amber-50 text-amber-700', '!'],
    'info' => ['border-blue-200 bg-white text-blue-900', 'bg-blue-50 text-blue-700', 'i'],
];
[$tone, $iconTone, $icon] = $tones[$type] ?? $tones['info'];
$isError = $type === 'error';
?>
<div class="toast-card pointer-events-auto flex items-start gap-3 rounded-2xl border p-4 shadow-xl <?= escape($tone) ?>" role="<?= $isError ? 'alert' : 'status' ?>" aria-live="<?= $isError ? 'assertive' : 'polite' ?>" aria-atomic="true" data-toast>
    <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full text-sm font-bold <?= escape($iconTone) ?>" aria-hidden="true"><?= escape($icon) ?></span>
    <p class="flex-1 pt-1 text-sm font-medium"><?= escape($message) ?></p>
    <button class="btn-ghost -mr-2 -mt-2 min-h-11 min-w-11 px-2 text-lg" type="button" aria-label="Dismiss notification" data-toast-dismiss>×</button>
</div>
