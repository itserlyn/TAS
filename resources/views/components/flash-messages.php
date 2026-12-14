<?php
/**
 * Renders session flash feedback and validation errors after a redirect.
 */
use App\Core\Session;
use App\Core\View;
$messages = Session::flashed('messages', []);
$errors = Session::flashed('errors', []);
?>
<?php if (!empty($messages) || !empty($errors)): ?>
    <div class="mx-auto max-w-7xl px-4 pt-4 sm:px-7" aria-live="polite">
        <?php foreach ((array) $messages as $message): ?>
            <?php if (in_array(($message['type'] ?? ''), ['success', 'error'], true)): ?>
                <?= View::component('toast', ['type' => $message['type'], 'message' => $message['text'] ?? '']) ?>
            <?php else: ?>
                <?= View::component('alert', ['type' => $message['type'] ?? 'info', 'message' => $message['text'] ?? '', 'dismissible' => true]) ?>
            <?php endif; ?>
        <?php endforeach; ?>
        <?php if (is_array($errors) && $errors !== []): ?>
            <div class="mb-4 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert">
                <p class="font-semibold">Please review the following:</p>
                <ul class="mt-2 list-inside list-disc">
                    <?php foreach ($errors as $fieldErrors): ?>
                        <?php foreach ((array) $fieldErrors as $error): ?><li><?= escape($error) ?></li><?php endforeach; ?>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>
