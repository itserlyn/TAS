<?php
/**
 * Confirmation form wrapper for actions that should be verified before submission.
 */
$message = $message ?? 'Are you sure you want to continue?';
?>
<form class="inline" data-confirm-message="<?= escape($message) ?>">
    <?= $content ?? '' ?>
</form>
