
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
?>

<div class="page-head">
    <div class="page-head__text">
        <p class="eyebrow">Supervisor / Meetings</p>
        <h1><?= $escape($meeting['title']) ?></h1>
        <p class="muted">
            <?= $escape($meeting['research_period']) ?>
        </p>
    </div>

    <div>
        <a href="<?= BASE_URL ?>/supervisor/meetings"
           class="btn btn--secondary">
            Back to Meetings
        </a>
    </div>
</div>

<section class="card mb-5">
    <div class="card__head">
        <div>
            <h2>Meeting Information</h2>
            <p class="muted">Schedule and meeting arrangements</p>
        </div>
    </div>

    <div class="form-row">
        <div>
            <label>Date and Time</label>
            <p>
                <strong>
                    <?= $escape(date('d M Y, h:i A', strtotime($meeting['scheduled_at']))) ?>
                </strong>
            </p>
        </div>

        <div>
            <label>Presentation Deadline</label>
            <p>
                <strong>
                    <?= $escape(date('d M Y, h:i A', strtotime($meeting['presentation_due_at']))) ?>
                </strong>
            </p>
        </div>

        <div>
            <label>Research Period</label>
            <p><?= $escape($meeting['research_period']) ?></p>
        </div>

        <div>
            <label>Status</label>
            <p>
                <span class="badge">
                    <?= $escape($meeting['status']) ?>
                </span>
            </p>
        </div>

        <div>
            <label>Venue</label>
            <p><?= $escape($meeting['venue'] ?: 'Not specified') ?></p>
        </div>

        <div>
            <label>Meeting Link</label>
            <p>
                <?php if (!empty($meeting['meeting_link'])): ?>
                    <a href="<?= $escape($meeting['meeting_link']) ?>"
                       target="_blank"
                       rel="noopener noreferrer">
                        Join Meeting
                    </a>
                <?php else: ?>
                    Not specified
                <?php endif; ?>
            </p>
        </div>
    </div>

    <?php if (!empty($meeting['agenda'])): ?>
        <div class="mt-4">
            <label>Agenda</label>
            <p><?= nl2br($escape($meeting['agenda'])) ?></p>
        </div>
    <?php endif; ?>
</section>

<section class="card mb-5">
    <div class="card__head">
        <div>
            <h2>Student Presentations</h2>
            <p class="muted">
                <?= $submittedCount ?> of <?= $totalParticipants ?>
                students have submitted their presentations.
            </p>
        </div>
    </div>

    <?php if (empty($participants)): ?>

        <div class="empty-state">
            <p>No students have been added to this meeting.</p>
        </div>

    <?php else: ?>

        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Research Project</th>
                        <th>Presentation</th>
                        <th>Submitted</th>
                        <th>Attendance</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($participants as $participant): ?>
                        <tr>
                            <td>
                                <strong>
                                    <?= $escape($participant['student_name']) ?>
                                </strong>
                                <div class="cell-sub">
                                    <?= $escape($participant['registration_no']) ?>
                                </div>
                            </td>

                            <td>
                                <?= $escape($participant['project_title']) ?>
                            </td>

                            <td>
                                <?php if (!empty($participant['presentation_id'])): ?>

                                    <strong>
                                        Version <?= (int) $participant['version_no'] ?>
                                    </strong>

                                    <div class="cell-sub">
                                        <?= $escape($participant['original_filename']) ?>
                                    </div>

                                    <a href="<?= BASE_URL ?>/supervisor/meetings/download-presentation?id=<?= (int) $participant['presentation_id'] ?>">
                                        Download
                                    </a>

                                    <?php if ((int) $participant['is_late'] === 1): ?>
                                        <div>
                                            <span class="badge">Late</span>
                                        </div>
                                    <?php endif; ?>

                                <?php else: ?>

                                    <span class="muted">Not submitted</span>

                                <?php endif; ?>
                            </td>

                            <td>
                                <?php if (!empty($participant['submitted_at'])): ?>
                                    <?= $escape(date(
                                        'd M Y, h:i A',
                                        strtotime($participant['submitted_at'])
                                    )) ?>
                                <?php else: ?>
                                    <span class="muted">—</span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <?= $escape($participant['attendance_status']) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    <?php endif; ?>
</section>

<section class="card">
    <div class="card__head">
        <div>
            <h2>Individual Student Feedback</h2>
            <p class="muted">
                Feedback and action items recorded for each participant
            </p>
        </div>
    </div>

    <?php foreach ($participants as $participant): ?>

        <div class="mb-5">
            <h3><?= $escape($participant['student_name']) ?></h3>

            <p class="muted">
                <?= $escape($participant['registration_no']) ?>
                · <?= $escape($participant['project_title']) ?>
            </p>

            <?php if (!empty($participant['feedback_id'])): ?>

                <div class="form-row">
                    <div>
                        <label>Strengths</label>
                        <p><?= nl2br($escape($participant['strengths'])) ?></p>
                    </div>

                    <div>
                        <label>Areas for Improvement</label>
                        <p><?= nl2br($escape($participant['improvement_areas'])) ?></p>
                    </div>

                    <div>
                        <label>Required Improvements</label>
                        <p><?= nl2br($escape($participant['required_improvements'])) ?></p>
                    </div>

                    <div>
                        <label>General Comments</label>
                        <p><?= nl2br($escape($participant['general_comments'])) ?></p>
                    </div>
                </div>

                <h4>Action Items</h4>

                <?php
                $feedbackId = (int) $participant['feedback_id'];
                $actionItems = $actionItemsByFeedback[$feedbackId] ?? [];
                ?>

                <?php if (empty($actionItems)): ?>

                    <p class="muted">No action items recorded.</p>

                <?php else: ?>

                    <div class="table-wrap">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Action</th>
                                    <th>Due Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($actionItems as $action): ?>
                                    <tr>
                                        <td><?= $escape($action['action_description']) ?></td>
                                        <td>
                                            <?= !empty($action['due_date'])
                                                ? $escape(date('d M Y', strtotime($action['due_date'])))
                                                : '—' ?>
                                        </td>
                                        <td><?= $escape($action['status']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                <?php endif; ?>

                <?php if (!empty($participant['feedback_date'])): ?>
                    <p class="cell-sub">
                        Feedback date:
                        <?= $escape(date(
                            'd M Y',
                            strtotime($participant['feedback_date'])
                        )) ?>
                    </p>
                <?php endif; ?>

            <?php else: ?>

                <p class="muted">
                    Feedback has not yet been recorded for this student.
                </p>

            <?php endif; ?>
        </div>

        <hr>

    <?php endforeach; ?>
</section>

<?php require_once __DIR__ . '/../layouts/supervisor-footer.php'; ?>
