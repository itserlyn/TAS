<?php
/**
 * Confirmation dialog with separate cancel and submit actions.
 */
$id = $id ?? 'confirmAction';
$title = $title ?? 'Please confirm';
$message = $message ?? 'Are you sure you want to continue?';
$confirmLabel = $confirmLabel ?? 'Confirm';
$formId = $formId ?? null;
?>
<dialog class="w-[calc(100%-2rem)] max-w-md rounded-2xl border border-slate-200 p-0 shadow-2xl backdrop:bg-slate-950/40" id="<?= escape($id) ?>">
    <div class="p-6">
        <span class="grid h-11 w-11 place-items-center rounded-full bg-amber-50 text-xl text-amber-600">!</span>
        <h2 class="mt-4 font-[Manrope] text-lg font-bold text-slate-900"><?= escape($title) ?></h2>
        <p class="mt-2 text-sm leading-6 text-slate-500"><?= escape($message) ?></p>
        <div class="mt-6 flex justify-end gap-2">
            <button type="button" class="btn-secondary" data-dialog-close>Cancel</button>
            <button type="<?= $formId === null ? 'button' : 'submit' ?>" class="btn-danger" <?= $formId === null ? '' : 'form="' . escape($formId) . '"' ?>><?= escape($confirmLabel) ?></button>
        </div>
    </div>
</dialog>
