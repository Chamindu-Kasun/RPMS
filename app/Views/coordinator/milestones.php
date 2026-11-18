
<?php
$title = 'Programme Milestones';
$activePage = 'milestones';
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
    <p class="eyebrow"><?= htmlspecialchars($activePeriod['name'] ?? 'No active period') ?></p>
    <h1>Programme milestones</h1>
    <p class="lede">A project can be completed only when all mandatory milestones are complete.</p>
  </div>

  <div class="page-head__actions">
    <a class="btn btn--primary" href="#milestone-form" onclick="resetMilestoneForm()">
      New milestone
    </a>
  </div>
</div>

<!-- EXISTING PROGRAMME MILESTONES -->

<div class="table-wrap">
  <table class="table table--wide">
    <thead>
      <tr>
        <th scope="col">Milestone</th>
        <th scope="col">Description</th>
        <th scope="col">Due date</th>
        <th scope="col">Evaluator</th>
        <th scope="col">Mandatory</th>
        <th scope="col">Completed</th>
        <th scope="col">
          <span class="visually-hidden">Actions</span>
        </th>
      </tr>
    </thead>

    <tbody>
      <?php if (empty($milestones)): ?>
        <tr>
          <td colspan="7" class="text-center muted" style="padding: 20px;">
            No milestones have been defined for this period yet.
          </td>
        </tr>
      <?php else: ?>
        <?php foreach ($milestones as $m): ?>
          <tr>
            <th scope="row">
              <?= htmlspecialchars($m['title']) ?>
            </th>

            <td>
              <?= htmlspecialchars($m['description'] ?? '—') ?>
            </td>

            <td class="nowrap">
              <time datetime="<?= htmlspecialchars($m['due_date']) ?>">
                <?= date('d M Y', strtotime($m['due_date'])) ?>
              </time>
            </td>

            <td>
              <span class="badge badge--<?= $m['evaluator'] === 'PANEL' ? 'info' : 'neutral' ?>">
                <?= ucfirst(strtolower($m['evaluator'])) ?>
              </span>
            </td>

            <td>
              <?= $m['is_mandatory'] ? 'Yes' : 'No' ?>
            </td>

            <td>
              <?= (int)$m['completed_count'] ?>
              of
              <?= (int)$m['total_projects'] ?>
              projects
            </td>

            <td>
              <a
                class="btn btn--ghost btn--sm"
                href="#milestone-form"
                data-milestone='<?= htmlspecialchars(json_encode($m), ENT_QUOTES, 'UTF-8') ?>'
                onclick="event.preventDefault(); loadMilestoneForEdit(JSON.parse(this.dataset.milestone));"
              >
                Edit
              </a>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<!-- CREATE / EDIT MILESTONE FORM -->

<section class="card section-gap" id="milestone-form" aria-labelledby="form-heading">

  <h2 id="form-heading">New milestone</h2>

  <?php if ($allMilestonesAdded): ?>
    <div class="alert alert--info" id="all-milestones-msg">
      <div class="alert__body">
        <p>
          <strong>All standard milestones have been added for this period.</strong>
        </p>
        <p>
          If you need to change a milestone's date or description,
          click the <strong>Edit</strong> button next to it in the table above.
        </p>
      </div>
    </div>
  <?php endif; ?>

  <form
    class="form-grid form-grid--2"
    id="milestone-form-inner"
    method="post"
    action="<?= BASE_URL ?>/coordinator/milestones"
    style="<?= $allMilestonesAdded ? 'display: none;' : '' ?>"
  >

    <input
      type="hidden"
      name="csrf_token"
      value="<?= \App\Core\Csrf::generateToken() ?>"
    >

    <input
      type="hidden"
      name="action"
      value="create"
      id="milestone-action"
    >

    <input
      type="hidden"
      name="milestone_id"
      value=""
      id="milestone-id"
    >

    <!-- MILESTONE SELECTION -->

    <div class="field span-2">
      <label for="title">
        Milestone <span class="req">*</span>
      </label>

      <select class="select" id="title" name="title" required>
        <option value="">Choose a milestone...</option>

        <?php foreach ($standardMilestones as $std):
          $isUsed = in_array($std['title'], $existingTitles, true);
        ?>
          <option
            value="<?= htmlspecialchars($std['title'], ENT_QUOTES, 'UTF-8') ?>"
            <?= $isUsed ? 'data-used="1" style="color: #aaa;"' : '' ?>
            data-description="<?= htmlspecialchars($std['description'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
            data-evaluator="<?= htmlspecialchars($std['evaluator'], ENT_QUOTES, 'UTF-8') ?>"
          >
            <?= htmlspecialchars($std['title']) ?><?= $isUsed ? ' (already added)' : '' ?>
          </option>
        <?php endforeach; ?>
      </select>

      <p class="hint" id="milestone-hint">
        <?= $allMilestonesAdded
          ? 'All standard milestones added — editing only.'
          : count($availableMilestones) . ' milestone(s) available to add.'
        ?>
      </p>
    </div>

    <!-- DUE DATE -->

    <div class="field">
      <label for="due_date">
        Due date <span class="req">*</span>
      </label>

      <input
        class="input"
        type="date"
        id="due_date"
        name="due_date"
        required
      >
    </div>

    <!-- DESCRIPTION -->

    <div class="field span-2">
      <label for="description">
        Description
      </label>

      <textarea
        class="textarea"
        id="description"
        name="description"
        maxlength="1000"
        placeholder="What students should have achieved by this date"
      ></textarea>
    </div>

    <!-- EVALUATOR -->

    <div class="field">
      <label for="evaluator">
        Evaluated by <span class="req">*</span>
      </label>

      <select
        class="select"
        id="evaluator"
        name="evaluator"
        required
      >
        <option value="SUPERVISOR">Supervisor</option>
        <option value="PANEL">Panel</option>
      </select>

      <p class="hint">
        Auto-selected based on the milestone type. You can change this if required.
      </p>
    </div>

    <!-- MANDATORY -->

    <div class="field">
      <label class="choice" for="is_mandatory" style="margin-top: 2rem;">
        <input
          type="checkbox"
          id="is_mandatory"
          name="is_mandatory"
          value="1"
          checked
        >

        <span>
          <strong>Mandatory</strong>:
          must be completed before a project can be marked complete
        </span>
      </label>
    </div>

    <!-- FORM ACTIONS -->

    <div class="form-actions span-2">

      <button
        class="btn btn--primary"
        type="submit"
        id="submit-btn"
      >
        Add milestone
      </button>

      <a
        class="btn btn--secondary"
        href="<?= BASE_URL ?>/coordinator/milestones"
        onclick="resetMilestoneForm(); return false;"
      >
        Cancel
      </a>

      <p class="form-note">
        <span class="req">*</span>
        required · added to every existing project as Pending
      </p>

    </div>

  </form>
