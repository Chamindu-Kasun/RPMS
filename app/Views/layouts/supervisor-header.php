<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $title ?? 'RPMS' ?> · Supervisor · RPMS</title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css?v=2">
</head>

<body>
  <a class="skip-link" href="#main">Skip to content</a>
  <header class="site-header">
    <div class="site-header__inner">
      <a class="brand" href="<?= BASE_URL ?>/supervisor/dashboard">
        <span class="brand__mark">RPMS</span>
        <span class="brand__name">Research Project Management System</span>
      </a>
      <span class="period-tag">Research period 2026/2027</span>
      <input type="checkbox" id="nav-toggle" class="nav-toggle">
      <label for="nav-toggle" class="nav-toggle__label"><span class="nav-toggle__icon" aria-hidden="true"></span>Menu</label>
      <div class="nav-panel">
        <nav class="main-nav" aria-label="Supervisor">
          <ul>
            <li><a href="<?= BASE_URL ?>/supervisor/dashboard" <?= $activePage === 'dashboard' ? 'aria-current="page"' : '' ?>>Dashboard</a></li>
            <li><a href="<?= BASE_URL ?>/supervisor/invitations" <?= $activePage === 'invitations' ? 'aria-current="page"' : '' ?>>Invitations <?= ($this->pendingInvitationsCount ?? 0) > 0 ? "<span class='nav-count'>" . ($this->pendingInvitationsCount ?? 0) . "</span>" : '' ?></a></li>
            <li><a href="<?= BASE_URL ?>/supervisor/students" <?= $activePage === 'students' ? 'aria-current="page"' : '' ?>>My Students</a></li>
            <li>
              <a href="<?= BASE_URL ?>/supervisor/meetings"
                <?= $activePage === 'meetings' ? 'aria-current="page"' : '' ?>>
                Meetings
              </a>
            </li>
            <li><a href="<?= BASE_URL ?>/supervisor/reviews" <?= $activePage === 'reviews' ? 'aria-current="page"' : '' ?>>Review Queue</a></li>
            <li><a href="<?= BASE_URL ?>/supervisor/profile" <?= $activePage === 'profile' ? 'aria-current="page"' : '' ?>>My Profile</a></li>
          </ul>
        </nav>
        <div class="user-menu">
          <div class="user-menu__who">
            <span class="user-menu__name"><?= htmlspecialchars($_SESSION['full_name']) ?></span>
            <span class="user-menu__role">Supervisor</span>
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