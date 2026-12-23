<?php

$title = 'Invitations';
$activePage = 'invitations';

require_once __DIR__ . '/../layouts/supervisor-header.php';

?>

<div class="page-head">
    <div class="page-head__text">
        <p class="eyebrow">Supervision</p>
        <h1>Invitations</h1>
        <p class="lede">All pending and past invitations.</p>
    </div>
</div>


<!-- Flash Messages -->

<?php if ($flash = \App\Core\Session::getFlash('success')): ?>

    <div class="alert alert--success" style="margin-top: 1rem; margin-bottom: 1rem;" role="status">

        <div class="alert__body">
            <?= htmlspecialchars($flash, ENT_QUOTES, 'UTF-8') ?>
        </div>

    </div>

<?php endif; ?>


<?php if ($flash = \App\Core\Session::getFlash('error')): ?>

    <div class="alert alert--danger" style="margin-top: 1rem; margin-bottom: 1rem;" role="alert">

        <div class="alert__body">
            <?= htmlspecialchars($flash, ENT_QUOTES, 'UTF-8') ?>
        </div>

    </div>

<?php endif; ?>


<!-- Invitations -->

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

                <!-- Student and Invitation Status -->

                <div class="card__head">

                    <h2>
                        <?= htmlspecialchars(
                            $inv['student_name'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </h2>

                    <span class="badge badge--<?=
                        $inv['status'] === 'PENDING' ? 'warn' :
                        ($inv['status'] === 'ACCEPTED' ? 'success' : 'danger')
                        ?>">

                        <?= htmlspecialchars(
                            ucfirst(strtolower($inv['status'])),
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>

                    </span>

                </div>


                <!-- Project Information -->

                <p class="project-title">

                    <?= htmlspecialchars(
                        $inv['title'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>

                </p>

                <?php if (!empty($inv['message'])): ?>
                    <div class="student-invitation-message">
                        <strong>Message from the student</strong>
                        <p><?= nl2br(htmlspecialchars($inv['message'], ENT_QUOTES, 'UTF-8')) ?></p>
                    </div>
                <?php endif; ?>


                <p class="meta">

                    Research area:

                    <?= htmlspecialchars(
                        $inv['research_area'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>

                </p>


                <p class="meta">

                    Sent:

                    <?= !empty($inv['sent_at'])
                        ? date('d M Y', strtotime($inv['sent_at']))
                        : 'N/A' ?>

                </p>


                <!-- PENDING INVITATION -->

                <?php if ($inv['status'] === 'PENDING'): ?>

                    <div class="invitation-actions">

                        <!-- ACCEPT FORM -->

                        <form method="POST" action="<?= BASE_URL ?>/supervisor/invitations" class="invitation-accept-form">

                            <input type="hidden" name="csrf_token" value="<?= \App\Core\Csrf::generateToken() ?>">

                            <input type="hidden" name="invitation_id" value="<?= (int) $inv['invitation_id'] ?>">

                            <input type="hidden" name="action" value="accept">

                            <button type="submit" class="btn btn--primary btn--sm">

                                Accept

                            </button>

                        </form>


                        <!-- REJECTION FORM -->

                        <form method="POST" action="<?= BASE_URL ?>/supervisor/invitations" data-confirm
                            data-confirm-title="Reject invitation"
                            data-confirm-message="Are you sure you want to reject this invitation? The student will be notified of your decision and reason."
                            data-confirm-button="Reject invitation">

                            <input type="hidden" name="csrf_token" value="<?= \App\Core\Csrf::generateToken() ?>">

                            <input type="hidden" name="invitation_id" value="<?= (int) $inv['invitation_id'] ?>">

                            <input type="hidden" name="action" value="reject">

                            <div class="field">
                                <label for="response_comment_<?= (int) $inv['invitation_id'] ?>">
                                    Reason for rejection <span class="req">*</span>
                                </label>

                                <textarea class="textarea" id="response_comment_<?= (int) $inv['invitation_id'] ?>"
                                    name="response_comment" maxlength="1000" required
                                    placeholder="Please explain why you are unable to accept this supervision request..."></textarea>

                                <p class="hint">
                                    Please provide a reason. This explanation will be shared with the student.
                                </p>
                            </div>

                            <button type="submit" class="btn btn--danger-outline btn--sm">
                                Reject invitation
                            </button>

                        </form>

                    </div>


                    <!-- ACCEPTED / REJECTED INVITATION -->

                <?php else: ?>

                    <p class="meta">

                        Responded:

                        <?= !empty($inv['responded_at'])
                            ? date('d M Y', strtotime($inv['responded_at']))
                            : 'N/A' ?>

                    </p>


                    <!-- Display rejection reason -->

                    <?php if (
                        $inv['status'] === 'REJECTED'
                        && !empty($inv['response_comment'])
                    ): ?>

                        <div class="rejection-reason">

                            <strong>
                                Reason for rejection
                            </strong>

                            <p>
                                <?= nl2br(
                                    htmlspecialchars(
                                        $inv['response_comment'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    )
                                ) ?>
                            </p>

                        </div>

                    <?php endif; ?>


                    <!-- Display acceptance comment if available -->

                    <?php if (
                        $inv['status'] === 'ACCEPTED'
                        && !empty($inv['response_comment'])
                    ): ?>

                        <div class="acceptance-comment">

                            <strong>
                                Supervisor response
                            </strong>

                            <p>
                                <?= nl2br(
                                    htmlspecialchars(
                                        $inv['response_comment'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    )
                                ) ?>
                            </p>

                        </div>

                    <?php endif; ?>

                <?php endif; ?>

            </section>

        <?php endforeach; ?>

    </div>

<?php endif; ?>


<?php require_once __DIR__ . '/../layouts/supervisor-footer.php'; ?>