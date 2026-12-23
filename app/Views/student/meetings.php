<?php
$title = 'My Meetings';
$activePage = 'meetings';

require_once __DIR__ . '/../layouts/header.php';

$escape = static function ($value): string {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
};

$formatDateTime = static function ($value): string {
    if (empty($value)) {
        return 'Not specified';
    }

    $timestamp = strtotime((string) $value);

    return $timestamp === false
        ? 'Not specified'
        : date('d M Y, h:i A', $timestamp);
};

$upcomingMeetings = is_array($upcomingMeetings ?? null)
    ? $upcomingMeetings
    : [];

$pastMeetings = is_array($pastMeetings ?? null)
    ? $pastMeetings
    : [];

$totalMeetings = count($upcomingMeetings) + count($pastMeetings);

/**
 * Returns the display status and CSS class for a meeting.
 */
$getMeetingStatus = static function (array $meeting): array {
    $status = (string) ($meeting['status'] ?? 'SCHEDULED');

    $scheduledAt = strtotime((string) ($meeting['scheduled_at'] ?? ''));

    $displayStatus = (
        $status === 'SCHEDULED'
        && $scheduledAt !== false
        && $scheduledAt < time()
    ) ? 'DATE_PASSED' : $status;

    $statusClass = match ($displayStatus) {
        'CANCELLED' => 'status-cancelled',
        'COMPLETED' => 'status-completed',
        'DATE_PASSED' => 'status-passed',
        default => 'status-scheduled',
    };

    $statusLabel = $displayStatus === 'DATE_PASSED'
        ? 'Date passed'
        : ucwords(strtolower(str_replace('_', ' ', $displayStatus)));

    return [
        'label' => $statusLabel,
        'class' => $statusClass,
    ];
};

/**
 * Displays an upcoming meeting as a card.
 */
$renderMeeting = static function (array $meeting) use ($escape, $formatDateTime, $getMeetingStatus): void {
    $status = $getMeetingStatus($meeting);
    $hasPresentation = !empty($meeting['presentation_id']);
    ?>
    <article class="student-meeting-card">

        <div class="student-meeting-card__top">
            <div class="student-meeting-card__title">
                <h3><?= $escape($meeting['title'] ?? 'Supervision meeting') ?></h3>

                <p class="student-meeting-card__date">
                    <span aria-hidden="true">◷</span>
                    <?= $escape($formatDateTime($meeting['scheduled_at'] ?? null)) ?>
                </p>
            </div>

            <span class="meeting-status <?= $escape($status['class']) ?>">
                <?= $escape($status['label']) ?>
            </span>
        </div>

        <div class="student-meeting-card__facts">

            <div>
                <span>Supervisor</span>
                <strong><?= $escape($meeting['supervisor_name'] ?? 'Not assigned') ?></strong>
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
                <span>Presentation deadline</span>
                <strong>
                    <?= $escape($formatDateTime($meeting['presentation_due_at'] ?? null)) ?>
                </strong>
            </div>

            <div>
                <span>Attendance</span>
                <strong>
                    <?= $escape(
                        ucwords(
                            strtolower(
                                str_replace(
                                    '_',
                                    ' ',
                                    $meeting['attendance_status'] ?? 'NOT_MARKED'
                                )
                            )
                        )
                    ) ?>
                </strong>
            </div>

        </div>

        <div class="student-meeting-card__bottom">

            <p class="student-meeting-card__submission">
                <?php if ($hasPresentation): ?>

                    <span class="meeting-indicator meeting-indicator--done">
                        Presentation submitted
                    </span>

                    <span class="student-meeting-card__filename">
                        <?= $escape($meeting['original_filename'] ?? 'File submitted') ?>
                    </span>

                    <?php if (!empty($meeting['is_late'])): ?>
                        <span class="meeting-status status-passed">Late</span>
                    <?php endif; ?>

                <?php else: ?>

                    <span class="meeting-indicator meeting-indicator--pending">
                        Presentation not submitted
                    </span>

                <?php endif; ?>
            </p>

            <a class="btn btn--secondary btn--sm"
                href="<?= BASE_URL ?>/student/meetings/view?id=<?= (int) ($meeting['meeting_id'] ?? 0) ?>">
                View details <span aria-hidden="true">→</span>
            </a>

        </div>

    </article>
    <?php
};
?>

