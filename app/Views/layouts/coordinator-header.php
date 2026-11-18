<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $title ?? 'RPMS' ?> · Coordinator · RPMS</title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css?v=2">
  <script src="<?= BASE_URL ?>/assets/js/main.js?v=2" defer></script>
  <script src="<?= BASE_URL ?>/assets/js/users.js?v=2" defer></script>
  <script src="<?= BASE_URL ?>/assets/js/research-period.js?v=2" defer></script>
</head>
<body>
  <a class="skip-link" href="#main">Skip to content</a>
  <header class="site-header">
    <div class="site-header__inner">
      <a class="brand" href="<?= BASE_URL ?>/coordinator/dashboard">
        <span class="brand__mark">RPMS</span>
        <span class="brand__name">Research Project Management System</span>
      </a>
      <span class="period-tag">Research period 2026/2027</span>
      <input type="checkbox" id="nav-toggle" class="nav-toggle">
      <label for="nav-toggle" class="nav-toggle__label"><span class="nav-toggle__icon" aria-hidden="true"></span>Menu</label>
      <div class="nav-panel">
        <nav class="main-nav" aria-label="Coordinator">
          <ul>
            <li><a href="<?= BASE_URL ?>/coordinator/dashboard" <?= $activePage === 'dashboard' ? 'aria-current="page"' : '' ?>>Dashboard</a></li>
            <li><a href="<?= BASE_URL ?>/coordinator/projects" <?= $activePage === 'projects' ? 'aria-current="page"' : '' ?>>Projects</a></li>
            <li><a href="<?= BASE_URL ?>/coordinator/users" <?= $activePage === 'users' ? 'aria-current="page"' : '' ?>>Users</a></li>
            <li><a href="<?= BASE_URL ?>/coordinator/research-period" <?= $activePage === 'research-period' ? 'aria-current="page"' : '' ?>>Research period</a></li>
            <li><a href="<?= BASE_URL ?>/coordinator/deadlines" <?= $activePage === 'deadlines' ? 'aria-current="page"' : '' ?>>Deadlines</a></li>
            <li><a href="<?= BASE_URL ?>/coordinator/guidelines" <?= $activePage === 'guidelines' ? 'aria-current="page"' : '' ?>>Guidelines</a></li>
            <li><a href="<?= BASE_URL ?>/coordinator/milestones" <?= $activePage === 'milestones' ? 'aria-current="page"' : '' ?>>Milestones</a></li>
            <li><a href="<?= BASE_URL ?>/coordinator/extensions" <?= $activePage === 'extensions' ? 'aria-current="page"' : '' ?>>Extensions</a></li>
          </ul>
        </nav>
        <div class="user-menu">
          <div class="user-menu__who">
            <span class="user-menu__name"><?= htmlspecialchars($_SESSION['full_name']) ?></span>
            <span class="user-menu__role">Academic Coordinator</span>
          </div>
          <div class="user-menu__links">
            <a href="<?= BASE_URL ?>/shared/change-password">Change password</a>
            <a class="user-menu__logout" href="<?= BASE_URL ?>/logout">Log out</a>
          </div>
        </div>
      </div>
    </div>
  </header>

  <main id="main" class="page">