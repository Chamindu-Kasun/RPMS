<?php 
$title = 'Guidelines';
$activePage = 'guidelines';
require_once __DIR__ . '/../layouts/coordinator-header.php'; 

$successMsg = \App\Core\Session::getFlash('success');
$errorMsg = \App\Core\Session::getFlash('error');
?>

<?php if ($successMsg): ?>
    <div class="alert alert--success mb-4"><div class="alert__body"><p><?= htmlspecialchars($successMsg) ?></p></div></div>
<?php endif; ?>
<?php if ($errorMsg): ?>
    <div class="alert alert--danger mb-4"><div class="alert__body"><p><?= htmlspecialchars($errorMsg) ?></p></div></div>
<?php endif; ?>

<div class="page-head">
    <div class="page-head__text">
        <p class="eyebrow"><?= $activePeriod['name'] ?? 'No active period' ?></p>
        <h1>Guidelines</h1>
        <p class="lede">Short notices for students and supervisors, with an optional attached file. Only published guidelines are visible to them.</p>
    </div>
    <div class="page-head__actions">
        <a class="btn btn--primary" href="#guideline-form" onclick="resetGuidelineForm()">New guideline</a>
    </div>
</div>

<div class="table-wrap">
    <table class="table table--wide">
        <thead>
            <tr>
                <th scope="col">Title</th>
                <th scope="col">Attachment</th>
                <th scope="col">Updated</th>
                <th scope="col">Visibility</th>
                <th scope="col">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($guidelines)): ?>
                <tr><td colspan="5" class="text-center muted" style="padding: 20px;">No guidelines yet.</td></tr>
            <?php else: ?>
                <?php foreach ($guidelines as $g): ?>
                    <tr>
                        <th scope="row"><?= htmlspecialchars($g['title']) ?></th>
                        <td>
                            <?php if ($g['attachment_name']): ?>
                                <?= htmlspecialchars($g['attachment_name']) ?>
                                <span class="cell-sub">Download available</span>
                            <?php else: ?>
                                <span class="muted">None</span>
                            <?php endif; ?>
                        </td>
                        <td class="nowrap"><time datetime="<?= $g['updated_at'] ?>"><?= date('d M Y', strtotime($g['updated_at'])) ?></time></td>
                        <td>
                            <span class="badge badge--<?= $g['status'] === 'PUBLISHED' ? 'success' : 'neutral' ?>">
                                <?= $g['status'] === 'PUBLISHED' ? 'Published' : 'Draft' ?>
                            </span>
                        </td>
                        <td>
                            <div class="cell-actions">
                                <a class="btn btn--ghost btn--sm" href="#guideline-form" 
                                   data-guideline='<?= htmlspecialchars(json_encode($g), ENT_QUOTES, 'UTF-8') ?>'
                                   onclick="event.preventDefault(); loadGuidelineForEdit(JSON.parse(this.dataset.guideline));">
                                   Edit
                                </a>
                                <form method="POST" action="<?= BASE_URL ?>/coordinator/guidelines" style="display:inline;">
                                    <input type="hidden" name="csrf_token" value="<?= \App\Core\Csrf::generateToken() ?>">
                                    <input type="hidden" name="action" value="toggle_status">
                                    <input type="hidden" name="guideline_id" value="<?= $g['guideline_id'] ?>">
                                    <input type="hidden" name="status" value="<?= $g['status'] === 'PUBLISHED' ? 'DRAFT' : 'PUBLISHED' ?>">
                                    <button type="submit" class="btn btn--<?= $g['status'] === 'PUBLISHED' ? 'secondary' : 'primary' ?> btn--sm">
                                        <?= $g['status'] === 'PUBLISHED' ? 'Unpublish' : 'Publish' ?>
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

<section class="card section-gap" id="guideline-form" aria-labelledby="form-heading">
    <div class="card__head">
        <h2 id="form-heading">New guideline</h2>
    </div>
    <form class="form-grid" method="post" action="<?= BASE_URL ?>/coordinator/guidelines" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= \App\Core\Csrf::generateToken() ?>">
        <input type="hidden" name="action" value="create" id="guideline-action">
        <input type="hidden" name="guideline_id" value="" id="guideline-id">

        <div class="field">
            <label for="title">Title <span class="req">*</span></label>
            <input class="input" type="text" id="title" name="title" required maxlength="150">
        </div>

        <div class="field">
            <label for="content">Content <span class="req">*</span></label>
            <textarea class="textarea textarea--tall" id="content" name="content" required></textarea>
        </div>

        <div class="field">
            <label for="attachment">Attached file (optional) <span class="muted">PDF or DOCX, max 10 MB</span></label>
            <div class="file-drop">
                <input type="file" id="attachment" name="attachment" accept=".pdf,.docx">
            </div>
            <p class="hint" id="attachment-hint">No file currently attached.</p>
            <label class="choice" id="remove-attachment-wrapper" style="display:none;">
                <input type="checkbox" name="remove_attachment" value="1">
                <span>Remove the current file</span>
            </label>
        </div>

        <fieldset class="choice-group">
            <legend>Visibility <span class="req">*</span></legend>
            <div class="choice-list">
                <label class="choice"><input type="radio" name="status" value="DRAFT" checked required> <span>Draft (only you)</span></label>
                <label class="choice"><input type="radio" name="status" value="PUBLISHED"> <span>Published (all students and supervisors)</span></label>
            </div>
        </fieldset>

        <div class="form-actions">
            <button class="btn btn--primary" type="submit">Save guideline</button>
            <a class="btn btn--secondary" href="<?= BASE_URL ?>/coordinator/guidelines" onclick="resetGuidelineForm()">Cancel</a>
        </div>
    </form>
</section>

<?php require_once __DIR__ . '/../layouts/coordinator-footer.php'; ?>

<script>
function loadGuidelineForEdit(g) {
    document.querySelector('#guideline-form h2').textContent = 'Edit guideline: ' + g.title;
    document.getElementById('guideline-action').value = 'edit';
    document.getElementById('guideline-id').value = g.guideline_id;
    document.getElementById('title').value = g.title;
    document.getElementById('content').value = g.content;
    document.querySelector(`input[name="status"][value="${g.status}"]`).checked = true;

    const hint = document.getElementById('attachment-hint');
    if (g.attachment_name) {
        hint.textContent = 'Current file: ' + g.attachment_name;
        document.getElementById('remove-attachment-wrapper').style.display = 'block';
    } else {
        hint.textContent = 'No file currently attached.';
        document.getElementById('remove-attachment-wrapper').style.display = 'none';
    }

    document.querySelector('#guideline-form button[type="submit"]').textContent = 'Update guideline';
    document.querySelector('#guideline-form').scrollIntoView({ behavior: 'smooth' });
}

function resetGuidelineForm() {
    document.querySelector('#guideline-form h2').textContent = 'New guideline';
    document.getElementById('guideline-action').value = 'create';
    document.getElementById('guideline-id').value = '';
    document.getElementById('title').value = '';
    document.getElementById('content').value = '';
    document.getElementById('attachment-hint').textContent = 'No file currently attached.';
    document.getElementById('remove-attachment-wrapper').style.display = 'none';
    document.querySelector('#guideline-form button[type="submit"]').textContent = 'Save guideline';
}
</script>