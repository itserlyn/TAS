<?php
/**
 * Public landing page containing product information only.
 */
use App\Core\View;
?>
<header id="home" class="bg-white">
    <nav class="mx-auto flex max-w-7xl items-center justify-between px-5 py-5 sm:px-8" aria-label="Main navigation">
        <?= View::component('brand') ?>
        <div class="hidden items-center gap-7 md:flex">
            <a class="text-sm font-medium text-slate-600 transition hover:text-blue-600" href="<?= escape(url('/')) ?>">Home</a>
            <a class="text-sm font-medium text-slate-600 transition hover:text-blue-600" href="<?= escape(url('/#features')) ?>">Features</a>
            <a class="text-sm font-medium text-slate-600 transition hover:text-blue-600" href="<?= escape(url('/#about')) ?>">About</a>
        </div>
        <div class="flex items-center gap-2 sm:gap-3">
            <a class="btn-ghost" href="<?= escape(url('/login')) ?>">Login</a>
            <a class="btn-primary px-3.5 py-2 sm:px-4" href="<?= escape(url('/register')) ?>">Register</a>
        </div>
    </nav>

    <section class="relative mx-auto grid max-w-7xl items-center gap-12 overflow-hidden px-5 pb-20 pt-12 sm:px-8 sm:pb-24 sm:pt-20 lg:grid-cols-2">
        <div class="relative z-10">
            <span class="inline-flex items-center gap-2 rounded-full border border-blue-100 bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-700">
                <span class="h-1.5 w-1.5 rounded-full bg-blue-600"></span>
                A calmer way to take attendance
            </span>
            <h1 class="mt-7 max-w-2xl font-[Manrope] text-4xl font-extrabold leading-[1.08] tracking-[-.045em] text-slate-950 sm:text-5xl lg:text-6xl">
                Teacher Attendance<br><span class="text-blue-600">Tracking System</span>
            </h1>
            <p class="mt-6 max-w-xl text-base leading-7 text-slate-600 sm:text-lg sm:leading-8">
                Keep your class sections, student attendance, and important updates organized in one simple workspace—so you can spend less time tracking and more time teaching.
            </p>
            <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                <a class="btn-primary px-6 py-3" href="<?= escape(url('/login')) ?>">Login</a>
                <a class="btn-secondary px-6 py-3" href="<?= escape(url('/register')) ?>">Create account</a>
            </div>
        </div>

        <div class="relative mx-auto grid min-h-[300px] w-full max-w-lg place-items-center sm:min-h-[380px]" aria-label="Illustration of an organized teaching workspace">
            <div class="absolute h-64 w-64 rounded-full bg-blue-100/80 blur-3xl sm:h-80 sm:w-80"></div>
            <div class="absolute left-[12%] top-[15%] h-24 w-24 rounded-[2rem] border border-blue-100 bg-white/80 shadow-soft"></div>
            <div class="absolute bottom-[13%] right-[8%] h-32 w-32 rounded-full border border-indigo-100 bg-indigo-50/70"></div>
            <div class="relative w-[min(100%,360px)] rotate-2 rounded-[2rem] border border-slate-200 bg-white p-5 shadow-[0_35px_90px_-40px_rgba(37,99,235,.35)] transition duration-500 hover:rotate-0 sm:p-7">
                <div class="flex items-center gap-3 border-b border-slate-100 pb-5">
                    <span class="grid h-11 w-11 place-items-center rounded-2xl bg-blue-600 text-white">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 5.5h16M6.5 3v5M17.5 3v5M5 9h14v11H5z"/><path d="m8.5 14 2 2 5-5"/></svg>
                    </span>
                    <span><span class="block text-sm font-bold text-slate-800">Teaching, in order</span><span class="mt-1 block text-xs text-slate-400">One focused workspace</span></span>
                </div>
                <div class="mt-5 space-y-3" aria-hidden="true">
                    <div class="flex items-center gap-3 rounded-xl bg-slate-50 p-3"><span class="grid h-9 w-9 place-items-center rounded-lg bg-blue-100 text-blue-700">▤</span><span class="h-2 w-28 rounded-full bg-slate-200"></span><span class="ml-auto h-2 w-12 rounded-full bg-blue-100"></span></div>
                    <div class="flex items-center gap-3 rounded-xl bg-slate-50 p-3"><span class="grid h-9 w-9 place-items-center rounded-lg bg-emerald-100 text-emerald-700">✓</span><span class="h-2 w-36 rounded-full bg-slate-200"></span><span class="ml-auto h-2 w-8 rounded-full bg-emerald-100"></span></div>
                    <div class="flex items-center gap-3 rounded-xl bg-slate-50 p-3"><span class="grid h-9 w-9 place-items-center rounded-lg bg-violet-100 text-violet-700">◇</span><span class="h-2 w-24 rounded-full bg-slate-200"></span><span class="ml-auto h-2 w-14 rounded-full bg-violet-100"></span></div>
                </div>
                <div class="mt-5 flex gap-2"><span class="h-2 flex-1 rounded-full bg-blue-500"></span><span class="h-2 flex-1 rounded-full bg-blue-200"></span><span class="h-2 flex-1 rounded-full bg-slate-100"></span></div>
            </div>
        </div>
    </section>
