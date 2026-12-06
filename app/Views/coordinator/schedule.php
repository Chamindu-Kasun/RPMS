<?php

$title = 'Research Schedule';
$activePage = 'research-period';

require_once __DIR__ . '/../layouts/coordinator-header.php';

$successMsg = \App\Core\Session::getFlash('success');
$errorMsg = \App\Core\Session::getFlash('error');

$allDraft = (
    !empty($deadlines) &&
    !empty($milestones)
);

foreach ($deadlines as $deadline) {
    if ($deadline['status'] !== 'DRAFT') {
        $allDraft = false;
        break;
    }
}

if ($allDraft) {
    foreach ($milestones as $milestone) {
        if ($milestone['status'] !== 'DRAFT') {
            $allDraft = false;
            break;
        }
    }
}

?>

<?php if ($successMsg): ?>
    <div class="alert alert--success"
         style="margin-top: 1rem; margin-bottom: 1rem;"
         role="status">
        <div class="alert__body">
            <p><?= htmlspecialchars($successMsg) ?></p>
        </div>
    </div>
<?php endif; ?>

<?php if ($errorMsg): ?>
    <div class="alert alert--danger"
         style="margin-top: 1rem; margin-bottom: 1rem;"
         role="alert">
        <div class="alert__body">
            <p><?= htmlspecialchars($errorMsg) ?></p>
        </div>
    </div>
<?php endif; ?>

<div class="page-head">
    <div class="page-head__text">
        <p class="eyebrow">Programme set-up</p>

        <h1>Research schedule</h1>

        <p class="lede">
            Generate, review and publish deadlines and milestones
            for an academic research period.
        </p>
    </div>
</div>

<section class="card section-gap">
    <div class="card__head">
        <div>
            <h2><?= htmlspecialchars($period['name']) ?></h2>
            <p class="muted">
                <?= date('d M Y', strtotime($period['start_date'])) ?>
                –
                <?= date('d M Y', strtotime($period['end_date'])) ?>
            </p>
        </div>

        <span class="badge badge--<?= $period['is_active'] ? 'success' : 'neutral' ?>">
            <?= $period['is_active'] ? 'Active period' : 'Inactive period' ?>
        </span>
    </div>

    <div class="dl-grid small">
        <dt>Deadlines</dt>
        <dd><?= count($deadlines) ?></dd>

        <dt>Milestones</dt>
        <dd><?= count($milestones) ?></dd>

        <dt>Schedule status</dt>
        <dd>
            <?php if (!$hasSchedule): ?>
                <span class="badge badge--neutral">Not generated</span>
            <?php elseif ($allPublished): ?>
                <span class="badge badge--success">Published</span>
            <?php elseif ($allDraft): ?>
                <span class="badge badge--warning">Draft</span>
            <?php else: ?>
                <span class="badge badge--neutral">Mixed status</span>
            <?php endif; ?>
        </dd>
    </div>
</section>

<?php if (!$hasSchedule): ?>

    <section class="card section-gap">
        <h2>Generate research schedule</h2>

        <p>
            The system will generate deadlines and milestones
            using the configured standard templates and schedule
            percentages.
        </p>

        <p>
            All generated records will initially be saved as
            <strong>Draft</strong>. Students and supervisors will
            not see them until you publish the schedule.
        </p>

        <form method="post"
              action="<?= BASE_URL ?>/coordinator/schedule">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= \App\Core\Csrf::generateToken() ?>">

            <input type="hidden"
                   name="period_id"
                   value="<?= (int) $period['period_id'] ?>">

            <input type="hidden"
                   name="action"
                   value="generate">

            <div class="form-actions">
                <button type="submit"
                        class="btn btn--primary"
                        onclick="return confirm('Generate the schedule for <?= htmlspecialchars($period['name'], ENT_QUOTES) ?>?');">
                    Generate schedule
                </button>

                <a class="btn btn--secondary"
                   href="<?= BASE_URL ?>/coordinator/research-period">
                    Back to research periods
                </a>
            </div>
        </form>
    </section>

