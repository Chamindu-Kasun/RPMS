
<?php
$title = 'Schedule Meeting';
$activePage = 'meetings';

require_once __DIR__ . '/../layouts/supervisor-header.php';

$escape = static fn($value): string =>
    htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');

$students = $students ?? [];
?>

<div class="page-head">
    <div class="page-head__text">
        <p class="eyebrow">Supervisor</p>
        <h1>Schedule a Meeting</h1>
        <p class="muted">
            Arrange a supervision meeting with one or more assigned research students.
        </p>
    </div>

    <div>
        <a href="<?= BASE_URL ?>/supervisor/meetings" class="btn btn--secondary">
            Back to Meetings
        </a>
    </div>
</div>


<?php if (empty($students)): ?>

    <section class="card">
        <div class="empty-state">
            <h2>No assigned students available</h2>
            <p class="muted">
                You need assigned students in an active research period before scheduling a meeting.
            </p>
            <a href="<?= BASE_URL ?>/supervisor/students">
                View My Students
            </a>
        </div>
    </section>

<?php else: ?>

    <form method="POST"
          action="<?= BASE_URL ?>/supervisor/meetings/create"
          id="schedule-meeting-form">

        <input type="hidden"
               name="csrf_token"
               value="<?= $escape($csrfToken) ?>">

        <section class="card mb-5">
            <div class="card__head">
                <div>
                    <h2>Meeting Details</h2>
                    <p class="muted">
                        Enter the meeting information.
                    </p>
                </div>
            </div>

            <div class="form-group mb-4">
                <label for="title">Meeting Title <span aria-hidden="true">*</span></label>
                <input type="text"
                       id="title"
                       name="title"
                       class="form-control"
                       maxlength="200"
                       placeholder="e.g. Research Progress Review Meeting"
                       required>
            </div>

            <div class="form-row mb-4">
                <div>
                    <label for="scheduled_at">
                        Meeting Date and Time <span aria-hidden="true">*</span>
                    </label>

                    <input type="datetime-local"
                           id="scheduled_at"
                           name="scheduled_at"
                           class="form-control"
                           min="<?= date('Y-m-d\TH:i') ?>"
                           required>
                </div>

                <div>
                    <label for="venue">Venue</label>
                    <input type="text"
                           id="venue"
                           name="venue"
                           class="form-control"
                           maxlength="255"
                           placeholder="e.g. Meeting Room 02">
                </div>
            </div>

            <div class="form-group mb-4">
                <label for="meeting_link">Online Meeting Link</label>
                <input type="url"
                       id="meeting_link"
                       name="meeting_link"
                       class="form-control"
                       maxlength="500"
                       placeholder="https://meet.google.com/...">
                <small class="muted">
                    Optional. Provide a link if the meeting is conducted online.
                </small>
            </div>

            <div class="form-group">
                <label for="agenda">Meeting Agenda</label>
                <textarea id="agenda"
                          name="agenda"
                          class="form-control"
                          rows="5"
                          placeholder="Describe the topics to be discussed during the meeting..."></textarea>
            </div>
        </section>


        <section class="card mb-5">
            <div class="card__head">
                <div>
                    <h2>Presentation Submission Deadline</h2>
                    <p class="muted">
                        Students must upload their presentations at least 24 hours before the meeting.
                    </p>
                </div>
            </div>

            <div class="notice">
                <strong>Presentation deadline</strong>
                <p id="presentation-deadline-preview" class="mb-0">
                    Select the meeting date and time to calculate the deadline.
                </p>
            </div>
        </section>


        <section class="card mb-5">
            <div class="card__head">
                <div>
                    <h2>Select Research Students</h2>
                    <p class="muted">
                        Select all students who should participate in this meeting.
                    </p>
                </div>

                <span class="badge badge--info">
                    <?= count($students) ?> available
                </span>
            </div>

            <div class="form-group mb-4">
                <input type="search"
                       id="student-search"
                       class="form-control"
                       placeholder="Search by name or registration number..."
                       autocomplete="off">
            </div>

            <div class="cluster mb-3">
                <button type="button"
                        class="btn btn--secondary"
                        id="select-all-students">
                    Select all visible
                </button>

                <button type="button"
                        class="btn btn--secondary"
                        id="clear-students">
                    Clear selection
                </button>
            </div>

            <p class="muted" id="selected-count">
                0 students selected
            </p>

            <div class="student-selection-list" id="student-selection-list">

                <?php foreach ($students as $student): ?>

                    <label class="student-selection-item"
                           data-search="<?= $escape(strtolower(
                               $student['student_name'] . ' ' .
                               $student['registration_no'] . ' ' .
                               $student['project_title']
                           )) ?>">

                        <input type="checkbox"
                               name="project_ids[]"
                               value="<?= (int) $student['project_id'] ?>"
                               class="student-checkbox">

                        <span class="student-selection-details">
                            <strong>
                                <?= $escape($student['student_name']) ?>
                            </strong>

                            <span class="cell-sub">
                                <?= $escape($student['registration_no']) ?>
                            </span>

                            <span class="cell-sub">
                                <?= $escape($student['project_title']) ?>
                            </span>
                        </span>

                    </label>

                <?php endforeach; ?>

            </div>

            <p id="no-student-results" class="muted" hidden>
                No students match your search.
            </p>
        </section>


        <div class="cluster">
            <button type="submit" class="btn btn--primary">
                Schedule Meeting
            </button>

            <a href="<?= BASE_URL ?>/supervisor/meetings"
               class="btn btn--secondary">
                Cancel
            </a>
        </div>

    </form>

