<?php 
$title = 'Interim Defence';
$activePage = 'defence-interim';
require_once __DIR__ . '/../../layouts/header.php'; 
?>

    <div class="page-head">
      <div class="page-head__text">
        <p class="eyebrow">Panel Evaluation</p>
        <h1>Interim Defence</h1>
        <p class="lede">Upload your presentation slides for the interim panel. Panel feedback will appear here after the defence.</p>
      </div>
    </div>

    <div class="layout-detail">
      <section class="card">
        <div class="card__head">
          <h2>Presentation Details</h2>
        </div>
        <form class="form-grid" method="POST" action="#">
            <div class="field">
                <label for="slides">Presentation Slides <span class="req">*</span> <span class="muted">(PDF or PPTX, max 10 MB)</span></label>
                <div class="file-drop">
                    <input type="file" id="slides" required accept=".pdf,.pptx">
                </div>
            </div>
            <div class="field">
                <label for="notes">Notes for Panel (Optional)</label>
                <textarea class="textarea" id="notes" placeholder="Any specific points you want the panel to focus on?"></textarea>
            </div>
            <div class="form-actions">
                <button class="btn btn--primary" type="button">Upload Slides</button>
            </div>
        </form>
      </section>

      <aside class="stack">
        <section class="card">
            <h2>Defence Details</h2>
            <dl class="dl-grid small">
                <dt>Status</dt><dd><span class="badge badge--neutral">Upcoming</span></dd>
                <dt>Scheduled date</dt><dd>20 Mar 2027</dd>
                <dt>Panel</dt><dd>To be announced</dd>
            </dl>
        </section>
        <section class="card card--muted">
            <h2>Panel Feedback</h2>
            <p class="small empty-state">No feedback available yet.</p>
        </section>
      </aside>
    </div>

<?php require_once __DIR__ . '/../../layouts/footer.php'; ?>