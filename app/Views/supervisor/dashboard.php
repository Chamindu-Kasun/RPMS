
<?php 
$title = 'Supervisor Dashboard';
$activePage = 'dashboard';
require_once __DIR__ . '/../layouts/supervisor-header.php';

$fullName = $_SESSION['full_name'] ?? 'Supervisor';
$nameParts = explode(' ', trim($fullName));
$firstName = $nameParts[0] ?? 'Supervisor';
?>

<div class="page-head">
    <div class="page-head__text">
        <p class="eyebrow">Supervisor</p>
        <h1>Welcome, <?= htmlspecialchars(explode(' ', $_SESSION['full_name'])[1]) ?></h1>
        <p class="lede">Here is an overview of your supervision activities.</p>
    </div>
</div>

<!-- Stats Row -->
<div class="stats mt-4 mb-5">

    <a href="<?= BASE_URL ?>/supervisor/invitations" class="stat stat--warn">
        <span class="stat__label">Pending Invitations</span>
        <span class="stat__value"><?= (int) $pendingInvitations ?></span>
        <span class="stat__note">Waiting for your response</span>
    </a>

    <a href="<?= BASE_URL ?>/supervisor/reviews" class="stat stat--info">
        <span class="stat__label">Items to Review</span>
        <span class="stat__value"><?= (int) $itemsToReview ?></span>
        <span class="stat__note">Submissions and progress reports</span>
    </a>

    <a href="<?= BASE_URL ?>/supervisor/reviews?timing=overdue" class="stat stat--danger">
        <span class="stat__label">Overdue Work</span>
        <span class="stat__value"><?= (int) $overdueWork ?></span>
        <span class="stat__note">Across <?= (int) $studentsSupervised ?> students</span>
    </a>

    <a href="<?= BASE_URL ?>/supervisor/students" class="stat stat--success">
        <span class="stat__label">Students Supervised</span>
        <span class="stat__value"><?= (int) $studentsSupervised ?></span>
        <span class="stat__note">Active projects</span>
    </a>

</div>

<!-- My Students List -->
<section class="card">

    <div class="card__head">
        <h2>My Students</h2>
        <a href="<?= BASE_URL ?>/supervisor/students" class="small">View all</a>
    </div>

    <?php if (empty($myStudents)): ?>

        <p class="empty-state small">
            You are not currently supervising any students.
        </p>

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
                                <?= htmlspecialchars($student['student_name']) ?>
                            </th>

                            <td>
                                <?= htmlspecialchars($student['registration_no'] ?? '-') ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($student['title']) ?>
                            </td>

                            <td>
                                <span class="badge badge--info">
                                    <?= htmlspecialchars(
                                        str_replace('_', ' ', $student['status'])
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
