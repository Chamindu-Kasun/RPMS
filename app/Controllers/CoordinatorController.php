<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Session;
use App\Core\Csrf;
use PDO;
use PDOException;
use DateTime;
use DateTimeImmutable;

class CoordinatorController
{
    /** Allowed research-period length, in months. */
    public const MIN_PERIOD_MONTHS = 1;
    public const MAX_PERIOD_MONTHS = 24;
    private $db;

    public function __construct()
    {
        if (!Auth::check() || $_SESSION['role'] !== 'COORDINATOR') {
            header('Location: ' . BASE_URL . '/login');
            exit;
        }

        // Setup DB connection once for all methods
        $config = require __DIR__ . '/../../config/config.php';
        $this->db = \App\Core\Database::connection($config['db']);
    }








    public function dashboard(): void
    {
        // Active academic period
        $activePeriod = $this->getActiveResearchPeriod();

        $periodId = (int) ($activePeriod['period_id'] ?? 0);

        // Default dashboard data
        $studentOverview = [
            'eligible_students' => 0,
            'ineligible_students' => 0,
            'confirmed_students' => 0,
            'not_confirmed_students' => 0,
        ];

        $supervisorAllocations = [];

        $lifecycleStages = [];

        $lifecycleSummary = [
            'current_stage' => null,
            'next_deadline' => null,
            'days_remaining' => null,
            'overdue_activities' => 0,
            'today' => date('Y-m-d'),
            'period_progress' => 0,
        ];

        $gantt = [
            'start_date' => null,
            'end_date' => null,
            'total_days' => 0,
            'today_position' => null,
            'today_visible' => false,
        ];

        $milestoneCompletion = [];

        // Load data only when an active period exists
        if ($periodId > 0) {

            $studentOverview = $this->getStudentOverview($periodId);

            $supervisorAllocations = $this->getSupervisorAllocations($periodId);

            $lifecycleData = $this->getLifecycleDashboardData($activePeriod);

            $lifecycleStages = $lifecycleData['stages'];
            $lifecycleSummary = $lifecycleData['summary'];
            $gantt = $lifecycleData['gantt'];
            $milestoneCompletion = $this->getMilestoneCompletion($periodId);
            $researchStageCompletion = $this->getResearchStageCompletion($periodId);
        }

        // Display dashboard
        require_once __DIR__ . '/../Views/coordinator/dashboard.php';
    }



