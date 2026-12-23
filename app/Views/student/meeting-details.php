<?php
$title = 'Meeting Details';
$activePage = 'meetings';

require_once __DIR__ . '/../layouts/header.php';

/**
 * Safely escape output.
 */
$escape = static function ($value): string {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
};

/**
 * Format date and time values.
 */
$formatDateTime = static function ($value): string {
    if (empty($value)) {
        return 'Not specified';
    }

    $timestamp = strtotime((string) $value);

    return $timestamp === false
        ? 'Not specified'
        : date('d M Y, h:i A', $timestamp);
};

/**
 * Prepare view data.
 */
$meeting = is_array($meeting ?? null) ? $meeting : [];
$presentations = is_array($presentations ?? null) ? $presentations : [];
$feedback = is_array($feedback ?? null) ? $feedback : null;

$meetingId = (int) ($meeting['meeting_id'] ?? 0);
$status = strtoupper((string) ($meeting['status'] ?? 'SCHEDULED'));

$scheduledTimestamp = !empty($meeting['scheduled_at'])
    ? strtotime((string) $meeting['scheduled_at'])
    : false;

$isPast = $scheduledTimestamp !== false && $scheduledTimestamp < time();

$statusLabel = $status === 'SCHEDULED' && $isPast
    ? 'Date passed'
    : ucwords(strtolower(str_replace('_', ' ', $status)));

$statusClass = match ($status) {
    'CANCELLED' => 'status-cancelled',
    'COMPLETED' => 'status-completed',
    default => $isPast ? 'status-passed' : 'status-scheduled',
};

$attendanceStatus = (string) (
    $meeting['attendance_status'] ?? 'NOT_MARKED'
);

$attendanceLabel = ucwords(
    strtolower(str_replace('_', ' ', $attendanceStatus))
);
?>

