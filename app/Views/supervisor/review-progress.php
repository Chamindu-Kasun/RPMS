<?php
$title = 'Review Progress Report';
$activePage = 'reviews';

$successMsg = \App\Core\Session::getFlash('success');
$errorMsg = \App\Core\Session::getFlash('error');

require_once __DIR__ . '/../layouts/supervisor-header.php';

$reportId = (int) $report['report_id'];
$reviewed = !empty($report['reviewed_at']);
?>

<div class="page-head">
    <div class="page-head__text">
        <p class="eyebrow">
            <a href="<?= BASE_URL ?>/supervisor/reviews">Review Queue</a>
            / Progress Report
        </p>

        <h1>Review Progress Report #<?= $reportId ?></h1>

        <p class="lede">
            Review the student's progress and update the related milestone.
        </p>
    </div>
</div>

<?php if ($successMsg): ?>
    <div class="alert alert--success">
        <?= htmlspecialchars($successMsg) ?>
    </div>
<?php endif; ?>

<?php if ($errorMsg): ?>
    <div class="alert alert--danger">
        <?= htmlspecialchars($errorMsg) ?>
    </div>
<?php endif; ?>

<div class="layout-detail mt-4">

    <div class="stack">

        <!-- Student and Project Details -->
        <section class="card">

            <div class="card__head">
                <h2>Student and Project</h2>

                <?php if ($reviewed): ?>
                    <span class="badge badge--success">Reviewed</span>
                <?php else: ?>
                    <span class="badge badge--warning">Awaiting Review</span>
                <?php endif; ?>
            </div>

            <dl class="dl-grid">

                <dt>Student</dt>
                <dd><?= htmlspecialchars($report['student_name']) ?></dd>

                <dt>Registration No.</dt>
                <dd><?= htmlspecialchars($report['registration_no']) ?></dd>

                <dt>Project</dt>
                <dd><?= htmlspecialchars($report['project_title']) ?></dd>

                <dt>Submitted</dt>
                <dd>
                    <?= !empty($report['submitted_at'])
                        ? htmlspecialchars(date('d M Y, h:i A', strtotime($report['submitted_at'])))
                        : 'Not available' ?>
                </dd>

                <dt>Timing</dt>
                <dd>
                    <?php if ((int) $report['is_late'] === 1): ?>
                        <span class="badge badge--warning">Late submission</span>
                    <?php else: ?>
                        <span class="badge badge--success">Submitted on time</span>
                    <?php endif; ?>
                </dd>

                <dt>Related Milestone</dt>
                <dd>
                    <?= htmlspecialchars($report['milestone_title'] ?? 'Not linked') ?>
                </dd>

                <?php if (!empty($report['milestone_due_date'])): ?>
                    <dt>Milestone Due Date</dt>
                    <dd>
                        <?= htmlspecialchars(date('d M Y', strtotime($report['milestone_due_date']))) ?>
                    </dd>
                <?php endif; ?>

                <dt>Review Status</dt>
                <dd>
                    <?php if ($reviewed): ?>
                        Reviewed on
                        <?= htmlspecialchars(date('d M Y, h:i A', strtotime($report['reviewed_at']))) ?>
                    <?php else: ?>
                        Not reviewed yet
                    <?php endif; ?>
                </dd>

            </dl>
        </section>

        <!-- Work Completed -->
        <section class="card">
            <h2>Work Completed</h2>

            <p>
                <?= !empty($report['work_completed'])
                    ? nl2br(htmlspecialchars($report['work_completed']))
                    : 'No work details provided.' ?>
            </p>
        </section>

        <!-- Challenges -->
        <section class="card">
            <h2>Challenges and Blockers</h2>

            <p>
                <?= !empty($report['challenges'])
                    ? nl2br(htmlspecialchars($report['challenges']))
                    : 'No challenges reported.' ?>
            </p>
        </section>

        <!-- Next Steps -->
        <section class="card">
            <h2>Planned Next Steps</h2>

            <p>
                <?= !empty($report['next_steps'])
                    ? nl2br(htmlspecialchars($report['next_steps']))
                    : 'No next steps provided.' ?>
            </p>
        </section>

        <!-- Feedback History -->
        <section class="card">
            <h2>Supervisor Feedback</h2>

            <?php if (empty($feedback)): ?>

                <p class="empty-state small">
                    No feedback has been provided yet.
                </p>

            <?php else: ?>

                <?php foreach ($feedback as $item): ?>

                    <div class="feedback-item">

                        <p>
                            <strong>
                                <?= htmlspecialchars($item['reviewer_name']) ?>
                            </strong>
                        </p>

                        <p>
                            <?= nl2br(htmlspecialchars($item['comment'])) ?>
                        </p>

                        <p class="muted small">
                            <?= htmlspecialchars(date('d M Y, h:i A', strtotime($item['created_at']))) ?>
                        </p>

                    </div>

                <?php endforeach; ?>

            <?php endif; ?>
        </section>

        <!-- Provide Feedback -->
        <section class="card">

            <h2>Provide Feedback</h2>

            <form
                method="POST"
                action="<?= BASE_URL ?>/supervisor/review-progress?id=<?= $reportId ?>"
                class="form-grid">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= htmlspecialchars($csrfToken) ?>">

                <input
                    type="hidden"
                    name="report_id"
                    value="<?= $reportId ?>">

                <div class="field">

                    <label for="comment">Feedback / Comments</label>

                    <textarea
                        class="textarea textarea--tall"
                        id="comment"
                        name="comment"
                        rows="6"
                        placeholder="Provide feedback on the student's progress..."></textarea>

                </div>

                <div class="form-actions">

                    <button
                        type="submit"
                        name="action"
                        value="save_feedback"
                        class="btn btn--secondary">
                        Save Feedback
                    </button>

                    <button
                        type="submit"
                        name="action"
                        value="mark_reviewed"
                        class="btn btn--primary">
                        Save and Mark as Reviewed
                    </button>

                </div>

                <p class="muted small">
                    You can mark the report as reviewed without entering a comment.
                    If you enter a comment, it will be saved with the review.
                </p>

            </form>

        </section>

    </div>

    <aside class="stack">

        <!-- Update Related Milestone -->
        <section class="card">

            <h2>Update Milestone</h2>

            <?php if (empty($report['milestone_id'])): ?>

                <p class="empty-state small">
                    This progress report is not linked to a milestone.
                </p>

            <?php else: ?>

                <?php
                $currentMilestone = null;

                foreach ($milestones as $milestone) {
                    if ((int) $milestone['milestone_id'] === (int) $report['milestone_id']) {
                        $currentMilestone = $milestone;
                        break;
                    }
                }
                ?>

                <?php if (!$currentMilestone): ?>

                    <p class="empty-state small">
                        The related milestone could not be found.
                    </p>

                <?php elseif (($currentMilestone['evaluator'] ?? '') !== 'SUPERVISOR'): ?>

                    <p class="empty-state small">
                        This milestone is evaluated by the panel.
                        Its status cannot be updated by the supervisor.
                    </p>

                    <p>
                        <strong><?= htmlspecialchars($currentMilestone['title']) ?></strong>
                    </p>

                    <span class="badge badge--info">Panel Evaluation</span>

                <?php else: ?>

                    <p>
                        <strong><?= htmlspecialchars($currentMilestone['title']) ?></strong>
                    </p>

                    <p class="muted small">
                        Due:
                        <?= !empty($currentMilestone['due_date'])
                            ? htmlspecialchars(date('d M Y', strtotime($currentMilestone['due_date'])))
                            : 'Not specified' ?>
                    </p>

                    <form
                        method="POST"
                        action="<?= BASE_URL ?>/supervisor/review-progress?id=<?= $reportId ?>"
                        class="form-grid">

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= htmlspecialchars($csrfToken) ?>">

                        <input
                            type="hidden"
                            name="report_id"
                            value="<?= $reportId ?>">

                        <input
                            type="hidden"
                            name="action"
                            value="update_milestone">

                        <input
                            type="hidden"
                            name="milestone_id"
                            value="<?= (int) $currentMilestone['milestone_id'] ?>">

                        <div class="field">

                            <label for="milestone_status">
                                Milestone Status
                            </label>

                            <select
                                class="select"
                                name="milestone_status"
                                id="milestone_status"
                                required>

                                <option
                                    value="PENDING"
                                    <?= $currentMilestone['status'] === 'PENDING' ? 'selected' : '' ?>>
                                    Pending
                                </option>

                                <option
                                    value="IN_PROGRESS"
                                    <?= $currentMilestone['status'] === 'IN_PROGRESS' ? 'selected' : '' ?>>
                                    In Progress
                                </option>

                                <option
                                    value="COMPLETED"
                                    <?= $currentMilestone['status'] === 'COMPLETED' ? 'selected' : '' ?>>
                                    Completed
                                </option>

                            </select>

                        </div>

                        <button type="submit" class="btn btn--primary">
                            Update Milestone
                        </button>

                    </form>

                <?php endif; ?>

            <?php endif; ?>

        </section>

        <!-- Project Milestones -->
        <section class="card">

            <h2>Project Milestones</h2>

            <?php if (empty($milestones)): ?>

                <p class="empty-state small">
                    No milestones assigned.
                </p>

            <?php else: ?>

                <?php foreach ($milestones as $milestone): ?>

                    <div class="feedback-item">

                        <strong>
                            <?= htmlspecialchars($milestone['title']) ?>
                        </strong>

                        <p class="muted small">
                            Due:
                            <?= !empty($milestone['due_date'])
                                ? htmlspecialchars(date('d M Y', strtotime($milestone['due_date'])))
                                : 'Not specified' ?>
                        </p>

                        <span class="badge badge--info">
                            <?= htmlspecialchars(str_replace('_', ' ', $milestone['status'])) ?>
                        </span>

                        <?php if (!empty($milestone['evaluator'])): ?>
                            <p class="muted small">
                                Evaluator:
                                <?= htmlspecialchars($milestone['evaluator']) ?>
                            </p>
                        <?php endif; ?>

                    </div>

                <?php endforeach; ?>

            <?php endif; ?>

        </section>

        <!-- Previous Reports -->
        <section class="card">

            <h2>Previous Progress Reports</h2>

            <?php if (empty($previousReports)): ?>

                <p class="empty-state small">
                    No previous reports.
                </p>

            <?php else: ?>

                <?php foreach ($previousReports as $previous): ?>

                    <div class="feedback-item">

                        <strong>
                            Progress Report #<?= (int) $previous['report_id'] ?>
                        </strong>

                        <p class="muted small">
                            <?= htmlspecialchars(date('d M Y, h:i A', strtotime($previous['submitted_at']))) ?>
                        </p>

                        <?php if (!empty($previous['reviewed_at'])): ?>
                            <span class="badge badge--success">Reviewed</span>
                        <?php else: ?>
                            <span class="badge badge--warning">Not reviewed</span>
                        <?php endif; ?>

                        <?php if ((int) $previous['is_late'] === 1): ?>
                            <span class="badge badge--warning">Late</span>
                        <?php endif; ?>

                        <p class="mt-2">
                            <a href="<?= BASE_URL ?>/supervisor/review-progress?id=<?= (int) $previous['report_id'] ?>">
                                View Report
                            </a>
                        </p>

                    </div>

                <?php endforeach; ?>

            <?php endif; ?>

        </section>

    </aside>

</div>

<div class="mt-4 mb-4">
    <a href="<?= BASE_URL ?>/supervisor/reviews" class="btn btn--secondary">
        Back to Review Queue
    </a>
</div>

<?php require_once __DIR__ . '/../layouts/supervisor-footer.php'; ?>