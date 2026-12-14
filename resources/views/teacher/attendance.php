<?php
/**
 * Marks or updates today's attendance for a single student.
 */
$pageTitle = 'Student attendance';
$activePage = 'attendance';
$summary = $summary ?? ['Present' => 0, 'Late' => 0, 'Absent' => 0, 'Excused Absence' => 0];
$errors = $errors ?? [];
$statuses = ['Present', 'Late', 'Absent', 'Excused Absence'];
$selectedStatus = old('status', $student['attendance_status'] ?? '');
?>
<a href="<?= escape(url('/teacher/sections/' . $student['section_id'])) ?>" class="inline-flex items-center gap-2 text-sm font-medium text-slate-500 hover:text-blue-600">← Back to <?= escape($student['section_name']) ?></a>
<div class="mt-4 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
    <div><p class="text-sm text-slate-500"><?= escape(date('l, F j, Y')) ?> · <?= escape($student['grade_level']) ?> · <?= escape($student['section_name']) ?></p><h1 class="mt-1 font-[Manrope] text-3xl font-extrabold tracking-tight text-slate-950">Attendance</h1><p class="mt-2 text-sm text-slate-500"><?= escape($student['name']) ?> · <?= escape($student['subject']) ?></p></div>
    <span class="rounded-full bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-600"><?= $student['attendance_status'] !== null ? 'Current status: ' . escape($student['attendance_status']) : 'Not recorded today' ?></span>
</div>
<section class="mt-6 grid gap-3 sm:grid-cols-2 xl:grid-cols-4" aria-label="Today's attendance totals">
    <?php foreach ([
        ['Present', 'bg-green-50 text-green-700'],
        ['Late', 'bg-amber-50 text-amber-700'],
        ['Absent', 'bg-red-50 text-red-700'],
        ['Excused Absence', 'bg-violet-50 text-violet-700'],
    ] as [$status, $tone]): ?>
        <article class="surface-card p-4"><p class="text-xs text-slate-500"><?= escape($status) ?></p><p class="mt-2 font-[Manrope] text-2xl font-extrabold <?= escape($tone) ?>"><?= escape((string) $summary[$status]) ?></p></article>
    <?php endforeach; ?>
</section>
<section class="surface-card mt-6 max-w-3xl p-5 sm:p-8">
    <div><h2 class="font-[Manrope] text-lg font-bold text-slate-900"><?= escape($student['name']) ?></h2><p class="mt-1 text-sm text-slate-500">Choose one attendance status for today.</p></div>
    <form class="mt-6 space-y-5" action="<?= escape(url('/teacher/students/' . $student['id'] . '/attendance')) ?>" method="post">
        <input type="hidden" name="_token" value="<?= escape(csrf_token()) ?>">
        <?php if (isset($errors['status'][0])): ?><p class="rounded-xl border border-red-200 bg-red-50 p-3 text-sm text-red-700" role="alert"><?= escape($errors['status'][0]) ?></p><?php endif; ?>
        <fieldset>
            <legend class="field-label">Attendance status</legend>
            <div class="grid gap-3 sm:grid-cols-2">
                <?php foreach ($statuses as $status): ?>
                    <?php
                    $tone = match ($status) {
                        'Present' => 'peer-checked:border-green-400 peer-checked:bg-green-50 peer-checked:text-green-800',
                        'Late' => 'peer-checked:border-amber-400 peer-checked:bg-amber-50 peer-checked:text-amber-800',
                        'Absent' => 'peer-checked:border-red-400 peer-checked:bg-red-50 peer-checked:text-red-800',
                        default => 'peer-checked:border-violet-400 peer-checked:bg-violet-50 peer-checked:text-violet-800',
                    };
                    ?>
                    <label class="cursor-pointer">
                        <input class="peer sr-only" type="radio" name="status" value="<?= escape($status) ?>" <?= $selectedStatus === $status ? 'checked' : '' ?> required>
                        <span class="flex items-center justify-between rounded-xl border border-slate-200 bg-white p-4 text-sm font-semibold text-slate-600 transition hover:border-slate-300 <?= escape($tone) ?>">
                            <?= escape($status) ?><span class="grid h-5 w-5 place-items-center rounded-full border border-current text-xs">✓</span>
                        </span>
                    </label>
                <?php endforeach; ?>
            </div>
        </fieldset>
        <div class="flex flex-col-reverse justify-end gap-3 border-t border-slate-100 pt-5 sm:flex-row">
            <a href="<?= escape(url('/teacher/sections/' . $student['section_id'])) ?>" class="btn-secondary">Cancel</a>
            <button type="submit" class="btn-primary" data-disable-on-submit">
                <span data-button-label><?= $student['attendance_status'] !== null ? 'Update attendance' : 'Save attendance' ?></span>
                <span class="hidden" data-button-loading><span class="inline-block h-4 w-4 animate-spin rounded-full border-2 border-white/40 border-t-white"></span> Saving…</span>
            </button>
        </div>
    </form>
</section>
