<?php

$title = 'My Students';
$activePage = 'students';

require_once __DIR__ . '/../layouts/supervisor-header.php';

$escape = static fn($value): string =>
htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');

$students = $students ?? [];
$studentStats = array_merge([
    'total' => 0,
    'in_progress' => 0,
    'completed' => 0,
    'attention' => 0,
], $studentStats ?? []);


?>

<div class="page-head">
    <div class="page-head__text">
        <p class="eyebrow">Supervisor</p>
        <h1>My Students</h1>

    </div>
</div>

<?php if (!empty($activePeriod)): ?>



    <section class="card mb-5">
        <div class="card__head">
            <div>
                <h2>Assigned Research Students</h2>
            </div>
        </div>

        <div class="form-row student-search-row">
            <div class="student-search-group">
                
                <div class="student-search-wrapper">
                    <span class="student-search-icon">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </span>

                    <input
                        type="search"
                        id="student-search"
                        class="form-control student-search-input"
                        placeholder="Search by student name or registration number..."
                        autocomplete="off">
                </div>
            </div>
        </div>

        <?php if (empty($students)): ?>
            <div class="empty-state">
                <h3>No students assigned yet</h3>
                <p class="muted">Students assigned to you during this research period will appear here.</p>
            </div>
        <?php else: ?>
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">Student</th>
                            <th scope="col">Registration No.</th>
                            <th scope="col">Research Project</th>
                            <th scope="col">Status</th>
                            <th scope="col">Attention</th>
                        </tr>
                    </thead>
                    <tbody id="students-table-body">
                        <?php foreach ($students as $student): ?>
                            <?php
                            $status = $student['project_status'];
                            $statusClass = $status === 'COMPLETED'
                                ? 'badge--success'
                                : ($status === 'REVISION_REQUIRED' ? 'badge--warn' : '');
                            $searchText = strtolower(
                                ($student['student_name'] ?? '') . ' ' .
                                    ($student['registration_no'] ?? '') . ' ' .
                                    ($student['project_title'] ?? '')
                            );
                            ?>
                            <tr
                                class="student-row"
                                data-search="<?= $escape($searchText) ?>"
                                data-status="<?= $escape($status) ?>">
                                <td>
                                    <strong><?= $escape($student['student_name']) ?></strong>
                                </td>
                                <td><?= $escape($student['registration_no']) ?></td>
                                <td>
                                    <strong><?= $escape($student['project_title']) ?></strong>
                                    <?php if (!empty($student['research_area'])): ?>
                                        <div class="muted"><?= $escape($student['research_area']) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge <?= $escape($statusClass) ?>">
                                        <?= $escape($statusLabels[$status] ?? ucwords(strtolower(str_replace('_', ' ', $status)))) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($status === 'REVISION_REQUIRED'): ?>
                                        <span class="badge badge--warn">Revision required</span>
                                    <?php elseif ((int) $student['overdue_milestones'] > 0): ?>
                                        <span class="badge badge--warn">
                                            <?= (int) $student['overdue_milestones'] ?> overdue milestone<?= (int) $student['overdue_milestones'] === 1 ? '' : 's' ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="muted">—</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <tr id="no-filter-results" hidden>
                            <td colspan="5" class="muted">No students match the selected search and filter.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <section class="card mb-5" aria-labelledby="milestones-by-student-heading">
        <div class="card__head">
            <div>
                <h2 id="milestones-by-student-heading">Student Progress</h2>
            </div>
        </div>

        <?php if (empty($students)): ?>
            <p class="muted">Milestones will appear here when students are assigned to you.</p>
        <?php else: ?>
            <div class="stack-sm">
                <?php foreach ($students as $student): ?>
                    <?php
                    $projectId = (int) $student['project_id'];
                    $studentMilestones = $milestonesByProject[$projectId] ?? [];
                    $completedCount = 0;

                    foreach ($studentMilestones as $milestone) {
                        if (($milestone['milestone_status'] ?? '') === 'COMPLETED') {
                            $completedCount++;
                        }
                    }

                    $milestoneTotal = count($studentMilestones);
                    ?>
                    <details class="disclosure">
                        <summary>
                            <?= $escape($student['student_name']) ?>:
                            <?= $completedCount ?> of <?= $milestoneTotal ?> completed
                        </summary>

                        <div class="disclosure__body">
                            <?php if (empty($studentMilestones)): ?>
                                <p class="muted">No published milestones have been assigned to this project yet.</p>
                            <?php else: ?>
                                <ul class="item-list">
                                    <?php foreach ($studentMilestones as $milestone): ?>
                                        <?php
                                        $milestoneStatus = $milestone['milestone_status'] ?? 'PENDING';
                                        $dueTimestamp = !empty($milestone['due_date'])
                                            ? strtotime($milestone['due_date'])
                                            : false;
                                        $isOverdue = $dueTimestamp !== false
                                            && $dueTimestamp < time()
                                            && $milestoneStatus !== 'COMPLETED';
                                        $milestoneStatusLabel = ucwords(strtolower(str_replace('_', ' ', $milestoneStatus)));
                                        $statusClass = $milestoneStatus === 'COMPLETED'
                                            ? 'badge--success'
                                            : ($milestoneStatus === 'IN_PROGRESS' ? 'badge--info' : 'badge--neutral');
                                        ?>
                                        <li class="item-row">
                                            <span>
                                                <strong><?= $escape($milestone['title']) ?></strong>
                                                <span class="cell-sub">
                                                    <?php if ($dueTimestamp !== false): ?>
                                                        Due <?= date('j M Y', $dueTimestamp) ?>
                                                    <?php else: ?>
                                                        No due date
                                                    <?php endif; ?>
                                                    <?php if (($milestone['deadline_type'] ?? '') === 'HARD'): ?>
                                                        · Hard deadline
                                                    <?php endif; ?>
                                                    <?php if ((int) ($milestone['is_mandatory'] ?? 0) === 0): ?>
                                                        · Optional
                                                    <?php endif; ?>
                                                </span>
                                            </span>

                                            <span class="cluster">
                                                <span class="badge <?= $escape($statusClass) ?>">
                                                    <?= $escape($milestoneStatusLabel) ?>
                                                </span>
                                                <?php if ($isOverdue): ?>
                                                    <span class="badge badge--danger">Overdue</span>
                                                <?php endif; ?>
                                            </span>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>

                            <p class="mt-4 mb-0">
                                <a href="<?= BASE_URL ?>/supervisor/reviews?student=<?= (int) $student['student_id'] ?>">
                                    Review this student's progress
                                </a>
                            </p>
                        </div>
                    </details>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

