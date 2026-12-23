<?php

$title = 'Users';
$activePage = 'users';

require_once __DIR__ . '/../layouts/coordinator-header.php';

$successMsg = \App\Core\Session::getFlash('success');
$errorMsg = \App\Core\Session::getFlash('error');

$escape = static function ($value): string {
  return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
};

$users = $users ?? [];
$activePeriod = $activePeriod ?? null;

$students = array_filter($users, fn($u) => $u['role'] === 'STUDENT');
$supervisors = array_filter($users, fn($u) => $u['role'] === 'SUPERVISOR');
$coordinators = array_filter($users, fn($u) => $u['role'] === 'COORDINATOR');

$currentUserId = (int) ($_SESSION['user_id'] ?? 0);
$activePeriodName = $activePeriod['name'] ?? null;

$renderEditLink = static function (array $user): string {
  $json = json_encode(
    $user,
    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
  );

  return '<a class="btn btn--ghost btn--sm" href="#user-form"'
    . ' data-user="' . htmlspecialchars($json ?: '{}', ENT_QUOTES, 'UTF-8') . '"'
    . ' onclick="event.preventDefault(); loadEditForm(JSON.parse(this.dataset.user));">'
    . 'Edit</a>';
};

$renderAssignmentAction = static function (array $user) use ($activePeriod, $escape): void {

  if (!$activePeriod || $user['role'] === 'COORDINATOR') {
    return;
  }

  $hasAssignment = $user['assigned_period_id'] !== null;
  $isAssignmentActive = (int) ($user['period_is_active'] ?? 0) === 1;

  if ($hasAssignment && $isAssignmentActive) {
    return;
  }

  $buttonLabel = $hasAssignment ? 'Reactivate assignment' : 'Assign to period';
  ?>
  <form method="POST" action="<?= BASE_URL ?>/coordinator/users" style="display:inline;"
    onsubmit="return confirm('<?= $hasAssignment ? 'Reactivate' : 'Assign' ?> this user to <?= $escape($activePeriod['name']) ?>?');">

    <input type="hidden" name="csrf_token" value="<?= \App\Core\Csrf::generateToken() ?>">

    <input type="hidden" name="user_id" value="<?= (int) $user['user_id'] ?>">
    <input type="hidden" name="action" value="assign_period">

    <button type="submit" class="btn btn--secondary btn--sm">
      <?= $escape($buttonLabel) ?>
    </button>
  </form>
  <?php
};
?>

<?php if ($successMsg): ?>
  <div class="alert alert--success" style="margin-top:1rem;margin-bottom:1rem;" role="status">
    <div class="alert__body">
      <p><?= $escape($successMsg) ?></p>
    </div>
  </div>
<?php endif; ?>

<?php if ($errorMsg): ?>
  <div class="alert alert--danger" style="margin-top:1rem;margin-bottom:1rem;" role="alert">
    <div class="alert__body">
      <p><?= $escape($errorMsg) ?></p>
    </div>
  </div>
<?php endif; ?>

<div class="page-head">
  <div class="page-head__text">
    <p class="eyebrow">Accounts</p>
    <h1>Users</h1>
  </div>

  <div class="page-head__actions">
    <a class="btn btn--primary" href="#user-form" onclick="resetUserForm();">
      Add user
    </a>
  </div>
</div>

<?php if (!$activePeriod): ?>

  <!-- NO ACTIVE RESEARCH PERIOD -->
  <div class="card section-gap">
    <div class="card__body">
      <p class="eyebrow">Active research period</p>

      <p class="muted">
        No active research period. Students and supervisors
        cannot currently be assigned to a period.
      </p>
    </div>
  </div>

<?php endif; ?>

<!-- USER SEARCH -->
<div class="card section-gap">
  <div class="card__body">
    <div class="field">
      <label for="userSearch">Search users</label>
      <input type="search" class="input" id="userSearch"
        placeholder="Search by name, email, index number or department." autocomplete="off">
    </div>
  </div>
</div>

