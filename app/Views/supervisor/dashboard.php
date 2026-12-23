<?php

$title = 'Supervisor Dashboard';
$activePage = 'dashboard';

require_once __DIR__ . '/../layouts/supervisor-header.php';

$fullName = $_SESSION['full_name'] ?? 'Supervisor';

$pendingInvitations = (int) ($pendingInvitations ?? 0);
$itemsToReview = (int) ($itemsToReview ?? 0);
$overdueWork = (int) ($overdueWork ?? 0);
$studentsSupervised = (int) ($studentsSupervised ?? 0);

$myStudents = $myStudents ?? [];

$totalActions = $pendingInvitations + $itemsToReview + $overdueWork;

?>

<div class="page-head">
    <div class="page-head__text">

        <p class="eyebrow">Supervisor dashboard</p>

        <h1>
            Welcome, <?= htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8') ?>
        </h1>

        <p class="lede">
            Overview of your supervision activities.
        </p>

    </div>
</div>


<!-- =========================================
     ACTION CENTRE
========================================== -->

<?php if ($totalActions > 0): ?>

    <section class="attention-panel section-gap">

        <div class="attention-panel__header">

            <div>

                <h2>Needs your attention</h2>

                <p>
                    Review the items below.
                </p>
            </div>

            <span class="attention-panel__icon" aria-hidden="true">
                &#128276;
            </span>

        </div>

        <div class="attention-list">

            <?php if ($pendingInvitations > 0): ?>

                <div class="attention-item">

                    <div class="attention-item__content">

                        <span class="attention-item__icon attention-item__icon--warning" aria-hidden="true">
                            &#9993;
                        </span>

                        <div>
                            <strong>
                                <?= $pendingInvitations ?>
                                Pending <?= $pendingInvitations === 1 ? 'Invitation' : 'Invitations' ?>
                            </strong>

                            <p>
                                Student <?= $pendingInvitations === 1 ? 'is' : 'are' ?>
                                waiting for your response.
                            </p>
                        </div>

                    </div>

                    <a href="<?= BASE_URL ?>/supervisor/invitations" class="btn btn--secondary btn--sm">
                        Review invitations
                    </a>

                </div>

            <?php endif; ?>


            <?php if ($itemsToReview > 0): ?>

                <div class="attention-item">

                    <div class="attention-item__content">

                        <span class="attention-item__icon attention-item__icon--info" aria-hidden="true">
                            &#128221;
                        </span>

                        <div>
                            <strong>
                                <?= $itemsToReview ?>
                                <?= $itemsToReview === 1 ? 'Item' : 'Items' ?> to Review
                            </strong>

                            <p>
                                Student submissions are waiting for your feedback.
                            </p>
                        </div>

                    </div>

                    <a href="<?= BASE_URL ?>/supervisor/reviews" class="btn btn--secondary btn--sm">
                        Review submissions
                    </a>

                </div>

            <?php endif; ?>


            <?php if ($overdueWork > 0): ?>

                <div class="attention-item">

                    <div class="attention-item__content">

                        <span class="attention-item__icon attention-item__icon--danger" aria-hidden="true">
                            &#9200;
                        </span>

                        <div>
                            <strong>
                                <?= $overdueWork ?>
                                Overdue <?= $overdueWork === 1 ? 'Item' : 'Items' ?>
                            </strong>

                            <p>
                                Some student work has passed its due date.
                            </p>
                        </div>

                    </div>

                    <a href="<?= BASE_URL ?>/supervisor/reviews?timing=overdue" class="btn btn--danger-outline btn--sm">
                        View overdue work
                    </a>

                </div>

            <?php endif; ?>

        </div>

    </section>

<?php else: ?>

    <section class="all-clear-panel section-gap">

        <div class="all-clear-panel__icon">
            &#10003;
        </div>

        <div>
            <strong>You're all caught up!</strong>

            <p>
                No pending invitations, reviews or overdue work.
                Keep up the good work.
            </p>
        </div>

    </section>

<?php endif; ?>




<!-- =========================================
     MY STUDENTS
========================================== -->

<section class="card" style="margin-top: 2rem;">

    <div class="card__head">

        <div>
            <h2>My Students</h2>

        </div>

        <a href="<?= BASE_URL ?>/supervisor/students" class="small">
            View all students →
        </a>

    </div>


    <?php if (empty($myStudents)): ?>

        <div class="empty-state">
            <p>You are not currently supervising any students.</p>
        </div>

    <?php else: ?>

        <div class="table-wrap">

            <table class="table">

                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Registration No.</th>
                        <th>Project Title</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($myStudents as $student): ?>

                        <tr>

                            <th scope="row">
                                <?= htmlspecialchars(
                                    $student['student_name'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </th>

                            <td class="mono">
                                <?= htmlspecialchars(
                                    $student['registration_no'] ?? '-',
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $student['title'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </td>

                            <td>

                                <span class="badge badge--info">
                                    <?= htmlspecialchars(
                                        ucwords(strtolower(str_replace(
                                            '_',
                                            ' ',
                                            $student['status']
                                        ))),
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </span>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    <?php endif; ?>

</section>


<?php require_once __DIR__ . '/../layouts/supervisor-footer.php'; ?>