<?php
$title = 'Deadlines';
$activePage = 'deadlines';
require_once __DIR__ . '/../layouts/coordinator-header.php';

$successMsg = \App\Core\Session::getFlash('success');
$errorMsg = \App\Core\Session::getFlash('error');
?>

<?php if ($successMsg): ?>
  <div class="alert alert--success mb-4">
    <div class="alert__body">
      <p><?= htmlspecialchars($successMsg) ?></p>
    </div>
  </div>
<?php endif; ?>
<?php if ($errorMsg): ?>
  <div class="alert alert--danger mb-4">
    <div class="alert__body">
      <p><?= htmlspecialchars($errorMsg) ?></p>
    </div>
  </div>
<?php endif; ?>

<div class="page-head">
  <div class="page-head__text">
    <p class="eyebrow"><?= $activePeriod['name'] ?? 'No active period' ?></p>
    <h1>Deadlines</h1>
    <p class="lede">Draft deadlines are visible only to you. Published deadlines appear on every student's and supervisor's dashboard.</p>
  </div>
  <div class="page-head__actions">
    <a class="btn btn--primary" href="#deadline-form" onclick="resetDeadlineForm()">New deadline</a>
  </div>
</div>

<div class="table-wrap">
  <table class="table table--wide">
    <thead>
      <tr>
        <th scope="col">Deadline</th>
        <th scope="col">Description</th>
        <th scope="col">Due date</th>
        <th scope="col">Type</th>
        <th scope="col">Visibility</th>
        <th scope="col">Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($deadlines)): ?>
        <tr>
          <td colspan="6" class="text-center muted" style="padding: 20px;">No deadlines yet.</td>
        </tr>
      <?php else: ?>
        <?php foreach ($deadlines as $d): ?>
          <tr>
            <th scope="row"><?= htmlspecialchars($d['title']) ?></th>
            <td><?= htmlspecialchars($d['description'] ?? '—') ?></td>
            <td class="nowrap"><time datetime="<?= $d['due_at'] ?>"><?= date('d M Y, g:i a', strtotime($d['due_at'])) ?></time></td>
            <td>
              <span class="badge badge--<?= $d['deadline_type'] === 'HARD' ? 'hard' : 'soft' ?>">
                <?= ucfirst(strtolower($d['deadline_type'])) ?>
              </span>
            </td>
            <td>
              <span class="badge badge--<?= $d['status'] === 'PUBLISHED' ? 'success' : 'neutral' ?>">
                <?= $d['status'] === 'PUBLISHED' ? 'Published' : 'Draft' ?>
              </span>
            </td>
            <td>
              <div class="cell-actions">
                <a class="btn btn--ghost btn--sm" href="#deadline-form"
                  data-deadline='<?= htmlspecialchars(json_encode($d), ENT_QUOTES, 'UTF-8') ?>'
                  onclick="event.preventDefault(); loadDeadlineForEdit(JSON.parse(this.dataset.deadline));">
                  Edit
                </a>
                <form method="POST" action="<?= BASE_URL ?>/coordinator/deadlines" style="display:inline;">
                  <input type="hidden" name="csrf_token" value="<?= \App\Core\Csrf::generateToken() ?>">
                  <input type="hidden" name="action" value="toggle_status">
                  <input type="hidden" name="deadline_id" value="<?= $d['deadline_id'] ?>">
                  <input type="hidden" name="status" value="<?= $d['status'] === 'PUBLISHED' ? 'DRAFT' : 'PUBLISHED' ?>">
                  <button type="submit" class="btn btn--<?= $d['status'] === 'PUBLISHED' ? 'secondary' : 'primary' ?> btn--sm">
                    <?= $d['status'] === 'PUBLISHED' ? 'Unpublish' : 'Publish' ?>
                  </button>
                </form>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<section class="card section-gap" id="deadline-form" aria-labelledby="form-heading">
  <h2 id="form-heading">New deadline</h2>

  <?php if ($allDeadlinesAdded): ?>
    <div class="alert alert--info" id="all-deadlines-msg">
      <div class="alert__body">
        <p><strong>All standard deadlines have been added for this period.</strong></p>
        <p>Click the <strong>Edit</strong> button next to any deadline to change its date or publish it.</p>
      </div>
    </div>
  <?php endif; ?>

  <form class="form-grid form-grid--2" id="deadline-form-inner" method="post" action="<?= BASE_URL ?>/coordinator/deadlines"
    style="<?= $allDeadlinesAdded ? 'display: none;' : '' ?>">
    <input type="hidden" name="csrf_token" value="<?= \App\Core\Csrf::generateToken() ?>">
    <input type="hidden" name="action" value="create" id="deadline-action">
    <input type="hidden" name="deadline_id" value="" id="deadline-id">

    <div class="field span-2">
      <label for="title">Deadline <span class="req">*</span></label>
      <select class="select" id="title" name="title" required>
        <option value="">Choose a deadline...</option>
        <?php foreach ($standardDeadlines as $std):
          $isUsed = in_array($std['title'], $existingTitles);
        ?>
          <option value="<?= htmlspecialchars($std['title']) ?>"
            <?= $isUsed ? 'data-used="1" style="color: #aaa;"' : '' ?>
            data-description="<?= htmlspecialchars($std['description']) ?>"
            data-type="<?= htmlspecialchars($std['deadline_type']) ?>">
            <?= htmlspecialchars($std['title']) ?><?= $isUsed ? ' (already added)' : '' ?>
          </option>
        <?php endforeach; ?>
      </select>
      <p class="hint" id="title-hint">
        <?= $allDeadlinesAdded ? 'All deadlines added — editing only.' : count($availableDeadlines) . ' deadline(s) available to add.' ?>
      </p>
    </div>

    <div class="field">
      <label for="due_date">Due date <span class="req">*</span></label>
      <input class="input" type="date" id="due_date" name="due_date" required>
    </div>

    <div class="field">
      <label for="due_time">Due time <span class="req">*</span></label>
      <input class="input" type="time" id="due_time" name="due_time" required value="23:59">
    </div>

    <div class="field span-2">
      <label for="description">Description</label>
      <textarea class="textarea" id="description" name="description" maxlength="1000"></textarea>
    </div>

    <fieldset class="choice-group">
      <legend>Deadline type <span class="req">*</span></legend>
      <div class="choice-list">
        <label class="choice"><input type="radio" name="deadline_type" value="HARD" required> <span><strong>Hard</strong>: blocks submission after the due date</span></label>
        <label class="choice"><input type="radio" name="deadline_type" value="SOFT"> <span><strong>Soft</strong>: allows late submission, marked Late</span></label>
      </div>
    </fieldset>

    <fieldset class="choice-group">
      <legend>Visibility <span class="req">*</span></legend>
      <div class="choice-list">
        <label class="choice"><input type="radio" name="status" value="DRAFT" checked required> <span>Draft (only you)</span></label>
        <label class="choice"><input type="radio" name="status" value="PUBLISHED"> <span>Published (all students and supervisors)</span></label>
      </div>
    </fieldset>

    <div class="form-actions span-2">
      <button class="btn btn--primary" type="submit" id="submit-btn">Save deadline</button>
      <a class="btn btn--secondary" href="<?= BASE_URL ?>/coordinator/deadlines" onclick="resetDeadlineForm(); return false;">Cancel</a>
    </div>
  </form>
