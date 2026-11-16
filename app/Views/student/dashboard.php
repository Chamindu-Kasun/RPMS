<?php 
$title = 'Dashboard';
$activePage = 'dashboard';
require_once __DIR__ . '/../layouts/header.php'; 
?>

    <div class="page-head">
      <div class="page-head__text">
        <p class="eyebrow"><?= date('l j F Y') ?></p>
        <h1>Welcome, <?= htmlspecialchars(explode(' ', $user['full_name'])[0]) ?></h1>
        <p class="lede">Here is what needs your attention next.</p>
      </div>
    </div>

    <div class="stack">
      
      <!-- Dynamic Alert: Overdue Milestone (if any) -->
      <?php 
      $hasOverdue = false;
      $overdueTitle = '';
      if (!empty($milestones)) {
          foreach ($milestones as $m) {
              if ($m['status'] !== 'COMPLETED' && strtotime($m['due_date']) < time()) {
                  $hasOverdue = true;
                  $overdueTitle = $m['title'];
                  break;
              }
          }
      }
      ?>
      <?php if ($hasOverdue): ?>
          <div class="alert alert--warn" role="status">
            <div class="alert__body">
              <span class="alert__title">Action needed: a milestone is overdue</span>
              <p><strong><?= htmlspecialchars($overdueTitle) ?></strong> was due and is not marked complete. Tell your supervisor where you are in your next progress report.</p>
            </div>
            <div class="alert__actions">
              <a class="btn btn--primary btn--sm" href="<?= BASE_URL ?>/student/progress">Submit progress report</a>
            </div>
          </div>
      <?php endif; ?>

      <div class="layout-detail">
        <div class="stack">
          
          <!-- Main Project Card -->
          <section class="card" aria-labelledby="project-heading">
            <div class="card__head">
              <h2 id="project-heading">My research project</h2>
              <a class="small" href="<?= BASE_URL ?>/student/project">View project</a>
            </div>
            
            <?php if ($project): ?>
                <p class="project-title"><?= htmlspecialchars($project['title']) ?></p>
                <div class="meta-row">
                  <span>Supervisor: <strong><?= htmlspecialchars($project['supervisor_name'] ?? 'Not assigned') ?></strong></span>
                  <span>Area: <?= htmlspecialchars($project['research_area']) ?></span>
                </div>
                <div class="cluster mt-4">
                  <span class="small strong">Project:</span> 
                  <span class="badge badge--info"><?= htmlspecialchars(str_replace('_', ' ', $project['status'])) ?></span>
                  
                  <span class="small strong">Proposal:</span> 
                  <?php if ($project['status'] === 'IN_PROGRESS' || $project['status'] === 'FINAL_SUBMITTED' || $project['status'] === 'COMPLETED'): ?>
                      <span class="badge badge--success">Approved</span>
                  <?php else: ?>
                      <span class="badge badge--neutral">Not submitted</span>
                  <?php endif; ?>

                  <span class="small strong">Final report:</span> 
                  <?php if ($project['status'] === 'COMPLETED'): ?>
                      <span class="badge badge--success">Approved</span>
                  <?php else: ?>
                      <span class="badge badge--neutral">Not submitted</span>
                  <?php endif; ?>
                </div>

                <div class="mt-5">
                  <div class="progress-label">
                    <span class="strong">Milestone progress</span>
                    <span class="muted"><?= $completedMilestones ?? 0 ?> of <?= $totalMilestones ?? 0 ?> completed (<?= $progressPercent ?? 0 ?>%)</span>
                  </div>
                  <div class="progress" role="img" aria-label="Milestone progress">
                    <span style="width: <?= $progressPercent ?? 0 ?>%"></span>
                  </div>
                </div>
            <?php else: ?>
                <!-- Empty state for students without a project -->
                <div class="alert alert--warning mt-4">
                    <p><strong>You don't have an active project yet.</strong></p>
                    <p>If you are an eligible student, you can create your project record.</p>
                </div>
                <div class="mt-4">
                    <form method="POST" action="<?= BASE_URL ?>/student/project">
                        <input type="hidden" name="action" value="create">
                        <button class="btn btn--primary" type="submit">Create Project</button>
                    </form>
                </div>
            <?php endif; ?>
          </section>

          <!-- Milestones Table -->
          <section class="card" aria-labelledby="milestones-heading">
            <div class="card__head">
              <h2 id="milestones-heading">Milestones</h2>
            </div>
            <div class="table-wrap">
              <table class="table table--medium">
                <thead>
                  <tr>
                    <th scope="col">Milestone</th>
                    <th scope="col">Due date</th>
                    <th scope="col">Status</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (empty($milestones)): ?>
                    <tr>
                      <td colspan="3" class="text-center muted" style="padding: 20px;">
                        Milestones will appear once your project is active.
                      </td>
                    </tr>
                  <?php else: ?>
                    <?php foreach ($milestones as $m): ?>
                      <tr>
                        <th scope="row">
                            <?= htmlspecialchars($m['title']) ?> 
                            <?= !$m['is_mandatory'] ? '<span class="cell-sub">Optional</span>' : '' ?>
                        </th>
                        <td><time datetime="<?= $m['due_date'] ?>"><?= date('d M Y', strtotime($m['due_date'])) ?></time></td>
                        <td>
                            <?php 
                            $isOverdue = ($m['status'] !== 'COMPLETED' && strtotime($m['due_date']) < time());
                            ?>
                            <?php if ($m['status'] === 'COMPLETED'): ?>
                                <span class="badge badge--success">Completed</span>
                            <?php elseif ($m['status'] === 'IN_PROGRESS'): ?>
                                <span class="badge badge--info">In progress</span>
                                <?php if ($isOverdue): ?><span class="badge badge--danger">Overdue</span><?php endif; ?>
                            <?php else: ?>
                                <span class="badge badge--neutral">Pending</span>
                                <?php if ($isOverdue): ?><span class="badge badge--danger">Overdue</span><?php endif; ?>
                            <?php endif; ?>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </section>
        </div>

        <!-- Right Sidebar -->
        <aside class="stack" aria-label="Deadlines and feedback">
          
          <!-- Dynamic Upcoming Deadlines (Visible to everyone) -->
          <section class="card" aria-labelledby="deadlines-heading">
            <div class="card__head">
              <h2 id="deadlines-heading">Upcoming deadlines</h2>
              <a class="small" href="<?= BASE_URL ?>/student/deadlines">All deadlines</a>
            </div>
            
            <?php if (empty($upcomingDeadlines)): ?>
                <p class="empty-state small">No upcoming deadlines.</p>
            <?php else: ?>
                <ul class="item-list">
                  <?php foreach ($upcomingDeadlines as $dl): ?>
                  <li>
                    <div class="item-row">
                      <span class="item-title"><?= htmlspecialchars($dl['title']) ?></span>
                      <span class="badge badge--<?= $dl['deadline_type'] === 'HARD' ? 'hard' : 'soft' ?>"><?= ucfirst(strtolower($dl['deadline_type'])) ?></span>
                    </div>
                    <div class="meta"><time datetime="<?= $dl['due_at'] ?>"><?= date('D d M Y, g:i a', strtotime($dl['due_at'])) ?></time></div>
                  </li>
                  <?php endforeach; ?>
                </ul>
            <?php endif; ?>
          </section>

          <!-- Dynamic Recent Feedback (Only if the student has a project) -->
          <?php if ($project): ?>
          <section class="card" aria-labelledby="feedback-heading">
            <div class="card__head">
              <h2 id="feedback-heading">Recent feedback</h2>
              <a class="small" href="<?= BASE_URL ?>/student/feedback">All feedback</a>
            </div>
            
            <?php if (empty($recentFeedback)): ?>
                <p class="empty-state small">No feedback received yet.</p>
            <?php else: ?>
                <ul class="item-list">
                  <?php foreach ($recentFeedback as $fb): ?>
                  <li>
                    <div class="item-row">
                      <span class="item-title"><?= htmlspecialchars($fb['supervisor_name']) ?></span>
                      <span class="badge badge--neutral"><?= htmlspecialchars(str_replace('_', ' ', $fb['decision'])) ?></span>
                    </div>
                    <p class="small mb-0">"<?= htmlspecialchars(substr($fb['comment'], 0, 80)) ?>..."</p>
                    <div class="meta"><?= date('d M Y', strtotime($fb['created_at'])) ?></div>
                  </li>
                  <?php endforeach; ?>
                </ul>
            <?php endif; ?>
          </section>
          <?php endif; ?>
        </aside>
      </div>
    </div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>