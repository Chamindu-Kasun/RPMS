<?php
$title = 'Research Period';
$activePage = 'research-period';
require_once __DIR__ . '/../layouts/coordinator-header.php';

$successMsg = \App\Core\Session::getFlash('success');
$errorMsg = \App\Core\Session::getFlash('error');

$escape = static function ($value): string {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
};

$today = (new DateTimeImmutable('today'))->format('Y-m-d');

// Allowed period length in months. Set by the controller (single source of truth).
$minMonths = (int) ($minMonths ?? 1);
$maxMonths = (int) ($maxMonths ?? 24);
$rangeLabel = 'Must be between ' . $minMonths . ' month' . ($minMonths === 1 ? '' : 's')
    . ' and ' . $maxMonths . ' months after the start date.';

// Lightweight lookup used by the page script to lock ended, inactive periods.
$periodMeta = [];
foreach (($periods ?? []) as $p) {
    $periodMeta[(int) $p['period_id']] = [
        'end' => substr((string) $p['end_date'], 0, 10),
        'active' => (int) $p['is_active'],
    ];
}
?>

<?php if ($successMsg): ?>
    <div class="alert alert--success" style="margin-top: 1rem; margin-bottom: 1rem;" role="status">
        <div class="alert__body">
            <p><?= $escape($successMsg) ?></p>
        </div>
    </div>
<?php endif; ?>
<?php if ($errorMsg): ?>
    <div class="alert alert--danger" style="margin-top: 1rem; margin-bottom: 1rem;" role="alert">
        <div class="alert__body">
            <p><?= $escape($errorMsg) ?></p>
        </div>
    </div>
<?php endif; ?>

<div class="page-head">
    <div class="page-head__text">
        <p class="eyebrow">Programme set-up</p>
        <h1>Research period</h1>
        <p class="lede">The academic year the deadlines, guidelines and milestones belong to. Only one period can be
            active at a time.</p>
    </div>
</div>

<div class="layout-detail">
    <section class="card" id="period-form" aria-labelledby="form-heading">
        <div class="card__head">
            <h2 id="form-heading">
                <?= $activePeriod ? 'Edit research period' : 'New research period' ?>
            </h2>

            <div style="display: flex; align-items: center; gap: 10px;">
                <span class="badge badge--success" id="active-badge" <?= !$activePeriod ? 'hidden' : '' ?>>
                    Active
                </span>

                <button type="button" class="btn btn--primary btn--sm" onclick="loadNewPeriod()">
                    + New Research Period
                </button>
            </div>
        </div>
        <form class="form-grid form-grid--2" method="post" action="<?= BASE_URL ?>/coordinator/research-period"
            id="periodForm">
            <input type="hidden" name="csrf_token" value="<?= \App\Core\Csrf::generateToken() ?>">
            <input type="hidden" name="action" value="<?= $activePeriod ? 'edit' : 'create' ?>">
            <input type="hidden" name="period_id" value="<?= $activePeriod['period_id'] ?? '' ?>">

            <div class="field span-2">
                <label for="name">Period name <span class="req">*</span></label>
                <input class="input" type="text" id="name" name="name" required maxlength="40"
                    value="<?= $escape($activePeriod['name'] ?? '') ?>" placeholder="e.g. 2026/2027">
            </div>

            <div class="field">
                <label for="start_date">Start date <span class="req">*</span></label>
                <input class="input" type="date" id="start_date" name="start_date" required
                    value="<?= $escape($activePeriod['start_date'] ?? '') ?>">
            </div>

            <div class="field">
                <label for="end_date">End date <span class="req">*</span></label>
                <input class="input" type="date" id="end_date" name="end_date" required
                    value="<?= $escape($activePeriod['end_date'] ?? '') ?>">
                <p class="hint" id="end-date-hint">
                    <?= $escape($rangeLabel) ?>
                </p>
            </div>

            <div class="field span-2">
                <label class="choice" for="is_active">
                    <input type="checkbox" id="is_active" name="is_active" value="1" data-today="<?= $today ?>"
                        <?= !empty($activePeriod['is_active']) ? 'checked' : '' ?>>
                    <span><strong>Active period</strong>: students and supervisors see this period's published items.
                        Activating it deactivates any other period.</span>
                </label>
                <p class="hint" id="active-note" hidden>
                    One research period must always be active. To switch, activate another period and this one will be
                    deactivated automatically.
                </p>
            </div>

            <div class="form-actions span-2">
                <button class="btn btn--primary" type="submit">Save research period</button>
                <a class="btn btn--secondary" href="<?= BASE_URL ?>/coordinator/dashboard">Cancel</a>
                <p class="form-note"><span class="req">*</span> required</p>
                <p class="hint" id="period-locked-note" hidden>
                    This research period has ended and is inactive, so it can no longer be edited.
                </p>
            </div>
        </form>
    </section>

    <aside class="stack" aria-label="Period contents">
        <section class="card" aria-labelledby="contents-heading">
            <h2 id="contents-heading">In this period</h2>
            <dl class="dl-grid small">
                <dt>Deadlines</dt>
                <dd><a href="<?= BASE_URL ?>/coordinator/deadlines"><?= (int) $stats['deadlines'] ?></a></dd>
                <dt>Eligible students</dt>
                <dd><a href="<?= BASE_URL ?>/coordinator/users"><?= (int) $stats['students'] ?></a></dd>
                <dt>Projects</dt>
                <dd><a href="<?= BASE_URL ?>/coordinator/projects"><?= (int) $stats['projects'] ?></a></dd>
            </dl>
        </section>
    </aside>
