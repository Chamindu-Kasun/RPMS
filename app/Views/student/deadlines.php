<?php 
$title = 'Deadlines and Guidelines';
$activePage = 'deadlines';
require_once __DIR__ . '/../layouts/header.php'; 
?>

    <div class="page-head">
      <div class="page-head__text">
        <p class="eyebrow">Research period 2026/2027</p>
        <h1>Deadlines and guidelines</h1>
        <p class="lede">Published by the Academic Coordinator. All times are 11:59 pm on the due date.</p>
      </div>
    </div>

    <details class="disclosure">
      <summary>What do Hard and Soft deadlines mean?</summary>
      <div class="disclosure__body">
        <dl class="badge-legend">
          <dt><span class="badge badge--hard">Hard</span></dt>
          <dd>Submission closes at the due date. After that you can only submit if the coordinator grants you an extension.</dd>
          <dt><span class="badge badge--soft">Soft</span></dt>
          <dd>You can still submit after the due date, but the submission is marked Late.</dd>
        </dl>
      </div>
    </details>

    <section class="section-gap" aria-labelledby="deadlines-heading">
      <h2 id="deadlines-heading">Deadlines</h2>
      <div class="table-wrap">
        <table class="table table--wide">
          <thead>
            <tr>
              <th scope="col">Stage</th>
              <th scope="col">Due date</th>
              <th scope="col">Type</th>
              <th scope="col">Your status</th>
              <th scope="col">Extended to</th>
            </tr>
          </thead>
          <!-- <tbody>
            <tr>
              <th scope="row">Topic registration<span class="cell-sub">Create your project record</span></th>
              <td class="nowrap"><time datetime="2026-10-23">Fri 23 Oct 2026</time></td>
              <td><span class="badge badge--soft">Soft</span></td>
              <td><span class="badge badge--warn">Submitted late</span><span class="cell-sub">26 Oct 2026</span></td>
              <td>—</td>
            </tr>
            <tr>
              <th scope="row">Supervisor confirmation<span class="cell-sub">A supervisor accepts your invitation</span></th>
              <td class="nowrap"><time datetime="2026-11-06">Fri 6 Nov 2026</time></td>
              <td><span class="badge badge--hard">Hard</span></td>
              <td><span class="badge badge--success">Submitted on time</span><span class="cell-sub">Accepted 2 Nov 2026</span></td>
              <td>—</td>
            </tr>
            <tr>
              <th scope="row">Proposal submission</th>
              <td class="nowrap"><time datetime="2026-11-27">Fri 27 Nov 2026</time></td>
              <td><span class="badge badge--hard">Hard</span></td>
              <td><span class="badge badge--success">Submitted on time</span><span class="cell-sub">v1 · 25 Nov 2026</span></td>
              <td>—</td>
            </tr>
            <tr>
              <th scope="row">Proposal revision</th>
              <td class="nowrap"><time datetime="2026-12-18">Fri 18 Dec 2026</time></td>
              <td><span class="badge badge--hard">Hard</span></td>
              <td><span class="badge badge--success">Submitted on time</span><span class="cell-sub">v3 · 17 Dec 2026</span></td>
              <td>—</td>
            </tr>
            <tr>
              <th scope="row">Progress report 1</th>
              <td class="nowrap"><time datetime="2027-01-29">Fri 29 Jan 2027</time></td>
              <td><span class="badge badge--soft">Soft</span></td>
              <td><span class="badge badge--success">Submitted on time</span><span class="cell-sub">Report #1 · 28 Jan 2027</span></td>
              <td>—</td>
            </tr>
            <tr>
              <th scope="row">Progress report 2</th>
              <td class="nowrap"><time datetime="2027-03-26">Fri 26 Mar 2027</time><span class="cell-sub">18 days left</span></td>
              <td><span class="badge badge--soft">Soft</span></td>
              <td><span class="badge badge--success">Submitted on time</span><span class="cell-sub">Report #2 · 4 Mar 2027</span></td>
              <td>—</td>
            </tr>
            <tr>
              <th scope="row">Final report</th>
              <td class="nowrap"><time datetime="2027-05-28">Fri 28 May 2027</time><span class="cell-sub">81 days left</span></td>
              <td><span class="badge badge--hard">Hard</span></td>
              <td><span class="badge badge--neutral">Not submitted</span><span class="cell-sub">Draft saved 6 Mar 2027</span></td>
              <td>—</td>
            </tr>
          </tbody> -->
                    <tbody>
            <?php if (empty($deadlines)): ?>
              <tr>
                <td colspan="5" class="text-center muted" style="padding: 20px;">
                  No deadlines have been published yet.
                </td>
              </tr>
            <?php else: ?>
              <?php foreach ($deadlines as $dl): ?>
                <tr>
                  <th scope="row">
                    <?= htmlspecialchars($dl['title']) ?>
                    <!-- Optional: Show description if available (not in current schema) -->
                  </th>
                  <td class="nowrap">
                    <time datetime="<?= $dl['due_at'] ?>"><?= date('D d M Y, g:i a', strtotime($dl['due_at'])) ?></time>
                  </td>
                  <td>
                    <span class="badge badge--<?= $dl['deadline_type'] === 'HARD' ? 'hard' : 'soft' ?>">
                      <?= ucfirst(strtolower($dl['deadline_type'])) ?>
                    </span>
                  </td>
                  <td>
                    <?php
                      // Determine "status" based on today's date
                      $isOverdue = strtotime($dl['due_at']) < time();
                    ?>
                    <?php if ($isOverdue): ?>
                      <span class="badge badge--danger">Overdue</span>
                    <?php else: ?>
                      <span class="badge badge--neutral">Not submitted</span>
                    <?php endif; ?>
                  </td>
                  <td>—</td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
      <p class="hint mt-4">Status values: Submitted on time · Submitted late · Not submitted · <span class="badge badge--danger">Overdue</span> (a deadline has passed with nothing submitted). Extensions are granted by the coordinator. Ask them outside the system.</p>
    </section>

    <section class="section-gap" id="guidelines" aria-labelledby="guidelines-heading">
      <h2 id="guidelines-heading" class="mt-5">Guidelines</h2>
      <div class="stack-sm">
        <article class="card">
          <div class="card__head">
            <h3>Final report formatting guide</h3>
            <span class="meta">Published <time datetime="2027-03-01">1 Mar 2027</time></span>
          </div>
          <p class="small">Use the department template, A4, 12 pt body text and Harvard referencing. The main text should be 10,000–12,000 words, not counting appendices. Submit one PDF or DOCX file.</p>
          <a class="btn btn--secondary btn--sm" href="#" download>Download final_report_formatting_guide.pdf (312 KB)</a>
        </article>

        <article class="card">
          <div class="card__head">
            <h3>Progress report guidance</h3>
            <span class="meta">Published <time datetime="2027-01-08">8 Jan 2027</time></span>
          </div>
          <p class="small mb-0">Keep each report short and specific. Under “Work completed” list concrete outputs, such as code, datasets or chapters. Under “Challenges” say what help you need. Link the report to a milestone where you can.</p>
        </article>

        <article class="card">
          <div class="card__head">
            <h3>Using publicly available web data</h3>
            <span class="meta">Published <time datetime="2026-12-14">14 Dec 2026</time></span>
          </div>
          <p class="small mb-0">If you collect data from websites, check the site's terms of use, store only what you need, and describe your collection method in the methodology chapter. Discuss any personal data with your supervisor first.</p>
        </article>

        <article class="card">
          <div class="card__head">
            <h3>Research proposal template</h3>
            <span class="meta">Published <time datetime="2026-10-05">5 Oct 2026</time></span>
          </div>
          <p class="small">The required structure for the proposal: problem, objectives, related work, methodology, evaluation plan and timeline. Maximum 8 pages.</p>
          <a class="btn btn--secondary btn--sm" href="#" download>Download proposal_template_2026-27.docx (48 KB)</a>
        </article>
      </div>
    </section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>