    private function getResearchStageCompletion(int $periodId): array
    {
        $researchStageCompletion = [];

        if ($periodId <= 0) {
            return $researchStageCompletion;
        }

        // 1. Retrieve research stages dynamically.
        // Only HARD deadlines are considered research stages.
        $stageStmt = $this->db->prepare("
        SELECT
            sd.standard_deadline_id,
            sm.title,
            sm.description,
            sd.display_order,
            sd.schedule_percent
        FROM standard_deadlines sd
        INNER JOIN standard_milestones sm
            ON sm.standard_milestone_id = sd.standard_milestone_id
        WHERE sd.deadline_type = 'HARD'
          AND sm.is_active = 1
        ORDER BY sd.display_order ASC
    ");

        $stageStmt->execute();

        $researchStages = $stageStmt->fetchAll(PDO::FETCH_ASSOC);

        if (empty($researchStages)) {
            return $researchStageCompletion;
        }

        // 2. Retrieve participating students and their projects.
        $stmt = $this->db->prepare("
        SELECT
            p.project_id,
            p.title AS project_title,

            s.user_id AS student_id,
            s.registration_no,
            s.full_name AS student_name,

            p.supervisor_id,
            sup.full_name AS supervisor_name

        FROM projects p

        INNER JOIN users s
            ON s.user_id = p.student_id

        LEFT JOIN users sup
            ON sup.user_id = p.supervisor_id

        INNER JOIN research_period_users rpu
            ON rpu.period_id = p.period_id
            AND rpu.user_id = p.student_id

        WHERE p.period_id = :period_id
          AND p.is_deleted = 0
          AND rpu.role = 'STUDENT'
          AND rpu.is_active = 1
          AND rpu.is_eligible = 1
          AND s.is_active = 1

        ORDER BY s.registration_no ASC
    ");

        $stmt->execute([
            'period_id' => $periodId
        ]);

        $participatingProjects = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // 3. Retrieve project stage-completion records.
        $completionStmt = $this->db->prepare("
        SELECT
            psc.project_id,
            psc.standard_deadline_id,
            psc.status,
            psc.completed_at

        FROM project_stage_completions psc

        INNER JOIN projects p
            ON p.project_id = psc.project_id

        WHERE p.period_id = :period_id
          AND p.is_deleted = 0
    ");

        $completionStmt->execute([
            'period_id' => $periodId
        ]);

        $completionRecords = $completionStmt->fetchAll(PDO::FETCH_ASSOC);

        // 4. Index completion records by project and research stage.
        $completionMap = [];

        foreach ($completionRecords as $record) {
            $projectId = (int) $record['project_id'];
            $stageId = (int) $record['standard_deadline_id'];

            $completionMap[$projectId][$stageId] = $record;
        }

        // 5. Calculate completion statistics for each research stage.
        foreach ($researchStages as $stage) {

            $stageId = (int) $stage['standard_deadline_id'];

            $completedCount = 0;
            $notCompletedCount = 0;

            $outstandingStudents = [];
            $supervisorCounts = [];

            foreach ($participatingProjects as $project) {

                $projectId = (int) $project['project_id'];

                $completion = $completionMap[$projectId][$stageId] ?? null;

                // If no completion record exists, consider the stage NOT_STARTED.
                $status = $completion['status'] ?? 'NOT_STARTED';

                if ($status === 'COMPLETED') {

                    $completedCount++;

                } else {

                    $notCompletedCount++;

                    $outstandingStudents[] = [
                        'project_id' => $projectId,
                        'registration_no' => $project['registration_no'],
                        'student_name' => $project['student_name'],
                        'project_title' => $project['project_title'],
                        'supervisor_id' => $project['supervisor_id'],
                        'supervisor_name' => $project['supervisor_name'] ?: 'Not Assigned',
                        'status' => $status,
                    ];

                    // Group outstanding students by supervisor.
                    $supervisorId = $project['supervisor_id'] !== null
                        ? (int) $project['supervisor_id']
                        : 0;

                    $supervisorName = $project['supervisor_name']
                        ?: 'Not Assigned';

                    if (!isset($supervisorCounts[$supervisorId])) {
                        $supervisorCounts[$supervisorId] = [
                            'supervisor_id' => $supervisorId,
                            'supervisor_name' => $supervisorName,
                            'outstanding_count' => 0,
                        ];
                    }

                    $supervisorCounts[$supervisorId]['outstanding_count']++;
                }
            }

            // 6. Calculate completion percentage.
            $participatingCount = count($participatingProjects);

            $completionPercentage = $participatingCount > 0
                ? round(($completedCount / $participatingCount) * 100, 1)
                : 0;

            // 7. Sort supervisors by outstanding student count.
            $supervisorCounts = array_values($supervisorCounts);

            usort(
                $supervisorCounts,
                static function ($a, $b) {
                    return $b['outstanding_count']
                        <=> $a['outstanding_count'];
                }
            );

            // 8. Prepare research stage result.
            $researchStageCompletion[] = [
                'standard_deadline_id' => $stageId,
                'title' => $stage['title'],
                'description' => $stage['description'],
                'display_order' => (int) $stage['display_order'],
                'schedule_percent' => $stage['schedule_percent'] !== null
                    ? (float) $stage['schedule_percent']
                    : null,

                'completed_count' => $completedCount,
                'not_completed_count' => $notCompletedCount,
                'completion_percentage' => $completionPercentage,

                'outstanding_students' => $outstandingStudents,
                'supervisor_outstanding' => $supervisorCounts,
            ];
        }

        return $researchStageCompletion;
    }




    /**
     * Get milestone completion statistics and outstanding students
     * grouped by milestone and supervisor.
     */
    private function getMilestoneCompletion(int $periodId): array
    {
        $milestoneCompletion = [];

        // -------------------------------------------------
        // 1. Get completion totals for published milestones
        // -------------------------------------------------

        $completionStmt = $this->db->prepare("
        SELECT
            m.milestone_id,
            m.title,
            m.description,
            m.due_date,
            m.evaluator,

            COUNT(DISTINCT p.project_id) AS total_students,

            COUNT(DISTINCT CASE
                WHEN pm.status = 'COMPLETED'
                THEN p.project_id
            END) AS completed_students,

            COUNT(DISTINCT CASE
                WHEN pm.status = 'IN_PROGRESS'
                THEN p.project_id
            END) AS in_progress_students,

            COUNT(DISTINCT CASE
                WHEN pm.status IS NULL
                  OR pm.status <> 'COMPLETED'
                THEN p.project_id
            END) AS not_completed_students,

            COUNT(DISTINCT CASE
                WHEN (pm.status IS NULL OR pm.status <> 'COMPLETED')
                 AND m.due_date < CURDATE()
                THEN p.project_id
            END) AS overdue_students

        FROM milestones m

        INNER JOIN projects p
            ON p.period_id = m.period_id
           AND p.is_deleted = 0

        INNER JOIN research_period_users rpu
            ON rpu.user_id = p.student_id
           AND rpu.period_id = p.period_id
           AND rpu.role = 'STUDENT'
           AND rpu.is_active = 1
           AND rpu.is_eligible = 1

        INNER JOIN users s
            ON s.user_id = p.student_id
           AND s.is_active = 1

        LEFT JOIN project_milestones pm
            ON pm.project_id = p.project_id
           AND pm.milestone_id = m.milestone_id

        WHERE m.period_id = :period_id
          AND m.status = 'PUBLISHED'

        GROUP BY
            m.milestone_id,
            m.title,
            m.description,
            m.due_date,
            m.evaluator

        ORDER BY m.due_date ASC, m.title ASC
    ");

        $completionStmt->execute([
            'period_id' => $periodId
        ]);

        $completionRows = $completionStmt->fetchAll(PDO::FETCH_ASSOC);


        // -------------------------------------------------
        // 2. Prepare milestone completion data
        // -------------------------------------------------

        foreach ($completionRows as $row) {

            $milestoneId = (int) $row['milestone_id'];

            $total = (int) $row['total_students'];
            $completed = (int) $row['completed_students'];

            $percentage = $total > 0
                ? round(($completed / $total) * 100, 1)
                : 0;

            $milestoneCompletion[$milestoneId] = [
                'milestone_id' => $milestoneId,
                'title' => $row['title'],
                'description' => $row['description'],
                'due_date' => $row['due_date'],
                'evaluator' => $row['evaluator'],

                'total_students' => $total,
                'completed_students' => $completed,
                'not_completed_students' => (int) $row['not_completed_students'],
                'in_progress_students' => (int) $row['in_progress_students'],
                'overdue_students' => (int) $row['overdue_students'],

                'completion_percentage' => $percentage,

                'outstanding_students' => [],
                'supervisor_summary' => []
            ];
        }


        // No published milestones: nothing further to retrieve.
        if (empty($milestoneCompletion)) {
            return [];
        }


        // -------------------------------------------------
        // 3. Get students who have not completed milestones
        // -------------------------------------------------

        $outstandingStmt = $this->db->prepare("
        SELECT
            m.milestone_id,
            m.title AS milestone_title,
            m.due_date,

            p.project_id,
            p.title AS project_title,

            s.user_id AS student_id,
            s.full_name AS student_name,
            s.registration_no,

            sup.user_id AS supervisor_id,
            sup.full_name AS supervisor_name,

            COALESCE(pm.status, 'NOT_STARTED') AS milestone_status

        FROM milestones m

        INNER JOIN projects p
            ON p.period_id = m.period_id
           AND p.is_deleted = 0

        INNER JOIN research_period_users rpu
            ON rpu.user_id = p.student_id
           AND rpu.period_id = p.period_id
           AND rpu.role = 'STUDENT'
           AND rpu.is_active = 1
           AND rpu.is_eligible = 1

        INNER JOIN users s
            ON s.user_id = p.student_id
           AND s.is_active = 1

        LEFT JOIN users sup
            ON sup.user_id = p.supervisor_id

        LEFT JOIN project_milestones pm
            ON pm.project_id = p.project_id
           AND pm.milestone_id = m.milestone_id

        WHERE m.period_id = :period_id
          AND m.status = 'PUBLISHED'
          AND (
              pm.status IS NULL
              OR pm.status <> 'COMPLETED'
          )

        ORDER BY
            m.due_date ASC,
            sup.full_name ASC,
            s.full_name ASC
    ");

        $outstandingStmt->execute([
            'period_id' => $periodId
        ]);

        $outstandingRows = $outstandingStmt->fetchAll(PDO::FETCH_ASSOC);


        // -------------------------------------------------
        // 4. Group outstanding students by milestone
        //    and supervisor
        // -------------------------------------------------

        foreach ($outstandingRows as $row) {

            $milestoneId = (int) $row['milestone_id'];

            if (!isset($milestoneCompletion[$milestoneId])) {
                continue;
            }

            $supervisorId = $row['supervisor_id'] !== null
                ? (int) $row['supervisor_id']
                : 0;

            $supervisorName = $row['supervisor_name']
                ?: 'Not Assigned';

            // Student details
            $milestoneCompletion[$milestoneId]['outstanding_students'][] = [
                'student_id' => (int) $row['student_id'],
                'student_name' => $row['student_name'],
                'registration_no' => $row['registration_no'],
                'project_title' => $row['project_title'],
                'supervisor_id' => $supervisorId,
                'supervisor_name' => $supervisorName,
                'status' => $row['milestone_status'],
                'due_date' => $row['due_date']
            ];

            // Initialise supervisor summary
            if (
                !isset(
                $milestoneCompletion[$milestoneId]['supervisor_summary'][$supervisorId]
            )
            ) {
                $milestoneCompletion[$milestoneId]['supervisor_summary'][$supervisorId] = [
                    'supervisor_id' => $supervisorId,
                    'supervisor_name' => $supervisorName,
                    'not_completed_count' => 0
                ];
            }

            // Increment outstanding student count
            $milestoneCompletion[$milestoneId]
            ['supervisor_summary'][$supervisorId]
            ['not_completed_count']++;
        }


        // -------------------------------------------------
        // 5. Sort supervisor summaries by outstanding count
        // -------------------------------------------------

        foreach ($milestoneCompletion as &$milestone) {

            $milestone['supervisor_summary'] = array_values(
                $milestone['supervisor_summary']
            );

            usort(
                $milestone['supervisor_summary'],
                static function ($a, $b) {
                    return $b['not_completed_count']
                        <=> $a['not_completed_count'];
                }
            );
        }

        unset($milestone);

        return $milestoneCompletion;
    }



    private function getActiveResearchPeriod(): ?array
    {
        $stmt = $this->db->query("
        SELECT
            period_id,
            name,
            start_date,
            end_date
        FROM research_periods
        WHERE is_active = 1
        LIMIT 1
    ");

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }


    private function getStudentOverview(int $periodId): array
    {
        $stmt = $this->db->prepare("
        SELECT
            COUNT(DISTINCT CASE
                WHEN rpu.is_eligible = 1
                THEN rpu.user_id
            END) AS eligible_students,

            COUNT(DISTINCT CASE
                WHEN rpu.is_eligible = 0
                THEN rpu.user_id
            END) AS ineligible_students,

            COUNT(DISTINCT CASE
                WHEN rpu.is_eligible = 1
                 AND p.supervisor_id IS NOT NULL
                 AND p.status IN (
                    'SUPERVISOR_ASSIGNED',
                    'PROPOSAL_SUBMITTED',
                    'REVISION_REQUIRED',
                    'IN_PROGRESS',
                    'FINAL_SUBMITTED',
                    'COMPLETED'
                 )
                THEN rpu.user_id
            END) AS confirmed_students

        FROM research_period_users rpu

        INNER JOIN users u
            ON u.user_id = rpu.user_id

        LEFT JOIN projects p
            ON p.student_id = rpu.user_id
           AND p.period_id = rpu.period_id
           AND p.is_deleted = 0

        WHERE rpu.period_id = :period_id
          AND rpu.role = 'STUDENT'
          AND rpu.is_active = 1
          AND u.is_active = 1
    ");

        $stmt->execute([
            'period_id' => $periodId
        ]);

        $result = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];

        $eligible = (int) ($result['eligible_students'] ?? 0);
        $confirmed = (int) ($result['confirmed_students'] ?? 0);

        return [
            'eligible_students' => $eligible,
            'ineligible_students' => (int) ($result['ineligible_students'] ?? 0),
            'confirmed_students' => $confirmed,
            'not_confirmed_students' => max(0, $eligible - $confirmed),
        ];
    }


    private function getSupervisorAllocations(int $periodId): array
    {
        $stmt = $this->db->prepare("
        SELECT
            sup.user_id AS supervisor_id,
            sup.full_name AS supervisor_name,

            COALESCE(spp.max_slots, 0) AS max_slots,

            p.project_id,
            p.title AS project_title,
            p.status AS project_status,

            s.user_id AS student_id,
            s.full_name AS student_name,
            s.registration_no

        FROM research_period_users rpu

        INNER JOIN users sup
            ON sup.user_id = rpu.user_id

        LEFT JOIN supervisor_period_profiles spp
            ON spp.period_id = rpu.period_id
           AND spp.user_id = rpu.user_id

        LEFT JOIN projects p
            ON p.supervisor_id = sup.user_id
           AND p.period_id = rpu.period_id
           AND p.is_deleted = 0

        LEFT JOIN users s
            ON s.user_id = p.student_id

        WHERE rpu.period_id = :period_id
          AND rpu.role = 'SUPERVISOR'
          AND rpu.is_active = 1
          AND sup.is_active = 1

        ORDER BY sup.full_name ASC, s.full_name ASC
    ");

        $stmt->execute([
            'period_id' => $periodId
        ]);

        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $supervisors = [];

        foreach ($rows as $row) {

            $supervisorId = (int) $row['supervisor_id'];

            if (!isset($supervisors[$supervisorId])) {

                $supervisors[$supervisorId] = [
                    'supervisor_id' => $supervisorId,
                    'supervisor_name' => $row['supervisor_name'],
                    'max_slots' => (int) $row['max_slots'],
                    'allocated_count' => 0,
                    'students' => [],
                ];
            }

            if ($row['project_id'] !== null) {

                $supervisors[$supervisorId]['students'][] = [
                    'project_id' => (int) $row['project_id'],
                    'student_id' => (int) $row['student_id'],
                    'student_name' => $row['student_name'],
                    'registration_no' => $row['registration_no'],
                    'project_title' => $row['project_title'],
                    'project_status' => $row['project_status'],
                ];

                $supervisors[$supervisorId]['allocated_count']++;
            }
        }

        return array_values($supervisors);
    }




    /**
     * Retrieve research stage definitions.
     */
    private function getLifecycleDefinitions(): array
    {
        $stmt = $this->db->prepare("
        SELECT
            sd.standard_deadline_id,
            sm.title,
            sm.description,
            sd.display_order,
            sd.schedule_percent
        FROM standard_deadlines sd
        INNER JOIN standard_milestones sm
            ON sm.standard_milestone_id = sd.standard_milestone_id
        WHERE sd.deadline_type = 'HARD'
          AND sm.is_active = 1
        ORDER BY sd.display_order ASC
    ");

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    /**
     * Retrieve published deadlines and milestones for a research period.
     *
     */
    private function getPublishedScheduleItems(int $periodId): array
    {
        // The current schema stores all period-specific schedule entries in milestones.
        // A row is treated as a deadline when its standard milestone is referenced
        // by standard_deadlines; the milestone_id remains the canonical schedule ID.
        $stmt = $this->db->prepare("
            SELECT
                m.milestone_id AS schedule_id,
                sd.standard_deadline_id,
                m.title,
                m.description,
                DATE(m.due_date) AS due_date,
                CASE WHEN sd.standard_deadline_id IS NOT NULL
                     THEN 'DEADLINE' ELSE 'MILESTONE' END AS source_type
            FROM milestones m
            LEFT JOIN standard_deadlines sd
                ON sd.standard_milestone_id = m.standard_milestone_id
            WHERE m.period_id = ?
              AND m.status = 'PUBLISHED'
              AND m.due_date IS NOT NULL
            ORDER BY m.due_date ASC, m.milestone_id ASC
        ");
        $stmt->execute([$periodId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    /**
     * Prepare lifecycle dashboard data for the active research period.
     *
     * Includes:
     * - Academic period progress
     * - Gantt chart configuration
     * - Research stage schedule
     * - Next published activity
     * - Overdue published activities
     * - Current programme stage
     */
    private function getLifecycleDashboardData(array $activePeriod): array
    {
        $today = new \DateTimeImmutable('today');

        $periodStart = new \DateTimeImmutable(
            $activePeriod['start_date']
        );

        $periodEnd = new \DateTimeImmutable(
            $activePeriod['end_date']
        );

        // Calculate total academic period duration.
        $totalDays = max(
            1,
            (int) $periodStart->diff($periodEnd)->days + 1
        );

        $denominator = max(1, $totalDays - 1);

        // Keep today's date within the academic period.
        if ($today < $periodStart) {
            $boundedToday = $periodStart;
        } elseif ($today > $periodEnd) {
            $boundedToday = $periodEnd;
        } else {
            $boundedToday = $today;
        }

        // Calculate elapsed academic period days.
        $elapsedDays = (int) $periodStart
            ->diff($boundedToday)
            ->days;

        // Calculate academic period progress percentage.
        $periodProgress = (int) round(
            ($elapsedDays / $denominator) * 100
        );

        // Gantt chart configuration.
        $gantt = [
            'start_date' => $periodStart->format('Y-m-d'),
            'end_date' => $periodEnd->format('Y-m-d'),
            'total_days' => $totalDays,

            'today_position' => round(
                ($elapsedDays / $denominator) * 100,
                2
            ),

            'today_visible' => (
                $today >= $periodStart &&
                $today <= $periodEnd
            ),
        ];

        // Retrieve published deadlines and milestones.
        $scheduleItems = $this->getPublishedScheduleItems(
            (int) $activePeriod['period_id']
        );

        // Retrieve research stages dynamically.
        $definitions = $this->getLifecycleDefinitions();

        // Build research lifecycle stages.
        $stages = $this->buildLifecycleStages(
            $definitions,
            $scheduleItems,
            $periodStart,
            $today,
            $denominator
        );

        // Find the next published activity.
        $nextDeadline = null;
        $daysRemaining = null;

        foreach ($scheduleItems as $item) {

            $eventDate = new \DateTimeImmutable(
                $item['due_date']
            );

            if ($eventDate >= $today) {

                $nextDeadline = [
                    'title' => $item['title'],
                    'due_date' => $eventDate->format('Y-m-d'),
                    'source_type' => $item['source_type'],
                ];

                $daysRemaining = (int) $today
                    ->diff($eventDate)
                    ->days;

                break;
            }
        }

        // Count overdue published activities.
        $overdueActivities = 0;

        foreach ($scheduleItems as $item) {

            $eventDate = new \DateTimeImmutable(
                $item['due_date']
            );

            if ($eventDate < $today) {
                $overdueActivities++;
            }
        }

        // Identify the current programme stage.
        $currentStage = null;

        foreach ($stages as $stage) {

            if ($stage['status'] === 'CURRENT') {

                $currentStage = $stage['title'];

                break;
            }
        }

        // Prepare dashboard summary.
        $summary = [
            'current_stage' => $currentStage,
            'next_deadline' => $nextDeadline,
            'days_remaining' => $daysRemaining,
            'overdue_activities' => $overdueActivities,
            'today' => $today->format('Y-m-d'),
            'period_progress' => $periodProgress,
        ];

        return [
            'stages' => $stages,
            'summary' => $summary,
            'gantt' => $gantt,
        ];
    }


    /**
     * Build research lifecycle stages.
     *
     * Each stage is matched with its published deadline using
     * standard_deadline_id.
     *
     */
    private function buildLifecycleStages(
        array $definitions,
        array $scheduleItems,
        \DateTimeImmutable $periodStart,
        \DateTimeImmutable $today,
        int $denominator
    ): array {

        $stages = [];

        foreach ($definitions as $definition) {

            $standardDeadlineId = (int) $definition['standard_deadline_id'];

            $events = [];

            // Match published deadlines to the current research stage.
            foreach ($scheduleItems as $item) {

                if (
                    $item['source_type'] === 'DEADLINE' &&
                    $item['standard_deadline_id'] !== null &&
                    (int) $item['standard_deadline_id'] === $standardDeadlineId
                ) {
                    $events[] = $item;
                }
            }

            // Default stage values.
            $startDate = null;
            $endDate = null;

            $startPosition = null;
            $endPosition = null;

            $status = 'UNSCHEDULED';
            $statusLabel = 'Schedule Not Published';

            if (!empty($events)) {

                // Events are sorted by due date.
                $startDate = new \DateTimeImmutable(
                    $events[0]['due_date']
                );

                $lastEvent = end($events);

                $endDate = new \DateTimeImmutable(
                    $lastEvent['due_date']
                );

                // Calculate Gantt chart positions.
                $startPosition = $this->getGanttPosition(
                    $periodStart,
                    $startDate,
                    $denominator
                );

                $endPosition = $this->getGanttPosition(
                    $periodStart,
                    $endDate,
                    $denominator
                );

                // Determine programme schedule status.
                if ($today > $endDate) {

                    $status = 'PASSED';
                    $statusLabel = 'Deadline Passed';

                } elseif ($today < $startDate) {

                    $status = 'UPCOMING';
                    $statusLabel = 'Future Scheduled Activity';

                } else {

                    $status = 'CURRENT';
                    $statusLabel = 'Current Programme Stage';
                }
            }

            // Calculate individual activity positions and statuses.
            foreach ($events as &$event) {

                $eventDate = new \DateTimeImmutable(
                    $event['due_date']
                );

                $event['position'] = $this->getGanttPosition(
                    $periodStart,
                    $eventDate,
                    $denominator
                );

                if ($eventDate < $today) {

                    $event['status'] = 'PASSED';

                } elseif ($eventDate > $today) {

                    $event['status'] = 'UPCOMING';

                } else {

                    $event['status'] = 'CURRENT';
                }
            }

            unset($event);

            // Prepare stage information.
            $stages[] = [
                'standard_deadline_id' => $standardDeadlineId,

                'title' => $definition['title'],
                'description' => $definition['description'],

                'display_order' => (int) $definition['display_order'],

                'schedule_percent' => $definition['schedule_percent'] !== null
                    ? (float) $definition['schedule_percent']
                    : null,

                'start_date' => $startDate?->format('Y-m-d'),
                'end_date' => $endDate?->format('Y-m-d'),

                'start_position' => $startPosition,
                'end_position' => $endPosition,

                'status' => $status,
                'status_label' => $statusLabel,

                'events' => $events,
            ];
        }

        return $stages;
    }


    /**
     * Calculate the horizontal position of a date on the Gantt chart.
     */
    private function getGanttPosition(
        \DateTimeImmutable $periodStart,
        \DateTimeImmutable $date,
        int $denominator
    ): float {

        $offset = (int) $periodStart
            ->diff($date)
            ->format('%r%a');

        $position = ($offset / $denominator) * 100;

        return round(
            min(100, max(0, $position)),
            2
        );
    }

    /**
     * Historical coordinator dashboard.
     * Place this method inside CoordinatorController, before its final closing brace.
     */
    public function dashboardPast(): void
    {
        $today = date('Y-m-d');

        // Only periods that have ended are eligible for historical analysis.
        $periodStmt = $this->db->prepare("
        SELECT period_id, name, start_date, end_date
        FROM research_periods
        WHERE is_active = 0 AND end_date < :today
        ORDER BY end_date DESC
    ");
        $periodStmt->execute(['today' => $today]);
        $pastPeriods = $periodStmt->fetchAll(PDO::FETCH_ASSOC);

        $availableIds = array_map(static fn($row) => (int) $row['period_id'], $pastPeriods);
        $requestedId = filter_input(INPUT_GET, 'period_id', FILTER_VALIDATE_INT);
        $periodId = ($requestedId && in_array((int) $requestedId, $availableIds, true))
            ? (int) $requestedId
            : (int) ($availableIds[0] ?? 0);

        $selectedPeriod = null;
        foreach ($pastPeriods as $period) {
            if ((int) $period['period_id'] === $periodId) {
                $selectedPeriod = $period;
                break;
            }
        }

        $historicalStats = [
            'eligible_students' => 0,
            'registered_students' => 0,
            'registered_projects' => 0,
            'completed_projects' => 0,
            'passed_projects' => 0,
            'failed_projects' => 0,
            'withdrawn_projects' => 0,
            'incomplete_projects' => 0,
            'unrecorded_results' => 0,
            'average_mark' => null,
            'completion_rate' => 0,
            'pass_rate' => 0,
            'on_time_submissions' => 0,
            'late_submissions' => 0,
            'submission_count' => 0,
        ];
        $outcomeDistribution = [];
        $yearComparison = [];
        $milestoneAnalysis = [];
        $submissionAnalysis = ['total' => 0, 'on_time' => 0, 'late' => 0, 'late_rate' => 0, 'approved' => 0, 'revision_requested' => 0];
        $supervisorAnalysis = [];
        $studentPerformance = [];
        $attentionStudents = [];
        $historicalInsights = [];

        if ($periodId > 0) {
            // Cohort denominator: eligible students registered for this research period.
            $stmt = $this->db->prepare("
            SELECT COUNT(DISTINCT rpu.user_id)
            FROM research_period_users rpu
            INNER JOIN users u ON u.user_id = rpu.user_id
            WHERE rpu.period_id = :period_id
              AND rpu.role = 'STUDENT'
              AND rpu.is_eligible = 1
        ");
            $stmt->execute(['period_id' => $periodId]);
            $historicalStats['eligible_students'] = (int) $stmt->fetchColumn();

            // Project and outcome totals are aggregated separately to avoid join multiplication.
            $stmt = $this->db->prepare("
            SELECT
                COUNT(*) AS registered_projects,
                COUNT(DISTINCT p.student_id) AS registered_students,
                SUM(p.status = 'COMPLETED') AS completed_projects,
                SUM(pr.outcome = 'PASSED') AS passed_projects,
                SUM(pr.outcome = 'FAILED') AS failed_projects,
                SUM(pr.outcome = 'WITHDRAWN') AS withdrawn_projects,
                SUM(pr.outcome = 'INCOMPLETE') AS incomplete_projects,
                SUM(pr.project_id IS NULL) AS unrecorded_results,
                AVG(pr.final_mark) AS average_mark,
                COUNT(pr.project_id) AS projects_with_results
            FROM projects p
            LEFT JOIN project_results pr ON pr.project_id = p.project_id
            WHERE p.period_id = :period_id AND p.is_deleted = 0
        ");
            $stmt->execute(['period_id' => $periodId]);
            $totals = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
            foreach (['registered_projects', 'registered_students', 'completed_projects', 'passed_projects', 'failed_projects', 'withdrawn_projects', 'incomplete_projects', 'unrecorded_results'] as $key) {
                $historicalStats[$key] = (int) ($totals[$key] ?? 0);
            }
            $historicalStats['average_mark'] = $totals['average_mark'] !== null ? (float) $totals['average_mark'] : null;
            $outcomeCount = (int) $historicalStats['passed_projects'] + (int) $historicalStats['failed_projects'] + (int) $historicalStats['withdrawn_projects'] + (int) $historicalStats['incomplete_projects'];
            $historicalStats['completion_rate'] = $historicalStats['registered_projects'] > 0
                ? round($historicalStats['completed_projects'] / $historicalStats['registered_projects'] * 100, 1) : 0;
            $historicalStats['pass_rate'] = $outcomeCount > 0
                ? round($historicalStats['passed_projects'] / $outcomeCount * 100, 1) : 0;

            foreach ([
                'PASSED' => $historicalStats['passed_projects'],
                'FAILED' => $historicalStats['failed_projects'],
                'WITHDRAWN' => $historicalStats['withdrawn_projects'],
                'INCOMPLETE' => $historicalStats['incomplete_projects'],
            ] as $label => $value) {
                if ((int) $value > 0)
                    $outcomeDistribution[] = ['label' => $label, 'value' => (int) $value];
            }

            // Compare all completed years using identical definitions.
            $stmt = $this->db->prepare("
            SELECT rp.period_id, rp.name AS period_name,
                   COUNT(DISTINCT p.project_id) AS registered_projects,
                   SUM(p.status = 'COMPLETED') AS completed_projects,
                   SUM(pr.outcome = 'PASSED') AS passed_projects,
                   COUNT(pr.project_id) AS projects_with_results
            FROM research_periods rp
            LEFT JOIN projects p ON p.period_id = rp.period_id AND p.is_deleted = 0
            LEFT JOIN project_results pr ON pr.project_id = p.project_id
            WHERE rp.is_active = 0 AND rp.end_date < :today
            GROUP BY rp.period_id, rp.name, rp.end_date
            ORDER BY rp.end_date ASC
        ");
            $stmt->execute(['today' => $today]);
            foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
                $registered = (int) $row['registered_projects'];
                $withResults = (int) $row['projects_with_results'];
                $yearComparison[] = [
                    'period_name' => $row['period_name'],
                    'registered_projects' => $registered,
                    'pass_rate' => $withResults > 0 ? round((int) $row['passed_projects'] / $withResults * 100, 1) : 0,
                    'completion_rate' => $registered > 0 ? round((int) $row['completed_projects'] / $registered * 100, 1) : 0,
                ];
            }

            // Milestone rates use only explicitly tracked project_milestones rows.
            $stmt = $this->db->prepare("
            SELECT m.milestone_id, m.title AS milestone_name,
                   COUNT(pm.project_id) AS tracked,
                   SUM(pm.status = 'COMPLETED') AS completed,
                   SUM(pm.status = 'IN_PROGRESS') AS in_progress,
                   SUM(pm.status = 'PENDING') AS pending
            FROM milestones m
            INNER JOIN projects p ON p.period_id = m.period_id AND p.is_deleted = 0
            INNER JOIN project_milestones pm ON pm.project_id = p.project_id AND pm.milestone_id = m.milestone_id
            WHERE m.period_id = :period_id AND m.status = 'PUBLISHED'
            GROUP BY m.milestone_id, m.title
            ORDER BY m.due_date ASC, m.milestone_id ASC
        ");
            $stmt->execute(['period_id' => $periodId]);
            foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
                $tracked = (int) $row['tracked'];
                $completed = (int) $row['completed'];
                $milestoneAnalysis[] = [
                    'milestone_name' => $row['milestone_name'],
                    'tracked' => $tracked,
                    'completed' => $completed,
                    'in_progress' => (int) $row['in_progress'],
                    'pending' => (int) $row['pending'],
                    'completion_rate' => $tracked > 0 ? round($completed / $tracked * 100, 1) : 0,
                ];
            }

            // Count distinct submission records; punctuality is measured at submitted-version level.
            $stmt = $this->db->prepare("
            SELECT COUNT(DISTINCT s.submission_id) AS total,
                   SUM(CASE WHEN sv.submitted_at IS NOT NULL AND sv.is_late = 0 THEN 1 ELSE 0 END) AS on_time,
                   SUM(CASE WHEN sv.submitted_at IS NOT NULL AND sv.is_late = 1 THEN 1 ELSE 0 END) AS late,
                   SUM(s.status = 'APPROVED') AS approved,
                   SUM(s.status = 'REVISION_REQUESTED') AS revision_requested
            FROM projects p
            INNER JOIN submissions s ON s.project_id = p.project_id
            LEFT JOIN submission_versions sv ON sv.submission_id = s.submission_id
            WHERE p.period_id = :period_id AND p.is_deleted = 0
        ");
            $stmt->execute(['period_id' => $periodId]);
            $submissionRow = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
            $submissionAnalysis['total'] = (int) ($submissionRow['total'] ?? 0);
            $submissionAnalysis['on_time'] = (int) ($submissionRow['on_time'] ?? 0);
            $submissionAnalysis['late'] = (int) ($submissionRow['late'] ?? 0);
            $submissionAnalysis['approved'] = (int) ($submissionRow['approved'] ?? 0);
            $submissionAnalysis['revision_requested'] = (int) ($submissionRow['revision_requested'] ?? 0);
            $submittedVersions = $submissionAnalysis['on_time'] + $submissionAnalysis['late'];
            $submissionAnalysis['late_rate'] = $submittedVersions > 0 ? round($submissionAnalysis['late'] / $submittedVersions * 100, 1) : 0;
            $historicalStats['submission_count'] = $submissionAnalysis['total'];
            $historicalStats['on_time_submissions'] = $submissionAnalysis['on_time'];
            $historicalStats['late_submissions'] = $submissionAnalysis['late'];

            // Supervisor outcomes. Unassigned projects are excluded from named supervisor rows.
            $stmt = $this->db->prepare("
            SELECT u.full_name AS supervisor_name,
                   COUNT(p.project_id) AS allocated,
                   SUM(pr.outcome = 'PASSED') AS passed,
                   SUM(pr.outcome = 'FAILED') AS failed,
                   SUM(pr.outcome = 'WITHDRAWN') AS withdrawn,
                   AVG(pr.final_mark) AS average_mark,
                   SUM(pr.outcome IS NOT NULL) AS projects_with_results
            FROM projects p
            INNER JOIN users u ON u.user_id = p.supervisor_id
            LEFT JOIN project_results pr ON pr.project_id = p.project_id
            WHERE p.period_id = :period_id AND p.is_deleted = 0
            GROUP BY u.user_id, u.full_name
            ORDER BY allocated DESC, u.full_name ASC
        ");
            $stmt->execute(['period_id' => $periodId]);
            foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
                $denominator = (int) $row['projects_with_results'];
                $supervisorAnalysis[] = [
                    'supervisor_name' => $row['supervisor_name'],
                    'allocated' => (int) $row['allocated'],
                    'passed' => (int) $row['passed'],
                    'failed' => (int) $row['failed'],
                    'withdrawn' => (int) $row['withdrawn'],
                    'average_mark' => $row['average_mark'] !== null ? (float) $row['average_mark'] : null,
                    'pass_rate' => $denominator > 0 ? round((int) $row['passed'] / $denominator * 100, 1) : 0,
                ];
            }

            // Student-level register, one row per non-deleted project.
            $stmt = $this->db->prepare("
            SELECT p.project_id, u.full_name AS student_name, u.registration_no,
                   p.title AS project_title, p.status AS project_status,
                   COALESCE(sup.full_name, 'Not assigned') AS supervisor_name,
                   pr.outcome, pr.final_grade, pr.final_mark
            FROM projects p
            INNER JOIN users u ON u.user_id = p.student_id
            LEFT JOIN users sup ON sup.user_id = p.supervisor_id
            LEFT JOIN project_results pr ON pr.project_id = p.project_id
            WHERE p.period_id = :period_id AND p.is_deleted = 0
            ORDER BY u.full_name ASC
        ");
            $stmt->execute(['period_id' => $periodId]);
            $studentPerformance = $stmt->fetchAll(PDO::FETCH_ASSOC);

            foreach ($studentPerformance as $student) {
                $outcome = $student['outcome'] ?: 'NO RESULT';
                $reason = null;
                if ($outcome === 'FAILED')
                    $reason = 'Recorded failed outcome; review assessment feedback and support history.';
                elseif ($outcome === 'INCOMPLETE')
                    $reason = 'Research outcome recorded as incomplete.';
                elseif ($outcome === 'WITHDRAWN')
                    $reason = 'Project was withdrawn; review the recorded withdrawal context.';
                elseif ($outcome === 'NO RESULT')
                    $reason = 'No final outcome is recorded for this project.';
                if ($reason !== null) {
                    $attentionStudents[] = [
                        'student_name' => $student['student_name'],
                        'registration_no' => $student['registration_no'],
                        'project_title' => $student['project_title'],
                        'supervisor_name' => $student['supervisor_name'],
                        'outcome' => $outcome,
                        'review_reason' => $reason,
                    ];
                }
            }

            // Evidence-led observations. Thresholds are descriptive prompts, not student grades.
            if ($historicalStats['registered_projects'] > 0) {
                if ($historicalStats['completion_rate'] < 70) {
                    $historicalInsights[] = ['type' => 'warning', 'title' => 'Low project completion', 'description' => 'Only ' . $historicalStats['completion_rate'] . '% of registered projects have COMPLETED status.', 'action' => 'Review project closure processes and identify where students stopped progressing.'];
                } else {
                    $historicalInsights[] = ['type' => 'positive', 'title' => 'Project completion', 'description' => $historicalStats['completion_rate'] . '% of registered projects reached COMPLETED status.', 'action' => 'Compare the milestone and supervision practices used in this cohort with other years.'];
                }
                if ($outcomeCount > 0 && $historicalStats['pass_rate'] < 60) {
                    $historicalInsights[] = ['type' => 'warning', 'title' => 'Pass rate needs attention', 'description' => 'The pass rate among recorded outcomes is ' . $historicalStats['pass_rate'] . '%.', 'action' => 'Review assessment feedback, proposal preparation and progress support.'];
                }
                if ($historicalStats['unrecorded_results'] > 0) {
                    $historicalInsights[] = ['type' => 'neutral', 'title' => 'Outcome coverage gap', 'description' => $historicalStats['unrecorded_results'] . ' registered projects have no result record.', 'action' => 'Confirm whether these projects are awaiting assessment or require result entry.'];
                }
            }
            if ($milestoneAnalysis) {
                usort($milestoneAnalysis, static fn($a, $b) => $a['completion_rate'] <=> $b['completion_rate']);
                $weakest = $milestoneAnalysis[0];
                $historicalInsights[] = ['type' => $weakest['completion_rate'] < 50 ? 'warning' : 'neutral', 'title' => 'Lowest-completion milestone', 'description' => $weakest['milestone_name'] . ' has a completion rate of ' . $weakest['completion_rate'] . '% across explicitly tracked projects.', 'action' => 'Review the milestone instructions, timing and student support available at this stage.'];
            } else {
                $historicalInsights[] = ['type' => 'neutral', 'title' => 'Milestone evidence is limited', 'description' => 'No published milestone has matching project_milestones tracking records for this cohort.', 'action' => 'Review historical milestone tracking coverage before drawing conclusions.'];
            }
            if ($submittedVersions > 0 && $submissionAnalysis['late_rate'] >= 25) {
                $historicalInsights[] = ['type' => 'warning', 'title' => 'Submission punctuality', 'description' => $submissionAnalysis['late_rate'] . '% of submitted versions were marked late.', 'action' => 'Review deadline scheduling, reminder practices and the stages with repeated late submissions.'];
            }
        }

        require __DIR__ . '/../Views/coordinator/dashboard-past.php';
    }


    public function projects()
    {
        // 1. Build the base query
        $sql = "
            SELECT p.*, s.full_name as student_name, sup.full_name as supervisor_name 
            FROM projects p 
            JOIN users s ON p.student_id = s.user_id 
            LEFT JOIN users sup ON p.supervisor_id = sup.user_id 
            WHERE p.is_deleted = 0
        ";
        $params = [];

        // 2. Apply Filters
        if (!empty($_GET['status'])) {
            $sql .= " AND p.status = ?";
            $params[] = $_GET['status'];
        }

        if (!empty($_GET['q'])) {
            $sql .= " AND (p.title LIKE ? OR s.full_name LIKE ? OR s.registration_no LIKE ?)";
            $searchTerm = '%' . $_GET['q'] . '%';
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }

        if (isset($_GET['supervisor_id']) && $_GET['supervisor_id'] === 'none') {
            $sql .= " AND p.supervisor_id IS NULL";
        } elseif (!empty($_GET['supervisor_id'])) {
            $sql .= " AND p.supervisor_id = ?";
            // FIX: cast to int for clarity/safety.
            $params[] = (int) $_GET['supervisor_id'];
        }

        // 3. Order
        $sql .= " ORDER BY p.created_at DESC";

        // 4. Execute
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $projects = $stmt->fetchAll();

        // 5. Fetch supervisors for the filter dropdown
        $stmtSup = $this->db->query("SELECT user_id, full_name FROM users WHERE role = 'SUPERVISOR' AND is_active = 1 ORDER BY full_name");
        $supervisors = $stmtSup->fetchAll();

        require_once __DIR__ . '/../Views/coordinator/projects.php';
    }

    public function projectDetail()
    {
        $projectId = (int) ($_GET['id'] ?? 0);

        if (!$projectId) {
            header('Location: ' . BASE_URL . '/coordinator/projects');
            exit;
        }

        // 1. Fetch project details
        $stmt = $this->db->prepare("
            SELECT p.*, 
                   s.full_name as student_name, s.registration_no as student_reg,
                   sup.full_name as supervisor_name
            FROM projects p
            JOIN users s ON p.student_id = s.user_id
            LEFT JOIN users sup ON p.supervisor_id = sup.user_id
            WHERE p.project_id = ? AND p.is_deleted = 0
        ");
        $stmt->execute([$projectId]);
        $project = $stmt->fetch();

        if (!$project) {
            header('Location: ' . BASE_URL . '/coordinator/projects');
            exit;
        }

        // 2. Fetch milestones for this project
        $stmt = $this->db->prepare("
            SELECT m.title, m.due_date, m.is_mandatory, m.evaluator, pm.status 
            FROM project_milestones pm
            JOIN milestones m ON pm.milestone_id = m.milestone_id
            WHERE pm.project_id = ?
            ORDER BY m.due_date ASC
        ");
        $stmt->execute([$projectId]);
        $milestones = $stmt->fetchAll();

        // 3. Fetch invitation history
        $stmt = $this->db->prepare("
            SELECT i.*, u.full_name as supervisor_name 
            FROM supervisor_invitations i
            JOIN users u ON i.supervisor_id = u.user_id
            WHERE i.project_id = ?
            ORDER BY i.sent_at DESC
        ");
        $stmt->execute([$projectId]);
        $invitations = $stmt->fetchAll();

        // 4. Load the view
        require_once __DIR__ . '/../Views/coordinator/project-detail.php';
    }

    public function users()
    {
        $redirectUrl = BASE_URL . '/coordinator/users';

        // -------------------------------------------------
        // HANDLE FORM SUBMISSIONS
        // -------------------------------------------------
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            if (!Csrf::verifyToken($_POST['csrf_token'] ?? '')) {
                Session::setFlash('error', 'Invalid session. Please try again.');
                header('Location: ' . $redirectUrl);
                exit;
            }

            $action = $_POST['action'] ?? 'create';
            $userId = (int) ($_POST['user_id'] ?? 0);

            try {

                // -----------------------------------------
                // DEACTIVATE GLOBAL USER ACCOUNT
                // -----------------------------------------
                if ($action === 'deactivate') {

                    if ($userId <= 0) {
                        throw new \RuntimeException('Invalid user selected.');
                    }

                    if ($userId === (int) $_SESSION['user_id']) {
                        throw new \RuntimeException('You cannot deactivate your own account.');
                    }

                    $stmt = $this->db->prepare("
                    UPDATE users
                    SET is_active = 0
                    WHERE user_id = ?
                ");
                    $stmt->execute([$userId]);

                    Session::setFlash('success', 'User account deactivated successfully.');
                    header('Location: ' . $redirectUrl);
                    exit;
                }

                // -----------------------------------------
                // REACTIVATE GLOBAL USER ACCOUNT
                // -----------------------------------------
                if ($action === 'reactivate') {

                    if ($userId <= 0) {
                        throw new \RuntimeException('Invalid user selected.');
                    }

                    $stmt = $this->db->prepare("
                    UPDATE users
                    SET is_active = 1
                    WHERE user_id = ?
                ");
                    $stmt->execute([$userId]);

                    Session::setFlash('success', 'User account reactivated successfully.');
                    header('Location: ' . $redirectUrl);
                    exit;
                }

                // -----------------------------------------
                // ASSIGN EXISTING USER TO ACTIVE PERIOD
                // -----------------------------------------
                if ($action === 'assign_period') {

                    if ($userId <= 0) {
                        throw new \RuntimeException('Invalid user selected.');
                    }

                    $this->db->beginTransaction();

                    // Get the active research period from the database.
                    $periodStmt = $this->db->query("
                    SELECT period_id, name
                    FROM research_periods
                    WHERE is_active = 1
                    LIMIT 1
                    FOR UPDATE
                ");

                    $activePeriod = $periodStmt->fetch(PDO::FETCH_ASSOC);

                    if (!$activePeriod) {
                        throw new \RuntimeException(
                            'There is no active research period. Activate a research period before assigning users.'
                        );
                    }

                    // Verify that the account exists and is not a coordinator.
                    $userStmt = $this->db->prepare("
                    SELECT user_id, role
                    FROM users
                    WHERE user_id = ?
                    LIMIT 1
                ");
                    $userStmt->execute([$userId]);
                    $user = $userStmt->fetch(PDO::FETCH_ASSOC);

                    if (!$user) {
                        throw new \RuntimeException('User account not found.');
                    }

                    if (!in_array($user['role'], ['STUDENT', 'SUPERVISOR'], true)) {
                        throw new \RuntimeException(
                            'Coordinators do not require research-period assignments.'
                        );
                    }

                    // Check whether an assignment already exists.
                    $assignmentStmt = $this->db->prepare("
                    SELECT is_active
                    FROM research_period_users
                    WHERE period_id = ?
                      AND user_id = ?
                    LIMIT 1
                ");
                    $assignmentStmt->execute([
                        $activePeriod['period_id'],
                        $userId
                    ]);

                    $existingAssignment = $assignmentStmt->fetch(PDO::FETCH_ASSOC);

                    if ($existingAssignment) {

                        if ((int) $existingAssignment['is_active'] === 1) {
                            throw new \RuntimeException(
                                'This user is already assigned to the active research period.'
                            );
                        }

                        // FIX: also sync the role when reactivating an existing
                        // historical assignment, in case users.role was corrected.
                        $updateStmt = $this->db->prepare("
                        UPDATE research_period_users
                        SET is_active = 1, role = ?
                        WHERE period_id = ?
                          AND user_id = ?
                    ");
                        $updateStmt->execute([
                            $user['role'],
                            $activePeriod['period_id'],
                            $userId
                        ]);

                        $message = 'Existing research-period assignment reactivated.';
                    } else {

                        // New period assignment.
                        $insertStmt = $this->db->prepare("
                        INSERT INTO research_period_users (
                            period_id,
                            user_id,
                            role,
                            is_eligible,
                            is_active
                        )
                        VALUES (?, ?, ?, 0, 1)
                    ");

                        $insertStmt->execute([
                            $activePeriod['period_id'],
                            $userId,
                            $user['role']
                        ]);

                        $message = 'User assigned to ' . $activePeriod['name'] . ' successfully.';
                    }

                    $this->db->commit();

                    Session::setFlash('success', $message);
                    header('Location: ' . $redirectUrl);
                    exit;
                }

                // -----------------------------------------
                // EDIT EXISTING USER
                // -----------------------------------------
                if ($action === 'edit') {

                    if ($userId <= 0) {
                        throw new \RuntimeException('Invalid user selected.');
                    }

                    $fullName = trim($_POST['full_name'] ?? '');
                    $email = trim($_POST['email'] ?? '');
                    $regNo = trim($_POST['registration_no'] ?? '');
                    $department = trim($_POST['department'] ?? '');
                    $password = $_POST['temporary_password'] ?? '';
                    $isActive = isset($_POST['is_active']) ? 1 : 0;

                    // Eligibility and membership apply only to the active period.
                    $isEligible = isset($_POST['is_eligible']) ? 1 : 0;
                    $periodIsActive = isset($_POST['period_is_active']) ? 1 : 0;

                    if (
                        $fullName === '' ||
                        $email === '' ||
                        $regNo === '' ||
                        $department === ''
                    ) {
                        throw new \RuntimeException('Please complete all required fields.');
                    }

                    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        throw new \RuntimeException('Please enter a valid email address.');
                    }

                    $this->db->beginTransaction();

                    // Get the user's existing role.
                    // Role changes are deliberately not allowed.
                    $userStmt = $this->db->prepare("
                    SELECT role
                    FROM users
                    WHERE user_id = ?
                    LIMIT 1
                    FOR UPDATE
                ");
                    $userStmt->execute([$userId]);
                    $existingUser = $userStmt->fetch(PDO::FETCH_ASSOC);

                    if (!$existingUser) {
                        throw new \RuntimeException('User account not found.');
                    }

                    // Update global account information.
                    $sql = "
                    UPDATE users
                    SET
                        full_name = ?,
                        email = ?,
                        registration_no = ?,
                        department = ?,
                        is_active = ?
                ";

                    $params = [
                        $fullName,
                        $email,
                        $regNo,
                        $department,
                        $isActive
                    ];

                    if ($password !== '') {

                        if (strlen($password) < 8) {
                            throw new \RuntimeException(
                                'The new password must contain at least 8 characters.'
                            );
                        }

                        $sql .= ", password_hash = ?";
                        $params[] = password_hash($password, PASSWORD_DEFAULT);
                    }

                    $sql .= " WHERE user_id = ?";
                    $params[] = $userId;

                    $updateUserStmt = $this->db->prepare($sql);
                    $updateUserStmt->execute($params);

                    // Update period-specific information only if the user
                    // already has an assignment in the active period.
                    if ($existingUser['role'] !== 'COORDINATOR') {

                        $periodStmt = $this->db->query("
                        SELECT period_id
                        FROM research_periods
                        WHERE is_active = 1
                        LIMIT 1
                    ");

                        $activePeriodId = $periodStmt->fetchColumn();

                        if ($activePeriodId) {

                            $assignmentStmt = $this->db->prepare("
                            SELECT user_id
                            FROM research_period_users
                            WHERE period_id = ?
                              AND user_id = ?
                            LIMIT 1
                        ");

                            $assignmentStmt->execute([
                                $activePeriodId,
                                $userId
                            ]);

                            $hasAssignment = $assignmentStmt->fetchColumn();

                            if ($hasAssignment) {

                                // Supervisors are never marked as eligible students.
                                if ($existingUser['role'] === 'SUPERVISOR') {
                                    $isEligible = 0;
                                }

                                $updateAssignmentStmt = $this->db->prepare("
                                UPDATE research_period_users
                                SET
                                    is_eligible = ?,
                                    is_active = ?
                                WHERE period_id = ?
                                  AND user_id = ?
                            ");

                                $updateAssignmentStmt->execute([
                                    $isEligible,
                                    $periodIsActive,
                                    $activePeriodId,
                                    $userId
                                ]);
                            }
                        }
                    }

                    $this->db->commit();

                    Session::setFlash('success', 'User details updated successfully.');
                    header('Location: ' . $redirectUrl);
                    exit;
                }

                // -----------------------------------------
                // CREATE NEW USER
                // -----------------------------------------
                if ($action === 'create') {

                    $fullName = trim($_POST['full_name'] ?? '');
                    $email = trim($_POST['email'] ?? '');
                    $role = $_POST['role'] ?? '';
                    $regNo = trim($_POST['registration_no'] ?? '');
                    $department = trim($_POST['department'] ?? '');
                    $password = $_POST['temporary_password'] ?? '';
                    $isEligible = isset($_POST['is_eligible']) ? 1 : 0;
                    $isActive = isset($_POST['is_active']) ? 1 : 0;

                    if (
                        $fullName === '' ||
                        $email === '' ||
                        $role === '' ||
                        $regNo === '' ||
                        $department === '' ||
                        $password === ''
                    ) {
                        throw new \RuntimeException('Please complete all required fields.');
                    }

                    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        throw new \RuntimeException('Please enter a valid email address.');
                    }

                    if (strlen($password) < 8) {
                        throw new \RuntimeException(
                            'The temporary password must contain at least 8 characters.'
                        );
                    }

                    if (!in_array($role, ['STUDENT', 'SUPERVISOR', 'COORDINATOR'], true)) {
                        throw new \RuntimeException('Invalid user role selected.');
                    }

                    // Only students can be eligible.
                    if ($role !== 'STUDENT') {
                        $isEligible = 0;
                    }

                    $this->db->beginTransaction();

                    $activePeriod = null;

                    // Coordinators do not need a research-period assignment.
                    // Students and supervisors must have an active period.
                    if ($role !== 'COORDINATOR') {

                        $periodStmt = $this->db->query("
                        SELECT period_id, name
                        FROM research_periods
                        WHERE is_active = 1
                        LIMIT 1
                        FOR UPDATE
                    ");

                        $activePeriod = $periodStmt->fetch(PDO::FETCH_ASSOC);

                        if (!$activePeriod) {
                            throw new \RuntimeException(
                                'You must activate a research period before creating a student or supervisor account.'
                            );
                        }
                    }

                    // Create the permanent user account.
                    // The old users.is_eligible column is no longer used
                    // as the source of eligibility.
                    $insertUserStmt = $this->db->prepare("
                    INSERT INTO users (
                        full_name,
                        email,
                        password_hash,
                        role,
                        registration_no,
                        department,
                        is_eligible,
                        is_active
                    )
                    VALUES (?, ?, ?, ?, ?, ?, 0, ?)
                ");

                    $insertUserStmt->execute([
                        $fullName,
                        $email,
                        password_hash($password, PASSWORD_DEFAULT),
                        $role,
                        $regNo,
                        $department,
                        $isActive
                    ]);

                    $newUserId = (int) $this->db->lastInsertId();

                    // Create the period assignment for students and supervisors.
                    if ($role !== 'COORDINATOR') {

                        $insertAssignmentStmt = $this->db->prepare("
                        INSERT INTO research_period_users (
                            period_id,
                            user_id,
                            role,
                            is_eligible,
                            is_active
                        )
                        VALUES (?, ?, ?, ?, 1)
                    ");

                        $insertAssignmentStmt->execute([
                            $activePeriod['period_id'],
                            $newUserId,
                            $role,
                            $role === 'STUDENT' ? $isEligible : 0
                        ]);
                    }

                    $this->db->commit();

                    Session::setFlash(
                        'success',
                        $role === 'COORDINATOR'
                        ? 'Coordinator account created successfully.'
                        : 'User account and ' . $activePeriod['name'] . ' assignment created successfully.'
                    );

                    header('Location: ' . $redirectUrl);
                    exit;
                }

                throw new \RuntimeException('Invalid user-management action.');
            } catch (\Throwable $e) {
                // FIX: leading backslash so this actually catches \Throwable,
                // not App\Controllers\Throwable.

                if ($this->db->inTransaction()) {
                    $this->db->rollBack();
                }

                if ($e instanceof PDOException) {

                    // SQLSTATE 23000 commonly indicates a duplicate unique value.
                    if ($e->getCode() === '23000') {
                        Session::setFlash(
                            'error',
                            'Could not save the user. The email address or registration number may already exist, or the period assignment may already exist.'
                        );
                    } else {
                        Session::setFlash(
                            'error',
                            'A database error occurred while saving the user.'
                        );
                    }
                } else {
                    Session::setFlash('error', $e->getMessage());
                }

                header('Location: ' . $redirectUrl);
                exit;
            }
        }

        // -------------------------------------------------
        // FETCH DATA FOR THE USERS PAGE
        // -------------------------------------------------

        // Get the active research period.
        $periodStmt = $this->db->query("
        SELECT period_id, name, start_date, end_date
        FROM research_periods
        WHERE is_active = 1
        LIMIT 1
    ");

        $activePeriod = $periodStmt->fetch(PDO::FETCH_ASSOC) ?: null;
        $users = [];

        if ($activePeriod) {

            $activePeriodId = (int) $activePeriod['period_id'];

            // Get only users assigned to the active research period,
            // plus coordinators who are independent of research periods.
            $stmt = $this->db->prepare("
        SELECT
            u.user_id,
            u.full_name,
            u.email,
            u.role,
            u.registration_no,
            u.department,
            u.is_active,
            rpu.period_id AS assigned_period_id,
            rpu.is_eligible AS period_is_eligible,
            rpu.is_active AS period_is_active

        FROM users u

        LEFT JOIN research_period_users rpu
            ON rpu.user_id = u.user_id
            AND rpu.period_id = ?

        WHERE
            (
                u.role IN ('STUDENT', 'SUPERVISOR')
                AND rpu.user_id IS NOT NULL
            )
            OR u.role = 'COORDINATOR'

        ORDER BY
            FIELD(u.role, 'COORDINATOR', 'SUPERVISOR', 'STUDENT'),
            u.full_name ASC
    ");

            $stmt->execute([$activePeriodId]);

            $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        require_once __DIR__ . '/../Views/coordinator/users.php';
    }


    public function researchPeriod()
    {
        // -------------------------------------------------
        // HANDLE FORM SUBMISSIONS
        // -------------------------------------------------
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            if (!\App\Core\Csrf::verifyToken($_POST['csrf_token'] ?? '')) {
                \App\Core\Session::setFlash('error', 'Invalid session.');
                header('Location: ' . BASE_URL . '/coordinator/research-period');
                exit;
            }

            $action = $_POST['action'] ?? 'create';
            $periodId = (int) ($_POST['period_id'] ?? 0);
            $name = trim($_POST['name'] ?? '');
            $startDate = $_POST['start_date'] ?? '';
            $endDate = $_POST['end_date'] ?? '';
            $isActive = isset($_POST['is_active']) ? 1 : 0;

            // Validate required fields.
            if ($name === '' || $startDate === '' || $endDate === '') {
                \App\Core\Session::setFlash('error', 'All fields are required.');
                header('Location: ' . BASE_URL . '/coordinator/research-period');
                exit;
            }

            // Check getLastErrors() immediately after each parse.
            $start = \DateTimeImmutable::createFromFormat('!Y-m-d', $startDate);
            $startErrors = \DateTimeImmutable::getLastErrors();

            $end = \DateTimeImmutable::createFromFormat('!Y-m-d', $endDate);
            $endErrors = \DateTimeImmutable::getLastErrors();

            $invalidStart = (
                !$start ||
                ($startErrors !== false &&
                    ($startErrors['warning_count'] > 0 || $startErrors['error_count'] > 0)) ||
                $start->format('Y-m-d') !== $startDate
            );

            $invalidEnd = (
                !$end ||
                ($endErrors !== false &&
                    ($endErrors['warning_count'] > 0 || $endErrors['error_count'] > 0)) ||
                $end->format('Y-m-d') !== $endDate
            );

            if ($invalidStart || $invalidEnd) {
                \App\Core\Session::setFlash('error', 'Please enter valid dates.');
                header('Location: ' . BASE_URL . '/coordinator/research-period');
                exit;
            }

            if ($endDate <= $startDate) {
                \App\Core\Session::setFlash(
                    'error',
                    'End date must be after the start date.'
                );

                header('Location: ' . BASE_URL . '/coordinator/research-period');
                exit;
            }

            // -------------------------------------------------
            // GUARD: period length must be within the allowed range
            // -------------------------------------------------
            $startObj = new \DateTimeImmutable($startDate);
            $minEnd = $startObj->modify('+' . self::MIN_PERIOD_MONTHS . ' months')->format('Y-m-d');
            $maxEnd = $startObj->modify('+' . self::MAX_PERIOD_MONTHS . ' months')->format('Y-m-d');

            if ($endDate < $minEnd || $endDate > $maxEnd) {
                \App\Core\Session::setFlash(
                    'error',
                    'The end date must be between ' . $minEnd . ' and ' . $maxEnd . '.'
                );
                header('Location: ' . BASE_URL . '/coordinator/research-period');
                exit;
            }

            // Today's date, used by the activation rules below.
            $today = (new \DateTimeImmutable('today'))->format('Y-m-d');

            // -------------------------------------------------
            // SAVE RESEARCH PERIOD
            // -------------------------------------------------
            try {

                $this->db->beginTransaction();

                if ($action === 'edit') {

                    if ($periodId <= 0) {
                        throw new \RuntimeException('Invalid research period.');
                    }

                    // Lock the existing period.
                    $existingPeriodStmt = $this->db->prepare("
                SELECT start_date, end_date, is_active
                FROM research_periods
                WHERE period_id = ?
                FOR UPDATE
            ");

                    $existingPeriodStmt->execute([$periodId]);
                    $existingPeriod = $existingPeriodStmt->fetch(PDO::FETCH_ASSOC);

                    if (!$existingPeriod) {
                        throw new \RuntimeException('Research period not found.');
                    }

                    $wasActive = (int) $existingPeriod['is_active'] === 1;

                    // Ended, inactive periods are read-only.
                    if (!$wasActive && $existingPeriod['end_date'] < $today) {
                        throw new \RuntimeException(
                            'This research period has ended and can no longer be edited.'
                        );
                    }

                    // One period must always be active.
                    if (!$isActive) {
                        $othersStmt = $this->db->prepare("
                    SELECT COUNT(*)
                    FROM research_periods
                    WHERE is_active = 1
                      AND period_id <> ?
                ");
                        $othersStmt->execute([$periodId]);

                        if ((int) $othersStmt->fetchColumn() === 0) {
                            throw new \RuntimeException(
                                'At least one research period must be active. Activate another period to switch.'
                            );
                        }
                    }

                    // Only a period that is becoming active must not be in the past.
                    if ($isActive && !$wasActive && $endDate < $today) {
                        throw new \RuntimeException(
                            'You cannot make a past research period active. The end date must be today or later to activate it.'
                        );
                    }

                    // Check whether the dates have changed.
                    $datesChanged = (
                        $existingPeriod['start_date'] !== $startDate ||
                        $existingPeriod['end_date'] !== $endDate
                    );

                    // Prevent changing period boundaries after schedule creation.
                    if ($datesChanged) {

                        $scheduleCountStmt = $this->db->prepare("
                    SELECT COUNT(*) AS total_records
                    FROM milestones
                    WHERE period_id = ?
                ");

                        $scheduleCountStmt->execute([$periodId]);

                        $scheduleCount = (int) $scheduleCountStmt->fetchColumn();

                        if ($scheduleCount > 0) {
                            throw new \RuntimeException(
                                'The start and end dates cannot be changed because this research period already has schedule records. Adjust draft dates through Schedule Review instead.'
                            );
                        }
                    }

                    // Deactivate other periods if this period is being activated.
                    if ($isActive) {
                        $deactivateStmt = $this->db->prepare("
                    UPDATE research_periods
                    SET is_active = 0
                    WHERE period_id <> ?
                ");

                        $deactivateStmt->execute([$periodId]);
                    }

                    // Update the selected period.
                    $stmt = $this->db->prepare("
                UPDATE research_periods
                SET
                    name = ?,
                    start_date = ?,
                    end_date = ?,
                    is_active = ?
                WHERE period_id = ?
            ");

                    $stmt->execute([
                        $name,
                        $startDate,
                        $endDate,
                        $isActive,
                        $periodId
                    ]);

                    $successMessage = 'Research period updated successfully.';
                } elseif ($action === 'create') {

                    // One period must always be active.
                    if (!$isActive) {
                        $anyActive = (int) $this->db->query("
                    SELECT COUNT(*)
                    FROM research_periods
                    WHERE is_active = 1
                ")->fetchColumn();

                        if ($anyActive === 0) {
                            throw new \RuntimeException(
                                'At least one research period must be active. Tick "Active period" for this one.'
                            );
                        }
                    }

                    // A new period that is made active must not be in the past.
                    if ($isActive && $endDate < $today) {
                        throw new \RuntimeException(
                            'You cannot make a past research period active. The end date must be today or later to activate it.'
                        );
                    }

                    // Deactivate other periods if the new period is active.
                    if ($isActive) {
                        $this->db->exec("
                    UPDATE research_periods
                    SET is_active = 0
                ");
                    }

                    $stmt = $this->db->prepare("
                INSERT INTO research_periods (
                    name,
                    start_date,
                    end_date,
                    is_active
                )
                VALUES (?, ?, ?, ?)
            ");

                    $stmt->execute([
                        $name,
                        $startDate,
                        $endDate,
                        $isActive
                    ]);

                    $successMessage = 'Research period created successfully.';
                } else {
                    throw new \RuntimeException('Invalid research-period action.');
                }

                $this->db->commit();

                \App\Core\Session::setFlash('success', $successMessage);
            } catch (\Throwable $e) {

                if ($this->db->inTransaction()) {
                    $this->db->rollBack();
                }

                \App\Core\Session::setFlash(
                    'error',
                    $e instanceof \PDOException
                    ? 'Failed to save research period. The name might already exist.'
                    : $e->getMessage()
                );
            }

            header('Location: ' . BASE_URL . '/coordinator/research-period');
            exit;
        }

        // -------------------------------------------------
        // FETCH DATA FOR THE VIEW
        // -------------------------------------------------

        $stmt = $this->db->query("
    SELECT *
    FROM research_periods
    ORDER BY start_date DESC
");

        $periods = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Find the active period.
        $activePeriod = null;

        foreach ($periods as $p) {
            if ((int) $p['is_active'] === 1) {
                $activePeriod = $p;
                break;
            }
        }

        // Default statistics.
        $stats = [
            'deadlines' => 0,
            'milestones' => 0,
            'students' => 0,
            'projects' => 0,
        ];

        if ($activePeriod) {

            $activePeriodId = (int) $activePeriod['period_id'];

            $stmt = $this->db->prepare("
                SELECT COUNT(*)
                FROM milestones m
                WHERE m.period_id = ?
                  AND EXISTS (
                      SELECT 1 FROM standard_deadlines sd
                      WHERE sd.standard_milestone_id = m.standard_milestone_id
                  )
            ");
            $stmt->execute([$activePeriodId]);
            $stats['deadlines'] = (int) $stmt->fetchColumn();

            $stmt = $this->db->prepare("
        SELECT COUNT(*)
        FROM milestones
        WHERE period_id = ?
    ");

            $stmt->execute([$activePeriodId]);
            $stats['milestones'] = (int) $stmt->fetchColumn();

            // Eligibility in research_period_users
            $stmt = $this->db->prepare("
        SELECT COUNT(*)
        FROM research_period_users
        WHERE period_id = ?
          AND role = 'STUDENT'
          AND is_eligible = 1
          AND is_active = 1
    ");

            $stmt->execute([$activePeriodId]);
            $stats['students'] = (int) $stmt->fetchColumn();

            $stmt = $this->db->prepare("
        SELECT COUNT(*)
        FROM projects
        WHERE period_id = ?
          AND is_deleted = 0
    ");

            $stmt->execute([$activePeriodId]);
            $stats['projects'] = (int) $stmt->fetchColumn();
        }

        $minMonths = self::MIN_PERIOD_MONTHS;
        $maxMonths = self::MAX_PERIOD_MONTHS;
        require_once __DIR__ . '/../Views/coordinator/research-period.php';
    }


    public function guidelines()
    {
        // --- HANDLE FORM SUBMISSIONS ---
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            if (!\App\Core\Csrf::verifyToken($_POST['csrf_token'] ?? '')) {
                \App\Core\Session::setFlash('error', 'Invalid session.');
                header('Location: ' . BASE_URL . '/coordinator/guidelines');
                exit;
            }

            $action = $_POST['action'] ?? 'create';

            // ============================================
            // TOGGLE PUBLISH STATUS
            // ============================================
            if ($action === 'toggle_status') {
                $guidelineId = (int) ($_POST['guideline_id'] ?? 0);
                $newStatus = $_POST['status'] ?? 'DRAFT';

                // FIX: validate status.
                if ($guidelineId <= 0 || !in_array($newStatus, ['DRAFT', 'PUBLISHED'], true)) {
                    \App\Core\Session::setFlash('error', 'Invalid guideline status update.');
                    header('Location: ' . BASE_URL . '/coordinator/guidelines');
                    exit;
                }

                $stmt = $this->db->prepare("UPDATE guidelines SET status = ?, published_at = ? WHERE guideline_id = ?");
                $publishedAt = ($newStatus === 'PUBLISHED') ? date('Y-m-d H:i:s') : null;
                $stmt->execute([$newStatus, $publishedAt, $guidelineId]);

                \App\Core\Session::setFlash('success', 'Guideline status updated.');
                header('Location: ' . BASE_URL . '/coordinator/guidelines');
                exit;
            }

            // ============================================
            // CREATE OR EDIT
            // ============================================
            $guidelineId = (int) ($_POST['guideline_id'] ?? 0);
            $title = trim($_POST['title'] ?? '');
            $content = trim($_POST['content'] ?? '');
            $status = $_POST['status'] ?? 'DRAFT';

            $activePeriodStmt = $this->db->query("SELECT period_id FROM research_periods WHERE is_active = 1 LIMIT 1");
            $periodId = $activePeriodStmt->fetchColumn();

            if (empty($title) || empty($content) || !$periodId) {
                \App\Core\Session::setFlash('error', 'Title and content are required, and a research period must be active.');
                header('Location: ' . BASE_URL . '/coordinator/guidelines');
                exit;
            }

            // Handle File Upload
            $attachmentPath = null;
            $attachmentName = null;

            if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = __DIR__ . '/../../storage/uploads/';
                if (!is_dir($uploadDir))
                    mkdir($uploadDir, 0777, true);

                $originalName = $_FILES['attachment']['name'];
                $size = $_FILES['attachment']['size'];
                $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

                if ($size > 10 * 1024 * 1024) {
                    \App\Core\Session::setFlash('error', 'File too large (max 10 MB).');
                    header('Location: ' . BASE_URL . '/coordinator/guidelines');
                    exit;
                }

                if (!in_array($ext, ['pdf', 'docx'])) {
                    \App\Core\Session::setFlash('error', 'Only PDF and DOCX files are allowed.');
                    header('Location: ' . BASE_URL . '/coordinator/guidelines');
                    exit;
                }

                // FIX: verify MIME type, not just the extension.
                $finfo = new \finfo(FILEINFO_MIME_TYPE);
                $mime = $finfo->file($_FILES['attachment']['tmp_name']);

                $allowedMime = [
                    'application/pdf' => 'pdf',
                    'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
                    // Some browsers/OSes report DOCX as a generic zip.
                    'application/zip' => 'docx',
                    'application/octet-stream' => 'docx',
                ];

                if (!isset($allowedMime[$mime]) || $allowedMime[$mime] !== $ext) {
                    \App\Core\Session::setFlash('error', 'The uploaded file does not appear to be a valid PDF or DOCX.');
                    header('Location: ' . BASE_URL . '/coordinator/guidelines');
                    exit;
                }

                $attachmentPath = bin2hex(random_bytes(16)) . '.' . $ext;
                $attachmentName = $originalName;

                // FIX: check move_uploaded_file result.
                if (!move_uploaded_file($_FILES['attachment']['tmp_name'], $uploadDir . $attachmentPath)) {
                    \App\Core\Session::setFlash('error', 'Failed to save the uploaded file.');
                    header('Location: ' . BASE_URL . '/coordinator/guidelines');
                    exit;
                }
            }

            // Check if coordinator wants to remove the attachment
            if (isset($_POST['remove_attachment']) && $guidelineId > 0) {
                $stmt = $this->db->prepare("SELECT attachment_path FROM guidelines WHERE guideline_id = ?");
                $stmt->execute([$guidelineId]);
                $oldPath = $stmt->fetchColumn();
                if ($oldPath && file_exists(__DIR__ . '/../../storage/uploads/' . $oldPath)) {
                    unlink(__DIR__ . '/../../storage/uploads/' . $oldPath);
                }
                $attachmentPath = null;
                $attachmentName = null;
            }

            if ($action === 'edit' && $guidelineId > 0) {

                // FIX: delete the previous attachment file when a replacement
                // is uploaded, so old files don't accumulate.
                if ($attachmentPath) {
                    $oldStmt = $this->db->prepare("SELECT attachment_path FROM guidelines WHERE guideline_id = ?");
                    $oldStmt->execute([$guidelineId]);
                    $oldPath = $oldStmt->fetchColumn();
                    if ($oldPath && file_exists(__DIR__ . '/../../storage/uploads/' . $oldPath)) {
                        unlink(__DIR__ . '/../../storage/uploads/' . $oldPath);
                    }
                }

                if ($attachmentPath) {
                    $stmt = $this->db->prepare("
                        UPDATE guidelines 
                        SET title = ?, content = ?, status = ?, attachment_path = ?, attachment_name = ?
                        WHERE guideline_id = ?
                    ");
                    $stmt->execute([$title, $content, $status, $attachmentPath, $attachmentName, $guidelineId]);
                } else {
                    $stmt = $this->db->prepare("
                        UPDATE guidelines 
                        SET title = ?, content = ?, status = ?, attachment_path = COALESCE(?, attachment_path), attachment_name = COALESCE(?, attachment_name)
                        WHERE guideline_id = ?
                    ");
                    $stmt->execute([$title, $content, $status, $attachmentPath, $attachmentName, $guidelineId]);
                }
                \App\Core\Session::setFlash('success', 'Guideline updated.');
            } else {
                $publishedAt = ($status === 'PUBLISHED') ? date('Y-m-d H:i:s') : null;
                $stmt = $this->db->prepare("
                    INSERT INTO guidelines (period_id, title, content, attachment_path, attachment_name, status, created_by, published_at) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([$periodId, $title, $content, $attachmentPath, $attachmentName, $status, $_SESSION['user_id'], $publishedAt]);
                \App\Core\Session::setFlash('success', 'Guideline created.');
            }

            header('Location: ' . BASE_URL . '/coordinator/guidelines');
            exit;
        }

        // --- FETCH DATA ---
        $activePeriodStmt = $this->db->query("SELECT * FROM research_periods WHERE is_active = 1 LIMIT 1");
        $activePeriod = $activePeriodStmt->fetch();

        $stmt = $this->db->prepare("
            SELECT * FROM guidelines 
            WHERE period_id = ? 
            ORDER BY created_at DESC
        ");
        $stmt->execute([$activePeriod['period_id'] ?? 0]);
        $guidelines = $stmt->fetchAll();

        require_once __DIR__ . '/../Views/coordinator/guidelines.php';
    }



    public function milestones(): void
    {
        /*
         * HANDLE POST REQUESTS
         */
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            // Validate CSRF token.
            if (!Csrf::verifyToken($_POST['csrf_token'] ?? '')) {
                Session::setFlash('error', 'Invalid session.');
                header('Location: ' . BASE_URL . '/coordinator/milestones');
                exit;
            }

            $action = $_POST['action'] ?? '';

            // Delete milestone.
            if ($action === 'delete') {
                $this->deleteMilestone();
                return;
            }

            // Generate standard milestones.
            if ($action === 'generate') {
                $this->generateMilestones();
                return;
            }

            try {

                /*
                 * GET ACTIVE RESEARCH PERIOD
                 */
                $periodStmt = $this->db->query("
                SELECT period_id, start_date, end_date
                FROM research_periods
                WHERE is_active = 1
                LIMIT 1
            ");

                $period = $periodStmt->fetch(PDO::FETCH_ASSOC);

                if (!$period) {
                    throw new RuntimeException(
                        'There is no active research period.'
                    );
                }

                $periodId = (int) $period['period_id'];

                $milestoneId = (int) (
                    $_POST['milestone_id'] ?? 0
                );

                /*
                 * GET FORM DATA
                 */
                $title = trim($_POST['title'] ?? '');
                $dueDate = trim($_POST['due_date'] ?? '');
                $description = trim($_POST['description'] ?? '');
                $evaluator = $_POST['evaluator'] ?? '';

                $isMandatory = isset($_POST['is_mandatory']) ? 1 : 0;

                /*
                 * VALIDATE TITLE
                 */
                if ($title === '' || mb_strlen($title) > 150) {
                    throw new InvalidArgumentException(
                        'Milestone title is required and cannot exceed 150 characters.'
                    );
                }

                /*
                 * VALIDATE DESCRIPTION
                 */
                if (mb_strlen($description) > 1000) {
                    throw new InvalidArgumentException(
                        'Description cannot exceed 1,000 characters.'
                    );
                }

                /*
                 * VALIDATE EVALUATOR
                 */
                if (
                    !in_array(
                        $evaluator,
                        ['SUPERVISOR', 'PANEL'],
                        true
                    )
                ) {
                    throw new InvalidArgumentException(
                        'Invalid evaluator selected.'
                    );
                }

                /*
                 * VALIDATE DATE FORMAT
                 */
                $date = DateTimeImmutable::createFromFormat(
                    '!Y-m-d',
                    $dueDate
                );

                $dateErrors = DateTimeImmutable::getLastErrors();

                if (
                    !$date ||
                    (
                        $dateErrors !== false &&
                        (
                            $dateErrors['warning_count'] > 0 ||
                            $dateErrors['error_count'] > 0
                        )
                    ) ||
                    $date->format('Y-m-d') !== $dueDate
                ) {
                    throw new InvalidArgumentException(
                        'Please enter a valid due date.'
                    );
                }

                /*
                 * VALIDATE RESEARCH PERIOD BOUNDARIES
                 */
                if (
                    $dueDate < $period['start_date'] ||
                    $dueDate > $period['end_date']
                ) {
                    throw new InvalidArgumentException(
                        'The milestone due date must be between ' .
                        date('d M Y', strtotime($period['start_date'])) .
                        ' and ' .
                        date('d M Y', strtotime($period['end_date'])) .
                        '.'
                    );
                }

                /*
                 * VALIDATE ACTION
                 */
                if (!in_array($action, ['create', 'edit'], true)) {
                    throw new InvalidArgumentException(
                        'Invalid milestone action.'
                    );
                }

                if ($action === 'edit' && $milestoneId <= 0) {
                    throw new InvalidArgumentException(
                        'Invalid milestone selected.'
                    );
                }

                /*
                 * CHECK MILESTONE OWNERSHIP
                 */
                if ($action === 'edit') {

                    $ownershipStmt = $this->db->prepare("
                    SELECT milestone_id
                    FROM milestones
                    WHERE milestone_id = ?
                      AND period_id = ?
                ");

                    $ownershipStmt->execute([
                        $milestoneId,
                        $periodId
                    ]);

                    if (!$ownershipStmt->fetchColumn()) {
                        throw new RuntimeException(
                            'The selected milestone does not belong to the active research period.'
                        );
                    }
                }

                /*
                 * PREVENT DUPLICATE MILESTONE TITLES
                 */
                $duplicateSql = "
                SELECT COUNT(*)
                FROM milestones
                WHERE period_id = ?
                  AND LOWER(TRIM(title)) = LOWER(TRIM(?))
            ";

                $duplicateParams = [
                    $periodId,
                    $title
                ];

                if ($action === 'edit') {
                    $duplicateSql .= " AND milestone_id != ?";
                    $duplicateParams[] = $milestoneId;
                }

                $duplicateStmt = $this->db->prepare($duplicateSql);

                $duplicateStmt->execute($duplicateParams);

                if ((int) $duplicateStmt->fetchColumn() > 0) {
                    throw new InvalidArgumentException(
                        'A milestone with this title already exists in this research period.'
                    );
                }

                /*
                 * EDIT EXISTING MILESTONE
                 */
                if ($action === 'edit') {

                    $stmt = $this->db->prepare("
                    UPDATE milestones
                    SET
                        title = ?,
                        due_date = ?,
                        description = ?,
                        evaluator = ?,
                        is_mandatory = ?
                    WHERE milestone_id = ?
                      AND period_id = ?
                ");

                    $stmt->execute([
                        $title,
                        $dueDate,
                        $description,
                        $evaluator,
                        $isMandatory,
                        $milestoneId,
                        $periodId
                    ]);

                    Session::setFlash(
                        'success',
                        'Milestone updated successfully.'
                    );

                } else {

                    /*
                     * CREATE NEW MILESTONE
                     */
                    $this->db->beginTransaction();

                    /*
                     * MATCH STANDARD MILESTONE TEMPLATE
                     */
                    $standardStmt = $this->db->prepare("
                    SELECT
                        sm.standard_milestone_id,
                        sd.deadline_type,
                        sd.schedule_percent
                    FROM standard_milestones sm
                    LEFT JOIN standard_deadlines sd
                        ON sd.standard_milestone_id =
                           sm.standard_milestone_id
                    WHERE LOWER(TRIM(sm.title)) =
                          LOWER(TRIM(?))
                      AND sm.is_active = 1
                    LIMIT 1
                ");

                    $standardStmt->execute([$title]);

                    $standard = $standardStmt->fetch(PDO::FETCH_ASSOC);

                    $standardMilestoneId = null;

                    /*
                     * CUSTOM MILESTONES
                     *
                     * Custom milestones have no standard template.
                     * Their mandatory status comes from the form.
                     */
                    if ($standard) {

                        $standardMilestoneId = (int) 
                            $standard['standard_milestone_id'];

                        /*
                         * HARD = Mandatory
                         * SOFT = Optional
                         * NULL = Optional
                         */
                        $isMandatory = (
                            $standard['deadline_type'] === 'HARD'
                        ) ? 1 : 0;
                    }

                    /*
                     * INSERT MILESTONE
                     */
                    $stmt = $this->db->prepare("
                    INSERT INTO milestones (
                        period_id,
                        standard_milestone_id,
                        title,
                        due_date,
                        description,
                        evaluator,
                        is_mandatory,
                        created_by,
                        status
                    )
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'PUBLISHED')
                ");

                    $stmt->execute([
                        $periodId,
                        $standardMilestoneId,
                        $title,
                        $dueDate,
                        $description,
                        $evaluator,
                        $isMandatory,
                        $_SESSION['user_id']
                    ]);

                    $newMilestoneId = (int) $this->db->lastInsertId();

                    if ($newMilestoneId <= 0) {
                        throw new RuntimeException(
                            'Milestone creation failed.'
                        );
                    }

                    /*
                     * ASSIGN MILESTONE TO EXISTING PROJECTS
                     */
                    $assignStmt = $this->db->prepare("
                    INSERT INTO project_milestones (
                        project_id,
                        milestone_id,
                        status
                    )
                    SELECT
                        project_id,
                        ?,
                        'PENDING'
                    FROM projects
                    WHERE period_id = ?
                      AND is_deleted = 0
                ");

                    $assignStmt->execute([
                        $newMilestoneId,
                        $periodId
                    ]);

                    /*
                     * COMMIT TRANSACTION
                     */
                    $this->db->commit();

                    Session::setFlash(
                        'success',
                        'Milestone created and assigned to existing projects.'
                    );
                }

            } catch (Throwable $e) {

                if ($this->db->inTransaction()) {
                    $this->db->rollBack();
                }

                Session::setFlash(
                    'error',
                    $e->getMessage()
                );
            }

            header('Location: ' . BASE_URL . '/coordinator/milestones');
            exit;
        }


        /*
         * HANDLE GET REQUEST
         */

        // Load active research period.
        $periodStmt = $this->db->query("
        SELECT *
        FROM research_periods
        WHERE is_active = 1
        LIMIT 1
    ");

        $activePeriod = $periodStmt->fetch(PDO::FETCH_ASSOC);

        $periodId = (int) ($activePeriod['period_id'] ?? 0);

        $milestones = [];
        $standardMilestones = [];

        if ($periodId > 0) {

            /*
             * LOAD MILESTONES AND PROJECT PROGRESS
             */
            $stmt = $this->db->prepare("
            SELECT
                m.*,

                (
                    SELECT COUNT(*)
                    FROM project_milestones pm
                    JOIN projects p
                        ON p.project_id = pm.project_id
                    WHERE pm.milestone_id = m.milestone_id
                      AND pm.status = 'COMPLETED'
                      AND p.is_deleted = 0
                ) AS completed_count,

                (
                    SELECT COUNT(*)
                    FROM project_milestones pm
                    JOIN projects p
                        ON p.project_id = pm.project_id
                    WHERE pm.milestone_id = m.milestone_id
                      AND p.period_id = ?
                      AND p.is_deleted = 0
                ) AS total_projects

            FROM milestones m
            WHERE m.period_id = ?
            ORDER BY m.due_date ASC, m.milestone_id ASC
        ");

            $stmt->execute([
                $periodId,
                $periodId
            ]);

            $milestones = $stmt->fetchAll(PDO::FETCH_ASSOC);


            /*
             * LOAD STANDARD MILESTONE TEMPLATES
             */
            $stdStmt = $this->db->query("
            SELECT *
            FROM standard_milestones
            WHERE is_active = 1
            ORDER BY sequence_no ASC
        ");

            $standardMilestones = $stdStmt->fetchAll(PDO::FETCH_ASSOC);
        }


        /*
         * IDENTIFY ALREADY CREATED STANDARD MILESTONES
         */
        $existingTitles = array_map(
            'strtolower',
            array_column($milestones, 'title')
        );

        $availableMilestones = array_values(
            array_filter(
                $standardMilestones,
                static function ($standard) use ($existingTitles) {

                    return !in_array(
                        strtolower($standard['title']),
                        $existingTitles,
                        true
                    );
                }
            )
        );

        $allMilestonesAdded = empty($availableMilestones);


        /*
         * LOAD VIEW
         */
        require_once __DIR__ . '/../Views/coordinator/milestones.php';
    }



    /**
     * Generate missing standard milestones for the active research period.
     */
    /**
     * Generate all missing standard milestones for the active research period.
     *
     * HARD deadlines use schedule_percent and are mandatory.
     * SOFT deadlines use interpolated dates and are optional.
     */
    private function generateMilestones(): void
    {
        try {
            // 1. Get the active research period.
            $periodStmt = $this->db->query("
            SELECT period_id, start_date, end_date
            FROM research_periods
            WHERE is_active = 1
            LIMIT 1
        ");

            $period = $periodStmt->fetch(PDO::FETCH_ASSOC);

            if (!$period) {
                throw new RuntimeException(
                    'No active research period found.'
                );
            }

            $periodId = (int) $period['period_id'];

            $start = new DateTimeImmutable($period['start_date']);
            $end = new DateTimeImmutable($period['end_date']);

            if ($end <= $start) {
                throw new RuntimeException(
                    'The research period dates are invalid.'
                );
            }

            $totalDays = (int) $start->diff($end)->format('%a');

            // 2. Retrieve standard milestones with their deadline settings.
            $standardStmt = $this->db->query("
            SELECT
                sm.standard_milestone_id,
                sm.title,
                sm.description,
                sm.evaluator,
                sm.sequence_no,
                sd.deadline_type,
                sd.display_order,
                sd.schedule_percent
            FROM standard_milestones sm
            INNER JOIN standard_deadlines sd
                ON sd.standard_milestone_id =
                   sm.standard_milestone_id
            WHERE sm.is_active = 1
            ORDER BY sd.display_order ASC
        ");

            $standards = $standardStmt->fetchAll(PDO::FETCH_ASSOC);

            if (empty($standards)) {
                throw new RuntimeException(
                    'No active standard milestones with deadline configurations were found.'
                );
            }

            // 3. Calculate percentages for HARD deadlines.
            foreach ($standards as $index => $standard) {

                $deadlineType = strtoupper(
                    trim($standard['deadline_type'] ?? '')
                );

                if (!in_array($deadlineType, ['HARD', 'SOFT'], true)) {
                    throw new RuntimeException(
                        'Invalid deadline type for milestone: ' .
                        $standard['title']
                    );
                }

                if ($deadlineType === 'HARD') {

                    $percent = $standard['schedule_percent'];

                    if (
                        $percent === null ||
                        !is_numeric($percent) ||
                        (float) $percent < 0 ||
                        (float) $percent > 100
                    ) {
                        throw new RuntimeException(
                            'Invalid schedule percentage for HARD deadline: ' .
                            $standard['title']
                        );
                    }

                    $standards[$index]['calculated_percent'] =
                        (float) $percent;
                }
            }

            // 4. Calculate percentages for SOFT deadlines.
            foreach ($standards as $index => $standard) {

                if (strtoupper($standard['deadline_type']) === 'HARD') {
                    continue;
                }

                $currentOrder = (int) $standard['display_order'];

                $previousHard = null;
                $nextHard = null;

                foreach ($standards as $candidate) {

                    if (
                        strtoupper($candidate['deadline_type']) !== 'HARD'
                    ) {
                        continue;
                    }

                    $candidateOrder =
                        (int) $candidate['display_order'];

                    // Find the nearest previous HARD deadline.
                    if ($candidateOrder < $currentOrder) {

                        if (
                            $previousHard === null ||
                            $candidateOrder >
                            (int) $previousHard['display_order']
                        ) {
                            $previousHard = $candidate;
                        }
                    }

                    // Find the nearest next HARD deadline.
                    if ($candidateOrder > $currentOrder) {

                        if (
                            $nextHard === null ||
                            $candidateOrder <
                            (int) $nextHard['display_order']
                        ) {
                            $nextHard = $candidate;
                        }
                    }
                }

                if ($previousHard === null || $nextHard === null) {
                    throw new RuntimeException(
                        'Cannot calculate the SOFT deadline date for: ' .
                        $standard['title']
                    );
                }

                $previousOrder =
                    (int) $previousHard['display_order'];

                $nextOrder =
                    (int) $nextHard['display_order'];

                $previousPercent =
                    (float) $previousHard['schedule_percent'];

                $nextPercent =
                    (float) $nextHard['schedule_percent'];

                if ($nextOrder <= $previousOrder) {
                    throw new RuntimeException(
                        'Invalid deadline display order.'
                    );
                }

                // Linear interpolation between surrounding HARD deadlines.
                $position = (
                    $currentOrder - $previousOrder
                ) / (
                    $nextOrder - $previousOrder
                );

                $calculatedPercent = $previousPercent +
                    (
                        ($nextPercent - $previousPercent) *
                        $position
                    );

                $standards[$index]['calculated_percent'] =
                    $calculatedPercent;
            }

            // 5. Prepare database statements.
            $checkStmt = $this->db->prepare("
            SELECT milestone_id
            FROM milestones
            WHERE period_id = ?
              AND (
                    standard_milestone_id = ?
                    OR LOWER(TRIM(title)) = LOWER(TRIM(?))
              )
            LIMIT 1
        ");

            $insertStmt = $this->db->prepare("
            INSERT INTO milestones (
                period_id,
                standard_milestone_id,
                title,
                description,
                due_date,
                evaluator,
                is_mandatory,
                created_by,
                status
            )
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'PUBLISHED')
        ");

            $assignStmt = $this->db->prepare("
            INSERT INTO project_milestones (
                project_id,
                milestone_id,
                status
            )
            SELECT
                p.project_id,
                ?,
                'PENDING'
            FROM projects p
            WHERE p.period_id = ?
              AND p.is_deleted = 0
        ");

            // 6. Generate milestones within one transaction.
            $this->db->beginTransaction();

            $generated = 0;
            $skipped = 0;

            foreach ($standards as $standard) {

                $standardMilestoneId =
                    (int) $standard['standard_milestone_id'];

                $milestoneTitle = trim($standard['title']);

                $deadlineType = strtoupper(
                    trim($standard['deadline_type'])
                );

                // Skip milestones already created in this period.
                $checkStmt->execute([
                    $periodId,
                    $standardMilestoneId,
                    $milestoneTitle
                ]);

                if ($checkStmt->fetchColumn()) {
                    $skipped++;
                    continue;
                }

                $percent = (float) $standard['calculated_percent'];

                if ($percent < 0 || $percent > 100) {
                    throw new RuntimeException(
                        'Invalid calculated percentage for: ' .
                        $milestoneTitle
                    );
                }

                // Calculate the due date.
                $offsetDays = (int) round(
                    $totalDays * ($percent / 100)
                );

                $dueDate = $start->modify(
                    '+' . $offsetDays . ' days'
                );

                if ($dueDate < $start || $dueDate > $end) {
                    throw new RuntimeException(
                        'Calculated due date is outside the research period for: ' .
                        $milestoneTitle
                    );
                }

                // HARD = Mandatory; SOFT = Optional.
                $isMandatory = ($deadlineType === 'HARD') ? 1 : 0;

                $evaluator = in_array(
                    $standard['evaluator'],
                    ['SUPERVISOR', 'PANEL'],
                    true
                ) ? $standard['evaluator'] : 'SUPERVISOR';

                // Insert milestone with its standard template relationship.
                $insertStmt->execute([
                    $periodId,
                    $standardMilestoneId,
                    $milestoneTitle,
                    $standard['description'] ?? '',
                    $dueDate->format('Y-m-d'),
                    $evaluator,
                    $isMandatory,
                    (int) $_SESSION['user_id']
                ]);

                $milestoneId = (int) $this->db->lastInsertId();

                if ($milestoneId <= 0) {
                    throw new RuntimeException(
                        'Failed to create milestone: ' . $milestoneTitle
                    );
                }

                // Assign milestone to existing non-deleted projects.
                $assignStmt->execute([
                    $milestoneId,
                    $periodId
                ]);

                $generated++;
            }

            // 7. Commit all changes.
            $this->db->commit();

            Session::setFlash(
                'success',
                "{$generated} standard milestone(s) generated and assigned. " .
                "{$skipped} milestone(s) skipped because they already existed."
            );

        } catch (Throwable $e) {

            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            Session::setFlash(
                'error',
                'Milestone generation failed: ' . $e->getMessage()
            );
        }

        header('Location: ' . BASE_URL . '/coordinator/milestones');
        exit;
    }



    /**
     * Delete an unused milestone safely.
     */
    private function deleteMilestone(): void
    {
        try {
            $milestoneId = (int) ($_POST['milestone_id'] ?? 0);

            if ($milestoneId <= 0) {
                throw new InvalidArgumentException('Invalid milestone selected.');
            }

            $periodStmt = $this->db->query("
            SELECT period_id
            FROM research_periods
            WHERE is_active = 1
            LIMIT 1
        ");

            $periodId = (int) $periodStmt->fetchColumn();

            if ($periodId <= 0) {
                throw new RuntimeException('No active research period found.');
            }

            $this->db->beginTransaction();

            $checkStmt = $this->db->prepare("
            SELECT milestone_id
            FROM milestones
            WHERE milestone_id = ?
              AND period_id = ?
            FOR UPDATE
        ");

            $checkStmt->execute([$milestoneId, $periodId]);

            if (!$checkStmt->fetchColumn()) {
                throw new RuntimeException(
                    'The milestone does not belong to the active research period.'
                );
            }

            // Preserve milestones referenced by progress reports.
            $usageStmt = $this->db->prepare("
            SELECT COUNT(*)
            FROM progress_reports
            WHERE milestone_id = ?
        ");

            $usageStmt->execute([$milestoneId]);

            if ((int) $usageStmt->fetchColumn() > 0) {
                throw new RuntimeException(
                    'This milestone cannot be deleted because student progress reports reference it.'
                );
            }

            // Remove project assignments first.
            $deleteAssignments = $this->db->prepare("
            DELETE FROM project_milestones
            WHERE milestone_id = ?
        ");

            $deleteAssignments->execute([$milestoneId]);

            $deleteStmt = $this->db->prepare("
            DELETE FROM milestones
            WHERE milestone_id = ?
              AND period_id = ?
        ");

            $deleteStmt->execute([$milestoneId, $periodId]);

            $this->db->commit();

            Session::setFlash('success', 'Milestone deleted successfully.');

        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            Session::setFlash('error', $e->getMessage());
        }

        header('Location: ' . BASE_URL . '/coordinator/milestones');
        exit;
    }


    /**
     * Generate, review and publish a research-period schedule.
     */
    public function schedule(): void
    {
        $periodId = (int) (
            $_POST['period_id']
            ?? $_GET['period_id']
            ?? 0
        );

        if ($periodId <= 0) {
            \App\Core\Session::setFlash(
                'error',
                'Please select a valid research period.'
            );

            header('Location: ' . BASE_URL . '/coordinator/research-period');
            exit;
        }

        // Handle POST actions.
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            if (!\App\Core\Csrf::verifyToken($_POST['csrf_token'] ?? '')) {
                \App\Core\Session::setFlash('error', 'Invalid session.');

                header(
                    'Location: ' . BASE_URL . '/coordinator/schedule?period_id=' . $periodId
                );
                exit;
            }

            $action = $_POST['action'] ?? '';

            try {

                // -------------------------------------------------
                // ACTION 1: Generate schedule
                // -------------------------------------------------
                if ($action === 'generate') {

                    $generator = new \App\Services\ResearchScheduleGenerator(
                        $this->db
                    );

                    $result = $generator->generate(
                        $periodId,
                        (int) $_SESSION['user_id']
                    );

                    \App\Core\Session::setFlash(
                        'success',
                        'Schedule generated successfully. ' .
                        $result['deadlines_generated'] . ' deadlines and ' .
                        $result['milestones_generated'] . ' milestones were created as drafts.'
                    );

                    // -------------------------------------------------
                    // ACTION 2: Save draft schedule dates
                    // -------------------------------------------------
                } elseif ($action === 'save_dates') {

                    // Load period boundaries.
                    $periodStmt = $this->db->prepare("
                    SELECT start_date, end_date
                    FROM research_periods
                    WHERE period_id = ?
                ");

                    $periodStmt->execute([$periodId]);
                    $period = $periodStmt->fetch(PDO::FETCH_ASSOC);

                    if (!$period) {
                        throw new \RuntimeException('Research period not found.');
                    }

                    $startDate = $period['start_date'];
                    $endDate = $period['end_date'];

                    // Validate a submitted YYYY-MM-DD date.
                    $validateDate = function ($value) use ($startDate, $endDate): string {

                        $value = trim((string) $value);

                        $date = \DateTimeImmutable::createFromFormat('!Y-m-d', $value);
                        $errors = \DateTimeImmutable::getLastErrors();

                        if (
                            !$date ||
                            ($errors !== false &&
                                ($errors['warning_count'] > 0 || $errors['error_count'] > 0)) ||
                            $date->format('Y-m-d') !== $value
                        ) {
                            throw new \RuntimeException('One or more schedule dates are invalid.');
                        }

                        if ($value < $startDate || $value > $endDate) {
                            // FIX: was `\ \RuntimeException` (invalid syntax).
                            throw new \RuntimeException(
                                'Schedule dates must fall within the research period.'
                            );
                        }

                        return $value;
                    };

                    $deadlineDates = $_POST['deadline_dates'] ?? [];
                    $milestoneDates = $_POST['milestone_dates'] ?? [];

                    if (!is_array($deadlineDates) || !is_array($milestoneDates)) {
                        throw new \RuntimeException('Invalid schedule data submitted.');
                    }

                    $this->db->beginTransaction();

                    // Lock the period while updating its draft schedule.
                    $lockPeriod = $this->db->prepare("
                    SELECT period_id
                    FROM research_periods
                    WHERE period_id = ?
                    FOR UPDATE
                ");
                    $lockPeriod->execute([$periodId]);

                    if (!$lockPeriod->fetchColumn()) {
                        throw new \RuntimeException('Research period not found.');
                    }

                    // Update draft deadlines only.
                    $deadlineCheck = $this->db->prepare("
                    SELECT milestone_id
                    FROM milestones
                    WHERE milestone_id = ? AND period_id = ? AND status = 'DRAFT'
                ");

                    $deadlineUpdate = $this->db->prepare("
                    UPDATE milestones
                    SET due_date = ?
                    WHERE milestone_id = ? AND period_id = ? AND status = 'DRAFT'
                ");

                    foreach ($deadlineDates as $id => $dateValue) {

                        $deadlineId = (int) $id;

                        if ($deadlineId <= 0) {
                            throw new \RuntimeException('Invalid deadline selected.');
                        }

                        $deadlineCheck->execute([$deadlineId, $periodId]);

                        if (!$deadlineCheck->fetchColumn()) {
                            throw new \RuntimeException(
                                'A deadline could not be updated. It may not belong to this period or may already be published.'
                            );
                        }

                        $date = $validateDate($dateValue);

                        $deadlineUpdate->execute([
                            $date . ' 23:59:00',
                            $deadlineId,
                            $periodId
                        ]);
                    }

                    // Update draft milestones only.
                    $milestoneCheck = $this->db->prepare("
                    SELECT milestone_id
                    FROM milestones
                    WHERE milestone_id = ?
                      AND period_id = ?
                      AND status = 'DRAFT'
                ");

                    $milestoneUpdate = $this->db->prepare("
                    UPDATE milestones
                    SET due_date = ?
                    WHERE milestone_id = ?
                      AND period_id = ?
                      AND status = 'DRAFT'
                ");

                    foreach ($milestoneDates as $id => $dateValue) {

                        $milestoneId = (int) $id;

                        if ($milestoneId <= 0) {
                            throw new \RuntimeException('Invalid milestone selected.');
                        }

                        $milestoneCheck->execute([$milestoneId, $periodId]);

                        if (!$milestoneCheck->fetchColumn()) {
                            throw new \RuntimeException(
                                'A milestone could not be updated. It may not belong to this period or may already be published.'
                            );
                        }

                        $date = $validateDate($dateValue);

                        $milestoneUpdate->execute([
                            $date,
                            $milestoneId,
                            $periodId
                        ]);
                    }

                    $this->db->commit();

                    \App\Core\Session::setFlash(
                        'success',
                        'Draft schedule dates saved successfully.'
                    );

                    // -------------------------------------------------
                    // ACTION 3: Publish the complete schedule
                    // -------------------------------------------------
                } elseif ($action === 'publish') {

                    $this->db->beginTransaction();

                    // Lock the research period.
                    $periodLock = $this->db->prepare("
                    SELECT period_id
                    FROM research_periods
                    WHERE period_id = ?
                    FOR UPDATE
                ");

                    $periodLock->execute([$periodId]);

                    if (!$periodLock->fetchColumn()) {
                        throw new \RuntimeException('Research period not found.');
                    }

                    // Get deadline counts.
                    $deadlineCounts = $this->db->prepare("
                    SELECT
                        COUNT(*) AS total_count,
                        COALESCE(SUM(m.status = 'DRAFT'), 0) AS draft_count,
                        COALESCE(SUM(m.status = 'PUBLISHED'), 0) AS published_count
                    FROM milestones m
                    WHERE m.period_id = ?
                      AND (m.standard_milestone_id IS NULL OR EXISTS (
                          SELECT 1 FROM standard_deadlines sd
                          WHERE sd.standard_milestone_id = m.standard_milestone_id
                      ))
                ");

                    $deadlineCounts->execute([$periodId]);
                    $deadlineStats = $deadlineCounts->fetch(PDO::FETCH_ASSOC);

                    // Get milestone counts.
                    $milestoneCounts = $this->db->prepare("
                    SELECT
                        COUNT(*) AS total_count,
                        SUM(status = 'DRAFT') AS draft_count,
                        SUM(status = 'PUBLISHED') AS published_count
                    FROM milestones m
                    WHERE m.period_id = ?
                      AND m.standard_milestone_id IS NOT NULL
                      AND NOT EXISTS (
                          SELECT 1 FROM standard_deadlines sd
                          WHERE sd.standard_milestone_id = m.standard_milestone_id
                      )
                ");

                    $milestoneCounts->execute([$periodId]);
                    $milestoneStats = $milestoneCounts->fetch(PDO::FETCH_ASSOC);

                    $deadlineTotal = (int) $deadlineStats['total_count'];
                    $deadlineDraft = (int) $deadlineStats['draft_count'];
                    $deadlinePublished = (int) $deadlineStats['published_count'];

                    $milestoneTotal = (int) $milestoneStats['total_count'];
                    $milestoneDraft = (int) $milestoneStats['draft_count'];
                    $milestonePublished = (int) $milestoneStats['published_count'];

                    if (($deadlineTotal + $milestoneTotal) === 0) {
                        throw new \RuntimeException(
                            'At least one deadline or milestone must exist before publishing the schedule.'
                        );
                    }

                    // Already fully published.
                    if (
                        $deadlinePublished === $deadlineTotal &&
                        $milestonePublished === $milestoneTotal
                    ) {
                        $this->db->commit();

                        \App\Core\Session::setFlash(
                            'success',
                            'This research-period schedule has already been published.'
                        );

                        header(
                            'Location: ' . BASE_URL . '/coordinator/schedule?period_id=' . $periodId
                        );
                        exit;
                    }

                    // FIX: only reject if there are statuses other than
                    // DRAFT/PUBLISHED (i.e. inconsistent data). A mix of
                    // drafts and published records is safe to publish —
                    // the UPDATE below only touches DRAFTs.
                    if (
                        $deadlineDraft + $deadlinePublished !== $deadlineTotal ||
                        $milestoneDraft + $milestonePublished !== $milestoneTotal
                    ) {
                        throw new \RuntimeException(
                            'The schedule contains inconsistent statuses. Please review the records before publishing.'
                        );
                    }

                    // Publish each period-specific schedule row exactly once.
                    $publishMilestones = $this->db->prepare("
                        UPDATE milestones
                        SET status = 'PUBLISHED'
                        WHERE period_id = ? AND status = 'DRAFT'
                    ");
                    $publishMilestones->execute([$periodId]);
                    if ($publishMilestones->rowCount() !== ($deadlineDraft + $milestoneDraft)) {
                        throw new \RuntimeException('Not all draft schedule items could be published.');
                    }

                    $this->db->commit();

                    \App\Core\Session::setFlash(
                        'success',
                        'The research-period schedule has been published successfully. Students and supervisors can now view the published items.'
                    );
                } else {

                    throw new \RuntimeException('Invalid schedule action.');
                }
            } catch (\Throwable $e) {

                if ($this->db->inTransaction()) {
                    $this->db->rollBack();
                }

                \App\Core\Session::setFlash(
                    'error',
                    $e->getMessage()
                );
            }

            header(
                'Location: ' . BASE_URL . '/coordinator/schedule?period_id=' . $periodId
            );
            exit;
        }

        // ---------------------------------------------------------
        // GET: Load the selected research period and its schedule
        // ---------------------------------------------------------

        $periodStmt = $this->db->prepare("
        SELECT *
        FROM research_periods
        WHERE period_id = ?
        LIMIT 1
    ");

        $periodStmt->execute([$periodId]);
        $period = $periodStmt->fetch(PDO::FETCH_ASSOC);

        if (!$period) {
            \App\Core\Session::setFlash(
                'error',
                'Research period not found.'
            );

            header('Location: ' . BASE_URL . '/coordinator/research-period');
            exit;
        }

        $scheduleStmt = $this->db->prepare("
            SELECT m.*, m.milestone_id AS deadline_id,
                   DATE_FORMAT(m.due_date, '%Y-%m-%d %H:%i:%s') AS due_at,
                   sd.standard_deadline_id
            FROM milestones m
            LEFT JOIN standard_deadlines sd
                ON sd.standard_milestone_id = m.standard_milestone_id
            WHERE m.period_id = ?
            ORDER BY m.due_date ASC, m.milestone_id ASC
        ");
        $scheduleStmt->execute([$periodId]);
        $allScheduleItems = $scheduleStmt->fetchAll(PDO::FETCH_ASSOC);
        $deadlines = array_values(array_filter($allScheduleItems, static function ($item) {
            return $item['standard_deadline_id'] !== null || $item['standard_milestone_id'] === null;
        }));
        $deadlineIds = array_fill_keys(array_map('intval', array_column($deadlines, 'milestone_id')), true);
        $milestones = array_values(array_filter($allScheduleItems, static function ($item) use ($deadlineIds) {
            return !isset($deadlineIds[(int) $item['milestone_id']]);
        }));

        $deadlineCount = count($deadlines);
        $milestoneCount = count($milestones);

        $allPublished = ($deadlineCount + $milestoneCount) > 0;

        foreach ($deadlines as $deadline) {
            if ($deadline['status'] !== 'PUBLISHED') {
                $allPublished = false;
                break;
            }
        }

        if ($allPublished) {
            foreach ($milestones as $milestone) {
                if ($milestone['status'] !== 'PUBLISHED') {
                    $allPublished = false;
                    break;
                }
            }
        }

        $hasSchedule = ($deadlineCount > 0 || $milestoneCount > 0);

        require_once __DIR__ . '/../Views/coordinator/schedule.php';
    }



    public function extensions()
    {
        // =========================================================
        // HANDLE FORM SUBMISSION
        // =========================================================
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            // CSRF validation
            if (!Csrf::verifyToken($_POST['csrf_token'] ?? '')) {
                Session::setFlash('error', 'Invalid session.');
                header('Location: ' . BASE_URL . '/coordinator/extensions');
                exit;
            }

            $studentId = (int) ($_POST['student_id'] ?? 0);
            $deadlineId = (int) ($_POST['deadline_id'] ?? 0);
            $extendedDate = trim($_POST['extended_due_date'] ?? '');
            $extendedTime = trim($_POST['extended_due_time'] ?? '23:59');
            $reason = trim($_POST['reason'] ?? '');
            $grantedBy = (int) ($_SESSION['user_id'] ?? 0);

            // -----------------------------------------------------
            // Validate required fields
            // -----------------------------------------------------
            if (
                $studentId <= 0 ||
                $deadlineId <= 0 ||
                $extendedDate === '' ||
                $extendedTime === '' ||
                $reason === '' ||
                strlen($reason) > 500 ||
                $grantedBy <= 0
            ) {
                Session::setFlash('error', 'Please complete all required fields.');
                header('Location: ' . BASE_URL . '/coordinator/extensions');
                exit;
            }

            // -----------------------------------------------------
            // Validate date and time
            // -----------------------------------------------------
            $dateTime = DateTime::createFromFormat(
                '!Y-m-d H:i',
                $extendedDate . ' ' . $extendedTime
            );

            if (
                !$dateTime ||
                $dateTime->format('Y-m-d H:i') !== $extendedDate . ' ' . $extendedTime
            ) {
                Session::setFlash('error', 'Invalid extension date or time.');
                header('Location: ' . BASE_URL . '/coordinator/extensions');
                exit;
            }

            $extendedDueAt = $dateTime->format('Y-m-d H:i:s');

            // -----------------------------------------------------
            // Get active research period
            // -----------------------------------------------------
            $periodStmt = $this->db->query("
            SELECT period_id
            FROM research_periods
            WHERE is_active = 1
            LIMIT 1
        ");

            $periodId = (int) $periodStmt->fetchColumn();

            if ($periodId <= 0) {
                Session::setFlash('error', 'No active research period found.');
                header('Location: ' . BASE_URL . '/coordinator/extensions');
                exit;
            }

            // -----------------------------------------------------
            // Validate student and deadline
            // Only active students with active projects and
            // published HARD deadlines are eligible.
            // -----------------------------------------------------
            $validateStmt = $this->db->prepare("
            SELECT
                d.milestone_id AS deadline_id,
                DATE_FORMAT(d.due_date, '%Y-%m-%d %H:%i:%s') AS due_at,
                d.deadline_type
            FROM milestones d
            INNER JOIN projects p
                ON p.period_id = d.period_id
                AND p.student_id = ?
                AND p.is_deleted = 0
            INNER JOIN users u
                ON u.user_id = p.student_id
            WHERE d.milestone_id = ?
              AND d.period_id = ?
              AND d.status = 'PUBLISHED'
              AND d.deadline_type = 'HARD'
              AND u.role = 'STUDENT'
              AND u.is_active = 1
            LIMIT 1
        ");

            $validateStmt->execute([
                $studentId,
                $deadlineId,
                $periodId
            ]);

            $deadline = $validateStmt->fetch(PDO::FETCH_ASSOC);

            if (!$deadline) {
                Session::setFlash(
                    'error',
                    'Invalid student or deadline. Extensions are only available for published hard deadlines.'
                );
                header('Location: ' . BASE_URL . '/coordinator/extensions');
                exit;
            }

            // -----------------------------------------------------
            // Extended date must be later than original deadline
            // -----------------------------------------------------
            if (strtotime($extendedDueAt) <= strtotime($deadline['due_at'])) {
                Session::setFlash(
                    'error',
                    'The extended due date and time must be later than the original deadline.'
                );
                header('Location: ' . BASE_URL . '/coordinator/extensions');
                exit;
            }

            // -----------------------------------------------------
            // Check for an existing extension
            // -----------------------------------------------------
            $duplicateStmt = $this->db->prepare("
            SELECT COUNT(*)
            FROM extensions
            WHERE deadline_id = ?
              AND student_id = ?
        ");

            $duplicateStmt->execute([
                $deadlineId,
                $studentId
            ]);

            if ($duplicateStmt->fetchColumn() > 0) {
                Session::setFlash(
                    'error',
                    'An extension has already been granted to this student for this deadline.'
                );
                header('Location: ' . BASE_URL . '/coordinator/extensions');
                exit;
            }

            // -----------------------------------------------------
            // Insert extension
            // -----------------------------------------------------
            try {
                $insertStmt = $this->db->prepare("
                INSERT INTO extensions (
                    deadline_id,
                    student_id,
                    extended_due_at,
                    reason,
                    granted_by
                )
                VALUES (?, ?, ?, ?, ?)
            ");

                $insertStmt->execute([
                    $deadlineId,
                    $studentId,
                    $extendedDueAt,
                    $reason,
                    $grantedBy
                ]);

                Session::setFlash('success', 'Extension granted successfully.');
            } catch (PDOException $e) {

                if ($e->getCode() === '23000') {
                    Session::setFlash(
                        'error',
                        'An extension already exists for this student and deadline.'
                    );
                } else {
                    error_log('Extension creation error: ' . $e->getMessage());
                    Session::setFlash('error', 'Unable to grant the extension.');
                }
            }

            header('Location: ' . BASE_URL . '/coordinator/extensions');
            exit;
        }

        // =========================================================
        // LOAD ACTIVE RESEARCH PERIOD
        // =========================================================
        $periodStmt = $this->db->query("
        SELECT *
        FROM research_periods
        WHERE is_active = 1
        LIMIT 1
    ");

        $activePeriod = $periodStmt->fetch(PDO::FETCH_ASSOC);
        $periodId = (int) ($activePeriod['period_id'] ?? 0);

        // =========================================================
        // LOAD STUDENTS WITH ACTIVE PROJECTS
        // =========================================================
        $students = [];

        if ($periodId > 0) {

            $studentStmt = $this->db->prepare("
            SELECT DISTINCT
                u.user_id,
                u.full_name,
                u.registration_no
            FROM users u
            INNER JOIN projects p
                ON p.student_id = u.user_id
            WHERE p.period_id = ?
              AND p.is_deleted = 0
              AND u.role = 'STUDENT'
              AND u.is_active = 1
            ORDER BY u.full_name ASC
        ");

            $studentStmt->execute([$periodId]);
            $students = $studentStmt->fetchAll(PDO::FETCH_ASSOC);
        }

        // =========================================================
        // LOAD PUBLISHED HARD DEADLINES
        // =========================================================
        $deadlines = [];

        if ($periodId > 0) {

            $deadlineStmt = $this->db->prepare("
            SELECT
                milestone_id AS deadline_id,
                title,
                DATE_FORMAT(due_date, '%Y-%m-%d %H:%i:%s') AS due_at,
                deadline_type
            FROM milestones
            WHERE period_id = ?
              AND status = 'PUBLISHED'
              AND deadline_type = 'HARD'
            ORDER BY due_date ASC
        ");

            $deadlineStmt->execute([$periodId]);
            $deadlines = $deadlineStmt->fetchAll(PDO::FETCH_ASSOC);
        }

        // =========================================================
        // LOAD GRANTED EXTENSIONS
        // =========================================================
        $extensions = [];

        if ($periodId > 0) {

            $extensionStmt = $this->db->prepare("
            SELECT
                e.extension_id,
                e.student_id,
                e.deadline_id,
                e.extended_due_at,
                e.reason,
                e.granted_at,

                u.full_name AS student_name,
                u.registration_no,

                d.title AS deadline_title,
                DATE_FORMAT(d.due_date, '%Y-%m-%d %H:%i:%s') AS original_due_at,
                d.deadline_type,

                g.full_name AS granted_by_name,

                (
                    SELECT MIN(sv.submitted_at)
                    FROM projects p2
                    INNER JOIN submissions s
                        ON s.project_id = p2.project_id
                    INNER JOIN submission_versions sv
                        ON sv.submission_id = s.submission_id
                    WHERE p2.student_id = e.student_id
                      AND p2.period_id = d.period_id
                      AND p2.is_deleted = 0
                      AND s.deadline_id = e.deadline_id
                      AND sv.submitted_at IS NOT NULL
                ) AS submitted_at

            FROM extensions e

            INNER JOIN users u
                ON u.user_id = e.student_id

            INNER JOIN milestones d
                ON d.milestone_id = e.deadline_id

            INNER JOIN users g
                ON g.user_id = e.granted_by

            WHERE d.period_id = ?
              AND d.deadline_type = 'HARD'

            ORDER BY e.granted_at DESC
        ");

            $extensionStmt->execute([$periodId]);
            $extensions = $extensionStmt->fetchAll(PDO::FETCH_ASSOC);
        }

        // =========================================================
        // CALCULATE EXTENSION OUTCOMES
        // =========================================================
        $now = new DateTime();

        foreach ($extensions as &$extension) {

            $extendedDue = new DateTime($extension['extended_due_at']);

            if (!empty($extension['submitted_at'])) {

                $submittedAt = new DateTime($extension['submitted_at']);

                if ($submittedAt <= $extendedDue) {
                    $extension['outcome'] = 'SUBMITTED_ON_TIME';
                } else {
                    $extension['outcome'] = 'SUBMITTED_LATE';
                }
            } elseif ($now > $extendedDue) {

                $extension['outcome'] = 'OVERDUE';
            } else {

                $extension['outcome'] = 'OPEN';
            }

            // Remaining days
            $extension['days_remaining'] = 0;

            if ($extension['outcome'] === 'OPEN') {
                $difference = $now->diff($extendedDue);
                $extension['days_remaining'] = (int) $difference->format('%a');
            }
        }

        unset($extension);



        // =========================================================
        // LOAD VIEW
        // =========================================================
        require_once __DIR__ . '/../Views/coordinator/extensions.php';
    }
}