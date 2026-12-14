<?php
/**
 * Collects the schedule and identification details for a new teacher-owned section.
 */
$pageTitle = 'Create section';
$activePage = 'sections';
$errors = $errors ?? [];
$days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
$fieldError = static fn (string $field): string => isset($errors[$field][0]) ? (string) $errors[$field][0] : '';
?>
<a href="<?= escape(url('/teacher/dashboard')) ?>" class="inline-flex items-center gap-2 text-sm font-medium text-slate-500 hover:text-blue-600">← Back to dashboard</a>
<div class="mt-4"><p class="text-sm text-slate-500">Build your class workspace</p><h1 class="mt-1 font-[Manrope] text-3xl font-extrabold tracking-tight text-slate-950">Create section</h1><p class="mt-2 text-sm text-slate-500">Add the class details and weekly schedule.</p></div>
<section class="surface-card mt-6 max-w-3xl p-5 sm:p-8">
    <form class="space-y-5" action="<?= escape(url('/teacher/sections')) ?>" method="post" novalidate>
        <input type="hidden" name="_token" value="<?= escape(csrf_token()) ?>">
        <?php if (isset($errors['_form'][0])): ?>
            <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert"><?= escape($errors['_form'][0]) ?></div>
        <?php endif; ?>
        <div class="grid gap-5 sm:grid-cols-2">
            <?php foreach ([
                ['grade_level', 'Grade Level', 'text', 'e.g. Grade 8', 30],
                ['section_name', 'Section Name', 'text', 'Enter a section name', 100],
                ['subject', 'Subject', 'text', 'Enter a subject', 150],
            ] as [$field, $label, $type, $placeholder, $maxLength]): ?>
                <div class="<?= $field === 'subject' ? 'sm:col-span-2' : '' ?>">
                    <label class="field-label" for="<?= escape($field) ?>"><?= escape($label) ?></label>
                    <input class="field-control <?= $fieldError($field) !== '' ? 'border-red-400 focus:border-red-500 focus:ring-red-100' : '' ?>" id="<?= escape($field) ?>" name="<?= escape($field) ?>" type="<?= escape($type) ?>" value="<?= escape(old($field)) ?>" placeholder="<?= escape($placeholder) ?>" maxlength="<?= escape((string) $maxLength) ?>" required aria-invalid="<?= $fieldError($field) !== '' ? 'true' : 'false' ?>" <?= $fieldError($field) !== '' ? 'aria-describedby="' . escape($field) . '-error"' : '' ?>>
                    <?php if ($fieldError($field) !== ''): ?><p class="mt-1.5 text-xs text-red-600" id="<?= escape($field) ?>-error"><?= escape($fieldError($field)) ?></p><?php endif; ?>
                </div>
            <?php endforeach; ?>
            <div>
                <label class="field-label" for="day_of_week">Day of the Week</label>
                <select class="field-control <?= $fieldError('day_of_week') !== '' ? 'border-red-400 focus:border-red-500 focus:ring-red-100' : '' ?>" id="day_of_week" name="day_of_week" required aria-invalid="<?= $fieldError('day_of_week') !== '' ? 'true' : 'false' ?>" <?= $fieldError('day_of_week') !== '' ? 'aria-describedby="day_of_week-error"' : '' ?>>
                    <option value="">Select a day</option>
                    <?php foreach ($days as $day): ?><option value="<?= escape($day) ?>" <?= old('day_of_week') === $day ? 'selected' : '' ?>><?= escape($day) ?></option><?php endforeach; ?>
                </select>
                <?php if ($fieldError('day_of_week') !== ''): ?><p class="mt-1.5 text-xs text-red-600" id="day_of_week-error"><?= escape($fieldError('day_of_week')) ?></p><?php endif; ?>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <?php foreach (['start_time' => 'Start Time', 'end_time' => 'End Time'] as $field => $label): ?>
                    <div>
                        <label class="field-label" for="<?= escape($field) ?>"><?= escape($label) ?></label>
                        <input class="field-control <?= $fieldError($field) !== '' ? 'border-red-400 focus:border-red-500 focus:ring-red-100' : '' ?>" id="<?= escape($field) ?>" name="<?= escape($field) ?>" type="time" value="<?= escape(old($field)) ?>" required aria-invalid="<?= $fieldError($field) !== '' ? 'true' : 'false' ?>" <?= $fieldError($field) !== '' ? 'aria-describedby="' . escape($field) . '-error"' : '' ?>>
                        <?php if ($fieldError($field) !== ''): ?><p class="mt-1.5 text-xs text-red-600" id="<?= escape($field) ?>-error"><?= escape($fieldError($field)) ?></p><?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="flex flex-col-reverse justify-end gap-3 border-t border-slate-100 pt-5 sm:flex-row">
            <a href="<?= escape(url('/teacher/dashboard')) ?>" class="btn-secondary">Cancel</a>
            <button type="submit" class="btn-primary" data-disable-on-submit>
                <span data-button-label>Create section</span>
                <span class="hidden" data-button-loading><span class="inline-block h-4 w-4 animate-spin rounded-full border-2 border-white/40 border-t-white"></span> Saving…</span>
            </button>
        </div>
    </form>
</section>
