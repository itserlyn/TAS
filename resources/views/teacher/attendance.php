<?php
/**
 * Marks or updates today's attendance for a single student.
 */
$pageTitle = 'Student attendance';
$activePage = 'attendance';
$summary = $summary ?? ['Present' => 0, 'Absent' => 0, 'Late' => 0];
$errors = $errors ?? [];
$attendanceAllowed = $attendanceAllowed ?? false;
$attendanceLocked = (bool) ($attendanceLocked ?? false);
$absenceMonitor = $absenceMonitor ?? ['status' => 'Green', 'tone' => 'bg-green-50 text-green-700 border-green-200', 'warning' => ''];
$statuses = ['Present', 'Absent', 'Late'];
$selectedStatus = old('status', $student['attendance_status'] ?? '');
?>
<a href="<?= escape(url('/teacher/sections/' . $student['section_id'])) ?>" class="inline-flex items-center gap-2 text-xs font-semibold text-slate-500 hover:text-blue-600">← Back to <?= escape($student['section_name']) ?></a>
<div class="mt-3 flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
    <div>
        <p class="text-xs font-semibold uppercase tracking-wide text-blue-600"><?= escape(date('l, F j, Y')) ?></p>
        <h1 class="page-heading mt-1">Attendance</h1>
        <p class="page-description"><?= escape($student['grade_level']) ?> · <?= escape($student['section_name']) ?> · <?= escape($student['subject']) ?></p>
    </div>
    <div class="flex flex-wrap items-center gap-2">
        <?php
        $currentStatusTone = match ($student['attendance_status']) {
            'Present' => 'status-present',
            'Absent' => 'status-absent',
            'Late' => 'status-late',
            default => 'status-unrecorded',
        };
        ?>
        <span class="status-badge <?= escape($currentStatusTone) ?>"><?= $student['attendance_status'] !== null ? escape($student['attendance_status']) : 'Not recorded' ?></span>
        <span class="status-badge <?= escape($absenceMonitor['tone']) ?>"><?= escape((string) $student['absence_count']) ?>/10 · <?= escape($absenceMonitor['status']) ?></span>
        <a class="btn-secondary py-1.5" href="<?= escape(url('/teacher/students/' . $student['id'] . '/attendance/history')) ?>">View history</a>
    </div>
</div>
<section class="surface-card mt-4 p-4">
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div><p class="info-label">Student ID / LRN</p><p class="mt-1 break-all text-sm font-semibold text-slate-800"><?= escape(trim((string) ($student['student_lrn'] ?? '')) ?: 'Not assigned') ?></p></div>
        <div><p class="info-label">Selected section</p><p class="mt-1 text-sm font-semibold text-slate-800"><?= escape($student['section_name']) ?></p></div>
        <div><p class="info-label">Class schedule</p><p class="mt-1 text-sm font-semibold text-slate-800"><?= escape(str_replace(',', ', ', $student['day_of_week'])) ?> · <?= escape(substr($student['start_time'] ?? '', 0, 5)) ?>–<?= escape(substr($student['end_time'] ?? '', 0, 5)) ?></p></div>
        <div><p class="info-label">Class duration</p><p class="mt-1 text-sm font-semibold text-slate-800"><?= escape(date('M j, Y', strtotime($student['start_date']))) ?> – <?= escape(date('M j, Y', strtotime($student['end_date']))) ?></p></div>
    </div>
</section>
<?php if ($absenceMonitor['warning'] !== ''): ?>
    <section class="mt-4 rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-800" role="alert">
        <p class="font-semibold"><?= escape($absenceMonitor['warning']) ?>.</p>
        <p class="mt-1"><?= $attendanceLocked ? 'Attendance will remain locked until all announcements are read.' : 'Attendance can still be recorded for this student.' ?></p>
    </section>
<?php endif; ?>
<?php if ($attendanceLocked): ?>
    <section class="mt-4 rounded-lg border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900" role="alert">
        <p class="font-semibold">Attendance is locked until you read all announcements.</p>
        <p class="mt-1">No attendance records will be added, changed, or deleted until every announcement is marked as read.</p>
        <a class="mt-2 inline-flex font-semibold text-amber-950 underline hover:text-amber-700" href="<?= escape(url('/teacher/announcements')) ?>">Go to Announcements</a>
    </section>
