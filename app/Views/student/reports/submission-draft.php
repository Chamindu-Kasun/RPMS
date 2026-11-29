
<?php

$title = $title ?? 'Submission';
$slug = $slug ?? '';
$category = $category ?? 'drafts';
$activePage = 'submissions';

$submissionConfig = $submissionConfig ?? [];

$submission = $submission ?? null;
$draftVersion = $draftVersion ?? null;
$latestVersion = $latestVersion ?? null;
$latestSubmittedVersion = $latestSubmittedVersion ?? null;
$versions = $versions ?? [];
$feedback = $feedback ?? [];
$deadline = $deadline ?? null;
$academicYear = $academicYear ?? null;
$csrfToken = $csrfToken ?? '';

$submissionStatus = $submission['status'] ?? 'DRAFT';

$statusLabels = [
    'DRAFT' => 'Draft',
    'SUBMITTED' => 'Submitted',
    'REVISION_REQUESTED' => 'Revision Requested',
    'APPROVED' => 'Approved'
];

$statusClasses = [
    'DRAFT' => 'badge--neutral',
    'SUBMITTED' => 'badge--info',
    'REVISION_REQUESTED' => 'badge--warning',
    'APPROVED' => 'badge--success'
];

$statusLabel = $statusLabels[$submissionStatus] ?? $submissionStatus;
$statusClass = $statusClasses[$submissionStatus] ?? 'badge--neutral';

$hasDraft = !empty($draftVersion);

$canEdit = (
    !$submission ||
    in_array($submissionStatus, ['DRAFT', 'REVISION_REQUESTED'], true)
);

// --------------------------------------------------
// FILE CONFIGURATION
// --------------------------------------------------

$allowedExtensions = $submissionConfig['allowed_extensions'] ?? ['pdf', 'doc', 'docx'];