<!-- ROLE TABS -->
<div class="tabs">

  <ul class="tabs__list" aria-label="Filter by role">
    <li>
      <a class="tab--default" href="#users-all">
        All (<?= count($users) ?>)
      </a>
    </li>

    <li>
      <a href="#users-students">
        Students (<?= count($students) ?>)
      </a>
    </li>

    <li>
      <a href="#users-supervisors">
        Supervisors (<?= count($supervisors) ?>)
      </a>
    </li>

    <li>
      <a href="#users-coordinators">
        Coordinators (<?= count($coordinators) ?>)
      </a>
    </li>
  </ul>

  <!-- =========================================
         TAB 1: ALL USERS
    ========================================== -->
  <section class="tab-panel tab-panel--default" id="users-all" aria-labelledby="all-heading">

    <h2 id="all-heading" class="visually-hidden">All users</h2>

    <div class="table-wrap">
      <table class="table table--wide">
        <thead>
          <tr>
            <th>Name</th>
            <th>E-mail</th>
            <th>Role</th>
            <th>Index / Staff No.</th>
            <th>Department</th>
            <th>Account status</th>
            <th>Eligibility</th>
            <th>Actions</th>
          </tr>
        </thead>

        <tbody>
          <?php foreach ($users as $u): ?>
            <?php
            $isStudent = $u['role'] === 'STUDENT';
            $hasAssignment = $u['assigned_period_id'] !== null;
            ?>

            <tr>
              <th scope="row">
                <?= $escape($u['full_name']) ?>

                <?php if ((int) $u['user_id'] === $currentUserId): ?>
                  <span class="cell-sub">You</span>
                <?php endif; ?>
              </th>

              <td><?= $escape($u['email']) ?></td>

              <td><?= $escape(ucfirst(strtolower($u['role']))) ?></td>

              <td class="mono">
                <?= $escape($u['registration_no']) ?>
              </td>

              <td><?= $escape($u['department']) ?></td>

              <td>
                <span class="badge badge--<?= $u['is_active'] ? 'success' : 'neutral' ?>">
                  <?= $u['is_active'] ? 'Active' : 'Inactive' ?>
                </span>
              </td>

              <td>
                <?php if ($isStudent && $hasAssignment): ?>
                  <span class="badge badge--<?= (int) $u['period_is_eligible'] === 1 ? 'success' : 'neutral' ?>">
                    <?= (int) $u['period_is_eligible'] === 1 ? 'Eligible' : 'Not eligible' ?>
                  </span>
                <?php elseif ($isStudent): ?>
                  <span class="muted">Not assigned</span>
                <?php else: ?>
                  <span class="muted">n/a</span>
                <?php endif; ?>
              </td>

              <td>
                <div class="cell-actions">

                  <?= $renderEditLink($u) ?>

                  <?php if (in_array($u['role'], ['STUDENT', 'SUPERVISOR'], true)): ?>
                    <?php $renderAssignmentAction($u); ?>
                  <?php endif; ?>

                  <form method="POST" action="<?= BASE_URL ?>/coordinator/users" style="display:inline;" data-confirm
                    data-confirm-title="<?= $u['is_active'] ? 'Deactivate account' : 'Reactivate account' ?>"
                    data-confirm-message="<?= $u['is_active']
                      ? 'Are you sure you want to deactivate this account? The user will no longer be able to log in.'
                      : 'Are you sure you want to reactivate this account? The user will be able to log in again.' ?>"
                    data-confirm-button="<?= $u['is_active'] ? 'Deactivate account' : 'Reactivate account' ?>">

                    <input type="hidden" name="csrf_token" value="<?= \App\Core\Csrf::generateToken() ?>">

                    <input type="hidden" name="user_id" value="<?= (int) $u['user_id'] ?>">

                    <input type="hidden" name="action" value="<?= $u['is_active'] ? 'deactivate' : 'reactivate' ?>">

                    <button type="submit" class="btn btn--<?= $u['is_active'] ? 'danger-outline' : 'primary' ?> btn--sm">

                      <?= $u['is_active'] ? 'Deactivate' : 'Reactivate' ?>

                    </button>
                  </form>

                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>

  <!-- =========================================
         TAB 2: STUDENTS
    ========================================== -->
  <section class="tab-panel" id="users-students" aria-labelledby="students-heading">

    <h2 id="students-heading" class="visually-hidden">Students</h2>

    <div class="table-wrap">
      <table class="table table--wide">
        <thead>
          <tr>
            <th>Name</th>
            <th>E-mail</th>
            <th>Index No.</th>
            <th>Account status</th>
            <th>Eligibility</th>
            <th>Actions</th>
          </tr>
        </thead>

        <tbody>
          <?php foreach ($students as $u): ?>
            <?php
            $hasAssignment = $u['assigned_period_id'] !== null;
            ?>

            <tr>
              <th scope="row"><?= $escape($u['full_name']) ?></th>

              <td><?= $escape($u['email']) ?></td>

              <td class="mono"><?= $escape($u['registration_no']) ?></td>

              <td>
                <span class="badge badge--<?= $u['is_active'] ? 'success' : 'neutral' ?>">
                  <?= $u['is_active'] ? 'Active' : 'Inactive' ?>
                </span>
              </td>

              <td>
                <?php if ($hasAssignment): ?>
                  <span class="badge badge--<?= (int) $u['period_is_eligible'] === 1 ? 'success' : 'neutral' ?>">
                    <?= (int) $u['period_is_eligible'] === 1 ? 'Eligible' : 'Not eligible' ?>
                  </span>
                <?php else: ?>
                  <span class="muted">Not assigned</span>
                <?php endif; ?>
              </td>

              <td>
                <div class="cell-actions">
                  <?= $renderEditLink($u) ?>
                  <?php $renderAssignmentAction($u); ?>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>

  <!-- =========================================
         TAB 3: SUPERVISORS
    ========================================== -->
  <section class="tab-panel" id="users-supervisors" aria-labelledby="supervisors-heading">

    <h2 id="supervisors-heading" class="visually-hidden">Supervisors</h2>

    <div class="table-wrap">
      <table class="table table--wide">
        <thead>
          <tr>
            <th>Name</th>
            <th>E-mail</th>
            <th>Staff No.</th>
            <th>Department</th>
            <th>Account status</th>
            <th>Actions</th>
          </tr>
        </thead>

        <tbody>
          <?php foreach ($supervisors as $u): ?>
            <tr>
              <th scope="row"><?= $escape($u['full_name']) ?></th>

              <td><?= $escape($u['email']) ?></td>

              <td class="mono"><?= $escape($u['registration_no']) ?></td>

              <td><?= $escape($u['department']) ?></td>

              <td>
                <span class="badge badge--<?= $u['is_active'] ? 'success' : 'neutral' ?>">
                  <?= $u['is_active'] ? 'Active' : 'Inactive' ?>
                </span>
              </td>

              <td>
                <div class="cell-actions">
                  <?= $renderEditLink($u) ?>
                  <?php $renderAssignmentAction($u); ?>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>

  <!-- =========================================
         TAB 4: COORDINATORS
    ========================================== -->
  <section class="tab-panel" id="users-coordinators" aria-labelledby="coordinators-heading">

    <h2 id="coordinators-heading" class="visually-hidden">Coordinators</h2>

    <div class="table-wrap">
      <table class="table table--medium">
        <thead>
          <tr>
            <th>Name</th>
            <th>E-mail</th>
            <th>Staff No.</th>
            <th>Account status</th>
            <th>Actions</th>
          </tr>
        </thead>

        <tbody>
          <?php foreach ($coordinators as $u): ?>
            <tr>
              <th scope="row">
                <?= $escape($u['full_name']) ?>

                <?php if ((int) $u['user_id'] === $currentUserId): ?>
                  <span class="cell-sub">You</span>
                <?php endif; ?>
              </th>

              <td><?= $escape($u['email']) ?></td>

              <td class="mono"><?= $escape($u['registration_no']) ?></td>

              <td>
                <span class="badge badge--<?= $u['is_active'] ? 'success' : 'neutral' ?>">
                  <?= $u['is_active'] ? 'Active' : 'Inactive' ?>
                </span>
              </td>

              <td>
                <?= $renderEditLink($u) ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>

