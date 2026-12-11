<?php
$title = 'Deadlines and Guidelines';
$activePage = 'deadlines';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="page-head">
  <div class="page-head__text">
    <p class="eyebrow">Research period 2026/2027</p>
    <h1>Deadlines and guidelines</h1>
    <p class="lede">All times are 11:59 pm on the due date.</p>
  </div>
</div>

<details class="disclosure">
  <summary>What do Hard and Soft deadlines mean?</summary>
  <div class="disclosure__body">
    <dl class="badge-legend">
      <dt><span class="badge badge--hard">Hard</span></dt>
      <dd>Submission closes at the due date. After that you can only submit if the coordinator grants you an extension.</dd>
      <dt><span class="badge badge--soft">Soft</span></dt>
      <dd>You can still submit after the due date, but the submission is marked Late.</dd>
    </dl>
  </div>
</details>

<section class="section-gap" aria-labelledby="deadlines-heading">
  <h2 id="deadlines-heading">Deadlines</h2>
  <div class="table-wrap">
    <table class="table table--wide">
      <thead>
        <tr>
          <th scope="col">Stage</th>
          <th scope="col">Due date</th>
          <th scope="col">Type</th>
          <th scope="col">Your status</th>
          <th scope="col">Extended to</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($deadlines)): ?>
          <tr>
            <td colspan="5" class="text-center muted" style="padding: 20px;">
              No deadlines have been published yet.
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($deadlines as $dl): ?>
            <tr>
              <th scope="row">
                <?= htmlspecialchars($dl['title']) ?>
              </th>
              <td class="nowrap">
                <time datetime="<?= $dl['due_date'] ?>"><?= date('D d M Y, g:i a', strtotime($dl['due_date'])) ?></time>
              </td>
              <td>
                <span class="badge badge--<?= $dl['deadline_type'] === 'HARD' ? 'hard' : 'soft' ?>">
                  <?= ucfirst(strtolower($dl['deadline_type'])) ?>
                </span>
              </td>
              <td>
                <?php
                // Determine "status" based on today's date
                $isOverdue = strtotime($dl['due_date']) < time();
                ?>
                <?php if ($isOverdue): ?>
                  <span class="badge badge--danger">Overdue</span>
                <?php else: ?>
                  <span class="badge badge--neutral">Not submitted</span>
                <?php endif; ?>
              </td>
              <td>—</td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
  <p class="hint mt-4">Extensions are granted by the coordinator. Ask them outside the system.</p>
</section>



<?php require_once __DIR__ . '/../layouts/footer.php'; ?>