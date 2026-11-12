<?php
$title = 'Invite a Supervisor';
$activePage = 'supervisor';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="page-head">
  <div class="page-head__text">
    <p class="eyebrow">Supervisor Invitation</p>
    <h1>Invite a supervisor</h1>
    <p class="lede">Select the staff member you have already agreed your topic with.</p>
  </div>
</div>

<?php if (!$project): ?>
  <!-- STATE: No Project -->
  <div class="alert alert--danger mt-4" role="alert">
    <div class="alert__body">
      <span class="alert__title">You need a project first</span>
      <p>You must create your research project before you can invite a supervisor.</p>
    </div>
    <div class="alert__actions">
      <a class="btn btn--primary btn--sm" href="<?= BASE_URL ?>/student/project">Create Project</a>
    </div>
  </div>

<?php elseif ($project['supervisor_id'] !== null): ?>
  <!-- STATE: Already Assigned -->
  <div class="alert alert--success mt-4" role="status">
    <div class="alert__body">
      <span class="alert__title">Your supervisor is <?= htmlspecialchars($project['supervisor_name']) ?></span>
      <p>You can't send new invitations or change your supervisor. If a change is really needed, contact the coordinator.</p>
    </div>
    <div class="alert__actions">
      <a class="btn btn--secondary btn--sm" href="<?= BASE_URL ?>/student/project">View My Project</a>
    </div>
  </div>

