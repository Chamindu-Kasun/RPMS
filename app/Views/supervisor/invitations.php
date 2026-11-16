<?php 
$title = 'Invitations';
$activePage = 'invitations';
require_once __DIR__ . '/../layouts/supervisor-header.php'; 
?>

<div class="page-head">
  <div class="page-head__text">
    <p class="eyebrow">Supervision</p>
    <h1>Invitations</h1>
    <p class="lede">View all pending and past invitations.</p>
  </div>
</div>

<?php if (empty($invitations)): ?>
    <div class="alert alert--info">
        <div class="alert__body">
            <p>You have no invitations.</p>
        </div>
    </div>
<?php else: ?>
    <div class="stack">
        <?php foreach ($invitations as $inv): ?>
            <section class="card">
                <div class="card__head">
                    <h2><?= htmlspecialchars($inv['student_name']) ?></h2>
                    <span class="badge badge--<?= $inv['status'] === 'PENDING' ? 'warn' : ($inv['status'] === 'ACCEPTED' ? 'success' : 'danger') ?>">
                        <?= ucfirst(strtolower($inv['status'])) ?>
                    </span>
                </div>
                <p class="project-title"><?= htmlspecialchars($inv['title']) ?></p>
                <p class="meta">Research area: <?= htmlspecialchars($inv['research_area']) ?></p>
                <p class="meta">Sent: <?= date('d M Y', strtotime($inv['sent_at'])) ?></p>
                
                <?php if ($inv['status'] === 'PENDING'): ?>
                    <div class="form-actions">
                        <form method="POST" action="<?= BASE_URL ?>/supervisor/invitations" style="display:inline;">
                            <input type="hidden" name="csrf_token" value="<?= \App\Core\Csrf::generateToken() ?>">
                            <input type="hidden" name="invitation_id" value="<?= $inv['invitation_id'] ?>">
                            <input type="hidden" name="action" value="accept">
                            <button type="submit" class="btn btn--primary btn--sm">Accept</button>
                        </form>
                        <form method="POST" action="<?= BASE_URL ?>/supervisor/invitations" style="display:inline;">
                            <input type="hidden" name="csrf_token" value="<?= \App\Core\Csrf::generateToken() ?>">
                            <input type="hidden" name="invitation_id" value="<?= $inv['invitation_id'] ?>">
                            <input type="hidden" name="action" value="reject">
                            <button type="submit" class="btn btn--danger-outline btn--sm">Reject</button>
                        </form>
                    </div>
                <?php else: ?>
                    <p class="meta">Responded: <?= date('d M Y', strtotime($inv['responded_at'])) ?></p>
                <?php endif; ?>
            </section>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../layouts/supervisor-footer.php'; ?>