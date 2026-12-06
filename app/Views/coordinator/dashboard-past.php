<?php

$title = 'Historical Performance Dashboard';
$activePage = 'dashboard-past';
require_once __DIR__ . '/../layouts/coordinator-header.php';

$escape = static fn($value): string => htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
$number = static fn($value, int $decimals = 0): string => number_format((float)($value ?? 0), $decimals);
$percent = static fn($value): string => number_format((float)($value ?? 0), 1) . '%';

$pastPeriods = $pastPeriods ?? [];
$selectedPeriod = $selectedPeriod ?? null;
$stats = array_merge([
    'eligible_students' => 0, 'registered_students' => 0, 'registered_projects' => 0,
    'completed_projects' => 0, 'passed_projects' => 0, 'failed_projects' => 0,
    'withdrawn_projects' => 0, 'incomplete_projects' => 0, 'unrecorded_results' => 0,
    'average_mark' => null, 'completion_rate' => 0, 'pass_rate' => 0,
    'on_time_submissions' => 0, 'late_submissions' => 0, 'submission_count' => 0,
], $historicalStats ?? []);

$outcomes = $outcomeDistribution ?? [];
$yearComparison = $yearComparison ?? [];
$milestones = $milestoneAnalysis ?? [];
$submission = array_merge(['total' => 0, 'on_time' => 0, 'late' => 0, 'late_rate' => 0, 'approved' => 0, 'revision_requested' => 0], $submissionAnalysis ?? []);
$supervisors = $supervisorAnalysis ?? [];
$students = $studentPerformance ?? [];
$attention = $attentionStudents ?? [];
$insights = $historicalInsights ?? [];

$periodId = (int)($selectedPeriod['period_id'] ?? 0);
$periodName = $selectedPeriod['name'] ?? 'Select an academic year';
$hasPeriod = $periodId > 0;

$chartData = [
    'outcomes' => array_values($outcomes),
    'years' => array_values($yearComparison),
    'milestones' => array_values($milestones),
    'students' => array_values($students),
];
?>

