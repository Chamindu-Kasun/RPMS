<?php
$title = 'Programme Milestones';
$activePage = 'milestones';
require_once __DIR__ . '/../layouts/coordinator-header.php';

$successMsg = \App\Core\Session::getFlash('success');
$errorMsg = \App\Core\Session::getFlash('error');
?>

<?php if ($successMsg): ?>
  <div class="alert alert--success mb-4">
    <div class="alert__body"><p><?= htmlspecialchars($successMsg) ?></p></div>
  </div>
<?php endif; ?>
<?php if ($errorMsg): ?>
  <div class="alert alert--danger mb-4">
    <div class="alert__body"><p><?= htmlspecialchars($errorMsg) ?></p></div>
  </div>
<?php endif; ?>

<div class="page-head">
  <div class="page-head__text">
    <p class="eyebrow"><?= $activePeriod['name'] ?? 'No active period' ?></p>
    <h1>Programme milestones</h1>
    <p class="lede">A project can be completed only when all mandatory milestones are complete.</p>
  </div>
  <div class="page-head__actions">
    <a class="btn btn--primary" href="#milestone-form" onclick="resetMilestoneForm()">New milestone</a>
  </div>
</div>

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
        <th scope="col"><span class="visually-hidden">Actions</span></th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($milestones)): ?>
        <tr><td colspan="7" class="text-center muted" style="padding: 20px;">No milestones have been defined for this period yet.</td></tr>
      <?php else: ?>
        <?php foreach ($milestones as $m): ?>
          <tr>
            <th scope="row"><?= htmlspecialchars($m['title']) ?></th>
            <td><?= htmlspecialchars($m['description'] ?? '—') ?></td>
            <td class="nowrap"><time datetime="<?= $m['due_date'] ?>"><?= date('d M Y', strtotime($m['due_date'])) ?></time></td>
            <td>
              <span class="badge badge--<?= $m['evaluator'] === 'PANEL' ? 'info' : 'neutral' ?>">
                <?= ucfirst(strtolower($m['evaluator'])) ?>
              </span>
            </td>
            <td><?= $m['is_mandatory'] ? 'Yes' : 'No' ?></td>
            <td><?= $m['completed_count'] ?> of <?= $m['total_projects'] ?> projects</td>
            <td>
              <a class="btn btn--ghost btn--sm"
                href="#milestone-form"
                data-milestone='<?= htmlspecialchars(json_encode($m), ENT_QUOTES, 'UTF-8') ?>'
                onclick="event.preventDefault(); loadMilestoneForEdit(JSON.parse(this.dataset.milestone));">
                Edit
              </a>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<section class="card section-gap" id="milestone-form" aria-labelledby="form-heading">
  <h2 id="form-heading">New milestone</h2>

  <?php if ($allMilestonesAdded): ?>
    <div class="alert alert--info" id="all-milestones-msg">
      <div class="alert__body">
        <p><strong>All 8 milestones have been added for this period.</strong></p>
        <p>If you need to change a milestone's date or description, click the <strong>Edit</strong> button next to it in the table above.</p>
      </div>
    </div>
  <?php endif; ?>

  <form class="form-grid form-grid--2" id="milestone-form-inner" method="post" action="<?= BASE_URL ?>/coordinator/milestones"
        style="<?= $allMilestonesAdded ? 'display: none;' : '' ?>">
    <input type="hidden" name="csrf_token" value="<?= \App\Core\Csrf::generateToken() ?>">
    <input type="hidden" name="action" value="create" id="milestone-action">
    <input type="hidden" name="milestone_id" value="" id="milestone-id">

    <div class="field">
      <label for="title">Milestone <span class="req">*</span></label>
      <select class="select" id="title" name="title" required>
        <option value="">Choose a milestone...</option>
        <?php
        $standardMilestones = [
          'Proposal Submission',
          'Proposal Defence',
          'Literature Review',
          'Methodology and Design',
          'Data Collection and Implementation',
          'Interim Defence',
          'Final Report Submission',
          'Final Defence'
        ];
        foreach ($standardMilestones as $milestoneName):
          $isUsed = in_array($milestoneName, $existingTitles);
        ?>
          <option value="<?= htmlspecialchars($milestoneName) ?>" <?= $isUsed ? 'data-used="1" style="color: #aaa;"' : '' ?>>
            <?= htmlspecialchars($milestoneName) ?><?= $isUsed ? ' (already added)' : '' ?>
          </option>
        <?php endforeach; ?>
      </select>
      <p class="hint" id="milestone-hint">
        <?= $allMilestonesAdded ? 'All milestones added — editing only.' : count($availableMilestones) . ' milestone(s) available to add.' ?>
      </p>
    </div>

    <div class="field">
      <label for="due_date">Due date <span class="req">*</span></label>
      <input class="input" type="date" id="due_date" name="due_date" required>
    </div>

    <div class="field span-2">
      <label for="description">Description</label>
      <textarea class="textarea" id="description" name="description" maxlength="1000" placeholder="What students should have achieved by this date"></textarea>
    </div>

    <div class="field">
      <label for="evaluator">Evaluated by <span class="req">*</span></label>
      <select class="select" id="evaluator" name="evaluator" required>
        <option value="SUPERVISOR">Supervisor</option>
        <option value="PANEL">Panel</option>
      </select>
      <p class="hint">Auto-selected based on the milestone type.</p>
    </div>

    <div class="field">
      <label class="choice" for="is_mandatory" style="margin-top: 2rem;">
        <input type="checkbox" id="is_mandatory" name="is_mandatory" value="1" checked>
        <span><strong>Mandatory</strong>: must be completed before a project can be marked complete</span>
      </label>
    </div>

    <div class="form-actions span-2">
      <button class="btn btn--primary" type="submit" id="submit-btn">Add milestone</button>
      <a class="btn btn--secondary" href="<?= BASE_URL ?>/coordinator/milestones" onclick="resetMilestoneForm(); return false;">Cancel</a>
      <p class="form-note"><span class="req">*</span> required · added to every existing project as Pending</p>
    </div>
  </form>
