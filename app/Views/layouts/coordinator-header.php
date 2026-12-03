
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title><?= htmlspecialchars($title ?? 'RPMS', ENT_QUOTES, 'UTF-8') ?> · Coordinator · RPMS</title>

  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css?v=2">

  <script src="<?= BASE_URL ?>/assets/js/main.js?v=2" defer></script>
  <script src="<?= BASE_URL ?>/assets/js/users.js?v=2" defer></script>
  <script src="<?= BASE_URL ?>/assets/js/research-period.js?v=2" defer></script>
</head>

<body>

  <a class="skip-link" href="#main">Skip to content</a>

  <header class="site-header">

    <div class="site-header__inner">

      <!-- Brand -->
      <a class="brand" href="<?= BASE_URL ?>/coordinator/dashboard">

        <span class="brand__mark">RPMS</span>

        <span class="brand__name">
          Research Project Management System
        </span>

      </a>


      <!-- Active Research Period -->
      <div class="period-tag">

        <span class="period-tag__label">
          Active Research Period
        </span>

        <span class="period-tag__value">
          <?= htmlspecialchars(
              $activePeriod['name'] ?? 'Not configured',
              ENT_QUOTES,
              'UTF-8'
          ) ?>
        </span>

      </div>


      <!-- Mobile Navigation Toggle -->
      <input
        type="checkbox"
        id="nav-toggle"
        class="nav-toggle"
      >

      <label for="nav-toggle" class="nav-toggle__label">

        <span
          class="nav-toggle__icon"
          aria-hidden="true"
        ></span>

        Menu

      </label>


      <div class="nav-panel">

        <!-- Main Navigation -->
        <nav class="main-nav" aria-label="Coordinator">

          <ul>

            <li>
              <a
                href="<?= BASE_URL ?>/coordinator/dashboard"
                <?= ($activePage ?? '') === 'dashboard' ? 'aria-current="page"' : '' ?>
              >
                Dashboard
              </a>
            </li>

            <li>
              <a
                href="<?= BASE_URL ?>/coordinator/projects"
                <?= ($activePage ?? '') === 'projects' ? 'aria-current="page"' : '' ?>
              >
                Projects
              </a>
            </li>

            <li>
              <a
                href="<?= BASE_URL ?>/coordinator/users"
                <?= ($activePage ?? '') === 'users' ? 'aria-current="page"' : '' ?>
              >
                Users
              </a>
            </li>

            <li>
              <a
                href="<?= BASE_URL ?>/coordinator/research-period"
                <?= ($activePage ?? '') === 'research-period' ? 'aria-current="page"' : '' ?>
              >
                Research Period
              </a>
            </li>

            <li>
              <a
                href="<?= BASE_URL ?>/coordinator/deadlines"
                <?= ($activePage ?? '') === 'deadlines' ? 'aria-current="page"' : '' ?>
              >
                Deadlines
              </a>
            </li>

            <li>
              <a
                href="<?= BASE_URL ?>/coordinator/guidelines"
                <?= ($activePage ?? '') === 'guidelines' ? 'aria-current="page"' : '' ?>
              >
                Guidelines
              </a>
            </li>

            <li>
              <a
                href="<?= BASE_URL ?>/coordinator/milestones"
                <?= ($activePage ?? '') === 'milestones' ? 'aria-current="page"' : '' ?>"
              >
                Milestones
              </a>
            </li>

            <li>
              <a
                href="<?= BASE_URL ?>/coordinator/extensions"
                <?= ($activePage ?? '') === 'extensions' ? 'aria-current="page"' : '' ?>
              >
                Extensions
              </a>
            </li>

          </ul>

        </nav>


        <!-- User Menu -->
        <div class="user-menu">

          <div class="user-menu__who">

            <span class="user-menu__name">
              <?= htmlspecialchars(
                  $_SESSION['full_name'] ?? 'Coordinator',
                  ENT_QUOTES,
                  'UTF-8'
              ) ?>
            </span>

            <span class="user-menu__role">
              Academic Coordinator
            </span>

          </div>


          <div class="user-menu__links">

            <a href="<?= BASE_URL ?>/shared/change-password">
              Change password
            </a>

            <a
              class="user-menu__logout"
              href="<?= BASE_URL ?>/logout"
            >
              Log out
            </a>

          </div>

        </div>

      </div>

    </div>

  </header>


  <!-- Main Content -->
  <main id="main" class="page">
