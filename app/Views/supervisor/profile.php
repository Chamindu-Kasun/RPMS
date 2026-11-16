<?php
$title = 'My Profile';
$activePage = 'profile';
require_once __DIR__ . '/../layouts/supervisor-header.php';
?>

<?php
$successMsg = \App\Core\Session::getFlash('success');
$errorMsg = \App\Core\Session::getFlash('error');
?>

<?php if ($successMsg): ?>
    <div class="alert alert--success" style="margin-top: 1rem; margin-bottom: 1rem;" role="status">
        <div class="alert__body">
            <p><?= htmlspecialchars($successMsg) ?></p>
        </div>
    </div>
<?php endif; ?>

<div class="page-head">
    <div class="page-head__text">
        <p class="eyebrow">Account Settings</p>
        <h1>My Profile</h1>
        <p class="lede">This information is visible to students browsing the supervisor directory.</p>
    </div>
</div>

<section class="card">
    <form class="form-grid" method="POST" action="<?= BASE_URL ?>/supervisor/profile">
        <input type="hidden" name="csrf_token" value="<?= \App\Core\Csrf::generateToken() ?>">

        <div class="field">
            <label for="education">Education</label>
            <textarea class="textarea" id="education" name="education" placeholder="e.g. PhD in Computer Science, University of Moratuwa (2015)"><?= htmlspecialchars($profile['education'] ?? '') ?></textarea>
        </div>

        <div class="field">
            <label for="research_interests">Research Interests</label>
            <textarea class="textarea" id="research_interests" name="research_interests" placeholder="e.g. Machine Learning, Natural Language Processing"><?= htmlspecialchars($profile['research_interests'] ?? '') ?></textarea>
        </div>

        <div class="field">
            <label for="max_slots">Maximum Students I can Supervise</label>
            <input class="input" type="number" id="max_slots" name="max_slots" min="1" max="20" value="<?= htmlspecialchars($profile['max_slots'] ?? 5) ?>" required>
            <p class="hint">This limits how many students can invite you. When your slots are full, students will not be able to invite you.</p>
        </div>

        <div class="field">
            <label for="supervision_conditions">Supervision Conditions</label>
            <textarea class="textarea" id="supervision_conditions" name="supervision_conditions" placeholder="e.g. Student must have completed all prerequisite modules."><?= htmlspecialchars($profile['supervision_conditions'] ?? '') ?></textarea>
            <p class="hint">Let students know if you have specific requirements before accepting an invitation.</p>
        </div>

        <h3 class="mt-4" style="border-bottom: 1px solid #eee; padding-bottom: 10px;">External Profiles</h3>

        <div class="form-grid--2">
            <div class="field">
                <label for="google_scholar">Google Scholar URL</label>
                <input class="input" type="url" id="google_scholar" name="google_scholar" value="<?= htmlspecialchars($profile['google_scholar'] ?? '') ?>" placeholder="https://scholar.google.com/...">
            </div>
            <div class="field">
                <label for="research_gate">ResearchGate URL</label>
                <input class="input" type="url" id="research_gate" name="research_gate" value="<?= htmlspecialchars($profile['research_gate'] ?? '') ?>" placeholder="https://www.researchgate.net/...">
            </div>
            <div class="field">
                <label for="orcid">ORCID URL</label>
                <input class="input" type="url" id="orcid" name="orcid" value="<?= htmlspecialchars($profile['orcid'] ?? '') ?>" placeholder="https://orcid.org/...">
            </div>
            <div class="field">
                <label for="linkedin">LinkedIn URL</label>
                <input class="input" type="url" id="linkedin" name="linkedin" value="<?= htmlspecialchars($profile['linkedin'] ?? '') ?>" placeholder="https://www.linkedin.com/in/...">
            </div>
        </div>



        <div class="form-actions">
            <button class="btn btn--primary" type="submit">Save Profile</button>
        </div>
    </form>
</section>

<?php require_once __DIR__ . '/../layouts/supervisor-footer.php'; ?>