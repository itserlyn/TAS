<?php
/**
 * Responsive teacher application shell with collapsible navigation.
 */
use App\Core\View;
use App\Core\Auth;

$pageTitle = $pageTitle ?? 'Teacher workspace';
$activePage = $activePage ?? 'dashboard';
$currentUser = Auth::user() ?? [];
$teacherName = $teacherName ?? ($currentUser['name'] ?? 'Teacher');
$teacherInitials = $teacherInitials ?? strtoupper(substr($teacherName, 0, 1));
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
<body>
    <div class="min-h-screen lg:flex">
        <aside id="appSidebar" class="fixed inset-y-0 left-0 z-40 flex w-72 -translate-x-full flex-col border-r border-slate-200 bg-white transition-transform duration-200 lg:translate-x-0">
            <div class="flex h-16 items-center border-b border-slate-100 px-5"><?= View::component('brand') ?></div>
            <div class="px-3 pt-4">
                <p class="px-3 text-[11px] font-bold uppercase tracking-[.16em] text-slate-400">Workspace</p>
                <?= View::component('sidebar', ['activePage' => $activePage, 'role' => 'teacher']) ?>
            </div>
            <div class="mt-auto border-t border-slate-100 p-4">
                <div class="flex items-center gap-3 rounded-xl px-2 py-2">
                    <span class="grid h-10 w-10 place-items-center rounded-full bg-blue-100 text-sm font-bold text-blue-700"><?= escape($teacherInitials) ?></span>
                    <span class="min-w-0 flex-1">
                        <span class="block truncate text-sm font-semibold text-slate-800"><?= escape($teacherName) ?></span>
                        <span class="block text-xs text-slate-500">Teacher account</span>
                    </span>
                    <button class="btn-ghost px-2" type="button" aria-label="Account options">•••</button>
                </div>
            </div>
        </aside>
        <button id="sidebarBackdrop" class="fixed inset-0 z-30 hidden bg-slate-950/30 lg:hidden" type="button" aria-label="Close navigation" data-sidebar-close></button>
        <div class="min-w-0 flex-1 lg:pl-72">
            <header data-app-header class="sticky top-0 z-20 flex h-16 items-center justify-between border-b border-slate-200/80 bg-white/90 px-4 backdrop-blur-md sm:px-7">
                <div class="flex items-center gap-3">
                    <button class="btn-ghost -ml-2 lg:hidden" type="button" data-sidebar-toggle aria-label="Open navigation" aria-expanded="false" aria-controls="appSidebar">☰</button>
                    <span class="hidden text-sm text-slate-500 sm:inline"><?= escape($pageTitle) ?></span>
                </div>
                <div class="flex items-center gap-2">
                    <button class="relative btn-ghost" type="button" aria-label="Notifications">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"/></svg>
                    </button>
                    <span class="grid h-9 w-9 place-items-center rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 text-xs font-bold text-white"><?= escape($teacherInitials) ?></span>
                </div>
            </header>
            <main class="mx-auto max-w-[1440px] px-4 py-5 sm:px-6 lg:px-8">
                <?= View::component('flash-messages') ?>
                <?= $content ?>
            </main>
        </div>
    </div>
    <?= View::component('global-confirmation') ?>
    <script src="<?= escape(asset('js/app.js')) ?>" defer></script>
</body>
</html>