</header>

<section id="features" class="border-y border-slate-200/70 bg-slate-50/80">
    <div class="mx-auto max-w-7xl px-5 py-20 sm:px-8 lg:py-24">
        <div class="mx-auto max-w-2xl text-center">
            <span class="text-xs font-bold uppercase tracking-[.18em] text-blue-600">Made for your teaching day</span>
            <h2 class="mt-3 font-[Manrope] text-3xl font-bold tracking-tight text-slate-950 sm:text-4xl">Simple tools for a smoother classroom routine.</h2>
        </div>
        <div class="mt-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <?php foreach ([
                ['◷', 'Fast attendance', 'Record attendance in a clear, focused daily workflow.', 'bg-blue-50 text-blue-600'],
                ['▤', 'Multiple sections', 'Keep your classes, subjects, and schedules organized.', 'bg-violet-50 text-violet-600'],
                ['▥', 'Attendance summary', 'Review attendance patterns across days and sections.', 'bg-emerald-50 text-emerald-600'],
                ['◇', 'Announcements', 'Keep up with important updates from your administrator.', 'bg-amber-50 text-amber-600'],
            ] as [$icon, $title, $description, $tone]): ?>
                <article class="group rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-soft">
                    <span class="grid h-11 w-11 place-items-center rounded-xl <?= escape($tone) ?> text-xl"><?= escape($icon) ?></span>
                    <h3 class="mt-5 text-base font-bold text-slate-900"><?= escape($title) ?></h3>
                    <p class="mt-2 text-sm leading-6 text-slate-500"><?= escape($description) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section id="about" class="bg-white">
    <div class="mx-auto max-w-3xl px-5 py-16 text-center sm:px-8 sm:py-20">
        <span class="text-xs font-bold uppercase tracking-[.18em] text-blue-600">About Attendly</span>
        <h2 class="mt-3 font-[Manrope] text-2xl font-bold tracking-tight text-slate-950 sm:text-3xl">Built around the work teachers do every day.</h2>
        <p class="mt-4 text-sm leading-7 text-slate-600 sm:text-base">Attendly gives each teacher a private place to manage their own classes and attendance. Administrators share account support and announcements, while teachers stay in control of their records.</p>
    </div>
</section>

<footer class="bg-slate-950 text-white">
    <div class="mx-auto flex max-w-7xl flex-col gap-5 px-5 py-8 sm:px-8 md:flex-row md:items-center md:justify-between">
        <?= View::component('brand') ?>
        <p class="text-sm text-slate-400">A clearer attendance routine starts here.</p>
        <p class="text-xs text-slate-500">&copy; <?= date('Y') ?> Teacher Attendance Tracking System</p>
    </div>
</footer>
