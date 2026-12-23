
<?php
$title = 'My Project';
$activePage = 'project';

require_once __DIR__ . '/../layouts/header.php';

$successMsg = \App\Core\Session::getFlash('success');
$errorMsg = \App\Core\Session::getFlash('error');
?>

<?php if ($successMsg): ?>
    <div class="alert alert--success" style="margin-top: 1rem; margin-bottom: 1rem;" role="status">
        <div class="alert__body">
            <p><?= htmlspecialchars($successMsg, ENT_QUOTES, 'UTF-8') ?></p>
        </div>
    </div>
<?php endif; ?>

<?php if ($errorMsg): ?>
    <div class="alert alert--danger" style="margin-top: 1rem; margin-bottom: 1rem;" role="alert">
        <div class="alert__body">
            <p><?= htmlspecialchars($errorMsg, ENT_QUOTES, 'UTF-8') ?></p>
        </div>
    </div>
<?php endif; ?>


<div class="page-head">
    <div class="page-head__text">
        <p class="eyebrow">Project record</p>
        <h1>My research project</h1>
    </div>
</div>


<?php if (!$project): ?>

    <!-- STATE: NO PROJECT EXISTS -->

    <div class="alert alert--info mt-4" role="alert">

        <div class="alert__body">
            <span class="alert__title">You don't have a project yet</span>
            <p>Click the button below to start your research project record.</p>
        </div>

        <div class="alert__actions">
            <form method="POST" action="<?= BASE_URL ?>/student/project">
                <input type="hidden" name="action" value="create">

                <input type="hidden"
                    name="csrf_token"
                    value="<?= \App\Core\Csrf::generateToken() ?>">

                <button class="btn btn--primary btn--sm" type="submit">
                    Create Project
                </button>
            </form>
        </div>

    </div>


