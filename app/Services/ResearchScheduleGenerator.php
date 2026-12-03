<?php

namespace App\Services;

use PDO;
use RuntimeException;
use DateTimeImmutable;

class ResearchScheduleGenerator
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * Generate draft deadlines and milestones for a research period.
     *
     * Existing schedules are never overwritten.
     *
     * @return array
     */
    public function generate(int $periodId, int $createdBy): array
    {
        if ($periodId <= 0 || $createdBy <= 0) {
            throw new RuntimeException(
                'Invalid research period or coordinator.'
            );
        }

        $this->db->beginTransaction();

        try {

            // 1. Load and validate research period.
            $periodStmt = $this->db->prepare("
                SELECT period_id, name, start_date, end_date
                FROM research_periods
                WHERE period_id = ?
                FOR UPDATE
            ");

            $periodStmt->execute([$periodId]);

            $period = $periodStmt->fetch(PDO::FETCH_ASSOC);

            if (!$period) {
                throw new RuntimeException(
                    'Research period not found.'
                );
            }

            $startDate = new DateTimeImmutable(
                $period['start_date']
            );

            $endDate = new DateTimeImmutable(
                $period['end_date']
            );

            if ($endDate <= $startDate) {
                throw new RuntimeException(
                    'Research period end date must be after its start date.'
                );
            }

            // 2. Prevent duplicate schedule generation.
            $checkDeadlines = $this->db->prepare("
                SELECT COUNT(*)
                FROM deadlines
                WHERE period_id = ?
            ");

            $checkDeadlines->execute([$periodId]);

            $existingDeadlines = (int) $checkDeadlines->fetchColumn();

            $checkMilestones = $this->db->prepare("
                SELECT COUNT(*)
                FROM milestones
                WHERE period_id = ?
            ");

            $checkMilestones->execute([$periodId]);

            $existingMilestones = (int) $checkMilestones->fetchColumn();

            if ($existingDeadlines > 0 || $existingMilestones > 0) {
                throw new RuntimeException(
                    'This research period already contains deadlines or milestones. '
                    . 'Automatic generation was cancelled to protect existing records.'
                );
            }

            // 3. Load standard deadline templates.
            $deadlineStmt = $this->db->query("
                SELECT
                    standard_deadline_id,
                    title,
                    description,
                    deadline_type,
                    display_order,
                    schedule_percent
                FROM standard_deadlines
                ORDER BY display_order ASC
            ");

            $deadlineTemplates = $deadlineStmt->fetchAll(
                PDO::FETCH_ASSOC
            );

            if (empty($deadlineTemplates)) {
                throw new RuntimeException(
                    'No standard deadline templates are available.'
                );
            }

            // 4. Load active standard milestone templates.
            $milestoneStmt = $this->db->query("
                SELECT
                    standard_milestone_id,
                    title,
                    description,
                    evaluator,
                    sequence_no,
                    schedule_percent
                FROM standard_milestones
                WHERE is_active = 1
                ORDER BY sequence_no ASC
            ");

            $milestoneTemplates = $milestoneStmt->fetchAll(
                PDO::FETCH_ASSOC
            );

            if (empty($milestoneTemplates)) {
                throw new RuntimeException(
                    'No active standard milestone templates are available.'
                );
            }

            // 5. Validate all template percentages.
            foreach ($deadlineTemplates as $template) {
                $this->validatePercentage(
                    $template['schedule_percent'],
                    $template['title']
                );
            }

            foreach ($milestoneTemplates as $template) {
                $this->validatePercentage(
                    $template['schedule_percent'],
                    $template['title']
                );
            }

            // 6. Prepare insert statements.
            $insertDeadline = $this->db->prepare("
                INSERT INTO deadlines (
                    period_id,
                    title,
                    description,
                    due_at,
                    deadline_type,
                    status,
                    created_by
                )
                VALUES (?, ?, ?, ?, ?, 'DRAFT', ?)
            ");

            $insertMilestone = $this->db->prepare("
                INSERT INTO milestones (
                    period_id,
                    title,
                    description,
                    due_date,
                    is_mandatory,
                    created_by,
                    evaluator,
                    status
                )
                VALUES (?, ?, ?, ?, 1, ?, ?, 'DRAFT')
            ");

            $deadlineCount = 0;
            $milestoneCount = 0;

            // 7. Generate deadlines.
            foreach ($deadlineTemplates as $template) {

                $dueDate = $this->calculateDate(
                    $startDate,
                    $endDate,
                    (float) $template['schedule_percent']
                );

                // Keep the existing application convention:
                // deadlines default to 23:59.
                $dueAt = $dueDate . ' 23:59:00';

                $description = $this->limitDescription(
                    $template['description']
                );

                $insertDeadline->execute([
                    $periodId,
                    $template['title'],
                    $description,
                    $dueAt,
                    $template['deadline_type'],
                    $createdBy
                ]);

                $deadlineCount++;
            }

            // 8. Generate milestones.
            foreach ($milestoneTemplates as $template) {

                $dueDate = $this->calculateDate(
                    $startDate,
                    $endDate,
                    (float) $template['schedule_percent']
                );

                $description = $this->limitDescription(
                    $template['description']
                );

                $insertMilestone->execute([
                    $periodId,
                    $template['title'],
                    $description,
                    $dueDate,
                    $createdBy,
                    $template['evaluator']
                ]);

                $milestoneId = (int) $this->db->lastInsertId();

                // 9. Assign this milestone to all current
                // non-deleted projects in the research period.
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
                    $milestoneId,
                    $periodId
                ]);

                $milestoneCount++;
            }

            // 10. Commit everything together.
            $this->db->commit();

            return [
                'period_id' => $periodId,
                'period_name' => $period['name'],
                'deadlines_generated' => $deadlineCount,
                'milestones_generated' => $milestoneCount
            ];

        } catch (\Throwable $e) {

            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $e;
        }
    }

    /**
     * Calculate a date based on the percentage of the period.
     *
     * 0%   = period start
     * 50%  = period midpoint
     * 100% = period end
     */
    private function calculateDate(
        DateTimeImmutable $startDate,
        DateTimeImmutable $endDate,
        float $percentage
    ): string {

        $totalDays = (int) $startDate
            ->diff($endDate)
            ->format('%a');

        $offsetDays = (int) round(
            ($totalDays * $percentage) / 100,
            0,
            PHP_ROUND_HALF_UP
        );

        return $startDate
            ->modify('+' . $offsetDays . ' days')
            ->format('Y-m-d');
    }

    /**
     * Validate the schedule percentage.
     */
    private function validatePercentage(
        $percentage,
        string $title
    ): void {

        if (
            $percentage === null ||
            !is_numeric($percentage) ||
            (float) $percentage < 0 ||
            (float) $percentage > 100
        ) {
            throw new RuntimeException(
                'Invalid schedule percentage for: ' . $title
            );
        }
    }

    private function limitDescription(?string $description): ?string
    {
        if ($description === null) {
            return null;
        }

        return mb_substr($description, 0, 1000);
    }
}
