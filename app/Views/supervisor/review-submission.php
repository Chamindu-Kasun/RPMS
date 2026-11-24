<?php
$title = 'Review Submission';
$activePage = 'reviews';

$successMsg = \App\Core\Session::getFlash('success');
$errorMsg = \App\Core\Session::getFlash('error');

require_once __DIR__ . '/../layouts/supervisor-header.php';

$submissionId = (int) $submission['submission_id'];
$currentVersion = (int) $submission['version_no'];
$isSubmitted = $submission['status'] === 'SUBMITTED';
?>

<div class="page-head">

    <div class="page-head__text">

        <p class="eyebrow">
            <a href="<?= BASE_URL ?>/supervisor/reviews">Review Queue</a>
            / Submission
        </p>

        <h1>Review Submission</h1>

        <p class="lede">
            Evaluate the submitted research document and provide feedback.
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

        <!-- Submission Details -->
        <section class="card">

            <div class="card__head">

                <h2>Submission Details</h2>

                <span class="badge badge--info">
                    <?= htmlspecialchars(str_replace('_', ' ', $submission['status'])) ?>
                </span>

            </div>

            <div class="submission-info">

                <div class="submission-info__item">
                    <span class="submission-info__label">Student</span>
                    <span class="submission-info__value">
                        <?= htmlspecialchars($submission['student_name']) ?>
                    </span>
                </div>

                <div class="submission-info__item">
                    <span class="submission-info__label">Registration No.</span>
                    <span class="submission-info__value">
                        <?= htmlspecialchars($submission['registration_no']) ?>
                    </span>
                </div>

                <div class="submission-info__item">
                    <span class="submission-info__label">Project</span>
                    <span class="submission-info__value">
                        <?= htmlspecialchars($submission['project_title']) ?>
                    </span>
                </div>

                <div class="submission-info__item">
                    <span class="submission-info__label">Submission</span>
                    <span class="submission-info__value">
                        Literature Review
                    </span>
                </div>

                <div class="submission-info__item">
                    <span class="submission-info__label">Current Version</span>
                    <span class="submission-info__value">
                        <span class="badge badge--success">
                            Version <?= $currentVersion ?>
                        </span>
                    </span>
                </div>

                <div class="submission-info__item">
                    <span class="submission-info__label">Submitted Date</span>
                    <span class="submission-info__value">
                        <?= !empty($submission['submitted_at'])
                            ? htmlspecialchars(date('d M Y, h:i A', strtotime($submission['submitted_at'])))
                            : 'Not submitted' ?>
                    </span>
                </div>

                <div class="submission-info__item">
                    <span class="submission-info__label">Submission Timing</span>
                    <span class="submission-info__value">
                        <?php if ((int) $submission['is_late'] === 1): ?>
                            <span class="badge badge--warning">Late Submission</span>
                        <?php else: ?>
                            <span class="badge badge--success">Submitted on Time</span>
                        <?php endif; ?>
                    </span>
                </div>

                <div class="submission-info__item">
                    <span class="submission-info__label">Deadline</span>
                    <span class="submission-info__value">
                        <?= !empty($submission['due_at'])
                            ? htmlspecialchars(date('d M Y, h:i A', strtotime($submission['due_at'])))
                            : 'Not specified' ?>
                    </span>
                </div>

            </div>

        </section>

        <!-- Submitted Document -->
        <section class="card">

            <h2>Submitted Document</h2>

            <?php if (!empty($submission['original_filename'])): ?>

                <p>
                    <strong>
                        <?= htmlspecialchars($submission['original_filename']) ?>
                    </strong>
                </p>

                <p class="muted small">
                    <?= number_format(((int) $submission['file_size']) / 1024, 1) ?> KB
                </p>

                <a class="btn btn--primary"
                    href="<?= BASE_URL ?>/supervisor/submissions/download?version_id=<?= (int) $submission['version_id'] ?>">
                    Download Document
                </a>

                <!-- Summary / Abstract -->
                <div class="mt-4">
                    <h4>Summary:</h4>

                    <p>
                        <?= !empty($submission['summary'])
                            ? nl2br(htmlspecialchars($submission['summary']))
                            : 'No summary provided.' ?>
                    </p>
                </div>

                <!-- Notes from Student -->
                <div class="mt-4">
                    <h4>Notes:</h4>

                    <p>
                        <?= !empty($submission['change_notes'])
                            ? nl2br(htmlspecialchars($submission['change_notes']))
                            : 'No additional notes provided.' ?>
                    </p>
                </div>

            <?php else: ?>

                <p class="empty-state small">
                    No document file was attached.
                </p>

            <?php endif; ?>

        </section>




        <!-- Version History -->
        <section class="card">

            <h2>Version History</h2>

            <?php if (empty($versions)): ?>

                <p class="empty-state small">
                    No version history available.
                </p>

            <?php else: ?>

                <?php foreach ($versions as $version): ?>

                    <div class="feedback-item">

                        <div class="card__head">

                            <strong>
                                Version <?= (int) $version['version_no'] ?>
                            </strong>

                            <?php if ((int) $version['version_no'] === $currentVersion): ?>
                                <span class="badge badge--success">Current Version</span>
                            <?php endif; ?>

                        </div>

                        <p class="small">
                            <?= htmlspecialchars($version['original_filename'] ?? 'No file') ?>
                        </p>

                        <p class="muted small">
                            Submitted:
                            <?= !empty($version['submitted_at'])
                                ? htmlspecialchars(date('d M Y, h:i A', strtotime($version['submitted_at'])))
                                : 'Not submitted' ?>
                        </p>

                        <?php if (!empty($version['submitted_at'])): ?>

                            <?php if ((int) $version['is_late'] === 1): ?>
                                <span class="badge badge--warning">Late</span>
                            <?php else: ?>
                                <span class="badge badge--success">On time</span>
                            <?php endif; ?>

                        <?php endif; ?>

                        <?php if (!empty($version['version_id']) && !empty($version['original_filename'])): ?>

                            <div style="margin-top: 1rem;">
                                <a class="btn btn--primary"
                                    href="<?= BASE_URL ?>/supervisor/submissions/download?version_id=<?= (int) $version['version_id'] ?>">
                                    Download this version
                                </a>
                            </div>

                        <?php endif; ?>

                        <div class="mt-4">

                            <h4>Supervisor Feedback:</h4>

                            <?php
                            $versionFeedback = array_filter(
                                $feedback,
                                function ($item) use ($version) {
                                    return (int) $item['version_no'] === (int) $version['version_no'];
                                }
                            );
                            ?>

                            <?php if (empty($versionFeedback)): ?>

                                <p class="empty-state small">
                                    No feedback provided for this version.
                                </p>

                            <?php else: ?>

                                <?php foreach ($versionFeedback as $item): ?>

                                    <div class="feedback-item">

                                        <p>
                                            <strong>
                                                <?= htmlspecialchars($item['reviewer_name']) ?>
                                            </strong>
                                        </p>

                                        <p>
                                            <?= nl2br(htmlspecialchars($item['comment'])) ?>
                                        </p>

                                        <?php if (!empty($item['decision'])): ?>

                                            <span class="badge badge--neutral">
                                                <?= htmlspecialchars(str_replace('_', ' ', $item['decision'])) ?>
                                            </span>

                                        <?php endif; ?>

                                        <p class="muted small">
                                            <?= htmlspecialchars(date('d M Y, h:i A', strtotime($item['created_at']))) ?>
                                        </p>

                                    </div>

                                <?php endforeach; ?>

                            <?php endif; ?>

                        </div>

                    </div>

                <?php endforeach; ?>

            <?php endif; ?>

        </section>


    </div>

    <aside class="stack">

        <!-- Submit Review -->
        <section class="card">

            <h2>Submit Your Review</h2>

            <?php if (!$isSubmitted): ?>

                <div class="alert alert--info">
                    This submission has already been processed.
                </div>

            <?php else: ?>

                <form method="POST" action="<?= BASE_URL ?>/supervisor/review-submission?id=<?= $submissionId ?>"
                    class="form-grid">

                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">

                    <input type="hidden" name="submission_id" value="<?= $submissionId ?>">

                    <div class="field">

                        <label for="comment">
                            Feedback / Comments <span class="req">*</span>
                        </label>

                        <textarea class="textarea textarea--tall" id="comment" name="comment" rows="7" required
                            placeholder="Provide clear and constructive feedback..."></textarea>

                    </div>

                    <div class="field">

                        <label>Decision</label>

                        <label class="radio">
                            <input type="radio" name="decision" value="COMMENT" checked>
                            Comment only
                        </label>

                        <label class="radio">
                            <input type="radio" name="decision" value="REVISION_REQUESTED">
                            Request revision
                        </label>

                        <label class="radio">
                            <input type="radio" name="decision" value="APPROVED">
                            Approve submission
                        </label>

                    </div>

                    <button type="submit" class="btn btn--primary">
                        Submit Review
                    </button>

                    <p class="muted small">
                        Your feedback will be recorded against Version
                        <?= $currentVersion ?>.
                    </p>

                </form>

            <?php endif; ?>

        </section>

        <a href="<?= BASE_URL ?>/supervisor/reviews" class="btn btn--secondary">
            Back to Review Queue
        </a>

    </aside>

</div>

<?php require_once __DIR__ . '/../layouts/supervisor-footer.php'; ?>