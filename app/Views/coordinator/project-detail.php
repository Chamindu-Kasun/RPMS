<?php 
$title = 'Project Detail';
$activePage = 'projects';
require_once __DIR__ . '/../layouts/coordinator-header.php'; 
?>

    <p class="breadcrumb"><a href="<?= BASE_URL ?>/coordinator/projects">Projects</a> / <?= htmlspecialchars($project['student_name']) ?></p>
    
    <div class="page-head">
      <div class="page-head__text">
        <p class="eyebrow">Project #<?= $project['project_id'] ?> · read-only</p>
        <h1><?= htmlspecialchars($project['title']) ?></h1>
        <div class="cluster">
          <span class="badge badge--info"><?= htmlspecialchars(str_replace('_', ' ', $project['status'])) ?></span>
        </div>
      </div>
    </div>

    <div class="layout-detail">
      <div class="stack">
        
        <!-- Project Details -->
        <section class="card">
          <h2>Project details</h2>
          <dl class="dl-grid">
            <dt>Student</dt><dd><?= htmlspecialchars($project['student_name']) ?> · <?= htmlspecialchars($project['student_reg']) ?></dd>
            <dt>Supervisor</dt><dd><?= $project['supervisor_name'] ? htmlspecialchars($project['supervisor_name']) : 'Not assigned' ?></dd>
            <dt>Research area</dt><dd><?= htmlspecialchars($project['research_area']) ?></dd>
            <dt>Created</dt><dd><?= date('d M Y', strtotime($project['created_at'])) ?></dd>
            <dt>Description</dt>
            <dd><?= nl2br(htmlspecialchars($project['description'])) ?></dd>
          </dl>
        </section>

        <!-- Milestones -->
        <section class="card">
          <h2>Milestones</h2>
          <div class="table-wrap">
            <table class="table table--medium">
              <thead>
                <tr>
                    <th>Milestone</th>
                    <th>Due</th>
                    <th>Evaluated by</th>
                    <th>Status</th>
                </tr>
              </thead>
              <tbody>
                <?php if (empty($milestones)): ?>
                    <tr><td colspan="4" class="muted text-center" style="padding: 20px;">No milestones assigned yet.</td></tr>
                <?php else: ?>
                    <?php foreach ($milestones as $m): ?>
                    <tr>
                        <th scope="row"><?= htmlspecialchars($m['title']) ?></th>
                        <td><?= date('d M Y', strtotime($m['due_date'])) ?></td>
                        <td>
                            <span class="badge badge--<?= $m['evaluator'] === 'PANEL' ? 'info' : 'neutral' ?>">
                                <?= ucfirst(strtolower($m['evaluator'])) ?>
                            </span>
                        </td>
                        <td><span class="badge badge--neutral"><?= htmlspecialchars($m['status']) ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </section>

        <!-- Invitation History -->
        <section class="card">
          <h2>Invitation and assignment history</h2>
          <div class="table-wrap">
            <table class="table table--wide">
              <thead>
                <tr><th>Supervisor</th><th>Sent</th><th>Status</th><th>Responded</th></tr>
              </thead>
              <tbody>
                <?php if (empty($invitations)): ?>
                    <tr><td colspan="4" class="muted text-center" style="padding: 20px;">No invitations sent yet.</td></tr>
                <?php else: ?>
                    <?php foreach ($invitations as $inv): ?>
                    <tr>
                        <th scope="row"><?= htmlspecialchars($inv['supervisor_name']) ?></th>
                        <td><?= date('d M Y', strtotime($inv['sent_at'])) ?></td>
                        <td>
                            <span class="badge badge--<?= $inv['status'] === 'ACCEPTED' ? 'success' : ($inv['status'] === 'REJECTED' ? 'danger' : 'warn') ?>">
                                <?= htmlspecialchars($inv['status']) ?>
                            </span>
                        </td>
                        <td><?= $inv['responded_at'] ? date('d M Y', strtotime($inv['responded_at'])) : '—' ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </section>
      </div>

      <!-- Sidebar Actions -->
      <aside class="stack">
        <section class="card">
          <h2>Coordinator actions</h2>
          
          <h3 class="small strong mt-4">Mark as completed</h3>
          <p class="hint">Available once the final report is approved and all mandatory milestones are complete.</p>
          <button class="btn btn--primary btn--block mt-4" disabled>Mark as completed</button>
          
          <hr>
          
          <h3 class="small strong">Agreed change of supervisor</h3>
          <p class="small">Only when the student, the supervisor and you have all agreed.</p>
          <a class="btn btn--danger-outline btn--block" href="#confirm-delete">Delete project</a>
        </section>
      </aside>
    </div>

<?php require_once __DIR__ . '/../layouts/coordinator-footer.php'; ?>