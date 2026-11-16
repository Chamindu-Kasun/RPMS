<?php 
$title = 'Milestones';
$activePage = 'milestones';
require_once __DIR__ . '/../layouts/coordinator-header.php'; 
?>
<div class="page-head">
  <div class="page-head__text">
    <p class="eyebrow">Programme Set-up</p>
    <h1>Programme milestones</h1>
    <p class="lede">Milestones apply to every project in the period.</p>
  </div>
</div>

<div class="table-wrap">
  <table class="table table--wide">
    <thead>
      <tr>
        <th>Milestone</th>
        <th>Due date</th>
        <th>Evaluator</th>
        <th>Mandatory</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($milestones as $m): ?>
      <tr>
        <th scope="row"><?= htmlspecialchars($m['title']) ?></th>
        <td><?= date('d M Y', strtotime($m['due_date'])) ?></td>
        <td><span class="badge badge--<?= $m['evaluator'] === 'PANEL' ? 'info' : 'neutral' ?>"><?= ucfirst(strtolower($m['evaluator'])) ?></span></td>
        <td><?= $m['is_mandatory'] ? 'Yes' : 'No' ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php require_once __DIR__ . '/../layouts/coordinator-footer.php'; ?>