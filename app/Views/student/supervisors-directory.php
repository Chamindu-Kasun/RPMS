<?php 
$title = 'Staff Directory';
$activePage = 'supervisor';
require_once __DIR__ . '/../layouts/header.php'; 
?>

    <div class="page-head">
      <div class="page-head__text">
        <p class="eyebrow">Academic Staff</p>
        <h1>Available Supervisors</h1>
        <p class="lede">Browse the academic staff to find a supervisor who matches your research interests.</p>
      </div>
    </div>

    <div class="stack mt-5">
        <?php if (empty($supervisors)): ?>
            <div class="empty-state">
                <p>No supervisors are currently available.</p>
            </div>
        <?php else: ?>
            <?php foreach ($supervisors as $sup): ?>
                <section class="card">
                    <div style="display: flex; gap: 20px; align-items: flex-start;">
                        <!-- Generic Avatar -->
                        <div style="width: 80px; height: 80px; border-radius: 50%; background: #e3eeed; display: flex; align-items: center; justify-content: center; font-size: 2rem; color: #1a5b6b; flex-shrink: 0;">
                            <?= strtoupper(substr($sup['full_name'], 0, 1)) ?>
                        </div>
                        
                        <div style="flex: 1;">
                            <h2 style="margin-bottom: 4px;"><?= htmlspecialchars($sup['full_name']) ?></h2>
                            <p class="meta">Department of <?= htmlspecialchars($sup['department']) ?></p>
                            
                            <!-- Quick Stats -->
                            <div class="cluster mt-3">
                                <div>
                                    <span class="small strong">Active Students:</span> 
                                    <span class="badge badge--info"><?= $sup['active_students'] ?? 0 ?> / <?= $sup['max_slots'] ?? 5 ?></span>
                                </div>
                                <div>
                                    <span class="small strong">Slots Available:</span> 
                                    <span class="badge badge--success"><?= ($sup['max_slots'] ?? 5) - ($sup['active_students'] ?? 0) ?></span>
                                </div>
                            </div>

                            <div class="cluster mt-3">
                                <button type="button" class="btn btn--sm btn--secondary" style="margin-top: 10px;" onclick="document.getElementById('profile-<?= $sup['user_id'] ?>').showModal()">
                                    View Profile
                                </button>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Profile Modal -->
                <dialog id="profile-<?= $sup['user_id'] ?>" style="margin: auto; padding: 0; border: 2px solid #1a5b6b; border-radius: 16px; box-shadow: 0 10px 40px rgba(0,0,0,0.3); max-width: 700px; width: 90%; overflow: hidden; background: #fff;">
                    
                    <!-- Modal Header -->
                    <div style="display: flex; gap: 20px; padding: 24px; border-bottom: 1px solid #eee; background: #fafafa; align-items: center;">
                        <div style="width: 80px; height: 80px; border-radius: 50%; background: #e3eeed; display: flex; align-items: center; justify-content: center; font-size: 2rem; color: #1a5b6b; flex-shrink: 0;">
                            <?= strtoupper(substr($sup['full_name'], 0, 1)) ?>
                        </div>
                        <div>
                            <h2 style="margin: 0; font-size: 1.3rem; color: #1a5b6b;"><?= htmlspecialchars($sup['full_name']) ?></h2>
                            <p class="meta" style="margin: 4px 0 0 0;">Department of <?= htmlspecialchars($sup['department']) ?></p>
                        </div>
                    </div>

                    <!-- Modal Body -->
                    <div style="padding: 24px;">
                        <h3 class="small strong mt-0" style="color: #1a5b6b;">Education</h3>
                        <ul class="small mb-4">
                            <li>PhD in Computer Science, University of Moratuwa (2015)</li>
                            <li>BSc (Hons) in Computer Science, University of Colombo (2010)</li>
                        </ul>

                        <h3 class="small strong mt-4" style="color: #1a5b6b;">Research Interests</h3>
                        <p class="small">Natural Language Processing, Low-Resource Languages, Machine Learning, Computer Vision.</p>

                        <h3 class="small strong mt-4" style="color: #1a5b6b;">External Profiles</h3>
                        <div style="display: flex; gap: 10px; flex-wrap: wrap; margin-top: 10px;">
                            <a href="#" target="_blank" class="btn btn--secondary btn--sm">Google Scholar</a>
                            <a href="#" target="_blank" class="btn btn--secondary btn--sm">ResearchGate</a>
                            <a href="#" target="_blank" class="btn btn--secondary btn--sm">ORCID</a>
                            <a href="#" target="_blank" class="btn btn--secondary btn--sm">LinkedIn</a>
                        </div>

                        <h3 class="small strong mt-4" style="color: #1a5b6b;">Supervision Conditions</h3>
                        <ul class="small" style="padding-left: 20px;">
                            <li>Student must be registered for the current research period.</li>
                            <li>Student must have completed all prerequisite modules.</li>
                            <li>Student must submit a 1-page proposal draft before acceptance.</li>
                        </ul>

                        <h3 class="small strong mt-4" style="color: #1a5b6b;">Contact</h3>
                        <p class="small"><?= htmlspecialchars($sup['email']) ?></p>
                    </div>
                    
                    <!-- Modal Footer -->
                    <div style="padding: 16px 24px; border-top: 1px solid #eee; display: flex; justify-content: flex-end; background: #f9f9f9;">
                        <button class="btn btn--secondary" onclick="document.getElementById('profile-<?= $sup['user_id'] ?>').close()">Close</button>
                    </div>
                </dialog>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>