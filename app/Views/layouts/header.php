<?php
$supervisorFeaturesEnabled =
  ($_SESSION['student_project_status'] ?? null) === 'SUPERVISOR_ASSIGNED'
  && !empty($_SESSION['student_has_supervisor']);
?>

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
      <label for="nav-toggle" class="nav-toggle__label">
        <span class="nav-toggle__icon" aria-hidden="true"></span>
        Menu
      </label>

      <div class="nav-panel">

        <nav class="main-nav" aria-label="Student">
          <ul>

            <li>
              <a href="<?= BASE_URL ?>/student/dashboard"
                <?= $activePage === 'dashboard' ? 'aria-current="page"' : '' ?>>
                Dashboard
              </a>
            </li>

            <li>
              <a href="<?= BASE_URL ?>/student/project"
                <?= $activePage === 'project' ? 'aria-current="page"' : '' ?>>
                My project
              </a>
            </li>

            <?php if (!$supervisorFeaturesEnabled): ?>
              <li>
                <a href="<?= BASE_URL ?>/student/supervisors-directory"
                  <?= $activePage === 'supervisors-directory' ? 'aria-current="page"' : '' ?>>
                  Supervisors
                </a>
              </li>
            <?php endif; ?>

            <li>
              <a href="<?= BASE_URL ?>/student/deadlines"
                <?= $activePage === 'deadlines' ? 'aria-current="page"' : '' ?>>
                Deadlines
              </a>
            </li>

            <li>
              <a href="<?= BASE_URL ?>/student/guidelines"
                <?= $activePage === 'guidelines' ? 'aria-current="page"' : '' ?>>
                Guidelines
              </a>
            </li>

            <!-- Submissions Dropdown -->
            <li class="nav-dropdown">
              <button
                class="nav-dropdown__btn <?= $activePage === 'submissions' ? 'active-parent' : '' ?>"
                type="button"
                aria-expanded="false"
                aria-controls="submissions-menu">
                Submissions <span>▾</span>
              </button>

              <ul class="dropdown-menu" id="submissions-menu" style="min-width: 280px;">
                <?php if ($supervisorFeaturesEnabled): ?>



                  <!-- Group 1: Reports (Drafts) -->
                  <li style="padding: 4px 16px; font-size: 0.7rem; font-weight: 700; color: #888; text-transform: uppercase;">
                    Reports (Drafts)
                  </li>

                  <li><a href="<?= BASE_URL ?>/student/reports/research-proposal-draft" <?= $activePage === 'proposal-draft' ? 'aria-current="page"' : '' ?>>Research Proposal</a></li>

                  <li><a href="<?= BASE_URL ?>/student/reports/literature-review-draft" <?= $activePage === 'literature-review-draft' ? 'aria-current="page"' : '' ?>>Literature Review</a></li>

                  <li><a href="<?= BASE_URL ?>/student/reports/progress-report-1-draft" <?= $activePage === 'progress-report-1-draft' ? 'aria-current="page"' : '' ?>>Progress Report 1</a></li>

                  <li><a href="<?= BASE_URL ?>/student/reports/methodology-and-design-draft" <?= $activePage === 'methodology' ? 'aria-current="page"' : '' ?>>Methodology and Design</a></li>

                  <li><a href="<?= BASE_URL ?>/student/reports/data-collection-draft" <?= $activePage === 'data-collection' ? 'aria-current="page"' : '' ?>>Data Collection</a></li>

                  <li><a href="<?= BASE_URL ?>/student/reports/progress-report-2-draft" <?= $activePage === 'progress-report-2-draft' ? 'aria-current="page"' : '' ?>>Progress Report 2</a></li>

                  <li><a href="<?= BASE_URL ?>/student/reports/final-dissertation-draft" <?= $activePage === 'final-draft' ? 'aria-current="page"' : '' ?>>Final Dissertation</a></li>

                  <li style="border-top: 1px solid #eee; margin: 8px 0;"></li>

                  <!-- Group 2: Final Submissions -->
                  <li style="padding: 4px 16px; font-size: 0.7rem; font-weight: 700; color: #1a5b6b; text-transform: uppercase;">
                    Reports (Final Submissions)
                  </li>

                  <li><a href="<?= BASE_URL ?>/student/reports/final/research-proposal" <?= $activePage === 'proposal' ? 'aria-current="page"' : '' ?> style="color: #1a5b6b; font-weight: 600;">Research Proposal</a></li>

                  <li><a href="<?= BASE_URL ?>/student/reports/final/progress-report-1" <?= $activePage === 'progress-report-1' ? 'aria-current="page"' : '' ?> style="color: #1a5b6b; font-weight: 600;">Progress Report 1</a></li>

                  <li><a href="<?= BASE_URL ?>/student/reports/final/progress-report-2" <?= $activePage === 'progress-report-2' ? 'aria-current="page"' : '' ?> style="color: #1a5b6b; font-weight: 600;">Progress Report 2</a></li>

                  <li><a href="<?= BASE_URL ?>/student/reports/final/final-dissertation" <?= $activePage === 'final' ? 'aria-current="page"' : '' ?> style="color: #1a5b6b; font-weight: 600;">Final Research Dissertation</a></li>

                  <li style="border-top: 1px solid #eee; margin: 8px 0;"></li>

                  <!-- Group 3: Presentation Drafts -->
                  <li style="padding: 4px 16px; font-size: 0.7rem; font-weight: 700; color: #888; text-transform: uppercase;">
                    Presentations (Drafts)
                  </li>

                  <li><a href="<?= BASE_URL ?>/student/reports/proposal-presentation-draft" <?= $activePage === 'presentation-proposal' ? 'aria-current="page"' : '' ?>>Proposal Presentation</a></li>

                  <li><a href="<?= BASE_URL ?>/student/reports/interim-presentation-draft" <?= $activePage === 'presentation-interim' ? 'aria-current="page"' : '' ?>>Interim Presentation</a></li>

                  <li><a href="<?= BASE_URL ?>/student/reports/final-presentation-draft" <?= $activePage === 'presentation-final' ? 'aria-current="page"' : '' ?>>Final Presentation</a></li>

                  <li style="border-top: 1px solid #eee; margin: 8px 0;"></li>

                  <!-- Group 4: Final Presentations -->
                  <li style="padding: 4px 16px; font-size: 0.7rem; font-weight: 700; color: #1a5b6b; text-transform: uppercase;">
                    Presentations (Final Submissions)
                  </li>

                  <li><a href="<?= BASE_URL ?>/student/reports/final/proposal-presentation" <?= $activePage === 'defence-proposal' ? 'aria-current="page"' : '' ?> style="color: #1a5b6b; font-weight: 600;">Proposal Presentation</a></li>

                  <li><a href="<?= BASE_URL ?>/student/reports/final/interim-presentation" <?= $activePage === 'defence-interim' ? 'aria-current="page"' : '' ?> style="color: #1a5b6b; font-weight: 600;">Interim Presentation</a></li>

                  <li><a href="<?= BASE_URL ?>/student/reports/final/final-presentation" <?= $activePage === 'defence-final' ? 'aria-current="page"' : '' ?> style="color: #1a5b6b; font-weight: 600;">Final Presentation</a></li>



                <?php else: ?>

                  <li>
                    <span class="nav-disabled-message">
                      Available after supervisor assignment
                    </span>
                  </li>

                <?php endif; ?>
              </ul>
            </li>

            <!-- Meetings -->
            <li>
              <?php if ($supervisorFeaturesEnabled): ?>

                <a href="<?= BASE_URL ?>/student/meetings"
                  <?= $activePage === 'meetings' ? 'aria-current="page"' : '' ?>>
                  Meetings
                </a>

              <?php else: ?>

                <span class="nav-disabled-message">
                  Meetings
                </span>

              <?php endif; ?>
            </li>

          </ul>
        </nav>

        <div class="user-menu">
          <div class="user-menu__who">
            <span class="user-menu__name">
              <?= htmlspecialchars($_SESSION['full_name']) ?>
            </span>
            <span class="user-menu__role">Student</span>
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