<?php else: ?>

    <section class="card">
        <h2>No active research period</h2>
        <p class="muted">The My Students list will be available when a coordinator activates a research period.</p>
    </section>

<?php endif; ?>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('student-search');
        const statusFilter = document.getElementById('status-filter');
        const rows = Array.from(document.querySelectorAll('.student-row'));
        const noResults = document.getElementById('no-filter-results');
        const resultCount = document.getElementById('student-result-count');

        if (!searchInput || !statusFilter) {
            return;
        }

        function filterStudents() {
            const query = searchInput.value.trim().toLowerCase();
            const selectedStatus = statusFilter.value;
            let visibleCount = 0;

            rows.forEach(function(row) {
                const matchesSearch = row.dataset.search.includes(query);
                const matchesStatus = !selectedStatus || row.dataset.status === selectedStatus;
                const visible = matchesSearch && matchesStatus;

                row.hidden = !visible;

                if (visible) {
                    visibleCount++;
                }
            });

            if (noResults) {
                noResults.hidden = visibleCount !== 0;
            }

            if (resultCount) {
                resultCount.textContent = 'Showing ' + visibleCount +
                    ' of ' + rows.length + ' student' + (rows.length === 1 ? '' : 's') + '.';
            }
        }

        searchInput.addEventListener('input', filterStudents);
        statusFilter.addEventListener('change', filterStudents);
    });
</script>

<?php
require_once __DIR__ . '/../layouts/supervisor-footer.php';
?>