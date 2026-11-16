<?php 
$title = 'Final Report';
$activePage = 'final';
require_once __DIR__ . '/../../layouts/header.php'; 
?>

    <div class="page-head">
      <div class="page-head__text">
        <p class="eyebrow">Submission</p>
        <h1>Final Report <span class="badge badge--neutral">Draft</span></h1>
        <p class="lede">Upload your complete, final research report. This is the final document for your project.</p>
      </div>
    </div>

    <div class="layout-detail">
      <section class="card">
        <div class="card__head">
          <h2>Prepare submission</h2>
        </div>
        <form class="form-grid" method="POST" action="#">
            <div class="field">
                <label for="title">Report Title <span class="req">*</span></label>
                <input class="input" type="text" id="title" required placeholder="e.g. Explainable Fake Review Detection for Sri Lankan E-commerce">
            </div>
            <div class="field">
                <label for="summary">Abstract <span class="req">*</span></label>
                <textarea class="textarea textarea--tall" id="summary" required placeholder="Provide the final abstract of your entire research project."></textarea>
            </div>
            <div class="field">
                <label for="file">Final Report Document <span class="req">*</span> <span class="muted">(PDF only, max 10 MB)</span></label>
                <div class="file-drop">
                    <input type="file" id="file" required accept=".pdf">
                </div>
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
                <dt>Due date</dt><dd>28 May 2027</dd>
                <dt>Evaluated by</dt><dd>Supervisor & Panel</dd>
            </dl>
        </section>
        <section class="card card--muted">
            <h2>Version history</h2>
            <p class="small empty-state">No versions submitted yet.</p>
        </section>
      </aside>
    </div>

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>