<?php 
$title = 'Users';
$activePage = 'users';
require_once __DIR__ . '/../layouts/coordinator-header.php'; 
?>
<div class="page-head">
  <div class="page-head__text">
    <p class="eyebrow">Accounts</p>
    <h1>Users</h1>
    <p class="lede">Manage all user accounts in the system.</p>
  </div>
  <div class="page-head__actions">
    <a class="btn btn--primary" href="#user-form">Add user</a>
  </div>
</div>

<div class="table-wrap">
  <table class="table table--wide">
    <thead>
      <tr>
        <th>Name</th>
        <th>E-mail</th>
        <th>Role</th>
        <th>Index / Staff No</th>
        <th>Department</th>
        <th>Status</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($users as $u): ?>
      <tr>
        <th scope="row"><?= htmlspecialchars($u['full_name']) ?></th>
        <td><?= htmlspecialchars($u['email']) ?></td>
        <td><?= htmlspecialchars(ucfirst(strtolower($u['role']))) ?></td>
        <td class="mono"><?= htmlspecialchars($u['registration_no']) ?></td>
        <td><?= htmlspecialchars($u['department']) ?></td>
        <td><span class="badge badge--<?= $u['is_active'] ? 'success' : 'neutral' ?>"><?= $u['is_active'] ? 'Active' : 'Inactive' ?></span></td>
        <td><a class="btn btn--ghost btn--sm" href="#user-form">Edit</a></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<!-- Static Form for Demo -->
<section class="card section-gap" id="user-form">
    <h2>Add / Edit User</h2>
    <p class="empty-state small">The dynamic user creation form will be implemented here.</p>
</section>
<?php require_once __DIR__ . '/../layouts/coordinator-footer.php'; ?>