</div>

<section class="section-gap" aria-labelledby="periods-heading">
    <h2 id="periods-heading" class="mt-5">All research periods</h2>
    <div class="table-wrap">
        <table class="table table--medium">
            <thead>
                <tr>
                    <th scope="col">Period</th>
                    <th scope="col">Start</th>
                    <th scope="col">End</th>
                    <th scope="col">Status</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($periods)): ?>
                    <tr>
                        <td colspan="5" class="text-center muted" style="padding: 20px;">No research periods yet.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($periods as $p): ?>
                        <tr>
                            <th scope="row"><?= $escape($p['name']) ?></th>
                            <td><time
                                    datetime="<?= $escape($p['start_date']) ?>"><?= date('d M Y', strtotime($p['start_date'])) ?></time>
                            </td>
                            <td><time
                                    datetime="<?= $escape($p['end_date']) ?>"><?= date('d M Y', strtotime($p['end_date'])) ?></time>
                            </td>
                            <td>
                                <span class="badge badge--<?= $p['is_active'] ? 'success' : 'neutral' ?>">
                                    <?= $p['is_active'] ? 'Active' : 'Inactive' ?>
                                </span>
                            </td>
                            <td>
                                <a class="btn btn--ghost btn--sm" href="#period-form"
                                    data-period='<?= $escape(json_encode($p, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT)) ?>'
                                    onclick="event.preventDefault(); loadPeriodForEdit(JSON.parse(this.dataset.period));">
                                    Edit
                                </a>

                                <?php
                                $isPastPeriod = $p['end_date'] < date('Y-m-d');
                                ?>

                                <?php if ($isPastPeriod): ?>

                                    <a class="btn btn--primary btn--sm"
                                        href="<?= BASE_URL ?>/coordinator/dashboard-past?period_id=<?= (int) $p['period_id'] ?>">
                                        View Dashboard
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<!-- =========================================
     MODAL: activation blocked (past period)
========================================== -->
<div class="modal" id="activation-blocked-modal" role="dialog" aria-modal="true"
    aria-labelledby="activation-blocked-title" hidden>
    <div class="modal__backdrop" data-modal-close></div>
    <div class="modal__dialog" role="document">
        <div class="modal__header">
            <h2 id="activation-blocked-title">Cannot activate this period</h2>
        </div>
        <div class="modal__body">
            <p>
                You cannot make a past research period active. This period
                ended on
                <strong><span id="activation-blocked-end"></span></strong>,
                which is before today. Only current or future periods can be
                activated.
            </p>
        </div>
        <div class="modal__footer">
            <button type="button" class="btn btn--primary" data-modal-close>OK</button>
        </div>
    </div>
</div>

