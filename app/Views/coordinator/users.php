<?php
$title = 'Users';
$activePage = 'users';
require_once __DIR__ . '/../layouts/coordinator-header.php';

$successMsg = \App\Core\Session::getFlash('success');
$errorMsg = \App\Core\Session::getFlash('error');


// Separate users by role for the tabs
$students = array_filter($users, fn($u) => $u['role'] === 'STUDENT');
$supervisors = array_filter($users, fn($u) => $u['role'] === 'SUPERVISOR');
$coordinators = array_filter($users, fn($u) => $u['role'] === 'COORDINATOR');
?>

<?php if ($successMsg): ?>
  <div class="alert alert--success" style="margin-top: 1rem; margin-bottom: 1rem;" role="status">
    <div class="alert__body">
      <p><?= htmlspecialchars($successMsg) ?></p>
    </div>
  </div>
<?php endif; ?>

<?php if ($errorMsg): ?>
  <div class="alert alert--danger" style="margin-top: 1rem; margin-bottom: 1rem;" role="alert">
    <div class="alert__body">
      <p><?= htmlspecialchars($errorMsg) ?></p>
    </div>
  </div>
<?php endif; ?>

<div class="page-head">
  <div class="page-head__text">
    <p class="eyebrow">Accounts</p>
    <h1>Users</h1>
  </div>
  <div class="page-head__actions">
    <a class="btn btn--primary" href="#user-form">Add user</a>
  </div>
</div>