<div class="student-meetings-page">

    <!-- PAGE HEADER -->
    <header class="page-head">
        <div class="page-head__text">
            <p class="eyebrow">Supervision</p>

            <h1>My Meetings</h1>
        </div>
    </header>


    <!-- MEETING OVERVIEW -->
    <section class="meeting-overview" aria-label="Meeting overview">

        <div class="meeting-overview__item">
            <span>Total meetings</span>
            <strong><?= $totalMeetings ?></strong>
        </div>

        <div class="meeting-overview__item">
            <span>Upcoming</span>
            <strong><?= count($upcomingMeetings) ?></strong>
        </div>

        <div class="meeting-overview__item">
            <span>Previous</span>
            <strong><?= count($pastMeetings) ?></strong>
        </div>

    </section>


    <!-- UPCOMING MEETINGS -->
    <section class="meeting-section" aria-labelledby="upcoming-heading">

        <div class="meeting-section__heading">
            <div>
                <p class="eyebrow">YOUR SCHEDULE</p>
                <h2 id="upcoming-heading">Upcoming meetings</h2>
            </div>
        </div>

        <?php if (empty($upcomingMeetings)): ?>

            <div class="meeting-empty">
                <strong>No upcoming meetings</strong>
                <p>Your supervisor has not scheduled another meeting yet.</p>
            </div>

        <?php else: ?>

            <div class="student-meeting-list">

                <?php foreach ($upcomingMeetings as $meeting): ?>
                    <?php $renderMeeting($meeting); ?>
                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </section>


    <!-- MEETING HISTORY -->
    <section class="meeting-section" aria-labelledby="history-heading">

        <div class="meeting-section__heading">
            <div>
                <p class="eyebrow">PREVIOUS SESSIONS</p>
                <h2 id="history-heading">Meeting history</h2>
            </div>
        </div>

        <?php if (empty($pastMeetings)): ?>

            <div class="meeting-empty">
                <strong>No meeting history</strong>
                <p>Previous meetings will appear here.</p>
            </div>

        <?php else: ?>

            <div class="meeting-history-table-wrapper">

                <table class="meeting-history-table">

                    <thead>
                        <tr>
                            <th>Meeting</th>
                            <th>Date &amp; Time</th>
                            <th>Supervisor</th>
                            <th>Attendance</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($pastMeetings as $meeting): ?>

                            <?php
                            $attendance = ucwords(
                                strtolower(
                                    str_replace(
                                        '_',
                                        ' ',
                                        $meeting['attendance_status'] ?? 'NOT_MARKED'
                                    )
                                )
                            );
                            ?>

                            <tr>

                                <td>
                                    <div class="meeting-history-title">
                                        <strong>
                                            <?= $escape($meeting['title'] ?? 'Supervision meeting') ?>
                                        </strong>
                                    </div>
                                </td>

                                <td>
                                    <span class="meeting-history-date">
                                        <?= $escape($formatDateTime($meeting['scheduled_at'] ?? null)) ?>
                                    </span>
                                </td>

                                <td>
                                    <?= $escape($meeting['supervisor_name'] ?? 'Not assigned') ?>
                                </td>

                                <td>
                                    <span class="meeting-attendance">
                                        <?= $escape($attendance) ?>
                                    </span>
                                </td>

                                <td>
                                    <a class="meeting-history-action"
                                        href="<?= BASE_URL ?>/student/meetings/view?id=<?= (int) ($meeting['meeting_id'] ?? 0) ?>">
                                        View details →
                                    </a>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php endif; ?>

    </section>

</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>