<style>
    /* modal styles*/
    .modal[hidden] {
        display: none;
    }

    .modal {
        position: fixed;
        inset: 0;
        z-index: 1000;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .modal__backdrop {
        position: absolute;
        inset: 0;
        background: rgba(0, 0, 0, 0.5);
    }

    .modal__dialog {
        position: relative;
        background: #fff;
        border-radius: 8px;
        max-width: 480px;
        width: calc(100% - 2rem);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        padding: 1.25rem 1.5rem;
    }

    .modal__header h2 {
        margin: 0 0 0.75rem;
        font-size: 1.15rem;
    }

    .modal__body p {
        margin: 0 0 1rem;
    }

    .modal__footer {
        display: flex;
        justify-content: flex-end;
    }
</style>
<script>
    (function () {
        const form = document.getElementById('periodForm');
        const startInput = document.getElementById('start_date');
        const endInput = document.getElementById('end_date');
        const endHint = document.getElementById('end-date-hint');
        const activeBox = document.getElementById('is_active');
        const today = activeBox.dataset.today; // YYYY-MM-DD

        // Allowed period length in months (comes from the controller).
        const MIN_MONTHS = <?= (int) $minMonths ?>;
        const MAX_MONTHS = <?= (int) $maxMonths ?>;
        const DEFAULT_HINT = 'Must be between ' + MIN_MONTHS + ' month' +
            (MIN_MONTHS === 1 ? '' : 's') + ' and ' + MAX_MONTHS +
            ' months after the start date.';

        // ---------------------------------------------------------
        // Modal
        // ---------------------------------------------------------
        const modal = document.getElementById('activation-blocked-modal');
        const modalEnd = document.getElementById('activation-blocked-end');

        function openModal(endDate) {
            modalEnd.textContent = endDate;
            modal.hidden = false;
            const closeBtn = modal.querySelector('[data-modal-close]');
            if (closeBtn) closeBtn.focus();
        }
        function closeModal() {
            modal.hidden = true;
        }
        modal.querySelectorAll('[data-modal-close]').forEach(el => {
            el.addEventListener('click', closeModal);
        });
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape' && !modal.hidden) closeModal();
        });

        // ---------------------------------------------------------
        // Date helpers
        // ---------------------------------------------------------

        // Add months to a COMPLETE YYYY-MM-DD string.
        // Returns '' for empty or partially typed values (e.g. 0002-09-01).
        function addMonths(isoDate, months) {
            const m = /^(\d{4})-(\d{2})-(\d{2})$/.exec(isoDate || '');
            if (!m) return '';

            const year = parseInt(m[1], 10);
            const month = parseInt(m[2], 10);
            const day = parseInt(m[3], 10);
            if (year < 1000) return '';

            // First day of the target month, then clamp the day (handles 29/30/31).
            const d = new Date(Date.UTC(year, month - 1 + months, 1));
            const lastDay = new Date(Date.UTC(d.getUTCFullYear(), d.getUTCMonth() + 1, 0)).getUTCDate();
            d.setUTCDate(Math.min(day, lastDay));

            return d.toISOString().slice(0, 10);
        }

        // Single place that recalculates min, hint and validity from the CURRENT
        // start date. It never overwrites the end date value.
        function refreshEnd() {
            const minEnd = addMonths(startInput.value, MIN_MONTHS);
            const maxEnd = addMonths(startInput.value, MAX_MONTHS);

            // Start date empty or incomplete: reset to the generic hint.
            if (!minEnd || !maxEnd) {
                endInput.removeAttribute('min');
                endInput.removeAttribute('max');
                endInput.setCustomValidity('');
                endHint.textContent = DEFAULT_HINT;
                return true;
            }

            endInput.min = minEnd;
            endInput.max = maxEnd;
            endHint.textContent = 'Must be between ' + minEnd + ' and ' + maxEnd + '.';

            if (endInput.value && (endInput.value < minEnd || endInput.value > maxEnd)) {
                endInput.setCustomValidity(
                    'The end date must be between ' + minEnd + ' and ' + maxEnd + '.'
                );
                return false;
            }

            endInput.setCustomValidity('');
            return true;
        }

        // Recalculate on every kind of edit. Browsers differ on when a date field
        // fires 'change', so listen to all of them. addMonths() ignores partial
        // values and refreshEnd() never overwrites the end date, so this is safe.
        ['input', 'change', 'keyup', 'blur'].forEach(evt => {
            startInput.addEventListener(evt, refreshEnd);
            endInput.addEventListener(evt, refreshEnd);
        });

        // Another script on the page (layout/footer) may fill the form when "Edit" is
        // clicked by assigning .value directly. That fires NO events, so the hint and
        // min/max would stay stale. Watch programmatic value changes as well.
        function watchValue(input, onChange) {
            const desc = Object.getOwnPropertyDescriptor(HTMLInputElement.prototype, 'value');
            Object.defineProperty(input, 'value', {
                configurable: true,
                get() { return desc.get.call(this); },
                set(v) { desc.set.call(this, v); onChange(); }
            });
        }
        watchValue(startInput, refreshEnd);
        watchValue(endInput, refreshEnd);

        // ---------------------------------------------------------
        // Lock periods that have ended AND are inactive (nothing left to edit).
        // An ended period that is still marked active stays editable so it can
        // be deactivated.
        // ---------------------------------------------------------
        const PERIODS = <?= json_encode($periodMeta, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
        const periodIdInput = form.querySelector('input[name="period_id"]');
        const nameInput = document.getElementById('name');
        const saveBtn = form.querySelector('button[type="submit"]');
        const lockNote = document.getElementById('period-locked-note');
        const activeNote = document.getElementById('active-note');

        // Is the period loaded in the form already the active one?
        function wasActive() {
            const meta = PERIODS[periodIdInput.value];
            return !!meta && !!meta.active;
        }
        // One period must always be active: the active one can't be switched off,
        // and if no period is active at all, the one being saved has to be.
        function mustBeActive() {
            const anyActive = Object.values(PERIODS).some(p => p.active);
            return wasActive() || !anyActive;
        }

        function refreshLock() {
            const meta = PERIODS[periodIdInput.value];
            const locked = !!meta && !meta.active && meta.end < today;

            saveBtn.disabled = locked;
            lockNote.hidden = !locked;
            [nameInput, startInput, endInput, activeBox].forEach(el => { el.disabled = locked; });

            activeNote.hidden = locked || !mustBeActive();
        }
        // Runs whenever a period is loaded into the form (period_id changes).
        watchValue(periodIdInput, refreshLock);
        refreshLock();

        // The browser validates BEFORE the submit event fires, so refresh the limits
        // when the Save button is pressed, ahead of that native check.
        form.querySelectorAll('button[type="submit"]').forEach(btn => {
            btn.addEventListener('click', refreshEnd);
            btn.addEventListener('mousedown', refreshEnd);
        });

        // ---------------------------------------------------------
        // Guard: cannot activate a period whose end date is in the past.
        // ---------------------------------------------------------
        activeBox.addEventListener('change', () => {
            // The active period (or the only period when none is active) can't be switched off.
            if (!activeBox.checked) {
                if (mustBeActive()) {
                    activeBox.checked = true;
                    activeNote.hidden = false;
                }
                return;
            }

            // Only a period that is BECOMING active must not be in the past.
            const end = endInput.value;
            if (!wasActive() && end && end < today) {
                activeBox.checked = false;
                openModal(end);
            }
        });

        // Initial state (also correct in Edit mode).
        refreshEnd();

        // ---------------------------------------------------------
        // Final submit guard
        // ---------------------------------------------------------
        form.addEventListener('submit', (e) => {
            if (!refreshEnd()) {
                e.preventDefault();
                endInput.reportValidity();
                return;
            }

            if (!activeBox.checked && mustBeActive()) {
                e.preventDefault();
                activeBox.checked = true;
                activeNote.hidden = false;
                return;
            }

            if (activeBox.checked && !wasActive()) {
                const end = endInput.value;
                if (end && end < today) {
                    e.preventDefault();
                    activeBox.checked = false;
                    openModal(end);
                }
            }
        });

        // ---------------------------------------------------------
        // Expose for the "Edit" link in the table.
        // ---------------------------------------------------------
        // ---------------------------------------------------------
        // Load an existing research period for editing
        // ---------------------------------------------------------
        window.loadPeriodForEdit = function (period) {
            nameInput.value = period.name || '';
            startInput.value = period.start_date || '';
            endInput.value = period.end_date || '';

            activeBox.checked = Number(period.is_active) === 1;

            form.querySelector('input[name="action"]').value = 'edit';
            periodIdInput.value = period.period_id;

            document.getElementById('form-heading').textContent = 'Edit research period';

            document.getElementById('active-badge').hidden =
                Number(period.is_active) !== 1;

            refreshEnd();
            refreshLock();

            document.getElementById('period-form')
                .scrollIntoView({ behavior: 'smooth', block: 'start' });
        };


        // ---------------------------------------------------------
        // Clear the form and prepare it for creating a new period
        // ---------------------------------------------------------
        window.loadNewPeriod = function () {

            // Clear all form fields
            form.reset();

            nameInput.value = '';
            startInput.value = '';
            endInput.value = '';

            // Set the form action to CREATE
            form.querySelector('input[name="action"]').value = 'create';
            periodIdInput.value = '';

            // A new period should not automatically replace the active period.
            // If there is no active period, it must be activated.
            const anyActive = Object.values(PERIODS).some(p => p.active);

            activeBox.checked = !anyActive;

            // Update form heading and badge
            document.getElementById('form-heading').textContent = 'New research period';
            document.getElementById('active-badge').hidden = true;

            // Refresh validation and locking rules
            refreshEnd();
            refreshLock();

            // Clear any previous custom validation message
            endInput.setCustomValidity('');

            // Scroll to form
            document.getElementById('period-form')
                .scrollIntoView({ behavior: 'smooth', block: 'start' });

            nameInput.focus();
        };
    })();
</script>

<?php require_once __DIR__ . '/../layouts/coordinator-footer.php'; ?>