<?php
/**
 * Collects student details for the section currently open by the teacher.
 */
$pageTitle = $pageTitle ?? 'Add student';
$activePage = 'sections';
$errors = $errors ?? [];
$isEditing = isset($student['id']);
$basePath = '/teacher/sections/' . $section['id'] . '/students';
$fields = [
    'student_lrn' => 'Student ID / LRN',
    'first_name' => 'First Name',
    'middle_name' => 'Middle Name (Optional)',
    'last_name' => 'Last Name',
    'sex' => 'Sex',
    'age' => 'Age',
    'contact_number' => 'Contact Number',
];
$fieldError = static fn (string $field): string => isset($errors[$field][0]) ? (string) $errors[$field][0] : '';
?>
<a href="<?= escape(url('/teacher/sections/' . $section['id'])) ?>" class="inline-flex items-center gap-2 text-sm font-medium text-slate-500 hover:text-blue-600">← <?= escape($section['section_name']) ?></a>
<div class="mt-4"><p class="text-sm text-slate-500"><?= escape($section['grade_level']) ?> · <?= escape($section['subject']) ?></p><h1 class="mt-1 font-[Manrope] text-3xl font-extrabold tracking-tight text-slate-950"><?= escape($pageTitle) ?></h1><p class="mt-2 text-sm text-slate-500">The student will be added to this section.</p></div>
<section class="surface-card mt-6 max-w-3xl p-5 sm:p-8">
    <form class="space-y-5" action="<?= escape(url($isEditing ? $basePath . '/' . $student['id'] : $basePath)) ?>" method="post" data-disable-on-submit>
        <input type="hidden" name="_token" value="<?= escape(csrf_token()) ?>">
        <?php if ($isEditing): ?><input type="hidden" name="_method" value="PUT"><?php endif; ?>
        <?php if (isset($errors['_form'][0])): ?><div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert"><?= escape($errors['_form'][0]) ?></div><?php endif; ?>
        <div class="grid gap-5 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label class="field-label" for="student_lrn"><?= escape($fields['student_lrn']) ?></label>
                <input
                    class="field-control <?= $fieldError('student_lrn') !== '' ? 'border-red-400 focus:border-red-500 focus:ring-red-100' : '' ?>"
                    id="student_lrn"
                    name="student_lrn"
                    type="text"
                    value="<?= escape(old('student_lrn', $student['student_lrn'] ?? '')) ?>"
                    maxlength="50"
                    pattern="[A-Za-z0-9]+(-[A-Za-z0-9]+)*"
                    title="Use letters and numbers, with single hyphens between groups."
                    autocomplete="off"
                    required
                    data-student-lrn
                    aria-invalid="<?= $fieldError('student_lrn') !== '' ? 'true' : 'false' ?>"
                    <?= $fieldError('student_lrn') !== '' ? 'aria-describedby="student_lrn-error"' : '' ?>
                >
                <?php if ($fieldError('student_lrn') !== ''): ?><p class="mt-1.5 text-xs text-red-600" id="student_lrn-error"><?= escape($fieldError('student_lrn')) ?></p><?php endif; ?>
            </div>
            <?php foreach (['first_name', 'middle_name', 'last_name'] as $field): ?>
                <div>
                    <label class="field-label" for="<?= escape($field) ?>"><?= escape($fields[$field]) ?></label>
                    <input class="field-control <?= $fieldError($field) !== '' ? 'border-red-400 focus:border-red-500 focus:ring-red-100' : '' ?>" id="<?= escape($field) ?>" name="<?= escape($field) ?>" value="<?= escape(old($field, $student[$field] ?? '')) ?>" maxlength="100" <?= $field !== 'middle_name' ? 'required' : '' ?> aria-invalid="<?= $fieldError($field) !== '' ? 'true' : 'false' ?>">
                    <?php if ($fieldError($field) !== ''): ?><p class="mt-1.5 text-xs text-red-600"><?= escape($fieldError($field)) ?></p><?php endif; ?>
                </div>
            <?php endforeach; ?>
            <div>
                <label class="field-label" for="sex"><?= escape($fields['sex']) ?></label>
                <select class="field-control <?= $fieldError('sex') !== '' ? 'border-red-400 focus:border-red-500 focus:ring-red-100' : '' ?>" id="sex" name="sex" required aria-invalid="<?= $fieldError('sex') !== '' ? 'true' : 'false' ?>">
                    <option value="">Choose one</option>
                    <?php foreach (['Male', 'Female'] as $sex): ?><option value="<?= escape($sex) ?>" <?= old('sex', $student['sex'] ?? '') === $sex ? 'selected' : '' ?>><?= escape($sex) ?></option><?php endforeach; ?>
                </select>
                <?php if ($fieldError('sex') !== ''): ?><p class="mt-1.5 text-xs text-red-600"><?= escape($fieldError('sex')) ?></p><?php endif; ?>
            </div>
            <div>
                <label class="field-label" for="age"><?= escape($fields['age']) ?></label>
                <input class="field-control <?= $fieldError('age') !== '' ? 'border-red-400 focus:border-red-500 focus:ring-red-100' : '' ?>" id="age" name="age" type="number" min="1" max="255" value="<?= escape(old('age', $student['age'] ?? '')) ?>" required aria-invalid="<?= $fieldError('age') !== '' ? 'true' : 'false' ?>">
                <?php if ($fieldError('age') !== ''): ?><p class="mt-1.5 text-xs text-red-600"><?= escape($fieldError('age')) ?></p><?php endif; ?>
            </div>
            <div>
                <label class="field-label" for="contact_number"><?= escape($fields['contact_number']) ?></label>
                <input class="field-control <?= $fieldError('contact_number') !== '' ? 'border-red-400 focus:border-red-500 focus:ring-red-100' : '' ?>" id="contact_number" name="contact_number" type="tel" maxlength="20" value="<?= escape(old('contact_number', $student['contact_number'] ?? '')) ?>" required aria-invalid="<?= $fieldError('contact_number') !== '' ? 'true' : 'false' ?>">
                <?php if ($fieldError('contact_number') !== ''): ?><p class="mt-1.5 text-xs text-red-600"><?= escape($fieldError('contact_number')) ?></p><?php endif; ?>
            </div>
        </div>
        <div class="flex flex-col-reverse justify-end gap-3 border-t border-slate-100 pt-5 sm:flex-row">
            <a href="<?= escape(url('/teacher/sections/' . $section['id'])) ?>" class="btn-secondary">Cancel</a>
            <button type="submit" class="btn-primary">
                <span data-button-label><?= $isEditing ? 'Save changes' : 'Add student' ?></span>
                <span class="hidden" data-button-loading><span class="inline-block h-4 w-4 animate-spin rounded-full border-2 border-white/40 border-t-white"></span> Saving…</span>
            </button>
        </div>
    </form>
</section>
