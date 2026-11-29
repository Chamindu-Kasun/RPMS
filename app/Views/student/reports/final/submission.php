
<?php

$title = $title ?? 'Final Submission';
$slug = $slug ?? '';
$category = 'finals';
$activePage = 'submissions';

$submissionConfig = $submissionConfig ?? [];

$submission = $submission ?? null;
$latestSubmittedVersion = $latestSubmittedVersion ?? null;
$feedback = $feedback ?? [];
$deadline = $deadline ?? null;
$academicYear = $academicYear ?? null;
$csrfToken = $csrfToken ?? '';

$evaluator = strtoupper($submissionConfig['evaluator'] ?? 'SUPERVISOR');

$evaluatorLabel = $evaluator === 'PANEL'
    ? 'Evaluation Panel'
    : 'Research Supervisor';

// --------------------------------------------------
// SUBMISSION STATUS
// --------------------------------------------------

$submissionStatus = $submission['status'] ?? null;

$statusLabels = [
    'SUBMITTED' => 'Submitted',
    'APPROVED' => 'Approved',
    'REVISION_REQUESTED' => 'Submitted'
];

$statusClasses = [
    'SUBMITTED' => 'badge--info',
    'APPROVED' => 'badge--success',
    'REVISION_REQUESTED' => 'badge--info'
];

$statusLabel = $statusLabels[$submissionStatus] ?? 'Submitted';
$statusClass = $statusClasses[$submissionStatus] ?? 'badge--info';

// An official submission cannot be edited or submitted again.
$hasSubmitted = (
    $submission &&
    in_array(
        $submissionStatus,
        ['SUBMITTED', 'APPROVED', 'REVISION_REQUESTED'],
        true
    )
);

// --------------------------------------------------
// DEADLINE CONFIGURATION
// --------------------------------------------------

$isDeadlinePublished = (
    !empty($deadline) &&
    ($deadline['status'] ?? '') === 'PUBLISHED'
);

$deadlineDate = $deadline['effective_due_at']
    ?? $deadline['due_at']
    ?? null;

$deadlineTimestamp = $deadlineDate
    ? strtotime($deadlineDate)
    : false;

$isLate = $deadlineTimestamp !== false
    && time() > $deadlineTimestamp;

// --------------------------------------------------
// FILE CONFIGURATION
// --------------------------------------------------

$allowedExtensions = $submissionConfig['allowed_extensions']
    ?? ['pdf', 'doc', 'docx'];

$allowedExtensions = array_values(array_unique(array_filter(
    array_map(
        static fn($extension) => strtolower(
            ltrim(trim((string) $extension), '.')
        ),
        $allowedExtensions
    ),
    static fn($extension) => preg_match('/^[a-z0-9]+$/', $extension)
)));

$accept = implode(',', array_map(
    static fn($extension) => '.' . $extension,
    $allowedExtensions
));

$allowedFormats = !empty($allowedExtensions)
    ? strtoupper(implode(', ', $allowedExtensions))
    : 'No file format specified';

$fileSizeLimit = '10 MB';

// --------------------------------------------------
// PAGE LABELS
// --------------------------------------------------

$isPresentation = in_array('ppt', $allowedExtensions, true)
    || in_array('pptx', $allowedExtensions, true);

$pageDescription = $isPresentation
    ? 'Submit your final research presentation.'
    : 'Submit your final research document.';

$documentLabel = $isPresentation
    ? 'Presentation File'
    : 'Research Document';

$documentHeading = $isPresentation
    ? 'Presentation'
    : 'Document';

// --------------------------------------------------
// FLASH MESSAGES
// --------------------------------------------------

$successMsg = \App\Core\Session::getFlash('success');
$errorMsg = \App\Core\Session::getFlash('error');

// --------------------------------------------------
// FILE DISPLAY HELPER
// --------------------------------------------------

$getFileType = static function ($filename) {
    $extension = strtolower(
        pathinfo((string) $filename, PATHINFO_EXTENSION)
    );

    return $extension !== ''
        ? strtoupper($extension)
        : 'FILE';
};

?>

<?php require_once __DIR__ . '/../../../layouts/header.php'; ?>


<!-- =====================================
     PAGE HEADER
====================================== -->

