<?php
/**
 * Labeled search form using the shared application field and button styles.
 */
$action = $action ?? url('/');
$value = $value ?? '';
$label = $label ?? 'Search';
?>
<form class="flex w-full max-w-sm gap-2" method="get" action="<?= escape($action) ?>" role="search">
    <label class="sr-only" for="pageSearch"><?= escape($label) ?></label>
    <input class="field-control" id="pageSearch" name="q" type="search" value="<?= escape($value) ?>" placeholder="<?= escape($label) ?>">
    <button class="btn-primary shrink-0" type="submit"><?= escape($label) ?></button>
</form>