</div>

<!-- =========================================
     ADD / EDIT USER FORM
========================================== -->
<section class="card section-gap" id="user-form" aria-labelledby="form-heading">

  <div class="card__head">
    <h2 id="form-heading">Add a user</h2>
  </div>

  <form class="form-grid form-grid--2" id="userForm" method="POST" action="<?= BASE_URL ?>/coordinator/users">

    <input type="hidden" name="csrf_token" value="<?= \App\Core\Csrf::generateToken() ?>">

    <input type="hidden" name="action" id="form_action" value="create">

    <input type="hidden" name="user_id" id="form_user_id" value="">

    <!-- FULL NAME -->
    <div class="field">
      <label for="full_name">
        Full name <span class="req">*</span>
      </label>

      <input class="input" type="text" id="full_name" name="full_name" required maxlength="120" autocomplete="off">
    </div>

    <!-- EMAIL -->
    <div class="field">
      <label for="email">
        E-mail <span class="req">*</span>
      </label>

      <input class="input" type="email" id="email" name="email" required maxlength="150" autocomplete="off">

      <p class="hint">Used to log in. Must be unique.</p>
    </div>

    <!-- ROLE -->
    <div class="field">
      <label for="role">
        Role <span class="req">*</span>
      </label>

      <select class="select" id="role" name="role" required>
        <option value="">Choose a role</option>
        <option value="STUDENT">Student</option>
        <option value="SUPERVISOR">Supervisor</option>
        <option value="COORDINATOR">Coordinator</option>
      </select>

      <p class="hint" id="role-hint">
        A user's role cannot be changed after account creation.
      </p>
    </div>

    <!-- REGISTRATION NUMBER -->
    <div class="field">
      <label for="registration_no">
        Index or staff number <span class="req">*</span>
      </label>

      <input class="input" type="text" id="registration_no" name="registration_no" required maxlength="20"
        placeholder="e.g. 2023CS041 or STF-014">
    </div>

    <!-- DEPARTMENT -->
    <div class="field">
      <label for="department">
        Department <span class="req">*</span>
      </label>

      <select class="select" id="department" name="department" required>
        <option value="">Choose a department</option>
        <option value="Computer Science">Computer Science</option>
        <option value="Information Systems">Information Systems</option>
        <option value="Computer Engineering">Computer Engineering</option>
      </select>
    </div>

    <!-- PASSWORD -->
    <div class="field">
      <label for="temporary_password">
        Temporary password <span class="req" id="password-required">*</span>
      </label>

      <input class="input" type="password" id="temporary_password" name="temporary_password" required minlength="8"
        autocomplete="new-password">

      <p class="hint" id="password-hint">
        At least 8 characters. Give it to the user securely.
      </p>
    </div>

    <!-- RESEARCH PERIOD (informational only) -->
    <div class="field" id="period-field">
      <label for="period_display">Research period</label>

      <input class="input" type="text" id="period_display"
        value="<?= $escape($activePeriodName ?? 'No active research period') ?>" disabled>

      <p class="hint" id="period-hint">
        Students and supervisors will be assigned to the active research period.
      </p>
    </div>

    <!-- STUDENT ELIGIBILITY -->
    <div class="field span-2" id="eligibility-field">

      <label class="choice" for="is_eligible">
        <input type="checkbox" id="is_eligible" name="is_eligible" value="1">

        <span>
          <strong>Eligible student</strong>
          for <?= $escape($activePeriodName ?? 'the active research period') ?>
        </span>
      </label>

      <p class="hint">
        This eligibility applies only to the selected research period.
      </p>
    </div>

    <!-- PERIOD MEMBERSHIP STATUS -->
    <div class="field span-2" id="period-status-field">

      <label class="choice" for="period_is_active">
        <input type="checkbox" id="period_is_active" name="period_is_active" value="1" checked>

        <span>
          <strong>Active period assignment</strong>
          — user can participate in this research period.
        </span>
      </label>
    </div>

    <!-- GLOBAL ACCOUNT STATUS -->
    <div class="field span-2" id="account-status-field">

      <label class="choice" for="is_active">
        <input type="checkbox" id="is_active" name="is_active" value="1" checked>

        <span>
          <strong>Active account</strong>
          — inactive accounts cannot log in.
        </span>
      </label>
    </div>

    <!-- FORM ACTIONS -->
    <div class="form-actions span-2">

      <button class="btn btn--primary" type="submit" id="submit-button">
        Save user
      </button>

      <a class="btn btn--secondary" href="<?= BASE_URL ?>/coordinator/users" onclick="resetUserForm();">
        Cancel
      </a>

      <p class="form-note">
        <span class="req">*</span> required
      </p>
    </div>

  </form>