<?php else: ?>
  <!-- STATE A: DRAFT (can send) -->
  <div class="layout-detail">
    <section class="card" aria-labelledby="staff-heading">
      <div class="card__head">
        <h2 id="staff-heading">Available Supervisors</h2>
        <span class="meta"><?= count($supervisors) ?> active staff members</span>
      </div>

      <form class="form-grid mt-5" method="post" action="<?= BASE_URL ?>/student/supervisor">
        <input type="hidden" name="csrf_token" value="<?= \App\Core\Csrf::generateToken() ?>">
        <input type="hidden" name="project_id" value="<?= $project['project_id'] ?>">

        <fieldset class="choice-group">
          <legend>Select a supervisor <span class="req" aria-hidden="true">*</span></legend>
          <div class="option-cards">

            <?php foreach ($supervisors as $index => $sup): ?>
              <?php
              // Slot calculation logic
              $activeStudents = $sup['active_students'] ?? 0;
              $maxSlots = $sup['max_slots'] ?? 5;
              $slotsAvailable = $maxSlots - $activeStudents;
              $isFull = ($slotsAvailable <= 0);
              ?>

              <label class="option-card <?= $isFull ? 'option-card--disabled' : '' ?>" style="display: flex; flex-direction: column; align-items: flex-start; <?= $isFull ? 'opacity: 0.6; background: #f9f9f9; cursor: not-allowed;' : '' ?>">
                <div style="display: flex; align-items: flex-start; gap: 10px; width: 100%;">
                  <!-- Disable the radio button if full -->
                  <input type="radio" name="supervisor_id" value="<?= $sup['user_id'] ?>" required
                    <?= $index === 0 && !$isFull ? 'checked' : '' ?>
                    <?= $isFull ? 'disabled' : '' ?>
                    style="margin-top: 4px;">

                  <div class="option-card__body">
                    <span class="option-card__title"><?= htmlspecialchars($sup['full_name']) ?></span>
                    <span class="meta">Department of <?= htmlspecialchars($sup['department']) ?></span>

                    <!-- Active Stats -->
                    <div class="cluster mt-2">
                      <div>
                        <span class="small strong">Active:</span>
                        <span class="badge badge--info"><?= $activeStudents ?> / <?= $maxSlots ?></span>
                      </div>
                      <div>
                        <span class="small strong">Slots:</span>
                        <?php if ($isFull): ?>
                          <span class="badge badge--danger">Unavailable (Full)</span>
                        <?php else: ?>
                          <span class="badge badge--success"><?= $slotsAvailable ?> Available</span>
                        <?php endif; ?>
                      </div>
                    </div>
                  </div>
                </div>

                <button type="button" class="btn btn--sm btn--secondary mt-2" onclick="event.preventDefault(); document.getElementById('profile-<?= $sup['user_id'] ?>').showModal();">
                  View Profile
                </button>
              </label>
            <?php endforeach; ?>

          </div>
        </fieldset>

        <div class="field">
          <label for="message">Message to the supervisor (optional)</label>
          <textarea class="textarea" id="message" name="message" maxlength="1000" placeholder="Remind them of your discussion..."></textarea>
        </div>

        <div class="form-actions">
          <button class="btn btn--primary" type="submit">Send invitation</button>
        </div>
      </form>
    </section>

    <aside class="stack" aria-label="Your project">
      <section class="card card--muted" aria-labelledby="your-project-heading">
        <h2 id="your-project-heading">Project being sent</h2>
        <p class="strong mb-0"><?= htmlspecialchars($project['title']) ?></p>
        <p class="meta"><?= htmlspecialchars($project['research_area']) ?></p>
        <a class="small" href="<?= BASE_URL ?>/student/project">Edit details</a>
      </section>
    </aside>
  </div>

  <!-- ================= MODALS ================= -->

  <?php foreach ($supervisors as $sup): ?>
    <dialog id="profile-<?= $sup['user_id'] ?>" style="margin: auto; padding: 0; border: 2px solid #1a5b6b; border-radius: 16px; box-shadow: 0 10px 40px rgba(0,0,0,0.3); max-width: 700px; width: 90%; overflow: hidden; background: #fff;">

      <!-- Header -->
      <div style="display: flex; gap: 20px; padding: 24px; border-bottom: 1px solid #eee; background: #fafafa; align-items: center;">
        <div style="width: 80px; height: 80px; border-radius: 50%; background: #e3eeed; display: flex; align-items: center; justify-content: center; font-size: 2rem; color: #1a5b6b; flex-shrink: 0;">
          <?= strtoupper(substr($sup['full_name'], 0, 1)) ?>
        </div>
        <div>
          <h2 style="margin: 0; font-size: 1.3rem; color: #1a5b6b;"><?= htmlspecialchars($sup['full_name']) ?></h2>
          <p class="meta" style="margin: 4px 0 0 0;">Department of <?= htmlspecialchars($sup['department']) ?></p>
        </div>
      </div>

      <!-- Body -->
      <div style="padding: 24px;">
        <h3 class="small strong mt-0" style="color: #1a5b6b;">Education</h3>
        <ul class="small mb-4">
          <li>PhD in Computer Science (Year)</li>
          <li>BSc (Hons) in Computer Science (Year)</li>
        </ul>

        <h3 class="small strong mt-4" style="color: #1a5b6b;">Research Interests</h3>
        <p class="small">Information not yet available in the database.</p>

        <h3 class="small strong mt-4" style="color: #1a5b6b;">Supervision Conditions</h3>
        <ul class="small" style="padding-left: 20px;">
          <li>Student must be registered for the current research period.</li>
          <li>Student must have completed all prerequisite modules.</li>
          <li>Student must submit a 1-page proposal draft before acceptance.</li>
        </ul>

        <h3 class="small strong mt-4" style="color: #1a5b6b;">External Profiles</h3>
        <div style="display: flex; gap: 10px; flex-wrap: wrap; margin-top: 10px;">
          <a href="#" target="_blank" class="btn btn--secondary btn--sm">Google Scholar</a>
          <a href="#" target="_blank" class="btn btn--secondary btn--sm">ResearchGate</a>
          <a href="#" target="_blank" class="btn btn--secondary btn--sm">ORCID</a>
        </div>

        <h3 class="small strong mt-4" style="color: #1a5b6b;">Contact</h3>
        <p class="small"><?= htmlspecialchars($sup['email']) ?></p>
      </div>

      <!-- Footer -->
      <div style="padding: 16px 24px; border-top: 1px solid #eee; display: flex; justify-content: flex-end; background: #f9f9f9;">
        <button class="btn btn--secondary" onclick="document.getElementById('profile-<?= $sup['user_id'] ?>').close()">Close</button>
      </div>
    </dialog>
  <?php endforeach; ?>

<?php endif; ?>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>