<div class="page-head">

    <div class="page-head__text">

        <p class="eyebrow">
            Submissions / Official Final Submissions
        </p>

        <h1>

            <?= htmlspecialchars($title) ?>

            <?php if ($hasSubmitted): ?>

                <span class="badge <?= htmlspecialchars($statusClass) ?>">
                    <?= htmlspecialchars($statusLabel) ?>
                </span>

            <?php endif; ?>

        </h1>

        <p class="lede">
            <?= htmlspecialchars($pageDescription) ?>
        </p>

    </div>

</div>


<!-- =====================================
     FLASH MESSAGES
====================================== -->

<?php if (!empty($successMsg)): ?>

    <div
        class="alert alert--success"
        style="margin-top: 1rem; margin-bottom: 1rem;"
        role="status"
    >
        <?= htmlspecialchars($successMsg) ?>
    </div>

<?php endif; ?>


<?php if (!empty($errorMsg)): ?>

    <div
        class="alert alert--danger"
        style="margin-top: 1rem; margin-bottom: 1rem;"
        role="alert"
    >
        <?= htmlspecialchars($errorMsg) ?>
    </div>

<?php endif; ?>


<!-- =====================================
     DEADLINE NOTICES
====================================== -->

<?php if (!$deadline): ?>

    <div class="alert alert--info" role="status" style="margin-top: 1rem; margin-bottom: 1rem;">

        The deadline for this submission has not been configured.
        Please contact your research coordinator.

    </div>

<?php elseif (!$isDeadlinePublished && !$hasSubmitted): ?>

    <div class="alert alert--info" role="status" style="margin-top: 1rem; margin-bottom: 1rem;">

        <strong>Submission Not Yet Open</strong>

        <p>
            This official submission will become available when
            the deadline is published.
        </p>

    </div>

<?php elseif ($isLate && !$hasSubmitted): ?>

    <div class="alert alert--danger" role="alert alert--danger" style="margin-top: 1rem; margin-bottom: 1rem;">

        <strong>Submission Deadline Passed</strong>

        <p>
            You are submitting after the deadline.
            Your submission may be recorded as late.
        </p>

    </div>

<?php endif; ?>


<!-- =====================================
     MAIN CONTENT
====================================== -->

