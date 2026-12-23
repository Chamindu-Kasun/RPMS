<?php

namespace App\Services;

use DateTimeImmutable;
use PDO;
use RuntimeException;
use Throwable;

/**
 * Builds the period schedule.
 */
class ResearchScheduleGenerator
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * Generate draft schedule entries for a research period.
     *
     * @return array{deadlines_generated:int,milestones_generated:int}
     */
    public function generate(int $periodId, int $createdBy): array
    {
        if ($periodId <= 0 || $createdBy <= 0) {
            throw new RuntimeException('A valid research period and coordinator are required.');
        }

        try {
            $this->db->beginTransaction();

            $periodStmt = $this->db->prepare(
                'SELECT period_id, start_date, end_date
                 FROM research_periods
                 WHERE period_id = ?
                 FOR UPDATE'
            );
            $periodStmt->execute([$periodId]);
            $period = $periodStmt->fetch(PDO::FETCH_ASSOC);

            if (!$period) {
                throw new RuntimeException('Research period not found.');
            }

            $existingStmt = $this->db->prepare(
                'SELECT COUNT(*) FROM milestones WHERE period_id = ?'
            );
            $existingStmt->execute([$periodId]);
            if ((int) $existingStmt->fetchColumn() > 0) {
                throw new RuntimeException(
                    'A schedule has already been generated for this research period. Edit the existing draft schedule instead.'
                );
            }

            $start = new DateTimeImmutable($period['start_date']);
            $end = new DateTimeImmutable($period['end_date']);
            if ($end < $start) {
                throw new RuntimeException('The research-period end date must be after its start date.');
            }

            $templatesStmt = $this->db->query(
                "SELECT
                    sm.standard_milestone_id,
                    sm.title,
                    sm.description,
                    sm.evaluator,
                    sm.sequence_no,
                    sd.standard_milestone_id AS deadline_template_id,
                    sd.deadline_type,
                    sd.display_order,
                    sd.schedule_percent
                 FROM standard_milestones sm
                 LEFT JOIN (
                    SELECT
                        standard_milestone_id,
                        MAX(deadline_type) AS deadline_type,
                        MIN(display_order) AS display_order,
                        MAX(schedule_percent) AS schedule_percent
                    FROM standard_deadlines
                    GROUP BY standard_milestone_id
                 ) sd ON sd.standard_milestone_id = sm.standard_milestone_id
                 WHERE sm.is_active = 1
                 ORDER BY sm.sequence_no ASC, sm.standard_milestone_id ASC"
            );
            $templates = $templatesStmt->fetchAll(PDO::FETCH_ASSOC);

            if (!$templates) {
                throw new RuntimeException('No active standard milestones are configured.');
            }

            $totalDays = (int) $start->diff($end)->format('%a');
            $templateCount = count($templates);

            $insertMilestone = $this->db->prepare(
                "INSERT INTO milestones (
                    standard_milestone_id,
                    period_id,
                    title,
                    description,
                    start_date,
                    due_date,
                    deadline_type,
                    is_mandatory,
                    created_by,
                    evaluator,
                    status
                 ) VALUES (?, ?, ?, ?, NULL, ?, ?, 1, ?, ?, 'DRAFT')"
            );

            $projectStmt = $this->db->prepare(
                'SELECT project_id
                 FROM projects
                 WHERE period_id = ? AND is_deleted = 0'
            );
            $projectStmt->execute([$periodId]);
            $projectIds = array_map('intval', $projectStmt->fetchAll(PDO::FETCH_COLUMN));

            $assignProjectMilestone = $this->db->prepare(
                "INSERT IGNORE INTO project_milestones
                    (project_id, milestone_id, status, updated_at)
                 VALUES (?, ?, 'PENDING', NOW())"
            );

            $deadlinesGenerated = 0;
            $milestonesGenerated = 0;

            foreach ($templates as $index => $template) {
                $percent = $template['schedule_percent'];
                if ($percent !== null) {
                    $percent = (float) $percent;
                    if ($percent < 0 || $percent > 100) {
                        throw new RuntimeException(
                            'A standard deadline has an invalid schedule percentage (must be between 0 and 100).'
                        );
                    }
                    $offsetDays = (int) round($totalDays * ($percent / 100));
                } else {
                    $sequenceFraction = ($index + 1) / ($templateCount + 1);
                    $offsetDays = (int) round($totalDays * $sequenceFraction);
                }

                $dueDate = $start->modify('+' . $offsetDays . ' days')->format('Y-m-d') . ' 23:59:00';
                $deadlineType = $template['deadline_type'] ?: 'SOFT';
                $evaluator = in_array($template['evaluator'], ['SUPERVISOR', 'PANEL'], true)
                    ? $template['evaluator']
                    : 'SUPERVISOR';

                $insertMilestone->execute([
                    (int) $template['standard_milestone_id'],
                    $periodId,
                    $template['title'],
                    $template['description'],
                    $dueDate,
                    $deadlineType,
                    $createdBy,
                    $evaluator,
                ]);

                $milestoneId = (int) $this->db->lastInsertId();

                foreach ($projectIds as $projectId) {
                    $assignProjectMilestone->execute([$projectId, $milestoneId]);
                }

                if ($template['deadline_template_id'] !== null) {
                    $deadlinesGenerated++;
                } else {
                    $milestonesGenerated++;
                }
            }

            $this->db->commit();

            return [
                'deadlines_generated' => $deadlinesGenerated,
                'milestones_generated' => $milestonesGenerated,
            ];
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }
}
