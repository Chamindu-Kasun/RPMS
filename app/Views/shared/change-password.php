<?php

use App\Core\Session;

// Escape output.
$escape = function ($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
};

// Determine the logged-in user's role.
$role = $_SESSION['role'] ?? '';

$roleDetails = [
    'STUDENT' => [
        'name' => 'Student',
        'dashboard' => '/student/dashboard'
    ],
    'SUPERVISOR' => [
        'name' => 'Supervisor',
        'dashboard' => '/supervisor/dashboard'
    ],
    'COORDINATOR' => [
        'name' => 'Academic Coordinator',
        'dashboard' => '/coordinator/dashboard'
    ]
];

$currentRole = $roleDetails[$role] ?? [
    'name' => 'User',
    'dashboard' => '/login'
];

$dashboardUrl = BASE_URL . $currentRole['dashboard'];

$successMsg = \App\Core\Session::getFlash('success');
$errorMsg = \App\Core\Session::getFlash('error');

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Change Password · RPMS</title>

    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>

<body>

    <!-- HEADER -->

    <a class="skip-link" href="#main">Skip to content</a>

    <header class="site-header">

        <div class="site-header__inner">

            <a class="brand" href="<?= $escape($dashboardUrl) ?>">

                <span class="brand__mark">RPMS</span>

                <span class="brand__name">
                    Research Project Management System
                </span>

            </a>

            <div class="nav-panel">

                <nav class="main-nav" aria-label="Account navigation">

                    <ul>
                        <li>
                            <a href="<?= $escape($dashboardUrl) ?>">
                                Dashboard
                            </a>
                        </li>

                        <li>
                            <a href="<?= BASE_URL ?>/shared/change-password"
                                aria-current="page">
                                Change password
                            </a>
                        </li>
                    </ul>

                </nav>

                <div class="user-menu">

                    <div class="user-menu__who">

                        <span class="user-menu__name">
                            <?= $escape($_SESSION['full_name'] ?? 'User') ?>
                        </span>

                        <span class="user-menu__role">
                            <?= $escape($currentRole['name']) ?>
                        </span>

                    </div>

                    <div class="user-menu__links">

                        <a class="user-menu__logout"
                            href="<?= BASE_URL ?>/logout">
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

                <p class="eyebrow">Account</p>

                <h1>Change password</h1>

                <p class="lede">
                    Choose a new password for your account.
                    You will remain logged in after changing it.
                </p>

            </div>

        </div>

        <!-- FLASH MESSAGES -->

        <?php if ($successMsg): ?>
            <div class="alert alert--success"
                style="margin-top: 1rem; margin-bottom: 1rem;"
                role="status">
                <div class="alert__body">
                    <p><?= $escape($successMsg) ?></p>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($errorMsg): ?>
            <div class="alert alert--danger"
                style="margin-top: 1rem; margin-bottom: 1rem;"
                role="alert">
                <div class="alert__body">
                    <p><?= $escape($errorMsg) ?></p>
                </div>
            </div>
        <?php endif; ?>

        <!-- CHANGE PASSWORD FORM -->

        <section class="card"
            style="max-width: 32rem"
            aria-labelledby="pw-heading">

            <h2 id="pw-heading">Change your password</h2>

            <form
                class="form-grid"
                method="POST"
                action="<?= BASE_URL ?>/shared/change-password">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= $escape($csrfToken) ?>">

                <!-- CURRENT PASSWORD -->

                <div class="field">

                    <label for="current_password">
                        Current password
                        <span class="req" aria-hidden="true">*</span>
                    </label>

                    <input
                        class="input"
                        type="password"
                        id="current_password"
                        name="current_password"
                        required
                        autocomplete="current-password">

                </div>

                <!-- NEW PASSWORD -->

                <div class="field">

                    <label for="new_password">
                        New password
                        <span class="req" aria-hidden="true">*</span>
                    </label>

                    <input
                        class="input"
                        type="password"
                        id="new_password"
                        name="new_password"
                        required
                        minlength="8"
                        autocomplete="new-password"
                        aria-describedby="new-hint">

                    <p class="hint" id="new-hint">
                        At least 8 characters. Do not reuse your current password.
                    </p>

                </div>

                <!-- CONFIRM PASSWORD -->

                <div class="field">

                    <label for="confirm_password">
                        Confirm new password
                        <span class="req" aria-hidden="true">*</span>
                    </label>

                    <input
                        class="input"
                        type="password"
                        id="confirm_password"
                        name="confirm_password"
                        required
                        minlength="8"
                        autocomplete="new-password">

                </div>

                <!-- FORM ACTIONS -->

                <div class="form-actions">

                    <button
                        class="btn btn--primary"
                        type="submit">
                        Change password
                    </button>

                    <a
                        class="btn btn--secondary"
                        href="<?= $escape($dashboardUrl) ?>">
                        Cancel
                    </a>

                    <p class="form-note">
                        <span class="req" aria-hidden="true">*</span>
                        required
                    </p>

                </div>

            </form>

        </section>

    </main>

    <!-- FOOTER -->

    <footer class="site-footer">

        <div class="site-footer__inner">

            <p>
                RPMS · Research Project Management System
            </p>

        </div>

    </footer>

</body>

</html>