$allowedExtensions = array_values(array_unique(array_filter(
    array_map(
        static fn($extension) => strtolower(ltrim(trim((string) $extension), '.')),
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
    ? 'Prepare and submit your research presentation.'
    : 'Prepare and submit your research document.';

$documentLabel = $isPresentation
    ? 'Presentation File'
    : 'Research Document';

$documentHeading = $isPresentation
    ? 'Presentation'
    : 'Document';

$successMsg = \App\Core\Session::getFlash('success');
$errorMsg = \App\Core\Session::getFlash('error');

// --------------------------------------------------
// FILE DISPLAY HELPER
// --------------------------------------------------

$getFileType = static function ($filename) {
    $extension = strtolower(pathinfo((string) $filename, PATHINFO_EXTENSION));

    return $extension !== ''
        ? strtoupper($extension)
        : 'FILE';
};

?>

<?php require_once __DIR__ . '/../../layouts/header.php'; ?>


<div class="page-head">

    <div class="page-head__text">

        <p class="eyebrow">
            Submissions / <?= htmlspecialchars(ucfirst($category)) ?>
        </p>

        <h1>

            <?= htmlspecialchars($title) ?>

            <span class="badge <?= htmlspecialchars($statusClass) ?>">
                <?= htmlspecialchars($statusLabel) ?>
            </span>

        </h1>

        <p class="lede">

            <?= htmlspecialchars($pageDescription) ?>

            Each submitted revision is maintained as a separate version.

        </p>

    </div>

</div>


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


<div class="literature-layout">


    <!-- =====================================
         LEFT: PREPARE SUBMISSION
    ====================================== -->

    <section class="card literature-main-card">

        <div class="card__head">

            <h2>

                <?php if (!$canEdit): ?>

                    Submitted <?= htmlspecialchars($documentHeading) ?>

                <?php elseif ($hasDraft): ?>

                    Edit Submission Draft

                <?php else: ?>

                    Prepare Submission

                <?php endif; ?>

            </h2>

        </div>


        <?php if (!$canEdit): ?>


            <!-- =====================================
                 READ-ONLY SUBMISSION DETAILS
            ====================================== -->

            <?php if ($latestSubmittedVersion): ?>

                <?php
                $submittedFilename = $latestSubmittedVersion['original_filename'] ?? 'Document';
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
                                Your submission has been successfully submitted.
                            </p>

                        </div>


                        <span class="submission-status">

                            <span class="status-dot"></span>

                            <?= htmlspecialchars($statusLabel) ?>

                        </span>

                    </div>


                    <div class="submission-title">

                        <label><?= htmlspecialchars($documentHeading) ?> Title</label>

                        <h2>

                            <?= htmlspecialchars(
                                $submission['title'] ?? $title
                            ) ?>

                        </h2>

                    </div>


                    <div class="submission-summary">

                        <label>Summary / Abstract</label>

                        <p>

                            <?= nl2br(htmlspecialchars(
                                $latestSubmittedVersion['summary'] ?? ''
                            )) ?>

                        </p>

                    </div>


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
                                <?= (int) $latestSubmittedVersion['version_no'] ?>

                            </small>

                        </div>

                    </div>


                    <div class="submission-metadata">

                        <div class="metadata-item">

                            <label>Version</label>

                            <strong>

                                <?= (int) $latestSubmittedVersion['version_no'] ?>

                            </strong>

                        </div>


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


                    <?php if (
                        !empty($latestSubmittedVersion['version_id'])
                        && !empty($latestSubmittedVersion['original_filename'])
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


            <div class="alert alert--info" style="margin-top: 1rem;">

                <?php if ($submissionStatus === 'SUBMITTED'): ?>

                    Your submission has been received and is awaiting
                    supervisor review.

                <?php elseif ($submissionStatus === 'APPROVED'): ?>

                    Your submission has been approved by your supervisor.

                <?php endif; ?>

                Editing is currently unavailable.

            </div>


        <?php else: ?>


            <!-- =====================================
                 EDITABLE DRAFT FORM
            ====================================== -->

            <form
                class="form-grid"
                method="POST"
                action="<?= BASE_URL ?>/student/reports/<?= htmlspecialchars(rawurlencode($slug)) ?>"
                enctype="multipart/form-data"
            >

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= htmlspecialchars($csrfToken) ?>"
                >


                <!-- DOCUMENT TITLE -->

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
                    ><?= htmlspecialchars(
                        $draftVersion['summary'] ?? ''
                    ) ?></textarea>

                </div>


                <!-- FILE UPLOAD -->

                <div class="field">

                    <label for="document">

                        <?= htmlspecialchars($documentLabel) ?>

                        <span class="muted">

                            (<?= htmlspecialchars($allowedFormats) ?>,
                            maximum <?= htmlspecialchars($fileSizeLimit) ?>)

                        </span>

                    </label>


                    <?php if (!empty($draftVersion['original_filename'])): ?>

                        <?php
                        $draftFilename = $draftVersion['original_filename'];
                        $draftFileType = $getFileType($draftFilename);
                        ?>

                        <div class="submission-file" style="margin-bottom: 1rem;">

                            <div class="file-icon">

                                <span>
                                    <?= htmlspecialchars($draftFileType) ?>
                                </span>

                            </div>


                            <div class="file-details">

                                <label>Current Draft File</label>

                                <strong>

                                    <?= htmlspecialchars($draftFilename) ?>

                                </strong>

                                <small>
                                    This file will be retained unless you upload another file.
                                </small>

                            </div>

                        </div>

                    <?php endif; ?>


                    <div class="file-drop">

                        <input
                            type="file"
                            id="document"
                            name="document"
                            accept="<?= htmlspecialchars($accept, ENT_QUOTES, 'UTF-8') ?>"
                        >

                    </div>


                    <p class="muted small">

                        Accepted formats: <?= htmlspecialchars($allowedFormats) ?>.

                        Maximum file size: <?= htmlspecialchars($fileSizeLimit) ?>.

                    </p>


                    <p class="muted small">

                        Upload a new file if required. Leave this field empty
                        to retain the previously uploaded draft file.

                    </p>

                </div>


                <!-- NOTES FOR SUPERVISOR -->

                <div class="field">

                    <label for="notes">

                        Notes for Supervisor

                    </label>

                    <textarea
                        class="textarea"
                        id="notes"
                        name="change_notes"
                        maxlength="1000"
                        placeholder="Explain the changes made or areas where you need guidance."
                    ><?= htmlspecialchars(
                        $draftVersion['change_notes'] ?? ''
                    ) ?></textarea>

                </div>


                <!-- REVISION NOTICE -->

                <?php if ($submissionStatus === 'REVISION_REQUESTED'): ?>

                    <div
                        class="alert alert--danger"
                        style="margin-top: 1rem; margin-bottom: 1rem;"
                        role="alert"
                    >

                        Your supervisor has requested revisions.

                        Update your submission and submit a revised version.

                    </div>

                <?php endif; ?>


                <!-- FORM ACTIONS -->

                <div class="form-actions">

                    <button
                        class="btn btn--secondary"
                        type="submit"
                        name="action"
                        value="draft"
                    >

                        Save as Draft

                    </button>


                    <button
                        class="btn btn--primary"
                        type="submit"
                        name="action"
                        value="submit"
                    >

                        Submit for Review

                    </button>

                </div>

            </form>

        <?php endif; ?>

    </section>



    <!-- =====================================
         RIGHT: STATUS + VERSION HISTORY
    ====================================== -->

    <aside class="literature-sidebar">


        <!-- STATUS -->

        <section class="card literature-status-card">

            <h2>Status</h2>

            <dl class="dl-grid small">


                <dt>Academic Year</dt>

                <dd>

                    <?= htmlspecialchars(
                        $academicYear ?? 'Not available'
                    ) ?>

                </dd>


                <dt>Current Status</dt>

                <dd>

                    <span class="badge <?= htmlspecialchars($statusClass) ?>">

                        <?= htmlspecialchars($statusLabel) ?>

                    </span>

                </dd>


                <dt>Due Date</dt>

                <dd>

                    <?= !empty($deadline['effective_due_at'])
                        ? htmlspecialchars(date(
                            'd M Y, h:i A',
                            strtotime($deadline['effective_due_at'])
                        ))
                        : (!empty($deadline['due_at'])
                            ? htmlspecialchars(date(
                                'd M Y, h:i A',
                                strtotime($deadline['due_at'])
                            ))
                            : 'Not assigned') ?>

                </dd>


                <dt>Evaluated By</dt>

                <dd>

                    <?= htmlspecialchars(
                        $submissionConfig['evaluator'] ?? 'Supervisor'
                    ) ?>

                </dd>


                <dt>Current Version</dt>

                <dd>

                    <?= (int) ($submission['current_version'] ?? 0) ?>

                </dd>


            </dl>

        </section>



        <!-- VERSION HISTORY & FEEDBACK -->

        <section class="card literature-history-card">

            <div class="literature-history-header">

                <h2>Version History & Feedback</h2>


                <span class="badge badge--neutral">

                    <?= count($versions) ?>

                    <?= count($versions) === 1
                        ? 'Version'
                        : 'Versions' ?>

                </span>

            </div>


            <!-- ONLY THIS SECTION SCROLLS -->

            <div class="literature-history-scroll">


                <?php if (!empty($versions)): ?>


                    <?php foreach ($versions as $version): ?>

                        <?php

                        $versionFeedback = array_filter(
                            $feedback,
                            function ($feedbackItem) use ($version) {

                                return (int) ($feedbackItem['version_no'] ?? 0)
                                    === (int) $version['version_no'];

                            }
                        );

                        $isSubmitted = !empty($version['submitted_at']);

                        $versionFilename = $version['original_filename'] ?? 'Document';
                        $versionFileType = $getFileType($versionFilename);

                        ?>


                        <div class="version-item">


                            <div class="version-item-header">

                                <strong>

                                    Version <?= (int) $version['version_no'] ?>

                                </strong>


                                <?php if ($isSubmitted): ?>

                                    <span class="badge badge--info">
                                        Submitted
                                    </span>

                                <?php else: ?>

                                    <span class="badge badge--neutral">
                                        Draft
                                    </span>

                                <?php endif; ?>

                            </div>



                            <!-- VERSION FILE -->

                            <div class="version-document">


                                <div class="version-document-icon">

                                    <?= htmlspecialchars($versionFileType) ?>

                                </div>


                                <div class="version-document-details">

                                    <strong>

                                        <?= htmlspecialchars($versionFilename) ?>

                                    </strong>


                                    <small>

                                        <?= $isSubmitted
                                            ? htmlspecialchars(date(
                                                'd M Y, h:i A',
                                                strtotime($version['submitted_at'])
                                            ))
                                            : 'Not submitted' ?>

                                    </small>

                                </div>

                            </div>



                            <!-- DOWNLOAD SUBMITTED VERSION -->

                            <?php if (
                                $isSubmitted
                                && !empty($version['version_id'])
                                && !empty($version['original_filename'])
                            ): ?>

                                <div class="version-download">

                                    <a
                                        href="<?= BASE_URL ?>/student/submissions/download?version_id=<?= (int) $version['version_id'] ?>"
                                        class="btn btn--secondary btn--sm"
                                    >

                                        Download <?= htmlspecialchars($documentHeading) ?>

                                    </a>

                                </div>

                            <?php endif; ?>



                            <!-- FEEDBACK -->

                            <div class="version-feedback">

                                <h4>Supervisor Feedback</h4>


                                <?php if (!empty($versionFeedback)): ?>


                                    <?php foreach ($versionFeedback as $feedbackItem): ?>

                                        <div class="feedback-item">


                                            <p class="small">

                                                <strong>

                                                    <?= htmlspecialchars(
                                                        $feedbackItem['reviewer_name']
                                                        ?? 'Supervisor'
                                                    ) ?>

                                                </strong>

                                            </p>



                                            <p class="small">

                                                <?= nl2br(htmlspecialchars(
                                                    $feedbackItem['comment'] ?? ''
                                                )) ?>

                                            </p>



                                            <?php if (!empty($feedbackItem['decision'])): ?>

                                                <span class="badge badge--neutral">

                                                    <?= htmlspecialchars(str_replace(
                                                        '_',
                                                        ' ',
                                                        $feedbackItem['decision']
                                                    )) ?>

                                                </span>

                                            <?php endif; ?>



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


                                    <p class="small empty-state">

                                        No supervisor feedback for this version yet.

                                    </p>


                                <?php endif; ?>


                            </div>


                        </div>


                    <?php endforeach; ?>


                <?php else: ?>


                    <p class="small empty-state">

                        No versions available yet.

                    </p>


                <?php endif; ?>


            </div>

        </section>


    </aside>

</div>


<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>
