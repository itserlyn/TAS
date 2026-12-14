<?php
/**
 * Sign-in form for teacher and administrator accounts.
 */
$errors = $errors ?? [];
?>
<section class="surface-card p-6 sm:p-9">
    <div class="text-center">
        <span class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-blue-50 text-xl text-blue-600">↗</span>
        <p class="mt-5 text-xs font-bold uppercase tracking-[.16em] text-blue-600">Welcome back</p>
        <h1 class="mt-2 font-[Manrope] text-2xl font-extrabold tracking-tight text-slate-950">Sign in to your account</h1>
        <p class="mt-2 text-sm text-slate-500">Pick up where your teaching day left off.</p>
    </div>
    <form class="mt-8 space-y-5" action="<?= escape(url('/login')) ?>" method="post">
        <input type="hidden" name="_token" value="<?= escape(csrf_token()) ?>">
        <div>
            <label class="field-label" for="email">Email address</label>
            <input class="field-control" id="email" name="email" type="email" autocomplete="email" value="<?= escape(old('email')) ?>" placeholder="you@school.edu" required>
            <?php if (isset($errors['email'])): ?><p class="mt-1.5 text-xs text-red-600"><?= escape($errors['email'][0]) ?></p><?php endif; ?>
        </div>
        <div>
            <div class="mb-1.5 flex items-center justify-between">
                <label class="field-label mb-0" for="password">Password</label>
                <a class="text-xs font-semibold text-blue-600 hover:text-blue-700" href="<?= escape(url('/forgot-password')) ?>">Forgot password?</a>
            </div>
            <div class="relative">
                <input class="field-control pr-16" id="password" name="password" type="password" autocomplete="current-password" placeholder="Enter your password" required>
                <button class="absolute inset-y-0 right-3 text-xs font-semibold text-slate-500 hover:text-slate-800" type="button" data-password-toggle="password">Show</button>
            </div>
            <?php if (isset($errors['password'])): ?><p class="mt-1.5 text-xs text-red-600"><?= escape($errors['password'][0]) ?></p><?php endif; ?>
        </div>
        <button class="btn-primary w-full py-3" type="submit" data-disable-on-submit>
            <span data-button-label>Sign in</span>
            <span class="hidden" data-button-loading><span class="inline-block h-4 w-4 animate-spin rounded-full border-2 border-white/40 border-t-white"></span> Signing in…</span>
        </button>
    </form>
    <p class="mt-7 text-center text-sm text-slate-500">New to Attendly? <a href="<?= escape(url('/register')) ?>" class="font-semibold text-blue-600 hover:text-blue-700">Create an account</a></p>
</section>
