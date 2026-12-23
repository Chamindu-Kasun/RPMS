<?php
$title = 'Supervision Meetings';
$activePage = 'meetings';

require_once __DIR__ . '/../layouts/supervisor-header.php';

$escape = static fn($value): string =>
    htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');

$meetings = $meetings ?? [];

$upcomingMeetings = [];
$pastMeetings = [];

foreach ($meetings as $meeting) {
    $scheduledTimestamp = !empty($meeting['scheduled_at'])
        ? strtotime($meeting['scheduled_at'])
        : false;

    if (
        ($meeting['status'] ?? '') === 'SCHEDULED' &&
        $scheduledTimestamp !== false &&
        $scheduledTimestamp >= time()
    ) {
        $upcomingMeetings[] = $meeting;
    } else {
        $pastMeetings[] = $meeting;
    }
}
?>

<div class="page-head">
    <div class="page-head__text">
        <p class="eyebrow">Supervisor</p>
        <h1>Supervision Meetings</h1>
    </div>

    <a href="<?= BASE_URL ?>/supervisor/meetings/create"
       class="btn btn--primary">
        + Schedule Meeting
    </a>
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
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($upcomingMeetings as $meeting): ?>
                        <?php
                        $meetingId = (int) $meeting['meeting_id'];
                        $scheduledTimestamp = strtotime($meeting['scheduled_at']);
                        $pendingCount = (int) ($meeting['pending_presentations'] ?? 0);
                        ?>

                        <tr>
                            <td>
                                <strong><?= $escape($meeting['title']) ?></strong>

                                <?php if (!empty($meeting['venue'])): ?>
                                    <div class="cell-sub">
                                        <?= $escape($meeting['venue']) ?>
                                    </div>
                                <?php endif; ?>
                            </td>

                            <td>
                                <?= date('j M Y', $scheduledTimestamp) ?>
                                <div class="cell-sub">
                                    <?= date('h:i A', $scheduledTimestamp) ?>
                                </div>
                            </td>

                            <td>
                                <?= (int) ($meeting['participant_count'] ?? 0) ?>
                            </td>

                            <td>
                                <?php if ($pendingCount > 0): ?>
                                    <span class="badge badge--warn">
                                        <?= $pendingCount ?> pending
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
                                <div class="cluster">
                                    <a href="<?= BASE_URL ?>/supervisor/meetings/view?id=<?= $meetingId ?>"
                                       class="btn btn--secondary">
                                        View
                                    </a>

                                    <a href="<?= BASE_URL ?>/supervisor/meetings/edit?id=<?= $meetingId ?>"
                                       class="btn btn--primary">
                                        Edit
                                    </a>
                                </div>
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

        <div class="empty-state">
            <p class="muted">No previous meetings available.</p>
        </div>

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
                        $status = $meeting['status'] ?? 'SCHEDULED';

                        $statusClass = match ($status) {
                            'COMPLETED' => 'badge--success',
                            'CANCELLED' => 'badge--danger',
                            default => 'badge--neutral'
                        };

                        $scheduledTimestamp = !empty($meeting['scheduled_at'])
                            ? strtotime($meeting['scheduled_at'])
                            : false;
                        ?>

                        <tr>
                            <td>
                                <strong><?= $escape($meeting['title']) ?></strong>

                                <?php if (!empty($meeting['venue'])): ?>
                                    <div class="cell-sub">
                                        <?= $escape($meeting['venue']) ?>
                                    </div>
                                <?php endif; ?>
                            </td>

                            <td>
                                <?= $scheduledTimestamp
                                    ? date('j M Y, h:i A', $scheduledTimestamp)
                                    : 'Not specified' ?>
                            </td>

                            <td>
                                <?= (int) ($meeting['participant_count'] ?? 0) ?>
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

<?php require_once __DIR__ . '/../layouts/supervisor-footer.php'; ?>
```