<div class="literature-layout">


    <!-- =====================================
         LEFT: FINAL SUBMISSION
    ====================================== -->

    <section class="card literature-main-card">

        <div class="card__head">

            <h2>

                <?= $hasSubmitted
                    ? 'Submitted ' . $documentHeading
                    : 'Official Final Submission' ?>

            </h2>

        </div>


        <!-- =====================================
             SUBMITTED DOCUMENT
        ====================================== -->

        <?php if ($hasSubmitted): ?>

            <?php if ($latestSubmittedVersion): ?>

                <?php

                $submittedFilename =
                    $latestSubmittedVersion['original_filename'] ?? 'Document';

                $submittedFileType = $getFileType($submittedFilename);

                ?>

                <div class="submission-card">

                    <div class="submission-card-header">

                        <div>

                            <span class="submission-eyebrow">
                                <?= htmlspecialchars(strtoupper($title)) ?>
                            </span>

                            <h3>
                                Submitted <?= htmlspecialchars($documentHeading) ?>
                            </h3>

                            <p>
                                Your official submission has been received.
                            </p>

                        </div>

                        <span class="submission-status">

                            <span class="status-dot"></span>

                            <?= htmlspecialchars($statusLabel) ?>

                        </span>

                    </div>


                    <!-- SUBMISSION TITLE -->

                    <div class="submission-title">

                        <label>
                            <?= htmlspecialchars($documentHeading) ?> Title
                        </label>

                        <h2>
                            <?= htmlspecialchars($submission['title'] ?? $title) ?>
                        </h2>

                    </div>


                    <!-- SUMMARY -->

                    <div class="submission-summary">

                        <label>Summary / Abstract</label>

                        <p>
                            <?= nl2br(htmlspecialchars(
                                $latestSubmittedVersion['summary'] ?? ''
                            )) ?>
                        </p>

                    </div>


                    <!-- SUBMITTED FILE -->

                    <div class="submission-file">

                        <div class="file-icon">

                            <span>
                                <?= htmlspecialchars($submittedFileType) ?>
                            </span>

                        </div>

                        <div class="file-details">

                            <label>Submitted File</label>

                            <strong>
                                <?= htmlspecialchars($submittedFilename) ?>
                            </strong>

                            <small>
                                Version
                                <?= (int) ($latestSubmittedVersion['version_no'] ?? 1) ?>
                            </small>

                        </div>

                    </div>


                    <!-- SUBMISSION DATE -->

                    <div class="submission-metadata">

                        <div class="metadata-item">

                            <label>Submission Date</label>

                            <strong>

                                <?= !empty($latestSubmittedVersion['submitted_at'])
                                    ? htmlspecialchars(date(
                                        'd M Y, h:i A',
                                        strtotime($latestSubmittedVersion['submitted_at'])
                                    ))
                                    : 'Not available' ?>

                            </strong>

                        </div>

                    </div>


                    <!-- DOWNLOAD -->

                    <?php if (
                        !empty($latestSubmittedVersion['version_id']) &&
                        !empty($latestSubmittedVersion['original_filename'])
                    ): ?>

                        <div style="margin-top: 1rem;">

                            <a
                                href="<?= BASE_URL ?>/student/submissions/download?version_id=<?= (int) $latestSubmittedVersion['version_id'] ?>"
                                class="btn btn--secondary"
                            >
                                Download Submitted File
                            </a>

                        </div>

                    <?php endif; ?>

                </div>

            <?php else: ?>

                <div class="empty-state">
                    <p>No submitted document is available.</p>
                </div>

            <?php endif; ?>


            <!-- SUBMISSION MESSAGE -->

            <div class="alert alert--info" style="margin-top: 1rem;">

                <?php if ($submissionStatus === 'SUBMITTED'): ?>

                    Your submission has been received and is awaiting
                    <?= $evaluator === 'PANEL'
                        ? 'panel evaluation.'
                        : 'supervisor review.' ?>

                <?php elseif ($submissionStatus === 'APPROVED'): ?>

                    Your submission has been approved.

                <?php else: ?>

                    Your official submission has been received.

                <?php endif; ?>

                You cannot edit or submit this document again.

            </div>


        <!-- =====================================
             DEADLINE NOT PUBLISHED
        ====================================== -->

        <?php elseif (!$isDeadlinePublished): ?>

            <div class="empty-state">

                <p>
                    The official submission form is not available yet.
                    It will become available when the coordinator
                    publishes the deadline.
                </p>

            </div>


        <!-- =====================================
             OFFICIAL SUBMISSION FORM
        ====================================== -->

        <?php else: ?>

            <form
                class="form-grid"
                method="POST"
                action="<?= BASE_URL ?>/student/reports/final/<?= htmlspecialchars(rawurlencode($slug)) ?>"
                enctype="multipart/form-data"
            >

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= htmlspecialchars($csrfToken) ?>"
                >

                <input
                    type="hidden"
                    name="action"
                    value="submit"
                >


                <!-- DOCUMENT / PRESENTATION TITLE -->

                <div class="field">

                    <label for="title">

                        <?= htmlspecialchars($documentHeading) ?> Title

                        <span class="req">*</span>

                    </label>

                    <input
                        class="input"
                        type="text"
                        id="title"
                        name="title"
                        maxlength="200"
                        required
                        value="<?= htmlspecialchars(
                            $submission['title'] ?? $title
                        ) ?>"
                        placeholder="Enter your <?= strtolower($documentHeading) ?> title"
                    >

                </div>


                <!-- SUMMARY -->

                <div class="field">

                    <label for="summary">

                        Summary / Abstract

                        <span class="req">*</span>

                    </label>

                    <textarea
                        class="textarea textarea--tall"
                        id="summary"
                        name="summary"
                        required
                        placeholder="Briefly summarise the key content, findings and progress of this submission."
                    ></textarea>

                </div>


                <!-- FILE UPLOAD -->

                <div class="field">

                    <label for="document">

                        <?= htmlspecialchars($documentLabel) ?>

                        <span class="req">*</span>

                        <span class="muted">
                            (<?= htmlspecialchars($allowedFormats) ?>,
                            maximum <?= htmlspecialchars($fileSizeLimit) ?>)
                        </span>

                    </label>

                    <div class="file-drop">

                        <input
                            type="file"
                            id="document"
                            name="document"
                            accept="<?= htmlspecialchars($accept, ENT_QUOTES, 'UTF-8') ?>"
                            required
                        >

                    </div>

                    <p class="muted small">

                        Accepted formats: <?= htmlspecialchars($allowedFormats) ?>.

                        Maximum file size: <?= htmlspecialchars($fileSizeLimit) ?>.

                    </p>

                </div>


                <!-- ADDITIONAL NOTES -->

                <div class="field">

                    <label for="change_notes">

                        <?= $evaluator === 'PANEL'
                            ? 'Notes for Evaluation Panel'
                            : 'Notes for Supervisor' ?>

                    </label>

                    <textarea
                        class="textarea"
                        id="change_notes"
                        name="change_notes"
                        maxlength="1000"
                        placeholder="Provide any additional information about this submission."
                    ></textarea>

                </div>


                <!-- SUBMIT ACTION -->

                <div class="form-actions">

                    <button
                        class="btn btn--primary"
                        type="submit"
                        onclick="return confirm('Are you sure you want to submit this official submission? You will not be able to edit or submit it again afterwards.');"
                    >
                        Submit Final Submission
                    </button>

                </div>

            </form>

        <?php endif; ?>

    </section>


    <!-- =====================================
         RIGHT: SUBMISSION INFORMATION
    ====================================== -->

    <aside class="literature-sidebar">


        <!-- =====================================
             SUBMISSION INFORMATION
        ====================================== -->

        <section class="card literature-status-card">

            <h2>Submission Information</h2>

            <dl class="dl-grid small">


                <dt>Academic Year</dt>

                <dd>
                    <?= htmlspecialchars(
                        $academicYear ?? 'Not available'
                    ) ?>
                </dd>


                <dt>Deadline</dt>

                <dd>

                    <?= $deadlineTimestamp !== false
                        ? htmlspecialchars(date(
                            'd M Y, h:i A',
                            $deadlineTimestamp
                        ))
                        : 'Not assigned' ?>

                </dd>


                <dt>Evaluated By</dt>

                <dd>
                    <?= htmlspecialchars($evaluatorLabel) ?>
                </dd>


                <dt>Submission Type</dt>

                <dd>
                    <?= $isPresentation ? 'Presentation' : 'Document' ?>
                </dd>


            </dl>

        </section>


        <!-- =====================================
             EVALUATION FEEDBACK
        ====================================== -->

        <?php if ($hasSubmitted): ?>

            <section class="card literature-history-card">

                <div class="literature-history-header">

                    <h2>Evaluation Feedback</h2>

                </div>


                <div class="literature-history-scroll">

                    <?php if (!empty($feedback)): ?>

                        <?php foreach ($feedback as $feedbackItem): ?>

                            <div class="feedback-item">

                                <!-- REVIEWER -->

                                <div class="feedback-item-header">

                                    <strong>

                                        <?= htmlspecialchars(
                                            $feedbackItem['reviewer_name']
                                            ?? 'Evaluator'
                                        ) ?>

                                    </strong>


                                    <?php if (!empty($feedbackItem['decision'])): ?>

                                        <span class="badge badge--neutral">

                                            <?= htmlspecialchars(str_replace(
                                                '_',
                                                ' ',
                                                $feedbackItem['decision']
                                            )) ?>

                                        </span>

                                    <?php endif; ?>

                                </div>


                                <!-- FEEDBACK COMMENT -->

                                <p>

                                    <?= nl2br(htmlspecialchars(
                                        $feedbackItem['comment'] ?? ''
                                    )) ?>

                                </p>


                                <!-- FEEDBACK DATE -->

                                <p class="muted small">

                                    <?= !empty($feedbackItem['created_at'])
                                        ? htmlspecialchars(date(
                                            'd M Y, h:i A',
                                            strtotime($feedbackItem['created_at'])
                                        ))
                                        : '' ?>

                                </p>

                            </div>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <div class="empty-state">

                            <p>
                                <strong>No feedback available yet.</strong>
                            </p>

                            <p class="small">

                                Feedback from the
                                <?= htmlspecialchars($evaluatorLabel) ?>
                                will appear here after your submission
                                has been evaluated.

                            </p>

                        </div>

                    <?php endif; ?>

                </div>

            </section>

        <?php endif; ?>


    </aside>

</div>


<?php require_once __DIR__ . '/../../../layouts/footer.php'; ?>
