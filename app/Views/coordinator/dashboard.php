<?php

$title = 'Coordinator Dashboard';
$activePage = 'dashboard';

require_once __DIR__ . '/../layouts/coordinator-header.php';

$escape = static fn($value): string =>
    htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');

$studentOverview = array_merge([
    'eligible_students' => 0,
    'ineligible_students' => 0,
    'confirmed_students' => 0,
    'not_confirmed_students' => 0,
], $studentOverview ?? []);

$supervisorAllocations = $supervisorAllocations ?? [];
$lifecycleStages = $lifecycleStages ?? [];

$lifecycleSummary = array_merge([
    'current_stage' => null,
    'next_deadline' => null,
    'days_remaining' => null,
    'overdue_activities' => 0,
    'today' => date('Y-m-d'),
    'period_progress' => 0,
], $lifecycleSummary ?? []);

$gantt = array_merge([
    'start_date' => $activePeriod['start_date'] ?? null,
    'end_date' => $activePeriod['end_date'] ?? null,
    'total_days' => 0,
    'today_position' => null,
    'today_visible' => false,
], $gantt ?? []);

$researchStageCompletion = $researchStageCompletion ?? [];

$periodProgress = max(0, min(100, (int) $lifecycleSummary['period_progress']));
?>

<div class="page-head">
    <div class="page-head__text">
        <p class="eyebrow">Coordinator</p>
        <h1>Programme Overview</h1>
        <?php if ($activePeriod): ?>
            <p class="lede">Monitoring research activities for
                <strong><?= $escape($activePeriod['name']) ?></strong>
            </p>
        <?php else: ?>
            <p class="lede">No active research period is configured. Please configure a research period before managing
                research activities.</p>
        <?php endif; ?>
    </div>
</div>

