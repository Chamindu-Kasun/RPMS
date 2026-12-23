<?php
$title = 'Meeting Details';
$activePage = 'meetings';

require_once __DIR__ . '/../layouts/supervisor-header.php';

$escape = static fn($value): string =>
    htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');

$participants = $participants ?? [];
$actionItemsByFeedback = $actionItemsByFeedback ?? [];

$totalParticipants = count($participants);
$submittedCount = count(array_filter(
    $participants,
    static fn($p) => !empty($p['presentation_id'])
));

$meetingDate = !empty($meeting['scheduled_at'])
    ? date('d M Y', strtotime($meeting['scheduled_at']))
    : 'Not scheduled';

$meetingTime = !empty($meeting['scheduled_at'])
    ? date('h:i A', strtotime($meeting['scheduled_at']))
    : '';

$presentationDeadline = !empty($meeting['presentation_due_at'])
    ? date('d M Y, h:i A', strtotime($meeting['presentation_due_at']))
    : 'Not specified';

$status = strtolower((string) ($meeting['status'] ?? 'scheduled'));
$statusClass = preg_replace('/[^a-z0-9_-]/', '', $status);
?>

<div class="meeting-page">
    <div class="page-head meeting-hero">
        <div class="page-head__text">
            <p class="meeting-eyebrow">Supervisor / Meetings</p>
            <h1 class="meeting-title"><?= $escape($meeting['title'] ?? 'Meeting Details') ?></h1>
            <p class="meeting-period"><?= $escape($meeting['research_period'] ?? '') ?></p>
        </div>

        <a href="<?= BASE_URL ?>/supervisor/meetings" class="btn btn--secondary">
            ← Back to Meetings
        </a>
    </div>

    <section class="card meeting-panel">
        <div class="meeting-panel__header">
            <div>
                <h2>Meeting Information</h2>
                <p>Schedule and meeting arrangements</p>
            </div>
            <span class="meeting-status meeting-status--<?= $escape($statusClass) ?>">
                <?= $escape($meeting['status'] ?? 'Scheduled') ?>
            </span>
        </div>

        <div class="meeting-info-grid">
            <div class="meeting-info">
                <span class="meeting-info__label">Date and time</span>
                <p class="meeting-info__value">
                    <?= $escape($meetingDate) ?>
                    <?php if ($meetingTime): ?>
                        <span class="meeting-info__subvalue"><?= $escape($meetingTime) ?></span>
                    <?php endif; ?>
                </p>
            </div>

            <div class="meeting-info">
                <span class="meeting-info__label">Venue</span>
                <p class="meeting-info__value"><?= $escape($meeting['venue'] ?: 'Not specified') ?></p>
            </div>

            <div class="meeting-info">
                <span class="meeting-info__label">Meeting link</span>
                <p class="meeting-info__value">
                    <?php if (!empty($meeting['meeting_link'])): ?>
                        <a class="meeting-link" href="<?= $escape($meeting['meeting_link']) ?>" target="_blank"
                            rel="noopener noreferrer">
                            Join meeting ↗
                        </a>
                    <?php else: ?>
                        <span class="meeting-info__subvalue">Not specified</span>
                    <?php endif; ?>
                </p>
            </div>
        </div>

        <?php if (!empty($meeting['agenda'])): ?>
            <div class="meeting-agenda">
                <h3>Meeting agenda</h3>
                <p><?= nl2br($escape($meeting['agenda'])) ?></p>
            </div>
        <?php endif; ?>
    </section>

    <section class="card meeting-panel">
        <div class="meeting-panel__header">
            <div>
                <h2>Student Presentations</h2>
                <p>Presentation submissions and attendance for this meeting.</p>
            </div>
            <div class="meeting-progress">
                <strong><?= $submittedCount ?> / <?= $totalParticipants ?></strong>
                <span>Presentations submitted</span>
                <div class="meeting-progress__track" aria-label="Submission progress">
                    <div class="meeting-progress__fill"
                        style="width: <?= $totalParticipants > 0 ? (int) round(($submittedCount / $totalParticipants) * 100) : 0 ?>%">
                    </div>
                </div>
            </div>
        </div>

        <?php if (empty($participants)): ?>
            <div class="meeting-empty">
                <strong>No students added yet</strong>
                <span>Students assigned to this meeting will appear here.</span>
            </div>
        <?php else: ?>
            <div class="meeting-table-wrap">
                <table class="meeting-table">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Research project</th>
                            <th>Presentation</th>
                            <th>Submitted</th>
                            <th>Attendance</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($participants as $participant): ?>
                            <tr>
                                <td>
                                    <strong><?= $escape($participant['student_name']) ?></strong>
                                    <div class="cell-sub"><?= $escape($participant['registration_no']) ?></div>
                                </td>
                                <td><?= $escape($participant['project_title']) ?></td>
                                <td>
                                    <?php if (!empty($participant['presentation_id'])): ?>
                                        <a class="meeting-link"
                                            href="<?= BASE_URL ?>/supervisor/meetings/download-presentation?id=<?= (int) $participant['presentation_id'] ?>">
                                            Download ↓
                                        </a>
                                        <?php if ((int) $participant['is_late'] === 1): ?>
                                            <div><span class="meeting-tag meeting-tag--late">Late submission</span></div>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="cell-sub">Not submitted</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($participant['submitted_at'])): ?>
                                        <?= $escape(date('d M Y, h:i A', strtotime($participant['submitted_at']))) ?>
                                    <?php else: ?>
                                        <span class="cell-sub">—</span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <form method="POST" action="<?= BASE_URL ?>/supervisor/meetings/update-attendance"
                                        class="attendance-form">

                                        <input type="hidden" name="csrf_token" value="<?= $escape($csrfToken) ?>">

                                        <input type="hidden" name="meeting_id" value="<?= (int) $meeting['meeting_id'] ?>">

                                        <input type="hidden" name="participant_id"
                                            value="<?= (int) $participant['participant_id'] ?>">

                                        <select name="attendance_status" required>
                                            <option value="NOT_MARKED" <?= ($participant['attendance_status'] ?? 'NOT_MARKED') === 'NOT_MARKED' ? 'selected' : '' ?>>
                                                Not Marked
                                            </option>

                                            <option value="PRESENT" <?= ($participant['attendance_status'] ?? '') === 'PRESENT' ? 'selected' : '' ?>>
                                                Present
                                            </option>

                                            <option value="ABSENT" <?= ($participant['attendance_status'] ?? '') === 'ABSENT' ? 'selected' : '' ?>>
                                                Absent
                                            </option>

                                            <option value="EXCUSED" <?= ($participant['attendance_status'] ?? '') === 'EXCUSED' ? 'selected' : '' ?>>
                                                Excused
                                            </option>
                                        </select>

                                        <button type="submit" class="btn btn--primary btn--small">
                                            Save
                                        </button>
                                    </form>
                                </td>

                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>


    <section class="card meeting-panel">

        <div class="meeting-panel__header">
            <div>
                <h2>Individual Student Feedback</h2>
                <p>Provide and update feedback for each student.</p>
            </div>
        </div>

        <?php if (empty($participants)): ?>

            <div class="meeting-empty">
                <strong>No students available</strong>
                <span>Add students to the meeting to provide feedback.</span>
            </div>

        <?php else: ?>

            <?php foreach ($participants as $participant): ?>

                <article class="student-feedback">

                    <div class="student-feedback__heading">
                        <div>
                            <h3><?= $escape($participant['student_name']) ?></h3>

                            <p class="cell-sub">
                                <?= $escape($participant['registration_no']) ?>
                                · <?= $escape($participant['project_title']) ?>
                            </p>
                        </div>

                        <?php if (!empty($participant['feedback_id'])): ?>
                            <span class="meeting-tag">Feedback Saved</span>
                        <?php else: ?>
                            <span class="meeting-tag">Pending Feedback</span>
                        <?php endif; ?>
                    </div>

                    <form method="POST" action="<?= BASE_URL ?>/supervisor/meetings/save-feedback"
                        class="meeting-feedback-form">

                        <input type="hidden" name="csrf_token" value="<?= $escape($csrfToken) ?>">

                        <input type="hidden" name="meeting_id" value="<?= (int) $meeting['meeting_id'] ?>">

                        <input type="hidden" name="participant_id" value="<?= (int) $participant['participant_id'] ?>">

                        <div class="form-group">
                            <label>Strengths</label>
                            <textarea name="strengths" rows="3"
                                placeholder="Describe the student's strengths..."><?= $escape($participant['strengths'] ?? '') ?></textarea>
                        </div>

                        <div class="form-group">
                            <label>Areas for Improvement</label>
                            <textarea name="improvement_areas" rows="3"
                                placeholder="Describe areas that need improvement..."><?= $escape($participant['improvement_areas'] ?? '') ?></textarea>
                        </div>

                        <div class="form-group">
                            <label>Required Improvements</label>
                            <textarea name="required_improvements" rows="3"
                                placeholder="Specify the improvements expected from the student..."><?= $escape($participant['required_improvements'] ?? '') ?></textarea>
                        </div>

                        <div class="form-group">
                            <label>General Comments</label>
                            <textarea name="general_comments" rows="3"
                                placeholder="Enter additional comments..."><?= $escape($participant['general_comments'] ?? '') ?></textarea>
                        </div>

                        <div class="feedback-form__footer">

                            <?php if (!empty($participant['feedback_date'])): ?>
                                <span class="cell-sub">
                                    Last updated:
                                    <?= $escape(date(
                                        'd M Y, h:i A',
                                        strtotime($participant['feedback_date'])
                                    )) ?>
                                </span>
                            <?php else: ?>
                                <span class="cell-sub">Not yet submitted</span>
                            <?php endif; ?>

                            <button type="submit" class="btn btn--primary">
                                <?= !empty($participant['feedback_id'])
                                    ? 'Update Feedback'
                                    : 'Save Feedback' ?>
                            </button>

                        </div>

                    </form>

                </article>

            <?php endforeach; ?>

        <?php endif; ?>

    </section>

</div>

<?php require_once __DIR__ . '/../layouts/supervisor-footer.php'; ?>