<?php 
$title = 'Projects';
$activePage = 'projects';
require_once __DIR__ . '/../layouts/coordinator-header.php'; 
?>
<div class="page-head">
  <div class="page-head__text">
    <p class="eyebrow">Monitoring</p>
    <h1>Research projects</h1>
    <p class="lede">Every student creates their own project and invites their own supervisor.</p>
  </div>
</div>

<div class="table-wrap">
  <table class="table table--wide">
    <thead>
      <tr>
        <th>Project</th>
        <th>Student</th>
        <th>Supervisor</th>
        <th>Status</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($projects as $p): ?>
      <tr>
        <th scope="row"><?= htmlspecialchars($p['title']) ?><span class="cell-sub"><?= htmlspecialchars($p['research_area']) ?></span></th>
        <td><?= htmlspecialchars($p['student_name']) ?></td>
        <td><?= $p['supervisor_name'] ? htmlspecialchars($p['supervisor_name']) : '<span class="badge badge--warn">No supervisor</span>' ?></td>
        <td><span class="badge badge--info"><?= htmlspecialchars(str_replace('_', ' ', $p['status'])) ?></span></td>
        <td><a class="btn btn--secondary btn--sm" href="<?= BASE_URL ?>/coordinator/projects/view?id=<?= $p['project_id'] ?>">View</a></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php require_once __DIR__ . '/../layouts/coordinator-footer.php'; ?>