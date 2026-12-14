<?php
/**
 * Temporary, accessible toast message for client-side feedback.
 */
$type = $type ?? 'success';
$message = $message ?? '';
$tone = $type === 'error' ? 'border-red-200 text-red-800' : 'border-green-200 text-green-800';
?>
<div class="fixed bottom-5 right-5 z-50 flex max-w-sm items-start gap-3 rounded-2xl border bg-white p-4 shadow-xl <?= escape($tone) ?>" role="<?= $type === 'error' ? 'alert' : 'status' ?>" aria-live="<?= $type === 'error' ? 'assertive' : 'polite' ?>" data-toast>
    <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full <?= $type === 'error' ? 'bg-red-50 text-red-600' : 'bg-green-50 text-green-600' ?>" aria-hidden="true"><?= $type === 'error' ? '!' : '✓' ?></span>
    <p class="flex-1 pt-1 text-sm font-medium"><?= escape($message) ?></p>
    <button class="btn-ghost px-1 py-0 text-lg" type="button" aria-label="Dismiss notification" data-toast-dismiss>×</button>
</div>