<?php endif; ?>
<section class="mt-4 grid grid-cols-3 gap-3" aria-label="Today's attendance totals">
    <?php foreach ([
        ['Present', 'bg-green-50 text-green-700'],
        ['Absent', 'bg-red-50 text-red-700'],
        ['Late', 'bg-amber-50 text-amber-700'],
    ] as [$status, $tone]): ?>
        <article class="surface-card p-3"><p class="text-xs text-slate-500"><?= escape($status) ?></p><p class="mt-1 font-[Manrope] text-xl font-extrabold <?= escape($tone) ?>"><?= escape((string) $summary[$status]) ?></p></article>
    <?php endforeach; ?>
</section>
<?php if (!$attendanceAllowed): ?>
    <section class="mt-4 rounded-lg border border-amber-200 bg-amber-50 p-3 text-sm text-amber-900" role="alert">
        <p class="font-semibold">Attendance is unavailable today.</p>
        <p class="mt-1">This class is scheduled on <?= escape(str_replace(',', ', ', $student['day_of_week'])) ?> from <?= escape(date('M j, Y', strtotime($student['start_date']))) ?> through <?= escape(date('M j, Y', strtotime($student['end_date']))) ?>.</p>
    </section>
<?php endif; ?>
<?php if ($attendanceAllowed && !$attendanceLocked): ?>
<section class="surface-card mt-4 max-w-3xl p-4 sm:p-5">
    <div><h2 class="font-[Manrope] text-base font-bold text-slate-900"><?= escape($student['name']) ?></h2><p class="mt-0.5 text-xs text-slate-500">Choose one attendance status for today.</p></div>
    <form class="mt-4 space-y-4" action="<?= escape(url('/teacher/students/' . $student['id'] . '/attendance')) ?>" method="post">
        <input type="hidden" name="_token" value="<?= escape(csrf_token()) ?>">
        <?php if (isset($errors['status'][0])): ?><p class="rounded-xl border border-red-200 bg-red-50 p-3 text-sm text-red-700" role="alert"><?= escape($errors['status'][0]) ?></p><?php endif; ?>
        <fieldset>
            <legend class="field-label">Attendance status</legend>
            <div class="grid gap-2 sm:grid-cols-3">
                <?php foreach ($statuses as $status): ?>
                    <?php
                    $tone = match ($status) {
                        'Present' => 'peer-checked:border-green-400 peer-checked:bg-green-50 peer-checked:text-green-800',
                        'Absent' => 'peer-checked:border-red-400 peer-checked:bg-red-50 peer-checked:text-red-800',
                        default => 'peer-checked:border-amber-400 peer-checked:bg-amber-50 peer-checked:text-amber-800',
                    };
                    ?>
                    <label class="cursor-pointer">
                        <input class="peer sr-only" type="radio" name="status" value="<?= escape($status) ?>" <?= $selectedStatus === $status ? 'checked' : '' ?> required>
                        <span class="flex items-center justify-between rounded-lg border border-slate-200 bg-white p-3 text-sm font-semibold text-slate-600 transition hover:border-slate-300 <?= escape($tone) ?>">
                            <?= escape($status) ?><span class="grid h-5 w-5 place-items-center rounded-full border border-current text-xs">✓</span>
                        </span>
                    </label>
                <?php endforeach; ?>
            </div>
        </fieldset>
        <div class="flex flex-col-reverse justify-end gap-2 border-t border-slate-100 pt-4 sm:flex-row">
            <a href="<?= escape(url('/teacher/sections/' . $student['section_id'])) ?>" class="btn-secondary">Cancel</a>
            <button type="submit" class="btn-primary" data-disable-on-submit">
                <span data-button-label><?= $student['attendance_status'] !== null ? 'Update attendance' : 'Save attendance' ?></span>
                <span class="hidden" data-button-loading><span class="inline-block h-4 w-4 animate-spin rounded-full border-2 border-white/40 border-t-white"></span> Saving…</span>
            </button>
        </div>
    </form>
</section>
<?php endif; ?>
<?php if ($student['attendance_status'] !== null && $attendanceAllowed && !$attendanceLocked): ?>
<section class="mt-4 max-w-3xl">
    <form action="<?= escape(url('/teacher/students/' . $student['id'] . '/attendance')) ?>" method="post" data-confirm-message="Delete this student's attendance record for today?">
        <input type="hidden" name="_token" value="<?= escape(csrf_token()) ?>">
        <input type="hidden" name="_method" value="DELETE">
        <button type="submit" class="btn-danger">Delete today's attendance</button>
    </form>
</section>
<?php endif; ?>
