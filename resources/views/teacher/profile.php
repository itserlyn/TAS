<?php
/**
 * Displays profile details retrieved for the signed-in teacher account.
 */
$pageTitle = 'My profile';
$activePage = 'profile';
$initials = strtoupper(substr($profile['first_name'], 0, 1) . substr($profile['last_name'], 0, 1));
?>
<div><p class="text-sm text-slate-500">Your account and personal details</p><h1 class="mt-1 font-[Manrope] text-3xl font-extrabold tracking-tight text-slate-950">My profile</h1></div>
<section class="surface-card mt-6 overflow-hidden">
    <div class="border-b border-slate-100 bg-gradient-to-r from-blue-50 to-indigo-50/50 px-6 py-7 sm:px-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center"><span class="grid h-20 w-20 place-items-center rounded-3xl bg-gradient-to-br from-blue-500 to-indigo-600 text-2xl font-extrabold text-white shadow-lg shadow-blue-600/20"><?= escape($initials) ?></span><div><h2 class="font-[Manrope] text-xl font-bold text-slate-900"><?= escape($profile['first_name'] . ' ' . $profile['last_name']) ?></h2><p class="mt-1 text-sm text-slate-500"><?= escape($profile['email']) ?></p><span class="mt-2 inline-flex rounded-full bg-white px-2.5 py-1 text-xs font-semibold text-blue-700 shadow-sm">Teacher account</span></div></div>
    </div>
    <div class="grid gap-5 p-6 sm:grid-cols-2 sm:p-8">
        <div><p class="text-xs text-slate-400">First name</p><p class="mt-1 text-sm font-medium text-slate-800"><?= escape($profile['first_name']) ?></p></div>
        <div><p class="text-xs text-slate-400">Middle name</p><p class="mt-1 text-sm font-medium text-slate-800"><?= escape($profile['middle_name'] ?: 'Not provided') ?></p></div>
        <div><p class="text-xs text-slate-400">Last name</p><p class="mt-1 text-sm font-medium text-slate-800"><?= escape($profile['last_name']) ?></p></div>
        <div><p class="text-xs text-slate-400">Email address</p><p class="mt-1 text-sm font-medium text-slate-800"><?= escape($profile['email']) ?></p></div>
        <div><p class="text-xs text-slate-400">Contact number</p><p class="mt-1 text-sm font-medium text-slate-800"><?= escape($profile['contact_number'] ?: 'Not provided') ?></p></div>
    </div>
</section>
