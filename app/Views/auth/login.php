<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Log in · RPMS</title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
  <a class="skip-link" href="#main">Skip to content</a>

  <main id="main" class="auth-page">
    <div class="auth-card">
      <div class="auth-card__brand">
        <span class="brand__mark" aria-hidden="true">RPMS</span>
        <p class="brand-subtitle">
            Welcome to your research workspace.<br>
            <span style="font-size: 0.85em; color: #666;">Manage proposals, feedback, and milestones.</span>
        </p>
      </div>


      <!-- PHP: Show error only if it exists -->
      <?php if (!empty($error)): ?>
        <div class="alert alert--danger" role="alert">
          <div class="alert__body">
            <p><?= htmlspecialchars($error) ?></p>
          </div>
        </div>
      <?php endif; ?>

      <!-- PHP: Point action to /login -->
      <form class="form-grid mt-4" method="post" action="<?= BASE_URL ?>/login">
        <!-- PHP: Output the CSRF token -->
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">

        <div class="field">
          <label for="email">Email address <span class="req" aria-hidden="true">*</span></label>
          <!-- PHP: Keep the email they typed so they don't have to retype it -->
          <input class="input" type="email" id="email" name="email" autocomplete="username" required
                 placeholder="name@uni.example" value="<?= htmlspecialchars($oldEmail) ?>">
        </div>

        <div class="field">
          <label for="password">Password <span class="req" aria-hidden="true">*</span></label>
          <input class="input" type="password" id="password" name="password" autocomplete="current-password" required>
        </div>

        <button class="btn btn--primary btn--block" type="submit">Log in</button>
        <p class="form-note"><span class="req" aria-hidden="true">*</span> required</p>
      </form>

      <p class="auth-note">Accounts are created by the Academic Coordinator.</p>
    </div>
  </main>

  <footer class="site-footer">
    <div class="site-footer__inner">
      <p>RPMS · Research Project Management System</p>
      <p>Research period 2026/2027</p>
    </div>
  </footer>
</body>
</html>