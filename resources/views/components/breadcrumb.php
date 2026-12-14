<?php
/**
 * Accessible breadcrumb trail for nested workspace pages.
 */
$items = $items ?? [];
?>
<?php if ($items !== []): ?>
    <nav aria-label="Breadcrumb">
        <ol class="flex flex-wrap items-center gap-2 text-xs text-slate-400">
            <?php foreach ($items as $index => $item): ?>
                <?php $last = $index === array_key_last($items); ?>
                <li class="flex items-center gap-2">
                    <?php if (!$last && isset($item['url'])): ?>
                        <a class="transition hover:text-blue-600" href="<?= escape($item['url']) ?>"><?= escape($item['label'] ?? '') ?></a>
                    <?php else: ?>
                        <span class="<?= $last ? 'font-semibold text-slate-700' : '' ?>" <?= $last ? 'aria-current="page"' : '' ?>><?= escape($item['label'] ?? '') ?></span>
                    <?php endif; ?>
                    <?php if (!$last): ?><span aria-hidden="true">/</span><?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ol>
    </nav>
<?php endif; ?>
