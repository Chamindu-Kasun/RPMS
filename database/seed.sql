-- =============================================================
-- RPMS sample data for development and testing
-- All sample accounts use the password: Rpms@2026
-- =============================================================
USE rpms;

INSERT INTO users (full_name, email, password_hash, role, registration_no, department, is_eligible, is_active) VALUES
 ('Dr. Malini Senaratne',  'coordinator@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'COORDINATOR', 'STF-001', 'Computer Science', 0, 1),
 ('Dr. Ruwan Jayasinghe',  'r.jayasinghe@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'SUPERVISOR', 'STF-014', 'Computer Science', 0, 1),
 ('Prof. Anura Gunasekara','a.gunasekara@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'SUPERVISOR', 'STF-007', 'Information Systems', 0, 1),
 ('Dr. Dilani Wickramasinghe','d.wickramasinghe@rpms.local','$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO','SUPERVISOR','STF-021','Computer Science', 0, 1),
 ('Nimali Perera',         'nimali.perera@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2023CS041', 'Computer Science', 1, 1),
 ('Kasun Bandara',         'kasun.bandara@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2023CS017', 'Computer Science', 1, 1),
 ('Tharushi Fernando',     'tharushi.fernando@rpms.local','$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO','STUDENT','2023IS009', 'Information Systems', 1, 1),
 ('Sahan Wijesekara',      'sahan.w@rpms.local',       '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2023CS052', 'Computer Science', 0, 1);

INSERT INTO research_periods (name, start_date, end_date, is_active) VALUES
 ('2026/2027', '2026-09-01', '2027-06-30', 1);

INSERT INTO deadlines (period_id, stage, title, due_at, deadline_type, status, created_by) VALUES
 (1, 'TOPIC_REGISTRATION',      'Register research topic',     '2026-10-16 23:59:00', 'SOFT', 'PUBLISHED', 1),
 (1, 'SUPERVISOR_CONFIRMATION', 'Confirm supervisor',          '2026-10-30 23:59:00', 'HARD', 'PUBLISHED', 1),
 (1, 'PROPOSAL_SUBMISSION',     'Submit research proposal',    '2026-11-27 23:59:00', 'HARD', 'PUBLISHED', 1),
 (1, 'PROGRESS_REPORT',         'Progress report 1',           '2027-02-05 23:59:00', 'SOFT', 'PUBLISHED', 1),
 (1, 'FINAL_REPORT',            'Submit final research report','2027-05-28 23:59:00', 'HARD', 'DRAFT',     1);

INSERT INTO milestones (period_id, title, due_date, is_mandatory, created_by) VALUES
 (1, 'Literature review',              '2027-01-15', 1, 1),
 (1, 'Methodology and design',         '2027-02-12', 1, 1),
 (1, 'Data collection and implementation', '2027-03-05', 1, 1),
 (1, 'Evaluation',                     '2027-04-23', 1, 1);

-- Nimali: project with an accepted supervisor (after one rejection)
INSERT INTO projects (period_id, student_id, supervisor_id, title, research_area, description, status) VALUES
 (1, 5, 2, 'Abstractive Summarisation of Sinhala News Articles Using Transformer Models',
  'Natural Language Processing',
  'Fine-tune a multilingual transformer on Sinhala news articles and evaluate the summaries with ROUGE and human judges.',
  'SUPERVISOR_ASSIGNED');
INSERT INTO supervisor_invitations (project_id, supervisor_id, message, status, response_comment, sent_at, responded_at) VALUES
 (1, 3, 'We discussed this topic on 2 October.', 'REJECTED', 'The topic is outside my research area.', '2026-10-03 09:10:00', '2026-10-05 14:20:00'),
 (1, 2, 'We discussed this topic on 6 October.', 'ACCEPTED', 'Happy to supervise.',                    '2026-10-06 10:00:00', '2026-10-07 08:45:00');

-- Kasun: project waiting for a supervisor's response
INSERT INTO projects (period_id, student_id, title, research_area, description, status) VALUES
 (1, 6, 'Explainable Fake Review Detection for Sri Lankan E-commerce Platforms', 'Machine Learning',
  'Detect fake product reviews and explain each prediction to moderators.', 'AWAITING_SUPERVISOR');
INSERT INTO supervisor_invitations (project_id, supervisor_id, message) VALUES
 (2, 4, 'I would like to work on fake review detection.');

INSERT INTO project_status_history (project_id, from_status, to_status, changed_by, note) VALUES
 (1, NULL, 'DRAFT', 5, 'Project created'),
 (1, 'DRAFT', 'AWAITING_SUPERVISOR', 5, 'Invited Prof. Gunasekara'),
 (1, 'AWAITING_SUPERVISOR', 'DRAFT', 3, 'Invitation rejected'),
 (1, 'DRAFT', 'AWAITING_SUPERVISOR', 5, 'Invited Dr. Jayasinghe'),
 (1, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 2, 'Invitation accepted'),
 (2, NULL, 'DRAFT', 6, 'Project created'),
 (2, 'DRAFT', 'AWAITING_SUPERVISOR', 6, 'Invited Dr. Wickramasinghe');

INSERT INTO project_milestones (project_id, milestone_id)
 SELECT p.project_id, m.milestone_id FROM projects p JOIN milestones m ON m.period_id = p.period_id;



