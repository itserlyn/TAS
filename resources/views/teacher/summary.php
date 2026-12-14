<?php
/**
 * Presents attendance totals aggregated from the signed-in teacher's records.
 */
use App\Core\View;

$pageTitle = 'Attendance summary';
$activePage = 'summary';
$summary = $summary ?? ['Present' => 0, 'Late' => 0, 'Absent' => 0, 'Excused Absence' => 0];
$totalRecords = array_sum($summary);
?>
<div><p class="text-sm text-slate-500">Attendance information for your sections</p><h1 class="mt-1 font-[Manrope] text-3xl font-extrabold tracking-tight text-slate-950">Attendance summary</h1><p class="mt-2 text-sm text-slate-500">Totals from your recorded attendance.</p></div>
<?php if ($totalRecords === 0): ?>
    <section class="surface-card mt-7 p-6 sm:p-8">
        <?= View::component('empty-state', ['title' => 'No attendance records', 'message' => 'Summary totals will appear after attendance has been recorded for your students.']) ?>
    </section>
<?php else: ?>
    <section class="mt-7 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <?php foreach ([
            ['Present', $summary['Present'], 'bg-green-50 text-green-700'],
            ['Late', $summary['Late'], 'bg-amber-50 text-amber-700'],
            ['Absent', $summary['Absent'], 'bg-red-50 text-red-700'],
            ['Excused absence', $summary['Excused Absence'], 'bg-violet-50 text-violet-700'],
        ] as [$label, $count, $tone]): ?>
            <article class="surface-card p-5"><p class="text-sm font-medium text-slate-500"><?= escape($label) ?></p><p class="mt-4 font-[Manrope] text-3xl font-extrabold text-slate-950"><?= escape((string) $count) ?></p><p class="mt-1 text-xs text-slate-500">attendance records</p></article>
        <?php endforeach; ?>
    </section>
<?php endif; ?>