</section>

<?php require_once __DIR__ . '/../layouts/coordinator-footer.php'; ?>

<script>
  const milestoneData = {
    'Proposal Submission': {
      evaluator: 'SUPERVISOR',
      description: 'Submit the initial research proposal document (v1) covering the problem, objectives, methodology, and evaluation plan.'
    },
    'Proposal Defence': {
      evaluator: 'PANEL',
      description: 'Present the research proposal to the panel and respond to their questions. Submit the final approved version of the proposal.'
    },
    'Literature Review': {
      evaluator: 'SUPERVISOR',
      description: 'Submit a draft of the literature review chapter, showing critical analysis of at least 30 sources relevant to the research area.'
    },
    'Methodology and Design': {
      evaluator: 'SUPERVISOR',
      description: 'Submit the methodology chapter, describing the research design, dataset, tools, and evaluation strategy in detail.'
    },
    'Data Collection and Implementation': {
      evaluator: 'SUPERVISOR',
      description: 'Complete data collection and the main implementation. Submit evidence of the dataset, code, and a progress summary.'
    },
    'Interim Defence': {
      evaluator: 'PANEL',
      description: 'Present a mid-project progress update to the panel. Show current results, challenges, and the revised plan for the remaining work.'
    },
    'Final Report Submission': {
      evaluator: 'SUPERVISOR',
      description: 'Submit the complete final report (draft) with all chapters, references, and appendices, ready for supervisor and panel review.'
    },
    'Final Defence': {
      evaluator: 'PANEL',
      description: 'Present the complete research findings to the panel. Submit the final approved report and be ready to answer questions on the full project.'
    }
  };

  document.addEventListener('DOMContentLoaded', function() {
    const titleSelect = document.getElementById('title');
    const evaluatorSelect = document.getElementById('evaluator');
    const descriptionField = document.getElementById('description');
    if (!titleSelect || !evaluatorSelect) return;

    titleSelect.addEventListener('change', function() {
      const selected = this.value;
      if (milestoneData[selected]) {
        evaluatorSelect.value = milestoneData[selected].evaluator;
        descriptionField.value = milestoneData[selected].description;
      }
    });
  });

  function loadMilestoneForEdit(m) {
    // Reveal the form if it's hidden
    const form = document.getElementById('milestone-form-inner');
    const msg = document.getElementById('all-milestones-msg');
    if (form) form.style.display = 'block';
    if (msg) msg.style.display = 'none';

    document.querySelector('#milestone-form h2').textContent = 'Edit milestone: ' + m.title;
    document.getElementById('milestone-action').value = 'edit';
    document.getElementById('milestone-id').value = m.milestone_id;

    const titleSelect = document.getElementById('title');
    if (titleSelect) {
      const optionExists = Array.from(titleSelect.options).some(opt => opt.value === m.title);
      if (!optionExists) {
        titleSelect.add(new Option(m.title, m.title, true, true));
      }
      titleSelect.value = m.title;
    }

    document.getElementById('due_date').value = m.due_date;
    document.getElementById('description').value = m.description || '';
    document.getElementById('evaluator').value = m.evaluator;
    document.getElementById('is_mandatory').checked = (m.is_mandatory == 1);

    document.getElementById('submit-btn').textContent = 'Update milestone';
    document.querySelector('#milestone-form').scrollIntoView({ behavior: 'smooth' });
  }

  function resetMilestoneForm() {
    document.querySelector('#milestone-form h2').textContent = 'New milestone';
    document.getElementById('milestone-action').value = 'create';
    document.getElementById('milestone-id').value = '';

    const allAdded = <?= json_encode($allMilestonesAdded) ?>;
    const form = document.getElementById('milestone-form-inner');
    const msg = document.getElementById('all-milestones-msg');
    if (allAdded && form) {
      form.style.display = 'none';
      if (msg) msg.style.display = 'block';
    }

    const titleSelect = document.getElementById('title');
    if (titleSelect) titleSelect.value = '';
    document.getElementById('due_date').value = '';
    document.getElementById('description').value = '';
    document.getElementById('evaluator').value = 'SUPERVISOR';
    document.getElementById('is_mandatory').checked = true;
    document.getElementById('submit-btn').textContent = 'Add milestone';
  }
</script>