<?php endif; ?>


<script>
document.addEventListener('DOMContentLoaded', function () {

    // Presentation deadline preview
    const meetingDateInput = document.getElementById('scheduled_at');
    const deadlinePreview = document.getElementById('presentation-deadline-preview');

    function updateDeadlinePreview() {
        if (!meetingDateInput || !deadlinePreview) return;

        if (!meetingDateInput.value) {
            deadlinePreview.textContent =
                'Select the meeting date and time to calculate the deadline.';
            return;
        }

        const meetingDate = new Date(meetingDateInput.value);

        if (Number.isNaN(meetingDate.getTime())) {
            deadlinePreview.textContent = 'Please select a valid date and time.';
            return;
        }

        const deadline = new Date(meetingDate.getTime() - (24 * 60 * 60 * 1000));

        deadlinePreview.textContent =
            deadline.toLocaleString(undefined, {
                dateStyle: 'medium',
                timeStyle: 'short'
            });
    }

    if (meetingDateInput) {
        meetingDateInput.addEventListener('change', updateDeadlinePreview);
        meetingDateInput.addEventListener('input', updateDeadlinePreview);
    }


    // Student selection and search
    const searchInput = document.getElementById('student-search');
    const studentItems = Array.from(
        document.querySelectorAll('.student-selection-item')
    );
    const checkboxes = Array.from(
        document.querySelectorAll('.student-checkbox')
    );

    const selectedCount = document.getElementById('selected-count');
    const noResults = document.getElementById('no-student-results');

    function updateSelectedCount() {
        const count = checkboxes.filter(box => box.checked).length;

        if (selectedCount) {
            selectedCount.textContent =
                count + ' student' + (count === 1 ? '' : 's') + ' selected';
        }
    }

    function filterStudents() {
        if (!searchInput) return;

        const query = searchInput.value.trim().toLowerCase();
        let visibleCount = 0;

        studentItems.forEach(item => {
            const matches = item.dataset.search.includes(query);

            item.hidden = !matches;

            if (matches) visibleCount++;
        });

        if (noResults) {
            noResults.hidden = visibleCount !== 0;
        }
    }

    checkboxes.forEach(box => {
        box.addEventListener('change', updateSelectedCount);
    });

    if (searchInput) {
        searchInput.addEventListener('input', filterStudents);
    }

    const selectAllButton = document.getElementById('select-all-students');

    if (selectAllButton) {
        selectAllButton.addEventListener('click', function () {
            studentItems.forEach(item => {
                if (!item.hidden) {
                    const checkbox = item.querySelector('.student-checkbox');
                    checkbox.checked = true;
                }
            });

            updateSelectedCount();
        });
    }

    const clearButton = document.getElementById('clear-students');

    if (clearButton) {
        clearButton.addEventListener('click', function () {
            checkboxes.forEach(box => box.checked = false);
            updateSelectedCount();
        });
    }

    const form = document.getElementById('schedule-meeting-form');

    if (form) {
        form.addEventListener('submit', function (event) {
            const selected = checkboxes.filter(box => box.checked);

            if (selected.length === 0) {
                event.preventDefault();
                alert('Please select at least one student.');
            }
        });
    }

});
</script>

<?php
require_once __DIR__ . '/../layouts/supervisor-footer.php';
?>
