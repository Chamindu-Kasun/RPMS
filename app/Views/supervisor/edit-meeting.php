
<?php
$title = 'Edit Meeting';
$activePage = 'meetings';

require_once __DIR__ . '/../layouts/supervisor-header.php';

$escape = static fn($value): string =>
    htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');

$toDateTimeLocal = static function ($value): string {
    if (empty($value)) {
        return '';
    }

    $timestamp = strtotime((string) $value);

    return $timestamp ? date('Y-m-d\TH:i', $timestamp) : '';
};

$meetingId = (int) ($meeting['meeting_id'] ?? 0);
?>

<div class="edit-meeting-page">

    <div class="page-head edit-meeting-header">
        <div class="page-head__text">
            <p class="eyebrow">Supervisor / Meetings</p>
            <h1>Edit Meeting</h1>
            <p class="muted">
                Update the meeting schedule and arrangements for
                <?= $escape($meeting['research_period'] ?? '') ?>.
            </p>
        </div>

        <a href="<?= BASE_URL ?>/supervisor/meetings" class="btn btn--secondary">
            ← Back to Meetings
        </a>
    </div>

    <section class="card edit-meeting-card">



        <form method="POST"
              action="<?= BASE_URL ?>/supervisor/meetings/edit?id=<?= $meetingId ?>"
              id="edit-meeting-form">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= $escape($csrfToken) ?>">

            <input type="hidden"
                   name="meeting_id"
                   value="<?= $meetingId ?>">

            <div class="edit-form-section">

                <div class="form-group">
                    <label for="title">
                        Meeting Title <span class="required">*</span>
                    </label>

                    <input class="form-control"
                           type="text"
                           id="title"
                           name="title"
                           maxlength="200"
                           required
                           value="<?= $escape($meeting['title'] ?? '') ?>"
                           placeholder="e.g. Research Progress Review Meeting">
                </div>

                <div class="edit-form-grid">

                    <div class="form-group">
                        <label for="scheduled_at">
                            Meeting Date and Time
                            <span class="required">*</span>
                        </label>

                        <input class="form-control"
                               type="datetime-local"
                               id="scheduled_at"
                               name="scheduled_at"
                               required
                               value="<?= $escape($toDateTimeLocal($meeting['scheduled_at'] ?? '')) ?>">
                    </div>

                    <div class="form-group deadline-field">
                        <label for="presentation_due_at">
                            Presentation Deadline
                            <span class="required">*</span>
                        </label>

                        <input class="form-control"
                               type="datetime-local"
                               id="presentation_due_at"
                               name="presentation_due_at"
                               required
                               value="<?= $escape($toDateTimeLocal($meeting['presentation_due_at'] ?? '')) ?>">

                        <small>
                            Students must submit their presentations before this deadline.
                        </small>
                    </div>

                    <div class="form-group">
                        <label for="venue">Meeting Venue</label>

                        <input class="form-control"
                               type="text"
                               id="venue"
                               name="venue"
                               maxlength="255"
                               value="<?= $escape($meeting['venue'] ?? '') ?>"
                               placeholder="Enter the meeting venue">
                    </div>

                </div>
            </div>

            <div class="edit-form-divider"></div>

            <div class="edit-form-section">


                <div class="form-group">
                    <label for="meeting_link">
                        Online Meeting Link
                        <span class="optional-label">Optional</span>
                    </label>

                    <input class="form-control"
                           type="url"
                           id="meeting_link"
                           name="meeting_link"
                           maxlength="500"
                           value="<?= $escape($meeting['meeting_link'] ?? '') ?>"
                           placeholder="https://...">
                </div>

                <div class="form-group">
                    <label for="agenda">
                        Meeting Agenda
                        <span class="optional-label">Optional</span>
                    </label>

                    <textarea class="form-control"
                              id="agenda"
                              name="agenda"
                              rows="5"
                              placeholder="Enter the topics to be discussed during the meeting..."><?= $escape($meeting['agenda'] ?? '') ?></textarea>
                </div>

            </div>

            <div class="edit-meeting-actions">

                <a href="<?= BASE_URL ?>/supervisor/meetings/view?id=<?= $meetingId ?>"
                   class="btn btn--secondary">
                    Cancel
                </a>

                <button type="submit" class="btn btn--primary">
                    <i class="fa-solid fa-check"></i>
                    Save Changes
                </button>

            </div>

        </form>
    </section>

</div>

<?php require_once __DIR__ . '/../layouts/supervisor-footer.php'; ?>