<!-- Role filter as CSS-only tabs (:target) -->
<div class="tabs">
  <ul class="tabs__list" aria-label="Filter by role">
    <li><a class="tab--default" href="#users-all">All (<?= count($users) ?>)</a></li>
    <li><a href="#users-students">Students (<?= count($students) ?>)</a></li>
    <li><a href="#users-supervisors">Supervisors (<?= count($supervisors) ?>)</a></li>
    <li><a href="#users-coordinators">Coordinators (<?= count($coordinators) ?>)</a></li>
  </ul>

  <!-- TAB 1: ALL USERS -->
  <section class="tab-panel tab-panel--default" id="users-all" aria-labelledby="all-heading">
    <h2 id="all-heading" class="visually-hidden">All users</h2>
    <div class="table-wrap">
      <table class="table table--wide">
        <thead>
          <tr>
            <th scope="col">Name</th>
            <th scope="col">E-mail</th>
            <th scope="col">Role</th>
            <th scope="col">Index / staff no.</th>
            <th scope="col">Department</th>
            <th scope="col">Status</th>
            <th scope="col">Eligibility</th>
            <th scope="col"><span class="visually-hidden">Actions</span></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($users as $u): ?>
            <tr>
              <th scope="row">
                <?= htmlspecialchars($u['full_name']) ?>
                <?php if ($u['user_id'] === $_SESSION['user_id']): ?>
                  <span class="cell-sub">You</span>
                <?php endif; ?>
              </th>
              <td><?= htmlspecialchars($u['email']) ?></td>
              <td><?= htmlspecialchars(ucfirst(strtolower($u['role']))) ?></td>
              <td class="mono"><?= htmlspecialchars($u['registration_no']) ?></td>
              <td><?= htmlspecialchars($u['department']) ?></td>
              <td><span class="badge badge--<?= $u['is_active'] ? 'success' : 'neutral' ?>"><?= $u['is_active'] ? 'Active' : 'Inactive' ?></span></td>
              <td>
                <?php if ($u['role'] === 'STUDENT'): ?>
                  <span class="badge badge--<?= $u['is_eligible'] ? 'success' : 'neutral' ?>"><?= $u['is_eligible'] ? 'Eligible' : 'Not eligible' ?></span>
                <?php else: ?>
                  <span class="muted">n/a</span>
                <?php endif; ?>
              </td>
              <td>
                <div class="cell-actions">
                  <a class="btn btn--ghost btn--sm"
                    href="#user-form"
                    data-user='<?= htmlspecialchars(json_encode($u), ENT_QUOTES, 'UTF-8') ?>'
                    onclick="event.preventDefault(); loadEditForm(JSON.parse(this.dataset.user));">
                    Edit
                  </a>

                  <form method="POST" action="<?= BASE_URL ?>/coordinator/users" style="display:inline;"
                    onsubmit="return confirm('<?= $u['is_active'] ? 'Deactivate' : 'Reactivate' ?> this account?');">
                    <input type="hidden" name="csrf_token" value="<?= \App\Core\Csrf::generateToken() ?>">
                    <input type="hidden" name="user_id" value="<?= $u['user_id'] ?>">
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

  <!-- TAB 2: STUDENTS -->
  <section class="tab-panel" id="users-students" aria-labelledby="students-heading">
    <h2 id="students-heading" class="visually-hidden">Students</h2>
    <div class="table-wrap">
      <table class="table table--wide">
        <thead>
          <tr>
            <th scope="col">Name</th>
            <th scope="col">E-mail</th>
            <th scope="col">Index no.</th>
            <th scope="col">Status</th>
            <th scope="col">Eligibility</th>
            <th scope="col">Project</th>
            <th scope="col"><span class="visually-hidden">Actions</span></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($students as $u): ?>
            <tr>
              <th scope="row"><?= htmlspecialchars($u['full_name']) ?></th>
              <td><?= htmlspecialchars($u['email']) ?></td>
              <td class="mono"><?= htmlspecialchars($u['registration_no']) ?></td>
              <td><span class="badge badge--<?= $u['is_active'] ? 'success' : 'neutral' ?>"><?= $u['is_active'] ? 'Active' : 'Inactive' ?></span></td>
              <td><span class="badge badge--<?= $u['is_eligible'] ? 'success' : 'neutral' ?>"><?= $u['is_eligible'] ? 'Eligible' : 'Not eligible' ?></span></td>
              <td>
                <!-- We would need a JOIN in the controller to show actual project status -->
                <span class="muted">—</span>
              </td>
              <td><a class="btn btn--ghost btn--sm" href="#user-form">Edit</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>

  <!-- TAB 3: SUPERVISORS -->
  <section class="tab-panel" id="users-supervisors" aria-labelledby="supervisors-heading">
    <h2 id="supervisors-heading" class="visually-hidden">Supervisors</h2>
    <div class="table-wrap">
      <table class="table table--wide">
        <thead>
          <tr>
            <th scope="col">Name</th>
            <th scope="col">E-mail</th>
            <th scope="col">Staff no.</th>
            <th scope="col">Department</th>
            <th scope="col">Status</th>
            <th scope="col">Supervising</th>
            <th scope="col"><span class="visually-hidden">Actions</span></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($supervisors as $u): ?>
            <tr>
              <th scope="row"><?= htmlspecialchars($u['full_name']) ?></th>
              <td><?= htmlspecialchars($u['email']) ?></td>
              <td class="mono"><?= htmlspecialchars($u['registration_no']) ?></td>
              <td><?= htmlspecialchars($u['department']) ?></td>
              <td><span class="badge badge--<?= $u['is_active'] ? 'success' : 'neutral' ?>"><?= $u['is_active'] ? 'Active' : 'Inactive' ?></span></td>
              <td>
                <!-- We would need an aggregate query in the controller to show this -->
                <span class="muted">— projects</span>
              </td>
              <td><a class="btn btn--ghost btn--sm" href="#user-form">Edit</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>

  <!-- TAB 4: COORDINATORS -->
  <section class="tab-panel" id="users-coordinators" aria-labelledby="coordinators-heading">
    <h2 id="coordinators-heading" class="visually-hidden">Coordinators</h2>
    <div class="table-wrap">
      <table class="table table--medium">
        <thead>
          <tr>
            <th scope="col">Name</th>
            <th scope="col">E-mail</th>
            <th scope="col">Staff no.</th>
            <th scope="col">Status</th>
            <th scope="col"><span class="visually-hidden">Actions</span></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($coordinators as $u): ?>
            <tr>
              <th scope="row">
                <?= htmlspecialchars($u['full_name']) ?>
                <?php if ($u['user_id'] === $_SESSION['user_id']): ?>
                  <span class="cell-sub">You</span>
                <?php endif; ?>
              </th>
              <td><?= htmlspecialchars($u['email']) ?></td>
              <td class="mono"><?= htmlspecialchars($u['registration_no']) ?></td>
              <td><span class="badge badge--<?= $u['is_active'] ? 'success' : 'neutral' ?>"><?= $u['is_active'] ? 'Active' : 'Inactive' ?></span></td>
              <td><a class="btn btn--ghost btn--sm" href="#user-form">Edit</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>