<?php if ($activePeriod): ?>

    <!-- 1. Student registration overview -->
    <section class="mb-5">
        <div class="card__head mb-4">
            <div>
                <h2>Student Registration Overview</h2>
                <p class="muted">Student eligibility and research project confirmation for
                    <?= $escape($activePeriod['name']) ?>.
                </p>
            </div>
        </div>

        <div class="stats">
            <article class="stat stat--info">
                <div class="stat__label">Eligible Students</div>
                <div class="stat__value"><?= number_format((int) $studentOverview['eligible_students']) ?></div>
                <div class="stat__description">Eligible to undertake a research project</div>
            </article>

            <article class="stat stat--warn">
                <div class="stat__label">Not Eligible Students</div>
                <div class="stat__value"><?= number_format((int) $studentOverview['ineligible_students']) ?></div>
                <div class="stat__description">Not eligible to undertake a research project</div>
            </article>

            <article class="stat stat--success">
                <div class="stat__label">Confirmed Projects</div>
                <div class="stat__value"><?= number_format((int) $studentOverview['confirmed_students']) ?></div>
                <div class="stat__description">Students with a confirmed supervisor</div>
            </article>

            <article class="stat stat--warn">
                <div class="stat__label">Awaiting Confirmation</div>
                <div class="stat__value"><?= number_format((int) $studentOverview['not_confirmed_students']) ?></div>
                <div class="stat__description">Eligible students without a confirmed supervisor</div>
            </article>
        </div>
    </section>

    <!-- 2. Supervisor allocation overview -->
    <section class="mb-5">
        <div class="card__head mb-4">
            <div>
                <h2>Supervisor Allocation Overview</h2>
                <p class="muted">View supervisors and their allocated research students for
                    <?= $escape($activePeriod['name']) ?>.
                </p>
            </div>
        </div>

        <div class="supervisor-allocation-layout">
            <div class="card supervisor-list-card">
                <div class="card__head">
                    <div>
                        <h3>Supervisors</h3>
                        <p class="muted"><?= count($supervisorAllocations) ?> active supervisors</p>
                    </div>
                </div>

                <div class="supervisor-list">
                    <?php if (!$supervisorAllocations): ?>
                        <p class="muted">No active supervisors found for this research period.</p>
                    <?php else: ?>
                        <?php foreach ($supervisorAllocations as $index => $supervisor): ?>
                            <button type="button" class="supervisor-list__item <?= $index === 0 ? 'is-active' : '' ?>"
                                data-supervisor-id="<?= (int) $supervisor['supervisor_id'] ?>"
                                aria-pressed="<?= $index === 0 ? 'true' : 'false' ?>">
                                <span class="supervisor-list__details">
                                    <strong><?= $escape($supervisor['supervisor_name']) ?></strong>
                                    <small><?= (int) $supervisor['allocated_count'] ?> / <?= (int) $supervisor['max_slots'] ?>
                                        students allocated</small>
                                </span>
                                <span class="supervisor-list__arrow" aria-hidden="true">&rsaquo;</span>
                            </button>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card allocated-students-card">
                <?php if (!$supervisorAllocations): ?>
                    <h3>Allocated Students</h3>
                    <p class="muted">No supervisor allocation information is available.</p>
                <?php else: ?>
                    <?php foreach ($supervisorAllocations as $index => $supervisor): ?>
                        <div class="supervisor-students-panel" data-supervisor-panel="<?= (int) $supervisor['supervisor_id'] ?>"
                            <?= $index === 0 ? '' : 'hidden' ?>>
                            <div class="card__head mb-4">
                                <div>
                                    <h3>Allocated Students</h3>
                                    <p class="muted"><?= $escape($supervisor['supervisor_name']) ?></p>
                                </div>
                                <span class="badge badge--info"><?= (int) $supervisor['allocated_count'] ?> Students</span>
                            </div>

                            <?php if (empty($supervisor['students'])): ?>
                                <div class="empty-state">
                                    <p>No students have been allocated to this supervisor yet.</p>
                                </div>
                            <?php else: ?>
                                <div class="table-wrap">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>Registration No.</th>
                                                <th>Student Name</th>
                                                <th>Research Project</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($supervisor['students'] as $student): ?>
                                                <tr>
                                                    <td><?= $escape($student['registration_no']) ?></td>
                                                    <td><?= $escape($student['student_name']) ?></td>
                                                    <td><?= $escape($student['project_title']) ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- 3. Research lifecycle Gantt chart -->
    <section class="mb-5 rpms-lifecycle">
        <div class="card__head mb-4">
            <div>
                <h2>Research Project Lifecycle</h2>
                <p class="muted">Programme schedule and key research activities for <?= $escape($activePeriod['name']) ?>.
                </p>
            </div>
        </div>

        <div class="rpms-lifecycle__summary">
            <article class="rpms-summary-card">
                <span class="rpms-summary-card__label">Current Programme Stage</span>
                <strong class="rpms-summary-card__value rpms-summary-card__value--text">
                    <?= $escape($lifecycleSummary['current_stage'] ?? 'Not determined') ?>
                </strong>
            </article>

            <article class="rpms-summary-card">
                <span class="rpms-summary-card__label">Next Scheduled Activity</span>
                <?php if (!empty($lifecycleSummary['next_deadline'])): ?>
                    <strong
                        class="rpms-summary-card__value rpms-summary-card__value--text"><?= $escape($lifecycleSummary['next_deadline']['title']) ?></strong>
                    <small><?= date('d M Y', strtotime($lifecycleSummary['next_deadline']['due_date'])) ?></small>
                <?php else: ?>
                    <strong class="rpms-summary-card__value rpms-summary-card__value--text">No upcoming published
                        activities</strong>
                <?php endif; ?>
            </article>

            <article class="rpms-summary-card">
                <span class="rpms-summary-card__label">Days Remaining</span>
                <strong class="rpms-summary-card__value">
                    <?= $lifecycleSummary['days_remaining'] !== null ? number_format((int) $lifecycleSummary['days_remaining']) . ' days' : '—' ?>
                </strong>
                <small>Until the next published activity</small>
            </article>

            <article class="rpms-summary-card">
                <span class="rpms-summary-card__label">Overdue Schedule Activities</span>
                <strong
                    class="rpms-summary-card__value"><?= number_format((int) $lifecycleSummary['overdue_activities']) ?></strong>
                <small>Published activity dates that have passed</small>
            </article>
        </div>

        <div class="rpms-period-progress">
            <div class="rpms-period-progress__header">
                <strong>Academic Period Progress</strong>
                <strong><?= $periodProgress ?>%</strong>
            </div>
            <div class="rpms-period-progress__track" role="progressbar" aria-label="Academic period progress"
                aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?= $periodProgress ?>">
                <span style="width: <?= $periodProgress ?>%"></span>
            </div>
            <div class="rpms-period-progress__dates">
                <span><?= date('d M Y', strtotime($activePeriod['start_date'])) ?></span>
                <span>Today: <?= date('d M Y', strtotime($lifecycleSummary['today'])) ?></span>
                <span><?= date('d M Y', strtotime($activePeriod['end_date'])) ?></span>
            </div>
        </div>

        <div class="rpms-gantt">
            <div class="rpms-gantt__heading">
                <div>
                    <h3>Programme Timeline</h3>
                    <p class="muted">Scheduled lifecycle stages and published activities</p>
                </div>
            </div>

            <div class="rpms-gantt__legend">
                <span><i class="rpms-legend-dot rpms-legend-dot--passed"></i> Deadline Passed</span>
                <span><i class="rpms-legend-dot rpms-legend-dot--current"></i> Current Programme Stage</span>
                <span><i class="rpms-legend-dot rpms-legend-dot--upcoming"></i> Future Scheduled Activity</span>
                <span><i class="rpms-legend-dot rpms-legend-dot--unscheduled"></i> Schedule Not Published</span>
                <span><i class="rpms-legend-line"></i> Today</span>
            </div>

            <?php if (empty($gantt['start_date']) || empty($gantt['end_date']) || empty($lifecycleStages)): ?>
                <div class="rpms-gantt__empty">No published lifecycle schedule is available for this research period.</div>
            <?php else: ?>
                <?php
                $chartStart = new DateTimeImmutable($gantt['start_date']);
                $chartEnd = new DateTimeImmutable($gantt['end_date']);
                $monthTicks = [];
                $monthCursor = $chartStart->modify('first day of this month');

                while ($monthCursor <= $chartEnd) {
                    $offset = (int) $chartStart->diff($monthCursor)->format('%r%a');
                    $position = ($offset / max(1, (int) $gantt['total_days'] - 1)) * 100;
                    $monthTicks[] = [
                        'label' => $monthCursor->format('M Y'),
                        'position' => max(0, min(100, $position)),
                    ];
                    $monthCursor = $monthCursor->modify('+1 month');
                }
                ?>

                <div class="rpms-gantt__scroll">
                    <div class="rpms-gantt__chart">
                        <div class="rpms-gantt__header">
                            <div class="rpms-gantt__stage-heading">Research Stage</div>
                            <div class="rpms-gantt__date-heading">
                                <?php foreach ($monthTicks as $tick): ?>
                                    <span class="rpms-gantt__month"
                                        style="left: <?= round($tick['position'], 2) ?>%"><?= $escape($tick['label']) ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <?php foreach ($lifecycleStages as $stage): ?>
                            <div class="rpms-gantt__row">
                                <div class="rpms-gantt__stage-info">
                                    <span class="rpms-gantt__number"><?= sprintf('%02d', (int) $stage['display_order']) ?></span>
                                    <div class="rpms-gantt__stage-copy">
                                        <strong><?= $escape($stage['title']) ?></strong>
                                        <small><?= $escape($stage['status_label']) ?></small>
                                    </div>
                                </div>

                                <div class="rpms-gantt__track">
                                    <?php foreach ($monthTicks as $tick): ?>
                                        <span class="rpms-gantt__grid-line" style="left: <?= round($tick['position'], 2) ?>%"></span>
                                    <?php endforeach; ?>

                                    <?php if (!empty($gantt['today_visible'])): ?>
                                        <span class="rpms-gantt__today" style="left: <?= (float) $gantt['today_position'] ?>%"
                                            aria-label="Today"></span>
                                    <?php endif; ?>

                                    <?php if ($stage['start_position'] !== null && $stage['end_position'] !== null): ?>
                                        <?php
                                        $barLeft = (float) $stage['start_position'];
                                        $barWidth = max(0.7, (float) $stage['end_position'] - $barLeft);
                                        $barWidth = min($barWidth, 100 - $barLeft);
                                        ?>
                                        <span class="rpms-gantt__bar rpms-gantt__bar--<?= strtolower($stage['status']) ?>"
                                            style="left: <?= $barLeft ?>%; width: <?= $barWidth ?>%"
                                            title="<?= $escape($stage['title']) ?>"></span>

                                        <?php foreach ($stage['events'] as $event): ?>
                                            <span
                                                class="rpms-gantt__marker rpms-gantt__marker--<?= strtolower($event['status'] ?? $stage['status']) ?>"
                                                style="left: <?= (float) $event['position'] ?>%"
                                                title="<?= $escape($event['title']) ?> — <?= date('d M Y', strtotime($event['due_date'])) ?>"></span>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <span class="rpms-gantt__unscheduled">Not scheduled</span>
                                    <?php endif; ?>
                                </div>

                                <!-- <div class="rpms-gantt__details">
                                    <details>
                                        <summary>Activities (<?= count($stage['events']) ?>)</summary>
                                        <div class="rpms-gantt__activity-panel">
                                            <p><?= $escape($stage['description']) ?></p>
                                            <?php if (!empty($stage['events'])): ?>
                                                <?php foreach ($stage['events'] as $event): ?>
                                                    <div class="rpms-gantt__activity">
                                                        <div>
                                                            <strong><?= $escape($event['title']) ?></strong>
                                                            <small><?= $escape($event['source_type']) ?></small>
                                                        </div>
                                                        <span><?= date('d M Y', strtotime($event['due_date'])) ?></span>
                                                    </div>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <p class="muted">No published activities are mapped to this stage.</p>
                                            <?php endif; ?>
                                        </div>
                                    </details>
                                </div> -->
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <div class="rpms-gantt__footer">
                This timeline represents programme-level scheduled activities and deadlines.
                It does not indicate individual student completion.
            </div>
        </div>
    </section>

    <!-- ==========================================
     SECTION 4: RESEARCH STAGE COMPLETION
