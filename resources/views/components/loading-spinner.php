<?php
/**
 * Accessible inline loading indicator for future asynchronous interactions.
 */
$label = $label ?? 'Loading';
?>
<div class="inline-flex items-center gap-2 text-sm text-slate-500" role="status">
    <span class="h-4 w-4 animate-spin rounded-full border-2 border-slate-200 border-t-blue-600" aria-hidden="true"></span>
    <span><?= escape($label) ?><span class="sr-only">…</span></span>
</div>
