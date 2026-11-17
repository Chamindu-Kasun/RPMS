<?php
$title = 'Projects';
$activePage = 'projects';
require_once __DIR__ . '/../layouts/coordinator-header.php';
?>

<div class="page-head">
  <div class="page-head__text">
    <p class="eyebrow">Monitoring</p>
    <h1>Research projects</h1>
  </div>
</div>

<form class="search-bar card" method="get" action="<?= BASE_URL ?>/coordinator/projects" role="search" aria-label="Search and filter projects">
  <div class="field field--grow">
    <label for="q">Search</label>
    <input class="input" type="search" id="q" name="q" placeholder="Title, student name or index number" value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
  </div>
  <div class="field">
    <label for="status">Status</label>
    <select class="select" id="status" name="status">
      <option value="">All statuses</option>
      <option value="DRAFT" <?= ($_GET['status'] ?? '') === 'DRAFT' ? 'selected' : '' ?>>Draft</option>
      <option value="AWAITING_SUPERVISOR" <?= ($_GET['status'] ?? '') === 'AWAITING_SUPERVISOR' ? 'selected' : '' ?>>Awaiting supervisor</option>
      <option value="SUPERVISOR_ASSIGNED" <?= ($_GET['status'] ?? '') === 'SUPERVISOR_ASSIGNED' ? 'selected' : '' ?>>Supervisor assigned</option>
      <option value="PROPOSAL_SUBMITTED" <?= ($_GET['status'] ?? '') === 'PROPOSAL_SUBMITTED' ? 'selected' : '' ?>>Proposal submitted</option>
      <option value="REVISION_REQUIRED" <?= ($_GET['status'] ?? '') === 'REVISION_REQUIRED' ? 'selected' : '' ?>>Revision required</option>
      <option value="IN_PROGRESS" <?= ($_GET['status'] ?? '') === 'IN_PROGRESS' ? 'selected' : '' ?>>In progress</option>
      <option value="FINAL_SUBMITTED" <?= ($_GET['status'] ?? '') === 'FINAL_SUBMITTED' ? 'selected' : '' ?>>Final submitted</option>
      <option value="COMPLETED" <?= ($_GET['status'] ?? '') === 'COMPLETED' ? 'selected' : '' ?>>Completed</option>
    </select>
  </div>
  <div class="field">
    <label for="supervisor_id">Supervisor</label>
    <select class="select" id="supervisor_id" name="supervisor_id">
      <option value="">All supervisors</option>
      <option value="none">No supervisor</option>
      <!-- We will populate this dynamically later if needed -->
    </select>
  </div>
  <div class="field">
    <span class="field-label">Overdue</span>
    <label class="choice" for="overdue"><input type="checkbox" id="overdue" name="overdue" value="1" <?= isset($_GET['overdue']) ? 'checked' : '' ?>> <span>Only with overdue items</span></label>
  </div>
  <button class="btn btn--secondary" type="submit">Apply</button>
</form>

<div class="table-wrap section-gap">
  <table class="table table--wide">
    <caption><?= count($projects) ?> projects in 2026/2027</caption>
    <thead>
      <tr>
        <th scope="col">Project</th>
        <th scope="col">Student</th>
        <th scope="col">Supervisor</th>
        <th scope="col">Status</th>
        <th scope="col">Milestones</th>
        <th scope="col">Overdue</th>
        <th scope="col">Last activity</th>
        <th scope="col"><span class="visually-hidden">Actions</span></th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($projects)): ?>
        <tr>
          <td colspan="8" class="text-center muted" style="padding: 20px;">No projects found.</td>
        </tr>
      <?php else: ?>
        <?php foreach ($projects as $p): ?>
          <?php
          // Highlight rows that have no supervisor assigned yet
          $isHighlight = ($p['supervisor_id'] === null);
          $rowClass = $isHighlight ? 'is-highlight' : '';
          ?>
          <tr class="<?= $rowClass ?>">
            <th scope="row">
              <?= htmlspecialchars($p['title']) ?>
              <span class="cell-sub"><?= htmlspecialchars($p['research_area']) ?></span>
            </th>
            <td>
              <?= htmlspecialchars($p['student_name']) ?>
              <!-- Assuming student's registration_no could be fetched here -->
              <span class="cell-sub">Student</span>
            </td>
            <td>
              <?php if ($p['supervisor_name']): ?>
                <?= htmlspecialchars($p['supervisor_name']) ?>
              <?php else: ?>
                <span class="badge badge--warn">No supervisor</span>
              <?php endif; ?>
            </td>
            <td>
              <span class="badge badge--<?= $p['status'] === 'COMPLETED' ? 'success' : 'info' ?>">
                <?= htmlspecialchars(str_replace('_', ' ', $p['status'])) ?>
              </span>
            </td>
            <td>0 / 8</td> <!-- Placeholder: Needs complex query -->
            <td><span class="badge badge--neutral">None</span></td> <!-- Placeholder -->
            <td class="nowrap"><?= date('d M Y', strtotime($p['created_at'])) ?></td>
            <td><a class="btn btn--secondary btn--sm" href="<?= BASE_URL ?>/coordinator/project-detail?id=<?= $p['project_id'] ?>">View</a></td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
  <p class="table-foot">Showing <?= count($projects) ?> projects</p>
</div>

<details class="disclosure section-gap">
  <summary>Project status guide</summary>
  <div class="disclosure__body">
    <dl class="badge-legend">
      <dt><span class="badge badge--neutral">Draft</span></dt>
      <dd>Project record created; no supervisor and no pending invitation.</dd>
      <dt><span class="badge badge--neutral">Awaiting supervisor</span></dt>
      <dd>An invitation is pending.</dd>
      <dt><span class="badge badge--info">Supervisor assigned</span></dt>
      <dd>Invitation accepted; topic locked; proposal in preparation.</dd>
      <dt><span class="badge badge--info">Proposal submitted</span></dt>
      <dd>A proposal version is waiting for review.</dd>
      <dt><span class="badge badge--warn">Revision required</span></dt>
      <dd>The supervisor asked for changes to the proposal.</dd>
      <dt><span class="badge badge--info">In progress</span></dt>
      <dd>Proposal approved; milestones and progress reports are active.</dd>
      <dt><span class="badge badge--info">Final submitted</span></dt>
      <dd>Final report waiting for review.</dd>
      <dt><span class="badge badge--success">Completed</span></dt>
      <dd>Marked completed by the coordinator; all records read-only.</dd>
    </dl>
  </div>
</details>

<?php require_once __DIR__ . '/../layouts/coordinator-footer.php'; ?>