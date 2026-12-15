<?php
/**
 * Renders session flash feedback and validation errors after a redirect.
 */
use App\Core\View;
use App\Core\Session;
$messages = get_flash();
$errors = Session::flashed('errors', []);
?>
<div class="pointer-events-none fixed right-4 top-4 z-[100] flex w-[calc(100%-2rem)] max-w-sm flex-col gap-3" data-toast-container role="region" aria-label="Notifications">
    <?php foreach ($messages as $message): ?>
        <?= View::component('toast', ['type' => $message['type'], 'message' => $message['text']]) ?>
    <?php endforeach; ?>
</div>
<?php if (is_array($errors) && $errors !== []): ?>
    <div class="mx-auto mt-4 max-w-7xl px-4 sm:px-7" aria-live="polite">
        <div class="mb-4 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert">
            <p class="font-semibold">Please review the following:</p>
            <ul class="mt-2 list-inside list-disc">
                <?php foreach ($errors as $fieldErrors): ?>
                    <?php foreach ((array) $fieldErrors as $error): ?><li><?= escape($error) ?></li><?php endforeach; ?>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
<?php endif; ?>
