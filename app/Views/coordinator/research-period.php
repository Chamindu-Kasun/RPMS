<?php 
$title = 'Research Period';
$activePage = 'research-period';
require_once __DIR__ . '/../layouts/coordinator-header.php'; 

$successMsg = \App\Core\Session::getFlash('success');
$errorMsg = \App\Core\Session::getFlash('error');
?>

<?php if ($successMsg): ?>
    <div class="alert alert--success" style="margin-top: 1rem; margin-bottom: 1rem;" role="status">
        <div class="alert__body"><p><?= htmlspecialchars($successMsg) ?></p></div>
    </div>
<?php endif; ?>
<?php if ($errorMsg): ?>
    <div class="alert alert--danger" style="margin-top: 1rem; margin-bottom: 1rem;" role="alert">
        <div class="alert__body"><p><?= htmlspecialchars($errorMsg) ?></p></div>
    </div>
<?php endif; ?>

<div class="page-head">
    <div class="page-head__text">
        <p class="eyebrow">Programme set-up</p>
        <h1>Research period</h1>
        <p class="lede">The academic year the deadlines, guidelines and milestones belong to. Only one period can be active at a time.</p>
    </div>
</div>

<div class="layout-detail">
    <section class="card" id="period-form" aria-labelledby="form-heading">
        <div class="card__head">
            <h2 id="form-heading"><?= $activePeriod ? 'Edit research period' : 'New research period' ?></h2>
            <?php if ($activePeriod): ?>
                <span class="badge badge--success">Active</span>
            <?php endif; ?>
        </div>
        <form class="form-grid form-grid--2" method="post" action="<?= BASE_URL ?>/coordinator/research-period">
            <input type="hidden" name="csrf_token" value="<?= \App\Core\Csrf::generateToken() ?>">
            <input type="hidden" name="action" value="<?= $activePeriod ? 'edit' : 'create' ?>">
            <input type="hidden" name="period_id" value="<?= $activePeriod['period_id'] ?? '' ?>">

            <div class="field span-2">
                <label for="name">Period name <span class="req">*</span></label>
                <input class="input" type="text" id="name" name="name" required maxlength="40" 
                       value="<?= htmlspecialchars($activePeriod['name'] ?? '') ?>" 
                       placeholder="e.g. 2026/2027">
            </div>

            <div class="field">
                <label for="start_date">Start date <span class="req">*</span></label>
                <input class="input" type="date" id="start_date" name="start_date" required 
                       value="<?= $activePeriod['start_date'] ?? '' ?>">
            </div>

            <div class="field">
                <label for="end_date">End date <span class="req">*</span></label>
                <input class="input" type="date" id="end_date" name="end_date" required 
                       value="<?= $activePeriod['end_date'] ?? '' ?>">
            </div>

            <div class="field span-2">
                <label class="choice" for="is_active">
                    <input type="checkbox" id="is_active" name="is_active" value="1" 
                           <?= !empty($activePeriod['is_active']) ? 'checked' : '' ?>>
                    <span><strong>Active period</strong>: students and supervisors see this period's published items. Activating it deactivates any other period.</span>
                </label>
            </div>

            <div class="form-actions span-2">
                <button class="btn btn--primary" type="submit">Save research period</button>
                <a class="btn btn--secondary" href="<?= BASE_URL ?>/coordinator/dashboard">Cancel</a>
                <p class="form-note"><span class="req">*</span> required</p>
            </div>
        </form>
    </section>

    <aside class="stack" aria-label="Period contents">
        <section class="card" aria-labelledby="contents-heading">
            <h2 id="contents-heading">In this period</h2>
            <dl class="dl-grid small">
                <dt>Deadlines</dt><dd><a href="<?= BASE_URL ?>/coordinator/deadlines"><?= $stats['deadlines'] ?></a></dd>
                <dt>Milestones</dt><dd><a href="<?= BASE_URL ?>/coordinator/milestones"><?= $stats['milestones'] ?></a></dd>
                <dt>Eligible students</dt><dd><a href="<?= BASE_URL ?>/coordinator/users"><?= $stats['students'] ?></a></dd>
                <dt>Projects</dt><dd><a href="<?= BASE_URL ?>/coordinator/projects"><?= $stats['projects'] ?></a></dd>
            </dl>
        </section>
    </aside>
</div>

<section class="section-gap" aria-labelledby="periods-heading">
    <h2 id="periods-heading" class="mt-5">All research periods</h2>
    <div class="table-wrap">
        <table class="table table--medium">
            <thead>
                <tr>
                    <th scope="col">Period</th>
                    <th scope="col">Start</th>
                    <th scope="col">End</th>
                    <th scope="col">Status</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($periods)): ?>
                    <tr>
                        <td colspan="5" class="text-center muted" style="padding: 20px;">No research periods yet.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($periods as $p): ?>
                        <tr>
                            <th scope="row"><?= htmlspecialchars($p['name']) ?></th>
                            <td><time datetime="<?= $p['start_date'] ?>"><?= date('d M Y', strtotime($p['start_date'])) ?></time></td>
                            <td><time datetime="<?= $p['end_date'] ?>"><?= date('d M Y', strtotime($p['end_date'])) ?></time></td>
                            <td>
                                <span class="badge badge--<?= $p['is_active'] ? 'success' : 'neutral' ?>">
                                    <?= $p['is_active'] ? 'Active' : 'Inactive' ?>
                                </span>
                            </td>
                            <td>
                                <a class="btn btn--ghost btn--sm" 
                                   href="#period-form" 
                                   data-period='<?= htmlspecialchars(json_encode($p), ENT_QUOTES, 'UTF-8') ?>'
                                   onclick="event.preventDefault(); loadPeriodForEdit(JSON.parse(this.dataset.period));">
                                   Edit
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require_once __DIR__ . '/../layouts/coordinator-footer.php'; ?>