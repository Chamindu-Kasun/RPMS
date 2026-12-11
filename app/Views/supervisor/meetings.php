
<?php
$title = 'Supervision Meetings';
$activePage = 'meetings';

require_once __DIR__ . '/../layouts/supervisor-header.php';

$escape = static fn($value): string =>
    htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');

$meetings = $meetings ?? [];

$upcomingMeetings = array_filter(
    $meetings,
    static fn($meeting) =>
        $meeting['status'] === 'SCHEDULED' &&
        strtotime($meeting['scheduled_at']) >= time()
);

$pastMeetings = array_filter(
    $meetings,
    static fn($meeting) =>
        $meeting['status'] !== 'SCHEDULED' ||
        strtotime($meeting['scheduled_at']) < time()
);
?>

<div class="page-head">
    <div class="page-head__text">
        <p class="eyebrow">Supervisor</p>
        <h1>Supervision Meetings</h1>
        <p class="muted">
            Schedule meetings, monitor student presentations and manage supervision sessions.
        </p>
    </div>

    <div>
        <a href="<?= BASE_URL ?>/supervisor/meetings/create"
           class="btn btn--primary">
            + Schedule Meeting
        </a>
    </div>
</div>

<!-- UPCOMING MEETINGS -->
<section class="card mb-5">
    <div class="card__head">
        <div>
            <h2>Upcoming Meetings</h2>
            <p class="muted">
                Meetings scheduled with your research students.
            </p>
        </div>

        <span class="badge badge--info">
            <?= count($upcomingMeetings) ?> upcoming
        </span>
    </div>

    <?php if (empty($upcomingMeetings)): ?>

        <div class="empty-state">
            <h3>No upcoming meetings</h3>
            <p class="muted">
                You haven't scheduled any upcoming supervision meetings.
            </p>

            <a href="<?= BASE_URL ?>/supervisor/meetings/create">
                Schedule your first meeting
            </a>
        </div>

    <?php else: ?>

        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Meeting</th>
                        <th>Date and Time</th>
                        <th>Students</th>
                        <th>Pending Presentations</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($upcomingMeetings as $meeting): ?>
                        <tr>
                            <td>
                                <strong>
                                    <?= $escape($meeting['title']) ?>
                                </strong>

                                <?php if (!empty($meeting['venue'])): ?>
                                    <div class="cell-sub">
                                        <?= $escape($meeting['venue']) ?>
                                    </div>
                                <?php endif; ?>
                            </td>

                            <td>
                                <?= date(
                                    'j M Y',
                                    strtotime($meeting['scheduled_at'])
                                ) ?>

                                <div class="cell-sub">
                                    <?= date(
                                        'h:i A',
                                        strtotime($meeting['scheduled_at'])
                                    ) ?>
                                </div>
                            </td>

                            <td>
                                <?= (int) $meeting['participant_count'] ?>
                            </td>

                            <td>
                                <?php if ((int) $meeting['pending_presentations'] > 0): ?>
                                    <span class="badge badge--warn">
                                        <?= (int) $meeting['pending_presentations'] ?> pending
                                    </span>
                                <?php else: ?>
                                    <span class="badge badge--success">
                                        All submitted
                                    </span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <span class="badge badge--info">
                                    Scheduled
                                </span>
                            </td>

                            <td>
                                <a href="<?= BASE_URL ?>/supervisor/meetings/view?id=<?= (int) $meeting['meeting_id'] ?>"
                                   class="btn btn--secondary">
                                    View Details
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    <?php endif; ?>
</section>


<!-- MEETING HISTORY -->
<section class="card mb-5">
    <div class="card__head">
        <div>
            <h2>Meeting History</h2>
            <p class="muted">
                Previously scheduled and completed meetings.
            </p>
        </div>
    </div>

    <?php if (empty($pastMeetings)): ?>

        <p class="muted">
            No previous meetings available.
        </p>

    <?php else: ?>

        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Meeting</th>
                        <th>Date and Time</th>
                        <th>Students</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($pastMeetings as $meeting): ?>

                        <?php
                        $status = $meeting['status'];

                        $statusClass = match ($status) {
                            'COMPLETED' => 'badge--success',
                            'CANCELLED' => 'badge--danger',
                            default => 'badge--neutral'
                        };
                        ?>

                        <tr>
                            <td>
                                <strong>
                                    <?= $escape($meeting['title']) ?>
                                </strong>

                                <?php if (!empty($meeting['venue'])): ?>
                                    <div class="cell-sub">
                                        <?= $escape($meeting['venue']) ?>
                                    </div>
                                <?php endif; ?>
                            </td>

                            <td>
                                <?= date(
                                    'j M Y, h:i A',
                                    strtotime($meeting['scheduled_at'])
                                ) ?>
                            </td>

                            <td>
                                <?= (int) $meeting['participant_count'] ?>
                            </td>

                            <td>
                                <span class="badge <?= $escape($statusClass) ?>">
                                    <?= $escape(ucwords(strtolower($status))) ?>
                                </span>
                            </td>

                            <td>
                                <a href="<?= BASE_URL ?>/supervisor/meetings/view?id=<?= (int) $meeting['meeting_id'] ?>"
                                   class="btn btn--secondary">
                                    View Details
                                </a>
                            </td>
                        </tr>

                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    <?php endif; ?>
</section>

<?php
require_once __DIR__ . '/../layouts/supervisor-footer.php';
?>