</section>

<script>
  (function () {

    const form = document.getElementById('userForm');

    const actionInput = document.getElementById('form_action');
    const userIdInput = document.getElementById('form_user_id');

    const heading = document.getElementById('form-heading');
    const submitButton = document.getElementById('submit-button');

    const fullName = document.getElementById('full_name');
    const email = document.getElementById('email');
    const role = document.getElementById('role');
    const registrationNo = document.getElementById('registration_no');
    const department = document.getElementById('department');
    const password = document.getElementById('temporary_password');

    const eligibilityField = document.getElementById('eligibility-field');
    const periodStatusField = document.getElementById('period-status-field');
    const periodField = document.getElementById('period-field');

    const eligibility = document.getElementById('is_eligible');
    const periodStatus = document.getElementById('period_is_active');
    const accountStatus = document.getElementById('is_active');

    const passwordRequired = document.getElementById('password-required');
    const passwordHint = document.getElementById('password-hint');

    const hasActivePeriod = <?= $activePeriod ? 'true' : 'false' ?>;

    function updateRoleFields() {

      const selectedRole = role.value;

      const isStudent = selectedRole === 'STUDENT';
      const isSupervisor = selectedRole === 'SUPERVISOR';
      const isCoordinator = selectedRole === 'COORDINATOR';

      eligibilityField.style.display = isStudent ? '' : 'none';

      periodStatusField.style.display =
        (isStudent || isSupervisor) && actionInput.value === 'edit' ?
          '' :
          'none';

      periodField.style.display =
        isCoordinator ? 'none' : '';

      if (!isStudent) {
        eligibility.checked = false;
      }

      if (!isStudent && !isSupervisor) {
        periodStatus.checked = false;
      }

      if (!hasActivePeriod && actionInput.value === 'create' &&
        (isStudent || isSupervisor)) {
        submitButton.disabled = true;
        submitButton.title = 'An active research period is required.';
      } else {
        submitButton.disabled = false;
        submitButton.title = '';
      }
    }

    window.resetUserForm = function () {

      form.reset();

      actionInput.value = 'create';
      userIdInput.value = '';

      heading.textContent = 'Add a user';
      submitButton.textContent = 'Save user';

      role.disabled = false;

      password.required = true;
      password.value = '';

      passwordRequired.style.display = '';
      passwordHint.textContent =
        'At least 8 characters. Give it to the user securely.';

      periodStatusField.style.display = 'none';

      accountStatus.checked = true;
      periodStatus.checked = true;

      updateRoleFields();
    };

    window.loadEditForm = function (user) {

      actionInput.value = 'edit';
      userIdInput.value = user.user_id;

      heading.textContent = 'Edit user';
      submitButton.textContent = 'Save changes';

      fullName.value = user.full_name || '';
      email.value = user.email || '';
      role.value = user.role || '';
      registrationNo.value = user.registration_no || '';
      department.value = user.department || '';

      // Role is permanent and cannot be changed.
      role.disabled = true;

      // Password is optional when editing.
      password.value = '';
      password.required = false;

      passwordRequired.style.display = 'none';
      passwordHint.textContent =
        'Leave blank to keep the existing password.';

      accountStatus.checked = Number(user.is_active) === 1;

      const hasAssignment = user.assigned_period_id !== null &&
        user.assigned_period_id !== '';

      eligibility.checked =
        Number(user.period_is_eligible) === 1;

      periodStatus.checked =
        hasAssignment && Number(user.period_is_active) === 1;

      updateRoleFields();

      if (user.role === 'COORDINATOR' || !hasAssignment) {
        periodStatusField.style.display = 'none';
      }

      document.getElementById('user-form').scrollIntoView({
        behavior: 'smooth',
        block: 'start'
      });
    };

    // USER SEARCH
    const userSearch = document.getElementById('userSearch');

    userSearch.addEventListener('input', function () {
      const searchTerm = this.value.trim().toLowerCase();

      const userTables = document.querySelectorAll(
        '#users-all table, #users-students table, ' +
        '#users-supervisors table, #users-coordinators table'
      );

      userTables.forEach(table => {
        const rows = table.querySelectorAll('tbody tr');

        rows.forEach(row => {
          const rowText = row.textContent.toLowerCase();
          row.style.display = rowText.includes(searchTerm) ? '' : 'none';
        });
      });
    });

    role.addEventListener('change', updateRoleFields);

    updateRoleFields();

  })();
</script>

<?php require_once __DIR__ . '/../layouts/coordinator-footer.php'; ?>