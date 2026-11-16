<?php 
$title = 'Data Collection and Implementation';
$activePage = 'data-collection';
require_once __DIR__ . '/../../layouts/header.php'; 
?>

    <div class="page-head">
      <div class="page-head__text">
        <p class="eyebrow">Submission</p>
        <h1>Data Collection & Implementation <span class="badge badge--neutral">Draft</span></h1>
        <p class="lede">Upload evidence of your data collection and implementation progress.</p>
      </div>
    </div>

    <div class="layout-detail">
      <section class="card">
        <div class="card__head">
          <h2>Prepare submission</h2>
        </div>
        <form class="form-grid" method="POST" action="#">
            <div class="field">
                <label for="title">Document Title <span class="req">*</span></label>
                <input class="input" type="text" id="title" required placeholder="e.g. Data Collection Report and Code Repository">
            </div>
            <div class="field">
                <label for="summary">Summary / Abstract <span class="req">*</span></label>
                <textarea class="textarea textarea--tall" id="summary" required placeholder="Describe the dataset size, collection method, and any implementation details."></textarea>
            </div>
            <div class="field">
                <label for="file">Evidence Document <span class="req">*</span> <span class="muted">(PDF or DOCX, max 10 MB)</span></label>
                <div class="file-drop">
                    <input type="file" id="file" required accept=".pdf,.docx">
                </div>
            </div>
            <div class="field">
                <label for="notes">Notes for supervisor</label>
                <textarea class="textarea" id="notes" placeholder="What changed in this version?"></textarea>
            </div>
            <div class="form-actions">
                <button class="btn btn--secondary" type="button">Save as Draft</button>
                <button class="btn btn--primary" type="button">Submit for Review</button>
            </div>
        </form>
      </section>

      <aside class="stack">
        <section class="card">
            <h2>Status</h2>
            <dl class="dl-grid small">
                <dt>Current status</dt><dd><span class="badge badge--neutral">Draft</span></dd>
                <dt>Due date</dt><dd>05 Mar 2027</dd>
                <dt>Evaluated by</dt><dd>Supervisor</dd>
            </dl>
        </section>
        <section class="card card--muted">
            <h2>Version history</h2>
            <p class="small empty-state">No versions submitted yet.</p>
        </section>
      </aside>
    </div>

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>