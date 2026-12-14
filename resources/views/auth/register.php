<?php
/**
 * UI-only teacher registration template; account creation is implemented in a later phase.
 */
$errors = $errors ?? [];
?>
<section class="surface-card p-6 sm:p-9">
    <div class="text-center">
        <span class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-blue-50 text-xl text-blue-600">✦</span>
        <p class="mt-5 text-xs font-bold uppercase tracking-[.16em] text-blue-600">Your teaching workspace</p>
        <h1 class="mt-2 font-[Manrope] text-2xl font-extrabold tracking-tight text-slate-950">Create your account</h1>
        <p class="mt-2 text-sm text-slate-500">A few details and you're ready to get organized.</p>
    </div>
    <form class="mt-7 space-y-4" action="<?= escape(url('/register')) ?>" method="post" data-validate-form>
        <input type="hidden" name="_token" value="<?= escape(csrf_token()) ?>">
        <div class="grid gap-4 sm:grid-cols-2">
            <div><label class="field-label" for="first_name">First name</label><input class="field-control" id="first_name" name="first_name" autocomplete="given-name" value="<?= escape(old('first_name')) ?>" required></div>
            <div><label class="field-label" for="middle_name">Middle name <span class="font-normal text-slate-400">(optional)</span></label><input class="field-control" id="middle_name" name="middle_name" autocomplete="additional-name" value="<?= escape(old('middle_name')) ?>"></div>
            <div><label class="field-label" for="last_name">Last name</label><input class="field-control" id="last_name" name="last_name" autocomplete="family-name" value="<?= escape(old('last_name')) ?>" required></div>
            <div><label class="field-label" for="contact_number">Contact number <span class="font-normal text-slate-400">(optional)</span></label><input class="field-control" id="contact_number" name="contact_number" type="tel" autocomplete="tel" value="<?= escape(old('contact_number')) ?>" placeholder="+1 (555) 000-0000"></div>
        </div>
        <div><label class="field-label" for="email">Email address</label><input class="field-control" id="email" name="email" type="email" autocomplete="email" value="<?= escape(old('email')) ?>" placeholder="you@school.edu" required><?php if (isset($errors['email'])): ?><p class="mt-1.5 text-xs text-red-600"><?= escape($errors['email'][0]) ?></p><?php endif; ?></div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div><label class="field-label" for="password">Password</label><input class="field-control" id="password" name="password" type="password" autocomplete="new-password" minlength="8" required><p class="mt-1.5 text-xs text-slate-400">Use at least 8 characters.</p></div>
            <div><label class="field-label" for="password_confirmation">Confirm password</label><input class="field-control" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required data-confirm-password="password"><p class="mt-1.5 hidden text-xs text-red-600" data-confirm-error>Passwords do not match.</p></div>
        </div>
        <label class="flex items-start gap-2.5 pt-1 text-xs leading-5 text-slate-500">
            <input class="mt-0.5 h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500" type="checkbox" required>
            <span>I agree to use this workspace responsibly and keep student information private.</span>
        </label>
        <button class="btn-primary w-full py-3" type="submit" data-disable-on-submit>
            <span data-button-label>Create account</span>
            <span class="hidden" data-button-loading><span class="inline-block h-4 w-4 animate-spin rounded-full border-2 border-white/40 border-t-white"></span> Creating account…</span>
        </button>
    </form>
    <p class="mt-6 text-center text-sm text-slate-500">Already have an account? <a href="<?= escape(url('/login')) ?>" class="font-semibold text-blue-600 hover:text-blue-700">Sign in</a></p>
</section>
