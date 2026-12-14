<?php
/**
 * Public site layout using the locally compiled Tailwind stylesheet.
 */
use App\Core\View;

$pageTitle = $pageTitle ?? app_config('name');
$documentTitle = $pageTitle === 'Application foundation' ? 'Home' : $pageTitle;
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f8fafc">
    <title><?= escape($documentTitle) ?> | <?= escape(app_config('name')) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link href="<?= escape(asset('css/app.css')) ?>" rel="stylesheet">
</head>
<body>
    <?= View::component('flash-messages') ?>
    <?= $content ?>
    <script src="<?= escape(asset('js/app.js')) ?>" defer></script>
</body>
</html>
