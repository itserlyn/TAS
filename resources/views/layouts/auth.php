<?php
/**
 * Focused authentication layout without dashboard navigation.
 */
use App\Core\View;

$pageTitle = $pageTitle ?? app_config('name');
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= escape($pageTitle) ?> | <?= escape(app_config('name')) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link href="<?= escape(asset('css/app.css')) ?>" rel="stylesheet">
</head>
<body class="min-h-screen bg-slate-50">
    <div class="mx-auto flex min-h-screen max-w-7xl flex-col px-5">
        <header class="flex h-20 items-center">
            <?= View::component('brand') ?>
        </header>
        <main class="flex flex-1 items-center justify-center py-10">
            <div class="w-full max-w-xl">
                <?= View::component('flash-messages') ?>
                <?= $content ?>
            </div>
        </main>
        <footer class="py-6 text-center text-xs text-slate-400">
            &copy; <?= date('Y') ?> <?= escape(app_config('name')) ?>. Built for better teaching days.
        </footer>
    </div>
    <script src="<?= escape(asset('js/app.js')) ?>" defer></script>
</body>
</html>
