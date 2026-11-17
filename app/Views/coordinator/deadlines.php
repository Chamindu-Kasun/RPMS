<?php 
$title = 'Deadlines';
$activePage = 'deadlines';
require_once __DIR__ . '/../layouts/coordinator-header.php'; 

$successMsg = \App\Core\Session::getFlash('success');
$errorMsg = \App\Core\Session::getFlash('error');
?>

<?php if ($successMsg): ?>
    <div class="alert alert--success"><div class="alert__body"><p><?= htmlspecialchars($successMsg) ?></p></div></div>
<?php endif; ?>
<?php if ($errorMsg): ?>
    <div class="alert alert--danger"><div class="alert__body"><p><?= htmlspecialchars($errorMsg) ?></p></div></div>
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
                <th scope="col">Stage</th>
                <th scope="col">Title</th>
                <th scope="col">Due date</th>
                <th scope="col">Type</th>
                <th scope="col">Visibility</th>
                <th scope="col">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($deadlines)): ?>
                <tr><td colspan="6" class="text-center muted" style="padding: 20px;">No deadlines yet.</td></tr>
            <?php else: ?>
                <?php foreach ($deadlines as $d): ?>
                    <tr>
                        <td><?= htmlspecialchars(ucwords(strtolower(str_replace('_', ' ', $d['stage'])))) ?></td>
                        <th scope="row"><?= htmlspecialchars($d['title']) ?></th>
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
    <form class="form-grid form-grid--2" method="post" action="<?= BASE_URL ?>/coordinator/deadlines">
        <input type="hidden" name="csrf_token" value="<?= \App\Core\Csrf::generateToken() ?>">
        <input type="hidden" name="action" value="create" id="deadline-action">
        <input type="hidden" name="deadline_id" value="" id="deadline-id">

        <div class="field">
            <label for="stage">Stage <span class="req">*</span></label>
            <select class="select" id="stage" name="stage" required>
                <option value="">Choose a stage</option>
                <option value="TOPIC_REGISTRATION">Topic registration</option>
                <option value="SUPERVISOR_CONFIRMATION">Supervisor confirmation</option>
                <option value="PROPOSAL_SUBMISSION">Proposal submission</option>
                <option value="PROPOSAL_REVISION">Proposal revision</option>
                <option value="PROGRESS_REPORT">Progress report</option>
                <option value="FINAL_REPORT">Final report</option>
            </select>
        </div>

        <div class="field">
            <label for="title">Title <span class="req">*</span></label>
            <input class="input" type="text" id="title" name="title" required maxlength="150">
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
                <label class="choice"><input type="radio" name="deadline_type" value="HARD" checked required> <span><strong>Hard</strong>: blocks submission after the due date</span></label>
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
            <button class="btn btn--primary" type="submit">Save deadline</button>
            <a class="btn btn--secondary" href="<?= BASE_URL ?>/coordinator/deadlines" onclick="resetDeadlineForm()">Cancel</a>
        </div>
    </form>
</section>

<?php require_once __DIR__ . '/../layouts/coordinator-footer.php'; ?>

<script>
function loadDeadlineForEdit(d) {
    document.querySelector('#deadline-form h2').textContent = 'Edit deadline: ' + d.title;
    document.getElementById('deadline-action').value = 'edit';
    document.getElementById('deadline-id').value = d.deadline_id;
    document.getElementById('stage').value = d.stage;
    document.getElementById('title').value = d.title;
    
    const [date, time] = d.due_at.split(' ');
    document.getElementById('due_date').value = date;
    document.getElementById('due_time').value = time.substring(0, 5);
    
    document.getElementById('description').value = d.description || '';
    document.querySelector(`input[name="deadline_type"][value="${d.deadline_type}"]`).checked = true;
    document.querySelector(`input[name="status"][value="${d.status}"]`).checked = true;
    
    document.querySelector('#deadline-form button[type="submit"]').textContent = 'Update deadline';
    document.querySelector('#deadline-form').scrollIntoView({ behavior: 'smooth' });
}

function resetDeadlineForm() {
    document.querySelector('#deadline-form h2').textContent = 'New deadline';
    document.getElementById('deadline-action').value = 'create';
    document.getElementById('deadline-id').value = '';
    document.getElementById('stage').value = '';
    document.getElementById('title').value = '';
    document.getElementById('due_date').value = '';
    document.getElementById('due_time').value = '23:59';
    document.getElementById('description').value = '';
    document.querySelector('#deadline-form button[type="submit"]').textContent = 'Save deadline';
}
</script>