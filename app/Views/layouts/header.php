<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $title ?? 'RPMS' ?> · Student · RPMS</title>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css?v=2">
<script src="<?= BASE_URL ?>/assets/js/main.js?v=2" defer></script>
</head>

<body>
  <a class="skip-link" href="#main">Skip to content</a>
  <header class="site-header">
    <div class="site-header__inner">
      <a class="brand" href="<?= BASE_URL ?>/student/dashboard">
        <span class="brand__mark">RPMS</span>
        <span class="brand__name">Research Project Management System</span>
      </a>
      <span class="period-tag">Research period 2026/2027</span>
      <input type="checkbox" id="nav-toggle" class="nav-toggle">
      <label for="nav-toggle" class="nav-toggle__label"><span class="nav-toggle__icon" aria-hidden="true"></span>Menu</label>
      <div class="nav-panel">
        <nav class="main-nav" aria-label="Student">
          <ul>
            <li><a href="<?= BASE_URL ?>/student/dashboard" <?= $activePage === 'dashboard' ? 'aria-current="page"' : '' ?>>Dashboard</a></li>
            <li><a href="<?= BASE_URL ?>/student/project" <?= $activePage === 'project' ? 'aria-current="page"' : '' ?>>My project</a></li>
            <li><a href="<?= BASE_URL ?>/student/supervisors-directory" <?= $activePage === 'supervisors-directory' ? 'aria-current="page"' : '' ?>>Supervisors</a></li>
            <li><a href="<?= BASE_URL ?>/student/deadlines" <?= $activePage === 'deadlines' ? 'aria-current="page"' : '' ?>>Deadlines</a></li>

            <!-- Reports Dropdown -->
            <li class="nav-dropdown" id="reports-dropdown">
              <button type="button" class="nav-dropdown__btn <?= in_array($activePage, ['proposal', 'progress', 'final']) ? 'active-parent' : '' ?>" id="dropdown-btn">
                Reports <span style="font-size: 0.65em; margin-left: 2px;">▼</span>
              </button>
              <ul class="dropdown-menu" id="dropdown-menu">
                <li><a href="<?= BASE_URL ?>/student/proposal" <?= $activePage === 'proposal' ? 'aria-current="page"' : '' ?>>Proposal</a></li>
                <li><a href="<?= BASE_URL ?>/student/progress" <?= $activePage === 'progress' ? 'aria-current="page"' : '' ?>>Progress Reports</a></li>
                <li><a href="<?= BASE_URL ?>/student/final-report" <?= $activePage === 'final' ? 'aria-current="page"' : '' ?>>Final Report</a></li>
                <li><a href="<?= BASE_URL ?>/student/final-report" <?= $activePage === 'final' ? 'aria-current="page"' : '' ?>>Other</a></li>
              </ul>
            </li>

            <li><a href="<?= BASE_URL ?>/student/feedback" <?= $activePage === 'feedback' ? 'aria-current="page"' : '' ?>>Feedbacks</a></li>
            <li><a href="<?= BASE_URL ?>/student/meetings" <?= $activePage === 'meetings' ? 'aria-current="page"' : '' ?>>Meetings</a></li>
          </ul>
        </nav>
        <div class="user-menu">
          <div class="user-menu__who">
            <span class="user-menu__name"><?= htmlspecialchars($_SESSION['full_name']) ?></span>
            <span class="user-menu__role">Student</span>
          </div>
          <div class="user-menu__links">
            <a href="<?= BASE_URL ?>/change-password">Change password</a>
            <a class="user-menu__logout" href="<?= BASE_URL ?>/logout">Log out</a>
          </div>
        </div>
      </div>
    </div>
  </header>

  <main id="main" class="page">