=========================================== -->

    <section class="mb-5 research-stage-overview">

        <div class="card__head mb-4">
            <div>
                <h2>Research Stage Completion Overview</h2>
                <p class="muted">
                    Monitor student progress across the research stages,
                    identify outstanding students and track supervisor follow-up
                    for <?= $escape($activePeriod['name'] ?? '') ?>.
                </p>
            </div>
        </div>

        <?php if (empty($researchStageCompletion)): ?>

            <div class="card empty-state">
                <p>
                    No research stage completion information is available
                    for this research period.
                </p>
            </div>

        <?php else: ?>

            <?php
            /*
             * Map programme schedule events to research stage numbers.
             * These events come from the existing lifecycle schedule.
             */
            $stageSchedule = [];

            foreach ($lifecycleStages as $scheduledStage) {
                $standardDeadlineId = (int) (
                    $scheduledStage['standard_deadline_id'] ?? 0
                );

                $stageSchedule[$standardDeadlineId] =
                    $scheduledStage['events'] ?? [];
            }

            $firstStage = true;
            ?>

            <div class="card research-stage-panel">

                <!-- ==================================
                 STAGE SELECTOR
            =================================== -->

                <div class="research-stage-selector">

                    <label for="researchStageSelect">
                        Select Research Stage
                    </label>

                    <select id="researchStageSelect" class="form-control">

                        <?php foreach ($researchStageCompletion as $stage): ?>

                            <option value="<?= (int) $stage['standard_deadline_id'] ?>">
                                <?= sprintf(
                                    '%02d',
                                    (int) $stage['display_order']
                                ) ?>
                                -
                                <?= $escape($stage['title']) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <!-- ==================================
                 STAGE CONTENT
            =================================== -->

                <?php foreach ($researchStageCompletion as $stage): ?>

                    <?php
                    $standardDeadlineId = (int) $stage['standard_deadline_id'];
                    $displayOrder = (int) $stage['display_order'];

                    $percentage = max(
                        0,
                        min(
                            100,
                            (float) ($stage['completion_percentage'] ?? 0)
                        )
                    );

                    $completed = (int) (
                        $stage['completed_count'] ?? 0
                    );

                    $notCompleted = (int) (
                        $stage['not_completed_count'] ?? 0
                    );

                    $stageEvents = $stageSchedule[$standardDeadlineId] ?? [];

                    // Get the published due date for this research stage.
                    $stageDueDate = null;
                    foreach ($stageEvents as $stageEvent) {
                        if (
                            ($stageEvent['source_type'] ?? '') === 'DEADLINE' &&
                            !empty($stageEvent['due_date'])
                        ) {
                            $stageDueDate = $stageEvent['due_date'];
                            break;
                        }
                    }

                    $outstandingStudents =
                        $stage['outstanding_students'] ?? [];

                    $supervisorOutstanding =
                        $stage['supervisor_outstanding'] ?? [];
                    ?>

                    <div
                        class="research-stage-content"
                        data-stage-content="<?= $standardDeadlineId ?>"
                        <?= $firstStage ? '' : 'hidden' ?>
                    >

                        <!-- ==================================
                         STAGE HEADING
                    =================================== -->

                        <div class="research-stage-heading">

                            <div>

                                <span class="research-stage-eyebrow">
                                    RESEARCH STAGE
                                    <?= sprintf('%02d', $displayOrder) ?>
                                </span>

                                <h3>
                                    <?= $escape($stage['title']) ?>
                                </h3>

                                <p class="muted">
                                    <?= $escape($stage['description']) ?>
                                </p>

                                <p class="muted research-stage-due-date">
                                    <strong>Due date:</strong>
                                    <?php if ($stageDueDate !== null): ?>
                                        <?= date('d M Y', strtotime($stageDueDate)) ?>
                                    <?php else: ?>
                                        Not published
                                    <?php endif; ?>
                                </p>

                            </div>

                            <div class="research-stage-percentage">

                                <strong>
                                    <?= number_format($percentage, 1) ?>%
                                </strong>

                                <span>Completion</span>

                            </div>

                        </div>


                        <!-- ==================================
                         COMPLETION PROGRESS
                    =================================== -->

                        <div class="research-stage-progress">

                            <div class="research-stage-progress__header">

                                <span>Stage Completion Rate</span>

                                <strong>
                                    <?= number_format($percentage, 1) ?>%
                                </strong>

                            </div>

                            <div class="research-stage-progress__track" role="progressbar" aria-label="Research stage completion"
                                aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?= round($percentage) ?>">

                                <span style="width: <?= $percentage ?>%"></span>

                            </div>

                        </div>


                        <!-- ==================================
                         COMPLETION STATISTICS
                    =================================== -->

                        <div class="research-stage-stats">

                            <div class="research-stage-stat research-stage-stat--completed">

                                <div class="research-stage-stat__icon">
                                    ✓
                                </div>

                                <div>

                                    <strong>
                                        <?= number_format($completed) ?>
                                    </strong>

                                    <span>Completed</span>

                                </div>

                            </div>


                            <div class="research-stage-stat research-stage-stat--outstanding">

                                <div class="research-stage-stat__icon">
                                    !
                                </div>

                                <div>

                                    <strong>
                                        <?= number_format($notCompleted) ?>
                                    </strong>

                                    <span>Not Completed</span>

                                </div>

                            </div>

                        </div>


                        <!-- ==================================
                         SUPERVISOR FOLLOW-UP
                    =================================== -->

                        <div class="research-stage-followup">

                            <div class="research-stage-section-heading">

                                <div>

                                    <h4>Supervisor Follow-up</h4>

                                    <p class="muted">
                                        Outstanding students grouped by supervisor
                                    </p>

                                </div>

                            </div>


                            <?php if (empty($supervisorOutstanding)): ?>

                                <div class="research-stage-empty">
                                    No outstanding supervisor follow-up information
                                    is available.
                                </div>

                            <?php else: ?>

                                <div class="research-stage-supervisors">

                                    <?php foreach (
                                        $supervisorOutstanding as $supervisor
                                    ): ?>

                                        <?php
                                        /*
                                         * Accept either count key.
                                         * Prefer not_completed_count.
                                         */
                                        $supervisorCount = (int) (
                                            $supervisor['not_completed_count']
                                            ?? $supervisor['outstanding_count']
                                            ?? 0
                                        );
                                        ?>

                                        <div class="research-stage-supervisor">

                                            <span>
                                                <?= $escape(
                                                    $supervisor['supervisor_name']
                                                    ?? 'Unassigned'
                                                ) ?>
                                            </span>

                                            <strong>
                                                <?= number_format($supervisorCount) ?>
                                                outstanding
                                            </strong>

                                        </div>

                                    <?php endforeach; ?>

                                </div>

                            <?php endif; ?>

                        </div>


                        <!-- ==================================
                         OUTSTANDING STUDENTS
                    =================================== -->

                        <div class="research-stage-outstanding">

                            <div class="research-stage-section-heading">

                                <div>

                                    <h4>Outstanding Students</h4>

                                    <p class="muted">
                                        Students who have not completed this
                                        research stage
                                    </p>

                                </div>

                                <span class="research-stage-count">
                                    <?= number_format($notCompleted) ?>
                                </span>

                            </div>


                            <?php if (empty($outstandingStudents)): ?>

                                <div class="research-stage-empty">
                                    All students have completed this research stage.
                                </div>

                            <?php else: ?>

                                <div class="table-wrap">

                                    <table class="table">

                                        <thead>
                                            <tr>
                                                <th>Registration No.</th>
                                                <th>Student Name</th>
                                                <th>Research Project</th>
                                                <th>Supervisor</th>
                                            </tr>
                                        </thead>

                                        <tbody>

                                            <?php foreach (
                                                $outstandingStudents as $student
                                            ): ?>

                                                <tr>

                                                    <td>
                                                        <?= $escape(
                                                            $student['registration_no']
                                                            ?? ''
                                                        ) ?>
                                                    </td>

                                                    <td>
                                                        <?= $escape(
                                                            $student['student_name']
                                                            ?? ''
                                                        ) ?>
                                                    </td>

                                                    <td>
                                                        <?= $escape(
                                                            $student['project_title']
                                                            ?? 'Not registered'
                                                        ) ?>
                                                    </td>

                                                    <td>
                                                        <?= $escape(
                                                            $student['supervisor_name']
                                                            ?? 'Not assigned'
                                                        ) ?>
                                                    </td>

                                                </tr>

                                            <?php endforeach; ?>

                                        </tbody>

                                    </table>

                                </div>

                            <?php endif; ?>

                        </div>

                    </div>

                    <?php $firstStage = false; ?>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </section>

