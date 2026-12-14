<?php
/**
 * Shared custom confirmation dialog for logout and destructive actions.
 */
?>
<dialog class="w-[calc(100%-2rem)] max-w-md rounded-2xl border border-slate-200 p-0 shadow-2xl backdrop:bg-slate-950/40" data-global-confirmation>
    <div class="p-6">
        <span class="grid h-11 w-11 place-items-center rounded-full bg-amber-50 text-xl text-amber-600">!</span>
        <h2 class="mt-4 font-[Manrope] text-lg font-bold text-slate-900">Please confirm</h2>
        <p class="mt-2 text-sm leading-6 text-slate-500" data-global-confirmation-message>Are you sure you want to continue?</p>
        <div class="mt-6 flex justify-end gap-2">
            <button type="button" class="btn-secondary" data-global-confirm-cancel>Cancel</button>
            <button type="button" class="btn-danger" data-global-confirm-accept>Continue</button>
        </div>
    </div>
</dialog>