</section>

<?php require_once __DIR__ . '/../layouts/coordinator-footer.php'; ?>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    const titleSelect = document.getElementById('title');
    if (!titleSelect) return;

    titleSelect.addEventListener('change', function() {
      const selected = this.options[this.selectedIndex];
      if (!selected || !selected.dataset.description) return;

      document.getElementById('description').value = selected.dataset.description;
      const typeRadio = document.querySelector(`input[name="deadline_type"][value="${selected.dataset.type}"]`);
      if (typeRadio) typeRadio.checked = true;
    });
  });

  function loadDeadlineForEdit(d) {
    const form = document.getElementById('deadline-form-inner');
    const msg = document.getElementById('all-deadlines-msg');
    if (form) form.style.display = 'block';
    if (msg) msg.style.display = 'none';

    document.querySelector('#deadline-form h2').textContent = 'Edit deadline: ' + d.title;
    document.getElementById('deadline-action').value = 'edit';
    document.getElementById('deadline-id').value = d.deadline_id;

    const titleSelect = document.getElementById('title');
    const optionExists = Array.from(titleSelect.options).some(opt => opt.value === d.title);
    if (!optionExists) {
      titleSelect.add(new Option(d.title, d.title, true, true));
    }
    titleSelect.value = d.title;

    const [date, time] = d.due_at.split(' ');
    document.getElementById('due_date').value = date;
    document.getElementById('due_time').value = time.substring(0, 5);
    document.getElementById('description').value = d.description || '';
    document.querySelector(`input[name="deadline_type"][value="${d.deadline_type}"]`).checked = true;
    document.querySelector(`input[name="status"][value="${d.status}"]`).checked = true;

    document.getElementById('submit-btn').textContent = 'Update deadline';
    document.querySelector('#deadline-form').scrollIntoView({
      behavior: 'smooth'
    });
  }

  function resetDeadlineForm() {
    document.querySelector('#deadline-form h2').textContent = 'New deadline';
    document.getElementById('deadline-action').value = 'create';
    document.getElementById('deadline-id').value = '';

    const allAdded = <?= json_encode($allDeadlinesAdded) ?>;
    const form = document.getElementById('deadline-form-inner');
    const msg = document.getElementById('all-deadlines-msg');
    if (allAdded && form) {
      form.style.display = 'none';
      if (msg) msg.style.display = 'block';
    }

    document.getElementById('title').value = '';
    document.getElementById('due_date').value = '';
    document.getElementById('due_time').value = '23:59';
    document.getElementById('description').value = '';
    document.getElementById('submit-btn').textContent = 'Save deadline';
  }
</script>