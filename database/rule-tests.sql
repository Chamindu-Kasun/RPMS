
USE rpms;

-- 1. A second PENDING invitation for project 2 (Kasun already has one pending)
--    Expected: #1062 Duplicate entry '2' for key 'uq_one_pending_invitation'
INSERT INTO supervisor_invitations (project_id, supervisor_id) VALUES (2, 3);

-- 2. A second active project for the same student in the same period
--    Expected: #1062 Duplicate entry '1-5' for key 'uq_one_active_project'
INSERT INTO projects (period_id, student_id, title, research_area, description)
VALUES (1, 5, 'Another topic', 'Any area', 'Any description');

-- 3. A project moving past AWAITING_SUPERVISOR without a supervisor
--    Expected: #4025 CONSTRAINT `chk_projects_supervisor` failed
UPDATE projects SET status = 'IN_PROGRESS' WHERE project_id = 2;

-- 4. Feedback that belongs to neither a version nor a progress report
--    Expected: #4025 CONSTRAINT `chk_fb_one_target` failed
INSERT INTO feedback (reviewer_id, comment, decision) VALUES (2, 'Looks good', 'COMMENT');

-- 5. A second active research period
--    Expected: #1062 Duplicate entry '1' for key 'uq_periods_one_active'
INSERT INTO research_periods (name, start_date, end_date, is_active)
VALUES ('2027/2028', '2027-09-01', '2028-06-30', 1);

-- 6. A supervisor marked as an eligible student
--    Expected: #4025 CONSTRAINT `chk_users_eligible` failed
UPDATE users SET is_eligible = 1 WHERE user_id = 2;
