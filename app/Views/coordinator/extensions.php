
<?php

use App\Core\Session;
use App\Core\Csrf;

// Escape output
$escape = function ($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
};

// Format date and time
$formatDateTime = function ($value) {
    return $value ? date('d M Y, H:i', strtotime($value)) : '-';
};

// Outcome labels and badge styles
$outcomeLabels = [
    'OPEN' => ['Open', 'badge--neutral'],
    'OVERDUE' => ['Overdue', 'badge--warn'],
    'SUBMITTED_ON_TIME' => ['Submitted on time', 'badge--success'],
    'SUBMITTED_LATE' => ['Submitted late', 'badge--warn']
];

// Flash messages
$successMessage = Session::getFlash('success');
$errorMessage = Session::getFlash('error');

$periodName = $activePeriod['name'] ?? 'No active research period';

// Generate CSRF token using the same method as the Deadlines page
$csrfToken = Csrf::generateToken();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Extensions · Coordinator · RPMS</title>

    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>

<body>

    <a class="skip-link" href="#main">Skip to content</a>

    <!-- HEADER -->

    <header class="site-header">

        <div class="site-header__inner">

            <a class="brand" href="<?= BASE_URL ?>/coordinator/dashboard">
                <span class="brand__mark">RPMS</span>

                <span class="brand__name">
                    Research Project Management System
                </span>
            </a>

            <span class="period-tag">
                <?= $escape($periodName) ?>
            </span>

            <input type="checkbox" id="nav-toggle" class="nav-toggle">

            <label for="nav-toggle" class="nav-toggle__label">
                <span class="nav-toggle__icon" aria-hidden="true"></span>
                Menu
            </label>

            <div class="nav-panel">

                <nav class="main-nav" aria-label="Coordinator">

                    <ul>
                        <li><a href="<?= BASE_URL ?>/coordinator/dashboard">Dashboard</a></li>
                        <li><a href="<?= BASE_URL ?>/coordinator/projects">Projects</a></li>
                        <li><a href="<?= BASE_URL ?>/coordinator/users">Users</a></li>
                        <li><a href="<?= BASE_URL ?>/coordinator/research-period">Research period</a></li>
                        <li><a href="<?= BASE_URL ?>/coordinator/deadlines">Deadlines</a></li>
                        <li><a href="<?= BASE_URL ?>/coordinator/guidelines">Guidelines</a></li>
                        <li><a href="<?= BASE_URL ?>/coordinator/milestones">Milestones</a></li>

                        <li>
                            <a href="<?= BASE_URL ?>/coordinator/extensions"
                               aria-current="page">
                                Extensions
                            </a>
                        </li>
                    </ul>

                </nav>

                <div class="user-menu">

                    <div class="user-menu__who">
                        <span class="user-menu__name">
                            <?= $escape($_SESSION['full_name'] ?? 'Coordinator') ?>
                        </span>

                        <span class="user-menu__role">
                            Academic Coordinator
                        </span>
                    </div>

                    <div class="user-menu__links">
                        <a href="<?= BASE_URL ?>/shared/change-password">
                            Change password
                        </a>

                        <a class="user-menu__logout" href="<?= BASE_URL ?>/logout">
                            Log out
                        </a>
                    </div>

                </div>

            </div>

        </div>

    </header>

    <!-- MAIN CONTENT -->

    <main id="main" class="page">

        <div class="page-head">

            <div class="page-head__text">

                <p class="eyebrow">Deadlines</p>

                <h1>Extensions</h1>

                <p class="lede">
                    Grant additional submission time to individual students
                    for published hard deadlines. Extensions do not change
                    the original deadline for other students.
                </p>

            </div>

        </div>

        <!-- FLASH MESSAGES -->

        <?php if ($successMessage): ?>
            <div class="alert alert--success" role="status">
                <?= $escape($successMessage) ?>
            </div>
        <?php endif; ?>

        <?php if ($errorMessage): ?>
            <div class="alert alert--error" role="alert">
                <?= $escape($errorMessage) ?>
            </div>
        <?php endif; ?>

        <!-- EXTENSION FORM AND HELP -->

        <div class="layout-detail">

            <section class="card" aria-labelledby="form-heading">

                <h2 id="form-heading">Grant an extension</h2>

                <?php if (empty($activePeriod)): ?>

                    <p class="hint">
                        No active research period is currently available.
                    </p>

                <?php elseif (empty($students)): ?>

                    <p class="hint">
                        There are no students with active projects
                        in the current research period.
                    </p>

                <?php elseif (empty($deadlines)): ?>

                    <p class="hint">
                        There are no published hard deadlines available
                        for extensions.
                    </p>

                <?php else: ?>

                    <form
                        class="form-grid form-grid--2"
                        method="POST"
                        action="<?= BASE_URL ?>/coordinator/extensions">

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= $escape($csrfToken) ?>">

                        <!-- STUDENT -->

                        <div class="field">

                            <label for="student_id">
                                Student
                                <span class="req" aria-hidden="true">*</span>
                            </label>

                            <select
                                class="select"
                                id="student_id"
                                name="student_id"
                                required>

                                <option value="">Choose a student</option>

                                <?php foreach ($students as $student): ?>

                                    <option value="<?= (int)$student['user_id'] ?>">
                                        <?= $escape($student['full_name']) ?>
                                        (<?= $escape($student['registration_no']) ?>)
                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>

                        <!-- DEADLINE -->

                        <div class="field">

                            <label for="deadline_id">
                                Deadline
                                <span class="req" aria-hidden="true">*</span>
                            </label>

                            <select
                                class="select"
                                id="deadline_id"
                                name="deadline_id"
                                required>

                                <option value="">Choose a deadline</option>

                                <?php foreach ($deadlines as $deadline): ?>

                                    <option
                                        value="<?= (int)$deadline['deadline_id'] ?>"
                                        data-due-at="<?= $escape($deadline['due_at']) ?>">

                                        <?= $escape($deadline['title']) ?>
                                        (<?= date('d M Y, H:i', strtotime($deadline['due_at'])) ?>, Hard)

                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>

                        <!-- EXTENDED DATE -->

                        <div class="field">

                            <label for="extended_due_date">
                                New due date
                                <span class="req" aria-hidden="true">*</span>
                            </label>

                            <input
                                class="input"
                                type="date"
                                id="extended_due_date"
                                name="extended_due_date"
                                required
                                aria-describedby="date-hint">

                            <p class="hint" id="date-hint">
                                Must be later than the original deadline.
                            </p>

                        </div>

                        <!-- EXTENDED TIME -->

                        <div class="field">

                            <label for="extended_due_time">
                                New due time
                                <span class="req" aria-hidden="true">*</span>
                            </label>

                            <input
                                class="input"
                                type="time"
                                id="extended_due_time"
                                name="extended_due_time"
                                value="23:59"
                                required>

                        </div>

                        <!-- REASON -->

                        <div class="field span-2">

                            <label for="reason">
                                Reason
                                <span class="req" aria-hidden="true">*</span>
                            </label>

                            <textarea
                                class="textarea"
                                id="reason"
                                name="reason"
                                required
                                maxlength="500"
                                rows="4"
                                placeholder="Enter the reason for granting this extension."></textarea>

                        </div>

                        <!-- FORM ACTIONS -->

                        <div class="form-actions span-2">

                            <button class="btn btn--primary" type="submit">
                                Grant extension
                            </button>

                            <a
                                class="btn btn--secondary"
                                href="<?= BASE_URL ?>/coordinator/extensions">
                                Cancel
                            </a>

                            <p class="form-note">
                                <span class="req" aria-hidden="true">*</span>
                                required · the student and their supervisor
                                can see the extended due date
                            </p>

                        </div>

                    </form>

                <?php endif; ?>

            </section>

            <!-- HELP SECTION -->

            <aside class="card card--muted" aria-labelledby="help-heading">

                <h2 id="help-heading">How extensions work</h2>

                <ul class="small mb-0">

                    <li>
                        <strong>Hard deadline:</strong>
                        An extension allows the selected student to submit
                        until the newly granted date.
                    </li>

                    <li>
                        <strong>Soft deadline:</strong>
                        Extensions are not applicable.
                    </li>

                    <li>
                        The original deadline remains unchanged for
                        all other students.
                    </li>

                    <li>
                        Overdue status is calculated using the extended date.
                    </li>

                    <li>
                        Every extension records the reason, granting
                        coordinator, and date.
                    </li>

                </ul>

            </aside>

        </div>

        <!-- GRANTED EXTENSIONS TABLE -->

        <section class="section-gap" aria-labelledby="granted-heading">

            <h2 id="granted-heading" class="mt-5">
                Granted extensions
            </h2>

            <div class="table-wrap">

                <table class="table table--wide">

                    <thead>
                        <tr>
                            <th scope="col">Student</th>
                            <th scope="col">Deadline</th>
                            <th scope="col">Original due</th>
                            <th scope="col">Extended to</th>
                            <th scope="col">Reason</th>
                            <th scope="col">Granted</th>
                            <th scope="col">Outcome</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (empty($extensions)): ?>

                            <tr>
                                <td colspan="7" class="text-center">
                                    No extensions have been granted
                                    for this research period.
                                </td>
                            </tr>

                        <?php else: ?>

                            <?php foreach ($extensions as $extension): ?>

                                <?php
                                $outcome = $extension['outcome'];

                                $outcomeInfo = $outcomeLabels[$outcome]
                                    ?? ['Unknown', 'badge--neutral'];
                                ?>

                                <tr>

                                    <th scope="row">

                                        <?= $escape($extension['student_name']) ?>

                                        <span class="cell-sub">
                                            <?= $escape($extension['registration_no']) ?>
                                        </span>

                                    </th>

                                    <td>
                                        <?= $escape($extension['deadline_title']) ?>
                                    </td>

                                    <td class="nowrap">
                                        <?= $escape(
                                            $formatDateTime($extension['original_due_at'])
                                        ) ?>
                                    </td>

                                    <td class="nowrap">
                                        <strong>
                                            <?= $escape(
                                                $formatDateTime($extension['extended_due_at'])
                                            ) ?>
                                        </strong>
                                    </td>

                                    <td>
                                        <?= $escape($extension['reason']) ?>
                                    </td>

                                    <td class="nowrap">

                                        <?= $escape(
                                            $formatDateTime($extension['granted_at'])
                                        ) ?>

                                        <span class="cell-sub">
                                            By <?= $escape($extension['granted_by_name']) ?>
                                        </span>

                                    </td>

                                    <td>

                                        <span class="badge <?= $escape($outcomeInfo[1]) ?>">
                                            <?= $escape($outcomeInfo[0]) ?>
                                        </span>

                                        <?php if ($outcome === 'OPEN'): ?>

                                            <span class="cell-sub">

                                                <?php if ((int)$extension['days_remaining'] === 0): ?>
                                                    Less than a day remaining
                                                <?php else: ?>
                                                    <?= (int)$extension['days_remaining'] ?>
                                                    days remaining
                                                <?php endif; ?>

                                            </span>

                                        <?php elseif (
                                            $outcome === 'SUBMITTED_ON_TIME'
                                            || $outcome === 'SUBMITTED_LATE'
                                        ): ?>

                                            <span class="cell-sub">
                                                <?= $escape(
                                                    $formatDateTime($extension['submitted_at'])
                                                ) ?>
                                            </span>

                                        <?php endif; ?>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>

    </main>

    <!-- FOOTER -->

    <footer class="site-footer">

        <div class="site-footer__inner">

            <p>RPMS · Research Project Management System</p>

            <p><?= $escape($periodName) ?></p>

        </div>

    </footer>

    <!-- DATE VALIDATION -->

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const deadlineSelect = document.getElementById('deadline_id');
            const dateInput = document.getElementById('extended_due_date');
            const timeInput = document.getElementById('extended_due_time');
            const dateHint = document.getElementById('date-hint');

            if (!deadlineSelect || !dateInput || !timeInput) {
                return;
            }

            deadlineSelect.addEventListener('change', function () {

                const selectedOption = this.options[this.selectedIndex];
                const originalDue = selectedOption.dataset.dueAt;

                if (!originalDue) {
                    dateInput.removeAttribute('min');
                    dateHint.textContent =
                        'Must be later than the original deadline.';
                    return;
                }

                const originalDate = originalDue.substring(0, 10);

                dateInput.min = originalDate;

                dateHint.textContent =
                    'Original deadline: ' + originalDue +
                    '. The new date and time must be later than this deadline.';

            });

            // Client-side validation of the complete extended date and time.
            dateInput.addEventListener('change', validateExtendedDate);
            timeInput.addEventListener('change', validateExtendedDate);

            function validateExtendedDate() {

                const selectedOption =
                    deadlineSelect.options[deadlineSelect.selectedIndex];

                const originalDue = selectedOption.dataset.dueAt;

                if (!originalDue || !dateInput.value || !timeInput.value) {
                    return;
                }

                const originalDateTime = new Date(
                    originalDue.replace(' ', 'T')
                );

                const extendedDateTime = new Date(
                    dateInput.value + 'T' + timeInput.value
                );

                if (extendedDateTime <= originalDateTime) {

                    dateInput.setCustomValidity(
                        'The extended due date and time must be later than the original deadline.'
                    );

                } else {

                    dateInput.setCustomValidity('');

                }

            }

        });
    </script>

</body>
</html>