<div class="student-meetings-page student-meeting-details-page">



    <!-- Page heading -->
    <header class="page-head">
        <div class="page-head__text">
            <p class="eyebrow">SUPERVISION / MEETING DETAILS</p>

            <h1>
                <?= $escape($meeting['title'] ?? 'Supervision Meeting') ?>
            </h1>
        </div>

        <!-- Navigation -->

        <a href="<?= BASE_URL ?>/student/meetings" class="btn btn--secondary">
            ← Back to Meetings
        </a>
    </header>

    <div class="meeting-details-grid">
        <!-- LEFT COLUMN -->
        <main class="meeting-details-main">

            <!-- Meeting information -->
            <section class="meeting-panel">

                <div class="meeting-panel__heading">
                    <div>
                        <p class="eyebrow">SCHEDULE</p>
                        <h2>Meeting Information</h2>
                    </div>
                </div>

                <div class="meeting-detail-facts">

                    <div>
                        <span>Date and Time</span>
                        <strong>
                            <?= $escape(
                                $formatDateTime($meeting['scheduled_at'] ?? null)
                            ) ?>
                        </strong>
                    </div>

                    <div>
                        <span>Supervisor</span>
                        <strong>
                            <?= $escape($meeting['supervisor_name'] ?? 'Not specified') ?>
                        </strong>
                    </div>

                    <div>
                        <span>Duration</span>
                        <strong>
                            <?= !empty($meeting['duration_minutes'])
                                ? (int) $meeting['duration_minutes'] . ' minutes'
                                : 'Not specified' ?>
                        </strong>
                    </div>

                    <div>
                        <span>Venue</span>
                        <strong>
                            <?= $escape($meeting['venue'] ?? 'Not specified') ?>
                        </strong>
                    </div>

                    <div>
                        <span>Attendance</span>
                        <strong>
                            <?= $escape($attendanceLabel) ?>
                        </strong>
                    </div>

                    <div>
                        <span>Presentation Deadline</span>
                        <strong>
                            <?= $escape(
                                $formatDateTime($meeting['presentation_due_at'] ?? null)
                            ) ?>
                        </strong>
                    </div>

                </div>

                <?php if (!empty($meeting['meeting_link'])): ?>
                    <div class="meeting-join-link">
                        <a href="<?= $escape($meeting['meeting_link']) ?>" target="_blank" rel="noopener noreferrer">
                            Join Online Meeting &nearr;
                        </a>
                    </div>
                <?php endif; ?>

                <?php if (!empty($meeting['agenda'])): ?>
                    <div class="meeting-agenda">
                        <h3>Discussion Topics</h3>

                        <p>
                            <?= nl2br($escape($meeting['agenda'])) ?>
                        </p>
                    </div>
                <?php endif; ?>

            </section>


            <section class="meeting-panel meeting-confirmation">

                <div class="meeting-panel__heading">
                    <div>
                        <p class="eyebrow">MEETING CONFIRMATION</p>
                        <h2>Meeting Participation</h2>
                    </div>
                </div>

                <form method="POST" action="<?= BASE_URL ?>/student/meetings/update-participation">

                    <input type="hidden" name="csrf_token" value="<?= $escape($csrfToken ?? '') ?>">

                    <input type="hidden" name="meeting_id" value="<?= $meetingId ?>">

                    <div class="confirmation-field">

                        <label for="participation-response">
                            Will you be able to participate in this meeting?
                        </label>

                        <select id="participation-response" name="participation_response" required>

                            <option value="">Select your response</option>

                            <option value="WILL_PARTICIPATE" <?= empty($presentations) ? 'disabled' : '' ?>
                                <?= ($meeting['participation_response'] ?? '') === 'WILL_PARTICIPATE'
                                    ? 'selected' : '' ?>>
                                Yes, I will participate
                            </option>

                            <option value="WILL_NOT_PARTICIPATE" <?= ($meeting['participation_response'] ?? '') === 'WILL_NOT_PARTICIPATE'
                                ? 'selected' : '' ?>>
                                No, I will not participate
                            </option>

                        </select>

                    </div>

                    <div class="confirmation-reason" id="participation-reason-group" style="<?= ($meeting['participation_response'] ?? '') === 'WILL_NOT_PARTICIPATE'
                        ? '' : 'display:none;' ?>">

                        <label for="participation-reason">
                            Reason for not participating
                        </label>

                        <textarea id="participation-reason" name="participation_reason" rows="3"
                            placeholder="Please provide a reason..."><?= $escape($meeting['participation_reason'] ?? '') ?></textarea>

                    </div>

                    <?php if (empty($presentations)): ?>
                        <div class="confirmation-hint">
                            <span>
                                You must upload your presentation before confirming
                                that you will participate.
                            </span>
                        </div>
                    <?php endif; ?>

                    <div class="confirmation-actions">
                        <button type="submit" class="btn btn--primary">
                            Save Confirmation
                        </button>
                    </div>

                </form>

            </section>

            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const response = document.getElementById('participation-response');
                    const reasonGroup = document.getElementById('participation-reason-group');
                    const reason = document.getElementById('participation-reason');

                    if (!response || !reasonGroup || !reason) return;

                    function updateReasonVisibility() {
                        const notParticipating =
                            response.value === 'WILL_NOT_PARTICIPATE';

                        reasonGroup.style.display = notParticipating ? '' : 'none';
                        reason.required = notParticipating;

                        if (!notParticipating) {
                            reason.value = '';
                        }
                    }

                    response.addEventListener('change', updateReasonVisibility);
                    updateReasonVisibility();
                });
            </script>


            <!-- Presentation submission -->
            <section class="meeting-panel">

                <div class="meeting-panel__heading">
                    <div>
                        <p class="eyebrow">DOCUMENT SUBMISSION</p>
                        <h2>Presentation</h2>
                    </div>
                </div>

                <?php if ($status === 'CANCELLED'): ?>

                    <p class="meeting-note">
                        Presentation submissions are unavailable because this meeting has been cancelled.
                    </p>

                <?php elseif (!empty($presentations)): ?>

                    <?php $presentation = $presentations[0]; ?>

                    <div class="meeting-version">

                        <div>
                            <strong>
                                <?= $escape($presentation['original_filename'] ?? 'Presentation') ?>
                            </strong>

                            <span>
                                Submitted on
                                <?= $escape($formatDateTime($presentation['submitted_at'] ?? null)) ?>
                            </span>

                            <?php if (!empty($presentation['is_late'])): ?>
                                <span class="meeting-status status-passed">
                                    Late Submission
                                </span>
                            <?php endif; ?>
                        </div>

                        <div class="meeting-version__actions">

                            <a class="btn btn--secondary btn--sm"
                                href="<?= BASE_URL ?>/student/meetings/download-presentation?id=<?= (int) $presentation['presentation_id'] ?>">
                                Download
                            </a>

                            <form method="POST" action="<?= BASE_URL ?>/student/meetings/delete-presentation" data-confirm
                                data-confirm-title="Remove Presentation?"
                                data-confirm-message="Are you sure you want to remove this presentation? You can upload a replacement afterwards."
                                data-confirm-button="Yes, Remove">

                                <input type="hidden" name="csrf_token" value="<?= $escape($csrfToken ?? '') ?>">

                                <input type="hidden" name="meeting_id" value="<?= $meetingId ?>">

                                <button type="submit" class="btn btn--danger">
                                    Remove
                                </button>

                            </form>

                        </div>

                    </div>

                    <p class="meeting-help">
                        You can remove this presentation and upload a replacement if necessary.
                    </p>

                <?php else: ?>

                    <form class="meeting-upload-form" method="POST"
                        action="<?= BASE_URL ?>/student/meetings/upload-presentation" enctype="multipart/form-data">

                        <input type="hidden" name="csrf_token" value="<?= $escape($csrfToken ?? '') ?>">

                        <input type="hidden" name="meeting_id" value="<?= $meetingId ?>">

                        <label for="meeting-presentation">
                            Upload Presentation or Supporting Document
                        </label>

                        <input id="meeting-presentation" type="file" name="presentation" accept=".pdf,.pptx,.docx" required>

                        <p class="meeting-help">
                            Accepted formats: PDF, PPTX and DOCX.
                            Maximum file size: 10 MB.
                        </p>

                        <button type="submit" class="btn btn--primary">
                            Upload Presentation
                        </button>

                    </form>

                <?php endif; ?>

            </section>


        </main>

        <!-- RIGHT COLUMN -->
        <aside class="meeting-details-sidebar">

            <!-- Supervisor feedback -->
            <section class="meeting-panel">

                <div class="meeting-panel__heading">
                    <div>
                        <p class="eyebrow">SUPERVISOR REVIEW</p>
                        <h2>Supervisor Feedback</h2>
                    </div>
                </div>

                <?php if ($feedback): ?>

                    <p class="meeting-feedback-date">
                        Feedback provided on
                        <?= $escape(
                            $formatDateTime($feedback['feedback_date'] ?? null)
                        ) ?>
                    </p>

                    <?php
                    $feedbackSections = [
                        [
                            'label' => 'Strengths',
                            'key' => 'strengths'
                        ],
                        [
                            'label' => 'Areas for Improvement',
                            'key' => 'improvement_areas'
                        ],
                        [
                            'label' => 'Required Improvements',
                            'key' => 'required_improvements'
                        ],
                        [
                            'label' => 'General Comments',
                            'key' => 'general_comments'
                        ],
                    ];

                    $hasFeedbackContent = false;
                    ?>

                    <?php foreach ($feedbackSections as $section): ?>

                        <?php if (!empty($feedback[$section['key']])): ?>

                            <?php $hasFeedbackContent = true; ?>

                            <div class="meeting-feedback-block">

                                <h3>
                                    <?= $escape($section['label']) ?>
                                </h3>

                                <p>
                                    <?= nl2br(
                                        $escape($feedback[$section['key']])
                                    ) ?>
                                </p>

                            </div>

                        <?php endif; ?>

                    <?php endforeach; ?>

                    <?php if (!$hasFeedbackContent): ?>

                        <p class="meeting-note">
                            Feedback has been recorded, but no comments
                            are currently available.
                        </p>

                    <?php endif; ?>

                <?php else: ?>

                    <p class="meeting-note">
                        Your supervisor has not provided feedback
                        for this meeting yet.
                    </p>

                <?php endif; ?>

            </section>

        </aside>

    </div>

</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>