</div>

<!-- Add User Form -->
<section class="card section-gap" id="user-form" aria-labelledby="form-heading">
  <div class="card__head">
    <h2 id="form-heading">Add a user</h2>
  </div>
  <form class="form-grid form-grid--2" method="post" action="<?= BASE_URL ?>/coordinator/users">
    <input type="hidden" name="csrf_token" value="<?= \App\Core\Csrf::generateToken() ?>">
    <input type="hidden" name="user_id" value="">

    <div class="field">
      <label for="full_name">Full name <span class="req" aria-hidden="true">*</span></label>
      <input class="input" type="text" id="full_name" name="full_name" required maxlength="120" autocomplete="off">
    </div>

    <div class="field">
      <label for="email">E-mail <span class="req" aria-hidden="true">*</span></label>
      <input class="input" type="email" id="email" name="email" required maxlength="150" autocomplete="off" aria-describedby="email-hint">
      <p class="hint" id="email-hint">Used to log in. Must be unique.</p>
    </div>

    <div class="field">
      <label for="role">Role <span class="req" aria-hidden="true">*</span></label>
      <select class="select" id="role" name="role" required>
        <option value="">Choose a role</option>
        <option value="STUDENT">Student</option>
        <option value="SUPERVISOR">Supervisor</option>
        <option value="COORDINATOR">Coordinator</option>
      </select>
    </div>

    <div class="field">
      <label for="registration_no">Index or staff number <span class="req" aria-hidden="true">*</span></label>
      <input class="input" type="text" id="registration_no" name="registration_no" required maxlength="20" placeholder="e.g. 2022/CS/041 or S-1043">
    </div>

    <div class="field">
      <label for="department">Department <span class="req" aria-hidden="true">*</span></label>
      <select class="select" id="department" name="department" required>
        <option value="">Choose a department</option>
        <option>Computer Science</option>
        <option>Information Systems</option>
        <option>Computer Engineering</option>
      </select>
    </div>

    <div class="field">
      <label for="temporary_password">Temporary password <span class="req" aria-hidden="true">*</span></label>
      <input class="input" type="password" id="temporary_password" name="temporary_password" required minlength="8" autocomplete="new-password" aria-describedby="pw-hint">
      <p class="hint" id="pw-hint">At least 8 characters. Give it to the user in person.</p>
    </div>

    <div class="field span-2">
      <label class="choice" for="is_eligible">
        <input type="checkbox" id="is_eligible" name="is_eligible" value="1">
        <span><strong>Eligible fourth-year student</strong> for the 2026/2027 research period (students only)</span>
      </label>
      <label class="choice" for="is_active">
        <input type="checkbox" id="is_active" name="is_active" value="1" checked>
        <span><strong>Active</strong>: inactive accounts can't log in</span>
      </label>
    </div>

    <div class="form-actions span-2">
      <button class="btn btn--primary" type="submit">Save user</button>
      <a class="btn btn--secondary" href="<?= BASE_URL ?>/coordinator/users">Cancel</a>
      <p class="form-note"><span class="req" aria-hidden="true">*</span> required</p>
    </div>
  </form>
</section>

<?php require_once __DIR__ . '/../layouts/coordinator-footer.php'; ?>