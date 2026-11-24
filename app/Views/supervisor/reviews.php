
<?php
$title = 'Review Queue';
$activePage = 'reviews';

$successMsg = \App\Core\Session::getFlash('success');
$errorMsg = \App\Core\Session::getFlash('error');

require_once __DIR__ . '/../layouts/supervisor-header.php';
?>

<div class="page-head">
    <div class="page-head__text">
        <p class="eyebrow">Supervisor</p>
        <h1>Review Queue</h1>
        <p class="lede">Review research submissions and student progress reports.</p>
    </div>
</div>

<?php if ($successMsg): ?>
    <div class="alert alert--success"><?= htmlspecialchars($successMsg) ?></div>
<?php endif; ?>

<?php if ($errorMsg): ?>
    <div class="alert alert--danger"><?= htmlspecialchars($errorMsg) ?></div>
<?php endif; ?>

<section class="card mt-4 mb-4">
    <form method="GET" action="<?= BASE_URL ?>/supervisor/reviews" class="form-grid form-grid--2">

        <div class="field">
            <label for="type">Submission Type</label>
            <select class="select" name="type" id="type">
                <option value="">All items</option>
                <option value="PROPOSAL" <?= ($_GET['type'] ?? '') === 'PROPOSAL' ? 'selected' : '' ?>>Proposal</option>
                <option value="DOCUMENT" <?= ($_GET['type'] ?? '') === 'DOCUMENT' ? 'selected' : '' ?>>Research Document</option>
                <option value="FINAL_REPORT" <?= ($_GET['type'] ?? '') === 'FINAL_REPORT' ? 'selected' : '' ?>>Final Report</option>
                <option value="PROGRESS_REPORT" <?= ($_GET['type'] ?? '') === 'PROGRESS_REPORT' ? 'selected' : '' ?>>Progress Report</option>
            </select>
        </div>

        <div class="field">
            <label for="student">Student</label>
            <select class="select" name="student" id="student">
                <option value="0">All students</option>
                <?php foreach ($students as $student): ?>
                    <option
                        value="<?= (int) $student['user_id'] ?>"
                        <?= (int) ($_GET['student'] ?? 0) === (int) $student['user_id'] ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($student['full_name']) ?>
                        (<?= htmlspecialchars($student['registration_no']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn--primary">Apply Filters</button>
            <a href="<?= BASE_URL ?>/supervisor/reviews" class="btn btn--secondary">Clear</a>
        </div>

    </form>
</section>

<section class="card">
    <div class="card__head">
        <div>
            <h2>Items Awaiting Review</h2>
            <p class="muted small"><?= count($queue) ?> item(s) awaiting your attention</p>
        </div>
    </div>

    <?php if (empty($queue)): ?>

        <div class="empty-state">
            <h3>No items awaiting review</h3>
            <p>There are currently no submissions or progress reports matching these filters.</p>
        </div>

    <?php else: ?>

        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Type</th>
                        <th>Student</th>
                        <th>Submitted</th>
                        <th>Timing</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($queue as $item): ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($item['item_title']) ?></strong>

                                <?php if (!empty($item['version_no'])): ?>
                                    <div class="muted small">
                                        Version <?= (int) $item['version_no'] ?>
                                    </div>
                                <?php endif; ?>

                                <div class="muted small">
                                    <?= htmlspecialchars($item['project_title']) ?>
                                </div>
                            </td>

                            <td>
                                <span class="badge badge--info">
                                    <?= htmlspecialchars(
                                        str_replace('_', ' ', $item['item_type'])
                                    ) ?>
                                </span>
                            </td>

                            <td>
                                <?= htmlspecialchars($item['student_name']) ?>
                                <div class="muted small">
                                    <?= htmlspecialchars($item['registration_no']) ?>
                                </div>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    date('d M Y, h:i A', strtotime($item['item_date']))
                                ) ?>
                            </td>

                            <td>
                                <?php if ((int) $item['is_late'] === 1): ?>
                                    <span class="badge badge--warning">Late</span>
                                <?php else: ?>
                                    <span class="badge badge--success">On time</span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <a
                                    href="<?= htmlspecialchars($item['review_url']) ?>"
                                    class="btn btn--primary btn--sm"
                                >
                                    Review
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
