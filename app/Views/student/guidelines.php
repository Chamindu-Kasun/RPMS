<?php
$title = 'Research Guidelines';
$activePage = 'guidelines';

require_once __DIR__ . '/../layouts/header.php';

$guidelines = $guidelines ?? [];
$periodName = $activePeriod['name'] ?? null;

$escape = static function ($value): string {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
};
?>

<div class="page-head">
    <div class="page-head__text">
        <p class="eyebrow"><?= $escape($periodName ?: 'Research project resources') ?></p>
        <h1>Guidelines</h1>
        <p class="lede">
            Instructions and supporting documents.
        </p>
    </div>
</div>

<section class="section-gap" id="guidelines" aria-labelledby="guidelines-heading">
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

<!-- <section class="mb-5">
    <div class="card__head mb-4">
        <div>
            <h2>Published guidelines</h2>
            <p class="muted">
                These guidelines are provided by the research project coordinator.
                Follow the relevant instructions before preparing and submitting your work.
            </p>
        </div>
        <span class="badge">
            <?= number_format(count($guidelines)) ?>
            <?= count($guidelines) === 1 ? 'guideline' : 'guidelines' ?>
        </span>
    </div>

    <?php if (empty($guidelines)): ?>
        <div class="card">
            <div class="empty-state">
                <h3>No guidelines available</h3>
                <p class="muted">
                    There are currently no published guidelines for your research period.
                    Please check this page again later.
                </p>
            </div>
        </div>
    <?php else: ?>
        <div class="guidelines-list">
            <?php foreach ($guidelines as $guideline): ?>
                <article class="card guideline-card">
                    <div class="card__head">
                        <div>
                            <h3><?= $escape($guideline['title'] ?? 'Untitled guideline') ?></h3>
                            <?php if (!empty($guideline['published_at'])): ?>
                                <p class="muted">
                                    Published
                                    <?= $escape(date('d M Y', strtotime($guideline['published_at']))) ?>
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="guideline-card__content">
                        <?= nl2br($escape($guideline['content'] ?? '')) ?>
                    </div>

                    <?php if (!empty($guideline['attachment_name'])): ?>
                        <div class="guideline-card__attachment">
                            <span class="muted">Attachment:</span>
                            <strong><?= $escape($guideline['attachment_name']) ?></strong>
                            <p class="muted">
                                Contact the coordinator if you need a copy of this attachment.
                            </p>
                        </div>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section> -->

<style>
    .guidelines-list {
        display: grid;
        grid-template-columns: 1fr;
        gap: 1rem;
    }

    .guideline-card {
        padding: 1.25rem;
    }

    .guideline-card .card__head {
        margin-bottom: 1rem;
    }

    .guideline-card__content {
        line-height: 1.75;
        overflow-wrap: anywhere;
    }

    .guideline-card__attachment {
        margin-top: 1.25rem;
        padding-top: 1rem;
        border-top: 1px solid var(--border-color, #e5e7eb);
    }

    .guideline-card__attachment p {
        margin-top: 0.35rem;
        margin-bottom: 0;
    }

    .empty-state {
        padding: 1.5rem;
        text-align: center;
    }

    .empty-state h3 {
        margin-bottom: 0.5rem;
    }
</style>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