</section>

<?php require_once __DIR__ . '/../layouts/coordinator-footer.php'; ?>

<script>
  document.addEventListener('DOMContentLoaded', function () {

    const milestoneSelect = document.getElementById('title');
    const evaluatorSelect = document.getElementById('evaluator');
    const descriptionField = document.getElementById('description');

    if (!milestoneSelect || !evaluatorSelect || !descriptionField) {
      return;
    }

    // Populate description and evaluator from the selected standard milestone.
    milestoneSelect.addEventListener('change', function () {

      const selectedOption = this.options[this.selectedIndex];

      if (!selectedOption || !selectedOption.value) {
        descriptionField.value = '';
        evaluatorSelect.value = 'SUPERVISOR';
        return;
      }

      descriptionField.value = selectedOption.dataset.description || '';

      evaluatorSelect.value = selectedOption.dataset.evaluator || 'SUPERVISOR';

    });

  });


  // LOAD EXISTING MILESTONE FOR EDITING

  function loadMilestoneForEdit(m) {

    const form = document.getElementById('milestone-form-inner');
    const msg = document.getElementById('all-milestones-msg');

    // Show form even if all standard milestones have been added.
    if (form) form.style.display = 'grid';
    if (msg) msg.style.display = 'none';

    document.querySelector('#milestone-form h2').textContent =
      'Edit milestone: ' + m.title;

    document.getElementById('milestone-action').value = 'edit';
    document.getElementById('milestone-id').value = m.milestone_id;

    // Select the milestone using its title.
    const milestoneSelect = document.getElementById('title');

    if (milestoneSelect) {

      const existingOption = Array.from(milestoneSelect.options)
        .find(option => option.value === m.title);

      if (existingOption) {
        milestoneSelect.value = m.title;
      } else {
        // Support editing older milestones not present in the current reference list.
        milestoneSelect.add(new Option(m.title, m.title, true, true));
      }
    }

    // Populate remaining fields.
    document.getElementById('due_date').value = m.due_date;
    document.getElementById('description').value = m.description || '';
    document.getElementById('evaluator').value = m.evaluator;
    document.getElementById('is_mandatory').checked = (m.is_mandatory == 1);

    document.getElementById('submit-btn').textContent = 'Update milestone';

    document.querySelector('#milestone-form').scrollIntoView({
      behavior: 'smooth'
    });

  }


  // RESET FORM

  function resetMilestoneForm() {

    const form = document.getElementById('milestone-form-inner');
    const msg = document.getElementById('all-milestones-msg');

    const allAdded = <?= json_encode($allMilestonesAdded) ?>;

    document.querySelector('#milestone-form h2').textContent = 'New milestone';

    document.getElementById('milestone-action').value = 'create';
    document.getElementById('milestone-id').value = '';

    // Reset fields.
    document.getElementById('title').value = '';
    document.getElementById('due_date').value = '';
    document.getElementById('description').value = '';
    document.getElementById('evaluator').value = 'SUPERVISOR';
    document.getElementById('is_mandatory').checked = true;

    document.getElementById('submit-btn').textContent = 'Add milestone';

    // Restore original form visibility.
    if (allAdded) {

      if (form) form.style.display = 'none';
      if (msg) msg.style.display = 'block';

    } else {

      if (form) form.style.display = 'grid';
      if (msg) msg.style.display = 'none';

    }

  }
</script>
