<?php 
$title = 'Meeting Logs';
$activePage = 'meetings';
require_once __DIR__ . '/../layouts/header.php'; 
?>

    <div class="page-head">
      <div class="page-head__text">
        <p class="eyebrow">Supervision</p>
        <h1>Meeting Logs</h1>
        <p class="lede">Record every meeting with your supervisor, including the agenda, presentations shown, and feedback received.</p>
      </div>
    </div>

    <div class="layout-detail">
      
      <!-- LEFT: Add New Meeting Form -->
      <section class="card" aria-labelledby="form-heading">
        <div class="card__head">
          <h2 id="form-heading">Log a new meeting</h2>
          <span class="meta">Both you and your supervisor can add records</span>
        </div>

        <form class="form-grid" method="post" action="<?= BASE_URL ?>/student/meetings" enctype="multipart/form-data">
          <input type="hidden" name="csrf_token" value="<?= \App\Core\Csrf::generateToken() ?>">

          <div class="field">
            <label for="meeting_date">Meeting date <span class="req" aria-hidden="true">*</span></label>
            <input class="input" type="date" id="meeting_date" name="meeting_date" required value="<?= date('Y-m-d') ?>">
          </div>

          <div class="field">
            <label for="agenda">Agenda / Topics discussed <span class="req" aria-hidden="true">*</span></label>
            <textarea class="textarea" id="agenda" name="agenda" maxlength="1000" required placeholder="e.g. Progress on data collection, review of chapter 3 draft, discussion of evaluation metrics"></textarea>
            <p class="hint">Briefly summarise what you planned to discuss.</p>
          </div>

          <div class="field">
            <label for="comments">Supervisor comments / Action items</label>
            <textarea class="textarea" id="comments" name="comments" maxlength="2000" placeholder="Feedback from the supervisor, tasks to complete before the next meeting, etc."></textarea>
            <p class="hint">Leave this blank if the supervisor hasn't yet provided feedback.</p>
          </div>

          <div class="field">
            <label for="meeting_file">Presentation / Document <span class="muted">(PDF, PPTX, or DOCX, max 10 MB)</span></label>
            <div class="file-drop">
              <input type="file" id="meeting_file" name="meeting_file" accept=".pdf,.pptx,.docx">
            </div>
            <p class="hint">Upload the slides or document you presented at the meeting.</p>
          </div>

          <div class="form-actions">
            <button class="btn btn--primary" type="submit">Save meeting record</button>
            <button class="btn btn--secondary" type="reset">Clear form</button>
          </div>
        </form>
      </section>

      <!-- RIGHT: Meeting History -->
      <aside class="stack" aria-label="Meeting History">
        <section class="card" aria-labelledby="history-heading">
          <div class="card__head">
            <h2 id="history-heading">Meeting history</h2>
            <span class="meta">3 records</span>
          </div>
          
          <ul class="item-list">
            
            <!-- Meeting 1: Full example with everything -->
            <li>
              <div class="item-row">
                <span class="item-title">15 Mar 2027</span>
                <span class="badge badge--info">Student</span>
              </div>
              <div class="meta">Recorded by Nimali Perera</div>
              
              <p class="small mt-2"><strong>Agenda:</strong> Review of evaluation metrics and discussion of ROUGE scores vs. human evaluation. Presented preliminary results from the mT5-small model.</p>
              
              <blockquote class="small mt-2">
                <p><strong>Supervisor comments:</strong> "Good progress on the ROUGE scores. For the human evaluation, aim for at least 100 summaries. Focus on fluency and faithfulness, not just adequacy. Please add the TextRank baseline comparison to chapter 4."</p>
              </blockquote>
              
              <p class="small mt-2">
                <a href="#" download class="btn btn--sm btn--secondary">📎 Download Presentation (slides_mar15.pptx)</a>
              </p>
            </li>

            <!-- Meeting 2: No file -->
            <li>
              <div class="item-row">
                <span class="item-title">1 Mar 2027</span>
                <span class="badge badge--info">Supervisor</span>
              </div>
              <div class="meta">Recorded by Dr. Ruwan Jayasinghe</div>
              
              <p class="small mt-2"><strong>Agenda:</strong> Weekly check-in on data collection progress.</p>
              
              <blockquote class="small mt-2">
                <p><strong>Supervisor comments:</strong> "Data collection is on track. Please confirm that the deduplication script handles the site layout changes we discussed. Next meeting: review the first draft of chapter 4."</p>
              </blockquote>
            </li>

            <!-- Meeting 3: Only agenda -->
            <li>
              <div class="item-row">
                <span class="item-title">14 Feb 2027</span>
                <span class="badge badge--info">Student</span>
              </div>
              <div class="meta">Recorded by Nimali Perera</div>
              
              <p class="small mt-2"><strong>Agenda:</strong> Kick-off meeting for chapter 4. Discussed structure, expected length, and required figures.</p>
              
              <p class="small mt-2 muted">No comments recorded yet.</p>
            </li>

          </ul>
        </section>

        <!-- Quick Stats Card -->
        <section class="card card--muted">
          <h2>Summary</h2>
          <dl class="dl-grid small">
            <dt>Total meetings</dt><dd>3</dd>
            <dt>Last meeting</dt><dd>15 Mar 2027</dd>
            <dt>Days since</dt><dd>2 days</dd>
          </dl>
        </section>
      </aside>

    </div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>