<?php endif; ?>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const buttons = document.querySelectorAll('.supervisor-list__item');
        const panels = document.querySelectorAll('.supervisor-students-panel');

        buttons.forEach(function (button) {
            button.addEventListener('click', function () {
                const selectedId = this.dataset.supervisorId;

                buttons.forEach(function (item) {
                    const active = item === button;
                    item.classList.toggle('is-active', active);
                    item.setAttribute('aria-pressed', active ? 'true' : 'false');
                });

                panels.forEach(function (panel) {
                    panel.hidden = panel.dataset.supervisorPanel !== selectedId;
                });
            });
        });
    });


    /* ======================================
       RESEARCH STAGE SELECTOR
    ====================================== */

    const researchStageSelect = document.getElementById(
        'researchStageSelect'
    );

    const stagePanels = document.querySelectorAll(
        '.research-stage-content'
    );

    if (researchStageSelect) {

        function updateResearchStage() {

            const selectedStage = String(
                researchStageSelect.value
            );

            stagePanels.forEach(function (panel) {

                const panelStage = String(
                    panel.dataset.stageContent
                );

                panel.hidden = panelStage !== selectedStage;

            });

        }

        // Update when the user selects another stage.
        researchStageSelect.addEventListener(
            'change',
            updateResearchStage
        );

        // Synchronize the panel with the dropdown on page load.
        updateResearchStage();

    }

</script>

<?php require_once __DIR__ . '/../layouts/coordinator-footer.php'; ?>