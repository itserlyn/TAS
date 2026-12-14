<?php
/**
 * Accessible native dialog shell; browser dialog behavior needs no UI framework.
 */
$id = $id ?? 'appModal';
$title = $title ?? 'Details';
$body = $body ?? '';
$bodyHtml = $bodyHtml ?? null;
$footerHtml = $footerHtml ?? null;
?>
<dialog class="w-[calc(100%-2rem)] max-w-lg rounded-2xl border border-slate-200 p-0 shadow-2xl backdrop:bg-slate-950/40" id="<?= escape($id) ?>">
    <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
        <h2 class="font-[Manrope] text-base font-bold text-slate-900"><?= escape($title) ?></h2>
        <button class="btn-ghost px-2" type="button" data-dialog-close aria-label="Close dialog">×</button>
    </div>
    <div class="p-5 text-sm leading-6 text-slate-600"><?= $bodyHtml ?? escape($body) ?></div>
    <?php if ($footerHtml !== null): ?><div class="flex justify-end gap-2 border-t border-slate-100 px-5 py-4"><?= $footerHtml ?></div><?php endif; ?>
</dialog>
