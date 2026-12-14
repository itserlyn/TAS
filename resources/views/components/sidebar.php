<?php
/**
 * Role-specific dashboard navigation; feature destinations are prepared for later route wiring.
 */
$activePage = $activePage ?? '';
$role = $role ?? 'teacher';
$teacherItems = [
    ['dashboard', 'Overview', '/teacher/dashboard', '▦'],
    ['sections', 'My sections', '/teacher/sections', '▤'],
    ['attendance', 'Attendance', '/teacher/attendance', '◷'],
    ['summary', 'Reports', '/teacher/summary', '▥'],
    ['announcements', 'Announcements', '/teacher/announcements', '◇'],
    ['profile', 'My profile', '/teacher/profile', '○'],
];
$adminItems = [
    ['dashboard', 'Overview', '/admin/dashboard', '▦'],
    ['teachers', 'Teachers', '/admin/teachers', '♙'],
    ['announcements', 'Announcements', '/admin/announcements', '◇'],
];
$items = $role === 'admin' ? $adminItems : $teacherItems;
?>
<nav class="mt-4 space-y-1" aria-label="<?= $role === 'admin' ? 'Administrator' : 'Teacher' ?> navigation">
    <?php foreach ($items as [$key, $label, $href, $icon]): ?>
        <a href="<?= escape(url($href)) ?>" class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition <?= $activePage === $key ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' ?>" <?= $activePage === $key ? 'aria-current="page"' : '' ?>>
            <span class="grid h-8 w-8 place-items-center rounded-lg text-base <?= $activePage === $key ? 'bg-white text-blue-600 shadow-sm' : 'text-slate-400 group-hover:text-slate-700' ?>" aria-hidden="true"><?= escape($icon) ?></span>
            <span class="flex-1"><?= escape($label) ?></span>
        </a>
    <?php endforeach; ?>
    <div class="my-4 border-t border-slate-100"></div>
    <form action="<?= escape(url($role === 'admin' ? '/admin/logout' : '/logout')) ?>" method="post" data-confirm-message="Are you sure you want to log out?">
        <input type="hidden" name="_token" value="<?= escape(csrf_token()) ?>">
        <button type="submit" class="group flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left text-sm font-medium text-slate-600 transition hover:bg-red-50 hover:text-red-700">
            <span class="grid h-8 w-8 place-items-center rounded-lg text-base text-slate-400 group-hover:text-red-600" aria-hidden="true">↗</span>
            Sign out
        </button>
    </form>
</nav>