<?php else: ?>

    <?php if ($allDraft): ?>

        <section class="card section-gap">
            <h2>Review and adjust dates</h2>

            <p>
                Review the automatically generated dates below.
                You can adjust draft dates before publishing.
                Dates must remain within the research period.
            </p>

            <form method="post"
                  action="<?= BASE_URL ?>/coordinator/schedule">

                <input type="hidden"
                       name="csrf_token"
                       value="<?= \App\Core\Csrf::generateToken() ?>">

                <input type="hidden"
                       name="period_id"
                       value="<?= (int) $period['period_id'] ?>">

                <input type="hidden"
                       name="action"
                       value="save_dates">

                <h3 class="mt-4">Deadlines</h3>

                <div class="table-wrap">
                    <table class="table table--medium">
                        <thead>
                            <tr>
                                <th scope="col">Deadline</th>
                                <th scope="col">Type</th>
                                <th scope="col">Due date</th>
                                <th scope="col">Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($deadlines as $deadline): ?>
                                <tr>
                                    <th scope="row">
                                        <?= htmlspecialchars($deadline['title']) ?>

                                        <?php if (!empty($deadline['description'])): ?>
                                            <p class="muted small">
                                                <?= htmlspecialchars($deadline['description']) ?>
                                            </p>
                                        <?php endif; ?>
                                    </th>

                                    <td>
                                        <?= htmlspecialchars($deadline['deadline_type']) ?>
                                    </td>

                                    <td>
                                        <input class="input"
                                               type="date"
                                               name="deadline_dates[<?= (int) $deadline['deadline_id'] ?>]"
                                               value="<?= date('Y-m-d', strtotime($deadline['due_at'])) ?>"
                                               min="<?= htmlspecialchars($period['start_date']) ?>"
                                               max="<?= htmlspecialchars($period['end_date']) ?>"
                                               required>
                                    </td>

                                    <td>
                                        <span class="badge badge--warning">
                                            Draft
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <h3 class="mt-5">Milestones</h3>

                <div class="table-wrap">
                    <table class="table table--medium">
                        <thead>
                            <tr>
                                <th scope="col">Milestone</th>
                                <th scope="col">Evaluator</th>
                                <th scope="col">Due date</th>
                                <th scope="col">Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($milestones as $milestone): ?>
                                <tr>
                                    <th scope="row">
                                        <?= htmlspecialchars($milestone['title']) ?>

                                        <?php if (!empty($milestone['description'])): ?>
                                            <p class="muted small">
                                                <?= htmlspecialchars($milestone['description']) ?>
                                            </p>
                                        <?php endif; ?>
                                    </th>

                                    <td>
                                        <?= htmlspecialchars($milestone['evaluator']) ?>
                                    </td>

                                    <td>
                                        <input class="input"
                                               type="date"
                                               name="milestone_dates[<?= (int) $milestone['milestone_id'] ?>]"
                                               value="<?= htmlspecialchars($milestone['due_date']) ?>"
                                               min="<?= htmlspecialchars($period['start_date']) ?>"
                                               max="<?= htmlspecialchars($period['end_date']) ?>"
                                               required>
                                    </td>

                                    <td>
                                        <span class="badge badge--warning">
                                            Draft
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="form-actions mt-4">
                    <button type="submit" class="btn btn--primary">
                        Save schedule dates
                    </button>
                </div>
            </form>
        </section>

        <section class="card section-gap">
            <h2>Publish schedule</h2>

            <p>
                Once published, the deadlines and milestones become
                visible to students and supervisors. The schedule
                cannot be edited through this page after publication.
            </p>

            <form method="post"
                  action="<?= BASE_URL ?>/coordinator/schedule">

                <input type="hidden"
                       name="csrf_token"
                       value="<?= \App\Core\Csrf::generateToken() ?>">

                <input type="hidden"
                       name="period_id"
                       value="<?= (int) $period['period_id'] ?>">

                <input type="hidden"
                       name="action"
                       value="publish">

                <button type="submit"
                        class="btn btn--primary"
                        onclick="return confirm('Publish all deadlines and milestones for <?= htmlspecialchars($period['name'], ENT_QUOTES) ?>? Students and supervisors will be able to see them.');">
                    Publish schedule
                </button>
            </form>
        </section>

    <?php elseif ($allPublished): ?>

        <section class="card section-gap">
            <h2>Schedule published</h2>

            <p>
                This research-period schedule has been published.
                Students and supervisors can view its published
                deadlines and milestones.
            </p>

            <span class="badge badge--success">Published</span>
        </section>

        <section class="card section-gap">
            <h2>Published deadlines</h2>

            <div class="table-wrap">
                <table class="table table--medium">
                    <thead>
                        <tr>
                            <th scope="col">Deadline</th>
                            <th scope="col">Type</th>
                            <th scope="col">Due date</th>
                            <th scope="col">Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($deadlines as $deadline): ?>
                            <tr>
                                <th scope="row">
                                    <?= htmlspecialchars($deadline['title']) ?>
                                </th>

                                <td>
                                    <?= htmlspecialchars($deadline['deadline_type']) ?>
                                </td>

                                <td>
                                    <?= date('d M Y', strtotime($deadline['due_at'])) ?>
                                </td>

                                <td>
                                    <span class="badge badge--success">
                                        Published
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="card section-gap">
            <h2>Published milestones</h2>

            <div class="table-wrap">
                <table class="table table--medium">
                    <thead>
                        <tr>
                            <th scope="col">Milestone</th>
                            <th scope="col">Evaluator</th>
                            <th scope="col">Due date</th>
                            <th scope="col">Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($milestones as $milestone): ?>
                            <tr>
                                <th scope="row">
                                    <?= htmlspecialchars($milestone['title']) ?>
                                </th>

                                <td>
                                    <?= htmlspecialchars($milestone['evaluator']) ?>
                                </td>

                                <td>
                                    <?= date('d M Y', strtotime($milestone['due_date'])) ?>
                                </td>

                                <td>
                                    <span class="badge badge--success">
                                        Published
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

    <?php else: ?>

        <section class="card section-gap">
            <h2>Schedule requires attention</h2>

            <p>
                This period contains a mixture of draft and published
                records. The automatic publishing workflow has been
                stopped to prevent accidental partial publication.
                Please review the database records before proceeding.
            </p>
        </section>

    <?php endif; ?>

<?php endif; ?>

<div class="form-actions section-gap">
    <a class="btn btn--secondary"
       href="<?= BASE_URL ?>/coordinator/research-period">
        Back to research periods
    </a>
</div>

<?php require_once __DIR__ . '/../layouts/coordinator-footer.php'; ?>