<style>
/* Styles are scoped to this dashboard to avoid changing the existing RPMS theme. */
.past-dashboard{--pd-ink:#172033;--pd-muted:#64748b;--pd-line:#e5eaf1;--pd-soft:#f6f8fb;--pd-blue:#3157d5;--pd-green:#16845b;--pd-red:#c74747;--pd-amber:#b7791f;color:var(--pd-ink)}
.past-dashboard *{box-sizing:border-box}.pd-head{display:flex;justify-content:space-between;align-items:flex-start;gap:20px;margin-bottom:24px;flex-wrap:wrap}.pd-eyebrow{font-size:12px;text-transform:uppercase;letter-spacing:.12em;color:var(--pd-blue);font-weight:800;margin:0 0 7px}.pd-head h1{font-size:clamp(25px,3vw,34px);line-height:1.15;margin:0 0 8px}.pd-lede{color:var(--pd-muted);margin:0;max-width:720px}.pd-filter{display:flex;align-items:end;gap:10px;background:#fff;border:1px solid var(--pd-line);padding:12px;border-radius:13px;box-shadow:0 4px 18px #17203308}.pd-filter label{display:block;font-size:11px;font-weight:800;color:var(--pd-muted);margin-bottom:5px}.pd-filter select{min-width:175px;padding:10px 12px;border:1px solid #d6deea;border-radius:8px;background:#fff;color:var(--pd-ink);font:inherit}.pd-filter button{border:0;border-radius:8px;padding:11px 15px;background:var(--pd-blue);color:#fff;font-weight:700;cursor:pointer}.pd-section{margin:25px 0}.pd-section-head{display:flex;justify-content:space-between;align-items:end;gap:12px;margin-bottom:13px}.pd-section-head h2{font-size:18px;margin:0 0 4px}.pd-section-head p{font-size:13px;color:var(--pd-muted);margin:0}.pd-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:13px}.pd-kpi{background:#fff;border:1px solid var(--pd-line);border-radius:13px;padding:17px;min-height:124px;box-shadow:0 5px 18px #17203307;position:relative;overflow:hidden}.pd-kpi:after{content:"";position:absolute;width:4px;left:0;top:0;bottom:0;background:var(--accent,var(--pd-blue))}.pd-kpi-label{font-size:12px;color:var(--pd-muted);font-weight:700}.pd-kpi-value{font-size:29px;font-weight:800;letter-spacing:-.04em;margin:9px 0 5px;line-height:1}.pd-kpi-note{font-size:11px;color:var(--pd-muted);line-height:1.4}.pd-layout{display:grid;grid-template-columns:repeat(12,minmax(0,1fr));gap:15px}.pd-card{background:#fff;border:1px solid var(--pd-line);border-radius:13px;padding:17px;box-shadow:0 5px 18px #17203307;min-width:0}.pd-span-4{grid-column:span 4}.pd-span-5{grid-column:span 5}.pd-span-6{grid-column:span 6}.pd-span-7{grid-column:span 7}.pd-span-8{grid-column:span 8}.pd-span-12{grid-column:span 12}.pd-card h3{font-size:15px;margin:0 0 5px}.pd-card-sub{font-size:12px;color:var(--pd-muted);margin:0 0 15px}.pd-chart{height:270px;position:relative}.pd-chart--small{height:220px}.pd-empty{padding:25px;text-align:center;color:var(--pd-muted);font-size:13px;background:var(--pd-soft);border:1px dashed #d8e0eb;border-radius:10px}.pd-legend{display:flex;gap:12px;flex-wrap:wrap;font-size:11px;color:var(--pd-muted);margin-top:10px}.pd-dot{display:inline-block;width:8px;height:8px;border-radius:50%;margin-right:5px}.pd-insights{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}.pd-insight{border:1px solid var(--pd-line);border-radius:10px;padding:13px;background:#fff}.pd-insight strong{display:block;font-size:13px;margin-bottom:5px}.pd-insight p{font-size:12px;color:var(--pd-muted);margin:0;line-height:1.5}.pd-insight--positive{border-left:3px solid var(--pd-green)}.pd-insight--warning{border-left:3px solid var(--pd-amber)}.pd-insight--neutral{border-left:3px solid var(--pd-blue)}.pd-table-wrap{overflow:auto;border:1px solid var(--pd-line);border-radius:10px}.pd-table{width:100%;border-collapse:collapse;min-width:680px;font-size:12px}.pd-table th{background:#f7f9fc;text-align:left;color:#526078;font-size:10px;text-transform:uppercase;letter-spacing:.06em;padding:11px 12px;white-space:nowrap}.pd-table td{padding:11px 12px;border-top:1px solid #edf0f5;vertical-align:middle}.pd-table tbody tr:hover{background:#fafcff}.pd-status{display:inline-flex;align-items:center;padding:4px 8px;border-radius:20px;font-size:10px;font-weight:800;white-space:nowrap;background:#eef2f7;color:#536176}.pd-status--passed,.pd-status--completed{background:#e8f6ef;color:#13734d}.pd-status--failed,.pd-status--overdue{background:#fdecec;color:#ad3434}.pd-status--withdrawn,.pd-status--revision{background:#fff4df;color:#94600b}.pd-status--incomplete,.pd-status--pending{background:#eef2f7;color:#536176}.pd-meter{height:7px;background:#edf1f6;border-radius:20px;overflow:hidden;min-width:90px}.pd-meter span{display:block;height:100%;background:var(--pd-blue);border-radius:20px}.pd-meter-row{display:grid;grid-template-columns:minmax(120px,1.3fr) minmax(90px,2fr) 42px;gap:10px;align-items:center;margin:13px 0;font-size:12px}.pd-callout{padding:14px 16px;border-radius:11px;background:#f0f5ff;border:1px solid #dce7ff;color:#29427f;font-size:12px;line-height:1.55}.pd-no-data{padding:22px;text-align:center;color:var(--pd-muted);font-size:13px}.pd-footer-note{font-size:11px;color:var(--pd-muted);margin-top:10px}.pd-toolbar{display:flex;gap:8px;align-items:center;flex-wrap:wrap}.pd-search{padding:9px 11px;border:1px solid #d6deea;border-radius:8px;font:inherit;font-size:12px;min-width:190px}.pd-small{font-size:11px;color:var(--pd-muted)}.pd-outcome-students{max-height:330px;overflow:auto}.pd-outcome-student{padding:11px 2px;border-bottom:1px solid #edf0f5}.pd-outcome-student:last-child{border-bottom:0}.pd-outcome-student strong{display:block;font-size:12px}.pd-outcome-student span{display:block;font-size:11px;color:var(--pd-muted);margin-top:3px}.pd-outcome-hint{padding:15px;border-radius:9px;background:#f6f8fb;color:var(--pd-muted);font-size:12px}.pd-chart canvas{cursor:pointer}
@media(max-width:1050px){.pd-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.pd-span-4,.pd-span-5,.pd-span-6,.pd-span-7,.pd-span-8{grid-column:span 6}}
@media(max-width:650px){.pd-grid{grid-template-columns:1fr 1fr;gap:8px}.pd-kpi{padding:13px;min-height:112px}.pd-kpi-value{font-size:24px}.pd-span-4,.pd-span-5,.pd-span-6,.pd-span-7,.pd-span-8,.pd-span-12{grid-column:span 12}.pd-insights{grid-template-columns:1fr}.pd-filter{width:100%;align-items:stretch;flex-direction:column}.pd-filter select{width:100%}}
</style>

<div class="past-dashboard">
    <header class="pd-head">
        <div>
            <h1>Academic Performance</h1>
            <p class="pd-lede"><strong><?= $escape($periodName) ?></p>
        </div>
    </header>

    <?php if (!$hasPeriod): ?>
        <div class="pd-empty">No completed academic year is available for analysis. Once a research period has ended, it will appear here.</div>
    <?php else: ?>
        
        <!-- 1. Cohort snapshot: headline measures and their meaning -->
        <section class="pd-section">
            <div class="pd-section-head"><div><h2>1. Performance snapshot</h2></div></div>
            <div class="pd-grid">
                <article class="pd-kpi" style="--accent:#3157d5"><div class="pd-kpi-label">Eligible students</div><div class="pd-kpi-value"><?= $number($stats['eligible_students']) ?></div><div class="pd-kpi-note">Students eligible to undertake research in this period</div></article>
                <article class="pd-kpi" style="--accent:#16845b"><div class="pd-kpi-label">Registered projects</div><div class="pd-kpi-value"><?= $number($stats['registered_projects']) ?></div><div class="pd-kpi-note"><?= $number($stats['registered_students']) ?> students with a non-deleted project</div></article>
                <article class="pd-kpi" style="--accent:#16845b"><div class="pd-kpi-label">Project completion rate</div><div class="pd-kpi-value"><?= $percent($stats['completion_rate']) ?></div><div class="pd-kpi-note"><?= $number($stats['completed_projects']) ?> projects recorded as completed</div></article>
                <article class="pd-kpi" style="--accent:#3157d5"><div class="pd-kpi-label">Pass rate</div><div class="pd-kpi-value"><?= $percent($stats['pass_rate']) ?></div><div class="pd-kpi-note">Passed projects / projects with a recorded outcome</div></article>
                <article class="pd-kpi" style="--accent:#16845b"><div class="pd-kpi-label">Passed</div><div class="pd-kpi-value"><?= $number($stats['passed_projects']) ?></div><div class="pd-kpi-note">Successful recorded outcomes</div></article>
                <article class="pd-kpi" style="--accent:#c74747"><div class="pd-kpi-label">Failed</div><div class="pd-kpi-value"><?= $number($stats['failed_projects']) ?></div><div class="pd-kpi-note">Projects with a recorded failed outcome</div></article>
                <article class="pd-kpi" style="--accent:#b7791f"><div class="pd-kpi-label">Withdrawn / incomplete</div><div class="pd-kpi-value"><?= $number((int)$stats['withdrawn_projects'] + (int)$stats['incomplete_projects']) ?></div><div class="pd-kpi-note"><?= $number($stats['withdrawn_projects']) ?> withdrawn · <?= $number($stats['incomplete_projects']) ?> incomplete</div></article>
                <article class="pd-kpi" style="--accent:#64748b"><div class="pd-kpi-label">Average final mark</div><div class="pd-kpi-value"><?= $stats['average_mark'] !== null && $stats['average_mark'] !== '' ? $number($stats['average_mark'], 1) : '—' ?></div><div class="pd-kpi-note"><?= $number($stats['unrecorded_results']) ?> projects without a recorded outcome</div></article>
            </div>
        </section>

        <!-- 2. Outcomes: show composition, not only raw totals -->
        <section class="pd-section">
            <div class="pd-section-head"><div><h2>2. What happened to the projects?</h2></div></div>
            <div class="pd-layout">
                <article class="pd-card pd-span-5"><h3>Recorded outcome mix</h3>
                    <?php if ($outcomes): ?><div class="pd-chart pd-chart--small"><canvas id="outcomeChart" aria-label="Project outcome doughnut chart"></canvas></div><?php else: ?><div class="pd-empty">No final outcomes have been recorded for this academic year.</div><?php endif; ?>
                </article>
                <article class="pd-card pd-span-7">
                    <h3 id="outcomeStudentTitle">Students by outcome</h3>
                    <p class="pd-card-sub" id="outcomeStudentSubtitle">Click a segment of the doughnut chart to view the students.</p>
                    <div class="pd-outcome-students" id="outcomeStudentList" aria-live="polite">
                        <div class="pd-outcome-hint"></div>
                    </div>
                </article>
            </div>
        </section>

                <!-- 3. Intervention / lessons learned -->
        <section class="pd-section">
            <div class="pd-section-head"><div><h2>3. Cases requiring review</h2></div></div>
            <article class="pd-card">
                <?php if ($attention): ?><div class="pd-table-wrap"><table class="pd-table"><thead><tr><th>Student</th><th>Registration no.</th><th>Project</th><th>Supervisor</th><th>Recorded outcome</th><th>Reason for review</th></tr></thead><tbody>
                    <?php foreach ($attention as $student): ?><tr><td><strong><?= $escape($student['student_name'] ?? '') ?></strong></td><td><?= $escape($student['registration_no'] ?? '') ?></td><td><?= $escape($student['project_title'] ?? '') ?></td><td><?= $escape($student['supervisor_name'] ?? 'Not assigned') ?></td><td><span class="pd-status pd-status--<?= strtolower($escape($student['outcome'] ?? 'pending')) ?>"><?= $escape($student['outcome'] ?? 'No result') ?></span></td><td><?= $escape($student['review_reason'] ?? 'Review record') ?></td></tr><?php endforeach; ?>
                </tbody></table></div><?php else: ?><div class="pd-empty">No cases have been flagged for review.</div><?php endif; ?>
            </article>
        </section>

        <!-- 3. Cross-cohort comparison -->
        <section class="pd-section">
            <div class="pd-section-head"><div><h2>3. How does this cohort compare?</h2><p>Compare outcome rates and project volume across completed academic years to reveal improvement or decline.</p></div></div>
            <div class="pd-layout">
                <article class="pd-card pd-span-8"><h3>Academic year performance trend</h3><p class="pd-card-sub">Registered projects, pass rate and completion rate by academic year.</p>
                    <?php if ($yearComparison): ?><div class="pd-chart"><canvas id="yearChart" aria-label="Academic year comparison chart"></canvas></div><?php else: ?><div class="pd-empty">There is not enough historical data to compare academic years.</div><?php endif; ?>
                </article>
                <article class="pd-card pd-span-4"><h3>Comparison guide</h3><p class="pd-card-sub">Read the trend using rates as well as counts.</p>
                    <div class="pd-insight pd-insight--positive" style="margin-bottom:9px"><strong>Pass rate</strong><p>Measures success among projects that have a recorded final outcome. It excludes missing results.</p></div>
                    <div class="pd-insight pd-insight--neutral" style="margin-bottom:9px"><strong>Completion rate</strong><p>Measures completed projects against all registered, non-deleted projects.</p></div>
                    <div class="pd-insight pd-insight--warning"><strong>Compare like with like</strong><p>Check cohort size and result coverage before interpreting a year as better or worse.</p></div>
                </article>
            </div>
        </section>

        <!-- 4. Milestone bottlenecks -->
        <section class="pd-section">
            <div class="pd-section-head"><div><h2>4. Where did students get stuck?</h2><p>Milestone completion helps identify weak points in the research lifecycle.</p></div></div>
            <article class="pd-card"><h3>Milestone completion analysis</h3><p class="pd-card-sub">Based on project_milestones records for the selected cohort. A missing record must not be assumed to be completed.</p>
                <?php if ($milestones): ?>
                    <?php foreach ($milestones as $milestone): $rate = max(0, min(100, (float)($milestone['completion_rate'] ?? 0))); ?>
                        <div class="pd-meter-row"><div><strong><?= $escape($milestone['milestone_name'] ?? 'Milestone') ?></strong><div class="pd-small"><?= $number($milestone['completed'] ?? 0) ?> / <?= $number($milestone['tracked'] ?? 0) ?> tracked projects completed</div></div><div class="pd-meter"><span style="width:<?= $rate ?>%;background:<?= $rate < 50 ? '#c74747' : ($rate < 75 ? '#b7791f' : '#16845b') ?>"></span></div><strong><?= $percent($rate) ?></strong></div>
                    <?php endforeach; ?>
                <?php else: ?><div class="pd-empty">No reliable historical milestone records are available for this cohort. The milestone analysis is intentionally left blank rather than estimating completion.</div><?php endif; ?>
            </article>
        </section>

        <!-- 5. Submission discipline -->
        <section class="pd-section">
            <div class="pd-section-head"><div><h2>5. Submission discipline</h2><p>Understand whether students submitted research work on time and where review cycles were needed.</p></div></div>
            <div class="pd-grid">
                <article class="pd-kpi" style="--accent:#3157d5"><div class="pd-kpi-label">Submission records</div><div class="pd-kpi-value"><?= $number($submission['total']) ?></div><div class="pd-kpi-note">Distinct submissions, not individual versions</div></article>
                <article class="pd-kpi" style="--accent:#16845b"><div class="pd-kpi-label">On-time versions</div><div class="pd-kpi-value"><?= $number($submission['on_time']) ?></div><div class="pd-kpi-note">Submitted versions not marked late</div></article>
                <article class="pd-kpi" style="--accent:#c74747"><div class="pd-kpi-label">Late versions</div><div class="pd-kpi-value"><?= $number($submission['late']) ?></div><div class="pd-kpi-note">Versions explicitly marked late</div></article>
                <article class="pd-kpi" style="--accent:#b7791f"><div class="pd-kpi-label">Late submission rate</div><div class="pd-kpi-value"><?= $percent($submission['late_rate']) ?></div><div class="pd-kpi-note">Late submitted versions / submitted versions</div></article>
            </div>
            <p class="pd-footer-note">Submission punctuality is based on the is_late flag recorded for each submitted version. It is not inferred from created_at.</p>
        </section>

        <!-- 6. Supervisor workload and outcome context -->
        <section class="pd-section">
            <div class="pd-section-head"><div><h2>6. Supervisor workload and outcomes</h2><p>Compare allocation and student outcomes without treating outcome rates as a standalone measure of supervisor quality.</p></div></div>
            <article class="pd-card">
                <?php if ($supervisors): ?><div class="pd-table-wrap"><table class="pd-table"><thead><tr><th>Supervisor</th><th>Allocated projects</th><th>Passed</th><th>Failed</th><th>Withdrawn</th><th>Average mark</th><th>Pass rate</th></tr></thead><tbody>
                    <?php foreach ($supervisors as $supervisor): ?><tr><td><strong><?= $escape($supervisor['supervisor_name'] ?? 'Not assigned') ?></strong></td><td><?= $number($supervisor['allocated'] ?? 0) ?></td><td><?= $number($supervisor['passed'] ?? 0) ?></td><td><?= $number($supervisor['failed'] ?? 0) ?></td><td><?= $number($supervisor['withdrawn'] ?? 0) ?></td><td><?= ($supervisor['average_mark'] ?? null) !== null ? $number($supervisor['average_mark'], 1) : '—' ?></td><td><?= $percent($supervisor['pass_rate'] ?? 0) ?></td></tr><?php endforeach; ?>
                </tbody></table></div><?php else: ?><div class="pd-empty">No supervisor allocation data is available for this academic year.</div><?php endif; ?>
            </article>
        </section>



        <!-- 8. Student-level drill-down -->
        <section class="pd-section">
            <div class="pd-section-head"><div><h2>8. Student performance register</h2><p>Drill down from cohort-level trends to individual student outcomes.</p></div><div class="pd-toolbar"><input class="pd-search" type="search" id="studentSearch" placeholder="Search student, ID or project…" aria-label="Search student performance"></div></div>
            <article class="pd-card">
                <?php if ($students): ?><div class="pd-table-wrap"><table class="pd-table" id="studentTable"><thead><tr><th>Student</th><th>Registration no.</th><th>Research project</th><th>Supervisor</th><th>Project status</th><th>Outcome</th><th>Grade</th><th>Final mark</th></tr></thead><tbody>
                    <?php foreach ($students as $student): $outcome = $student['outcome'] ?? 'NO RESULT'; ?><tr><td><strong><?= $escape($student['student_name'] ?? '') ?></strong></td><td><?= $escape($student['registration_no'] ?? '') ?></td><td><?= $escape($student['project_title'] ?? '') ?></td><td><?= $escape($student['supervisor_name'] ?? 'Not assigned') ?></td><td><?= $escape(str_replace('_', ' ', $student['project_status'] ?? '—')) ?></td><td><span class="pd-status pd-status--<?= strtolower(str_replace(' ', '-', $escape($outcome))) ?>"><?= $escape($outcome) ?></span></td><td><?= $escape($student['final_grade'] ?? '—') ?></td><td><?= ($student['final_mark'] ?? null) !== null ? $number($student['final_mark'], 1) : '—' ?></td></tr><?php endforeach; ?>
                </tbody></table></div><p class="pd-footer-note" id="studentCount"><?= count($students) ?> student records shown. Use search to narrow the list.</p><?php else: ?><div class="pd-empty">No student project records were found for this academic year.</div><?php endif; ?>
            </article>
        </section>

        <!-- 9. Evidence-led coordinator insights -->
        <section class="pd-section">
            <div class="pd-section-head"><div><h2>9. What should the programme improve?</h2><p>Actionable observations generated from calculated cohort indicators.</p></div></div>
            <?php if ($insights): ?><div class="pd-insights"><?php foreach ($insights as $insight): ?><article class="pd-insight pd-insight--<?= in_array(($insight['type'] ?? ''), ['warning','positive','neutral'], true) ? $escape($insight['type']) : 'neutral' ?>"><strong><?= $escape($insight['title'] ?? 'Observation') ?></strong><p><?= $escape($insight['description'] ?? '') ?></p><?php if (!empty($insight['action'])): ?><p style="margin-top:7px"><strong>Suggested action:</strong> <?= $escape($insight['action']) ?></p><?php endif; ?></article><?php endforeach; ?></div><?php else: ?><div class="pd-empty">Insights will appear when the controller has enough verified data to support them.</div><?php endif; ?>
        </section>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const data = <?= json_encode($chartData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?>;
    if (typeof Chart !== 'undefined') {
        const outcomeCanvas = document.getElementById('outcomeChart');
        if (outcomeCanvas && data.outcomes.length) {
            new Chart(outcomeCanvas, {
                type: 'doughnut',
                data: { labels: data.outcomes.map(x => x.label), datasets: [{ data: data.outcomes.map(x => Number(x.value || 0)), backgroundColor: ['#16845b','#c74747','#b7791f','#64748b'], borderWidth: 0, hoverOffset: 7 }] },
                options: { responsive: true, maintainAspectRatio: false, cutout: '66%', onClick: (event, elements, chart) => { if (elements.length) { const index = elements[0].index; showOutcomeStudents(chart.data.labels[index]); } }, plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8, padding: 16 } }, tooltip: { callbacks: { label: ctx => `${ctx.label}: ${ctx.raw} — click to view students` } } } }
            });
        }
        const yearCanvas = document.getElementById('yearChart');
        if (yearCanvas && data.years.length) {
            new Chart(yearCanvas, {
                type: 'bar',
                data: {
                    labels: data.years.map(x => x.period_name),
                    datasets: [
                        { type: 'bar', label: 'Registered projects', data: data.years.map(x => Number(x.registered_projects || 0)), backgroundColor: '#dbe4ff', borderRadius: 5, yAxisID: 'y' },
                        { type: 'line', label: 'Pass rate (%)', data: data.years.map(x => Number(x.pass_rate || 0)), borderColor: '#16845b', backgroundColor: '#16845b', tension: .3, pointRadius: 4, yAxisID: 'y1' },
                        { type: 'line', label: 'Completion rate (%)', data: data.years.map(x => Number(x.completion_rate || 0)), borderColor: '#3157d5', backgroundColor: '#3157d5', tension: .3, pointRadius: 4, yAxisID: 'y1' }
                    ]
                },
                options: { responsive: true, maintainAspectRatio: false, interaction: { mode: 'index', intersect: false }, scales: { y: { beginAtZero: true, title: { display: true, text: 'Projects' }, ticks: { precision: 0 } }, y1: { beginAtZero: true, max: 100, position: 'right', title: { display: true, text: 'Rate (%)' }, grid: { drawOnChartArea: false } } }, plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8, padding: 16 } } } }
            });
        }
    }

    const outcomeList = document.getElementById('outcomeStudentList');
    const outcomeTitle = document.getElementById('outcomeStudentTitle');
    const outcomeSubtitle = document.getElementById('outcomeStudentSubtitle');

    function showOutcomeStudents(outcome) {
        if (!outcomeList) return;
        const selected = String(outcome || '').toUpperCase();
        const matching = (data.students || []).filter(student =>
            String(student.outcome || 'NO RESULT').toUpperCase() === selected
        );
        if (outcomeTitle) outcomeTitle.textContent = selected + ' students';
        if (outcomeSubtitle) outcomeSubtitle.textContent = matching.length + ' student record(s) in this outcome group.';
        if (!matching.length) {
            outcomeList.innerHTML = '<div class="pd-outcome-hint">No student records are available for this outcome.</div>';
            return;
        }
        outcomeList.innerHTML = matching.map(student => {
            const name = escapeHtml(student.student_name || 'Unknown student');
            const reg = escapeHtml(student.registration_no || 'No registration number');
            const project = escapeHtml(student.project_title || 'Untitled project');
            const supervisor = escapeHtml(student.supervisor_name || 'Not assigned');
            const grade = escapeHtml(student.final_grade || '—');
            const mark = student.final_mark === null || student.final_mark === '' || typeof student.final_mark === 'undefined'
                ? '—' : escapeHtml(student.final_mark);
            return `<div class="pd-outcome-student"><strong>${name} · ${reg}</strong><span>${project}</span><span>Supervisor: ${supervisor} · Grade: ${grade} · Mark: ${mark}</span></div>`;
        }).join('');
    }

    function escapeHtml(value) {
        return String(value).replace(/[&<>"']/g, char => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[char]));
    }

    const search = document.getElementById('studentSearch');
    const table = document.getElementById('studentTable');
    const count = document.getElementById('studentCount');
    if (search && table) {
        search.addEventListener('input', function () {
            const term = this.value.trim().toLowerCase();
            let visible = 0;
            table.querySelectorAll('tbody tr').forEach(row => {
                const match = row.textContent.toLowerCase().includes(term);
                row.hidden = !match;
                if (match) visible++;
            });
            if (count) count.textContent = `${visible} matching student records.`;
        });
    }
});
</script>

<?php require_once __DIR__ . '/../layouts/coordinator-footer.php'; ?>