<?php elseif ($project['status'] === 'DRAFT'): ?>

    <!-- STATE A: DRAFT -->

    <div class="layout-detail">

        <section class="card" aria-labelledby="edit-heading">

            <div class="card__head">
                <h2 id="edit-heading">Project details</h2>

                <span class="badge badge--neutral">
                    <?= htmlspecialchars(
                        str_replace('_', ' ', $project['status']),
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                </span>
            </div>


            <form class="form-grid" method="POST" action="<?= BASE_URL ?>/student/project">

                <input type="hidden"
                    name="csrf_token"
                    value="<?= \App\Core\Csrf::generateToken() ?>">

                <input type="hidden"
                    name="project_id"
                    value="<?= (int) $project['project_id'] ?>">


                <div class="field">
                    <label for="title">
                        Working title <span class="req" aria-hidden="true">*</span>
                    </label>

                    <input class="input"
                        type="text"
                        id="title"
                        name="title"
                        maxlength="200"
                        required
                        value="<?= htmlspecialchars($project['title'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

                    <p class="hint">
                        Up to 200 characters. You can refine it later in your proposal.
                    </p>
                </div>


                <div class="field">
                    <label for="research_area">
                        Research area <span class="req" aria-hidden="true">*</span>
                    </label>

                    <input class="input"
                        type="text"
                        id="research_area"
                        name="research_area"
                        maxlength="120"
                        required
                        value="<?= htmlspecialchars($project['research_area'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                </div>


                <div class="field">
                    <label for="description">
                        Brief description <span class="req" aria-hidden="true">*</span>
                    </label>

                    <textarea class="textarea textarea--tall"
                        id="description"
                        name="description"
                        required
                        aria-describedby="description-hint"><?= htmlspecialchars($project['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>

                    <p class="hint" id="description-hint">
                        Two or three sentences: the problem, your approach and how you will evaluate it.
                    </p>
                </div>


                <div class="form-actions">

                    <button class="btn btn--primary" type="submit">
                        Save project
                    </button>

                    <a class="btn btn--secondary"
                        href="<?= BASE_URL ?>/student/dashboard">
                        Cancel
                    </a>

                    <p class="form-note">
                        <span class="req" aria-hidden="true">*</span> required
                    </p>

                </div>

            </form>

        </section>


        <aside class="stack" aria-label="Next steps">

            <section class="card card--muted" aria-labelledby="next-heading">

                <h2 id="next-heading">Next step</h2>

                <p class="small">
                    Once your details are saved, invite the staff member.
                </p>

                <a class="btn btn--secondary btn--block"
                    href="<?= BASE_URL ?>/student/supervisor">
                    Invite a supervisor
                </a>

            </section>


            <section class="card" aria-labelledby="rules-heading">

                <h2 id="rules-heading">Good to know</h2>

                <ul class="small mb-0">
                    <li>You need a title, research area and description before you can send an invitation.</li>
                    <li>The details lock when a supervisor accepts.</li>
                </ul>

            </section>

        </aside>

    </div>


<?php elseif ($project['status'] === 'AWAITING_SUPERVISOR'): ?>

    <!-- STATE B: AWAITING SUPERVISOR -->

    <div class="layout-detail">

        <section class="card" aria-labelledby="edit-heading">

            <div class="card__head">

                <h2 id="edit-heading">Project details</h2>

                <span class="badge badge--info">
                    <?= htmlspecialchars(
                        str_replace('_', ' ', $project['status']),
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                </span>

            </div>


            <form class="form-grid" method="POST" action="<?= BASE_URL ?>/student/project">

                <input type="hidden"
                    name="csrf_token"
                    value="<?= \App\Core\Csrf::generateToken() ?>">

                <input type="hidden"
                    name="project_id"
                    value="<?= (int) $project['project_id'] ?>">


                <div class="field">

                    <label for="title">
                        Working title <span class="req" aria-hidden="true">*</span>
                    </label>

                    <input class="input"
                        type="text"
                        id="title"
                        name="title"
                        maxlength="200"
                        required
                        value="<?= htmlspecialchars($project['title'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

                </div>


                <div class="field">

                    <label for="research_area">
                        Research area <span class="req" aria-hidden="true">*</span>
                    </label>

                    <input class="input"
                        type="text"
                        id="research_area"
                        name="research_area"
                        maxlength="120"
                        required
                        value="<?= htmlspecialchars($project['research_area'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

                </div>


                <div class="field">

                    <label for="description">
                        Brief description <span class="req" aria-hidden="true">*</span>
                    </label>

                    <textarea class="textarea textarea--tall"
                        id="description"
                        name="description"
                        required><?= htmlspecialchars($project['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>

                </div>


                <div class="form-actions">

                    <button class="btn btn--primary" type="submit">
                        Save project
                    </button>

                    <a class="btn btn--secondary"
                        href="<?= BASE_URL ?>/student/dashboard">
                        Cancel
                    </a>

                </div>

            </form>

        </section>


        <aside class="stack" aria-label="Status">

            <section class="card card--muted">

                <h2>Invitation sent</h2>

                <p class="small">
                    You are currently waiting for a supervisor to respond
                    to your invitation. You can still update your project
                    details while you wait.
                </p>

            </section>

        </aside>

    </div>


<?php else: ?>

    <!-- STATE C: SUPERVISOR ASSIGNED -->

    <div class="layout-detail">

        <section class="card" aria-labelledby="locked-heading">

            <div class="card__head">

                <h2 id="locked-heading">Project details</h2>

                <span class="badge badge--info">
                    <?= htmlspecialchars(
                        str_replace('_', ' ', $project['status']),
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                </span>

            </div>


            <div class="alert alert--neutral" role="note">

                <div class="alert__body">

                    <span class="alert__title">
                        Topic details are locked
                    </span>

                    <p>
                        Topic details are locked because a supervisor has
                        been assigned. To change your supervisor, contact
                        the coordinator.
                    </p>

                </div>

            </div>


            <form class="form-grid mt-4"
                method="POST"
                action="#"
                aria-label="Project details (read-only)">

                <div class="field">

                    <label for="title_locked">Working title</label>

                    <input class="input"
                        type="text"
                        id="title_locked"
                        readonly
                        value="<?= htmlspecialchars($project['title'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

                </div>


                <div class="field">

                    <label for="research_area_locked">Research area</label>

                    <input class="input"
                        type="text"
                        id="research_area_locked"
                        readonly
                        value="<?= htmlspecialchars($project['research_area'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

                </div>


                <div class="field">

                    <label for="description_locked">Brief description</label>

                    <textarea class="textarea textarea--tall"
                        id="description_locked"
                        readonly><?= htmlspecialchars($project['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>

                </div>


                <div class="form-actions">

                    <button class="btn btn--primary" type="submit" disabled>
                        Save project
                    </button>

                </div>

            </form>

        </section>


        <aside class="stack" aria-label="Project summary">

            <section class="card" aria-labelledby="summary-heading">

                <h2 id="summary-heading">Summary</h2>

                <dl class="dl-grid small">

                    <dt>Supervisor</dt>
                    <dd>
                        <?= htmlspecialchars($project['supervisor_name'] ?? '-', ENT_QUOTES, 'UTF-8') ?>
                    </dd>

                    <dt>Created</dt>
                    <dd>
                        <?= !empty($project['created_at'])
                            ? date('d M Y', strtotime($project['created_at']))
                            : '-' ?>
                    </dd>

                </dl>

            </section>

        </aside>

    </div>

<?php endif; ?>


<!-- =========================================
     LATEST SUPERVISOR INVITATION STATUS

     This section is deliberately outside the
     project-status conditions.
========================================= -->

<?php if ($project && !empty($latestInvitation)): ?>

    <?php if ($latestInvitation['invitation_status'] === 'REJECTED'): ?>

        <section class="invitation-status invitation-status--rejected section-gap">

            <div class="invitation-status__header">

                <div>
                    <span class="eyebrow">Supervisor response</span>
                    <h2>Invitation declined</h2>
                </div>

                <span class="badge badge--danger">
                    Rejected
                </span>

            </div>


            <p>
                Your supervision request was declined by

                <strong>
                    <?= htmlspecialchars(
                        $latestInvitation['supervisor_name'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                </strong>.
            </p>


            <?php if (!empty($latestInvitation['response_comment'])): ?>

                <div class="invitation-status__reason">

                    <strong>Reason provided by the supervisor</strong>

                    <p>
                        <?= nl2br(htmlspecialchars(
                            $latestInvitation['response_comment'],
                            ENT_QUOTES,
                            'UTF-8'
                        )) ?>
                    </p>

                </div>

            <?php else: ?>

                <p class="meta">
                    No rejection reason was provided.
                </p>

            <?php endif; ?>


            <p class="invitation-status__next">
                You can review other available supervisors and send a new invitation.
            </p>

            <a href="<?= BASE_URL ?>/student/supervisor"
                class="btn btn--primary btn--sm">
                Find another supervisor
            </a>

        </section>


    <?php elseif ($latestInvitation['invitation_status'] === 'PENDING'): ?>

        <section class="invitation-status invitation-status--pending section-gap">

            <div class="invitation-status__header">

                <h2>Invitation awaiting response</h2>

                <span class="badge badge--warn">
                    Pending
                </span>

            </div>


            <p>
                Your invitation to

                <strong>
                    <?= htmlspecialchars(
                        $latestInvitation['supervisor_name'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                </strong>

                is awaiting a response.
            </p>


            <p class="meta">
                Sent:

                <?= !empty($latestInvitation['sent_at'])
                    ? date('d M Y', strtotime($latestInvitation['sent_at']))
                    : 'N/A' ?>
            </p>

        </section>


    <?php elseif ($latestInvitation['invitation_status'] === 'ACCEPTED'): ?>

        <section class="invitation-status invitation-status--accepted section-gap">

            <div class="invitation-status__header">

                <h2>Supervisor accepted</h2>

                <span class="badge badge--success">
                    Accepted
                </span>

            </div>


            <p>
                <strong>
                    <?= htmlspecialchars(
                        $latestInvitation['supervisor_name'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                </strong>

                has accepted your supervision request.
            </p>


            <?php if (!empty($latestInvitation['response_comment'])): ?>

                <div class="invitation-status__reason">

                    <strong>Supervisor's message</strong>

                    <p>
                        <?= nl2br(htmlspecialchars(
                            $latestInvitation['response_comment'],
                            ENT_QUOTES,
                            'UTF-8'
                        )) ?>
                    </p>

                </div>

            <?php endif; ?>

        </section>

    <?php endif; ?>

<?php endif; ?>


<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
