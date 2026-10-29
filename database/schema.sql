-- =============================================================
-- RPMS - Research Project Management System
-- Database schema (MariaDB 10.4+ / MySQL 8.0+)
-- Run in phpMyAdmin (Import) or: mysql -u root -p < schema.sql
-- =============================================================

DROP DATABASE IF EXISTS rpms;
CREATE DATABASE rpms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE rpms;


-- 1. Users: one account per person
CREATE TABLE users (
  user_id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name        VARCHAR(120) NOT NULL,
  email            VARCHAR(150) NOT NULL,
  password_hash    VARCHAR(255) NOT NULL,
  role             ENUM('STUDENT','SUPERVISOR','COORDINATOR') NOT NULL,
  registration_no  VARCHAR(20)  NOT NULL,           
  department       VARCHAR(120) NOT NULL,
  is_eligible      TINYINT(1)   NOT NULL DEFAULT 0, 
  is_active        TINYINT(1)   NOT NULL DEFAULT 1,
  created_at       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_users_email (email),
  UNIQUE KEY uq_users_registration (registration_no),
  CONSTRAINT chk_users_eligible CHECK (is_eligible = 0 OR role = 'STUDENT')
) ENGINE=InnoDB;

-- -------------------------------------------------------------
-- 2. Research periods (academic years); only one is active
-- -------------------------------------------------------------
CREATE TABLE research_periods (
  period_id   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(40) NOT NULL,
  start_date  DATE        NOT NULL,
  end_date    DATE        NOT NULL,
  is_active   TINYINT(1)  NOT NULL DEFAULT 0,
  created_at  DATETIME    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  active_key  TINYINT(1) AS (IF(is_active = 1, 1, NULL)) STORED,  -- helper for the rule below
  UNIQUE KEY uq_periods_name (name),
  UNIQUE KEY uq_periods_one_active (active_key),                   -- at most one active period
  CONSTRAINT chk_periods_dates CHECK (end_date > start_date)
) ENGINE=InnoDB;

-- -------------------------------------------------------------
-- 3. Deadlines published by the coordinator
-- -------------------------------------------------------------
CREATE TABLE deadlines (
  deadline_id    INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  period_id      INT UNSIGNED NOT NULL,
  stage          ENUM('TOPIC_REGISTRATION','SUPERVISOR_CONFIRMATION','PROPOSAL_SUBMISSION',
                      'PROPOSAL_REVISION','PROGRESS_REPORT','FINAL_REPORT') NOT NULL,
  title          VARCHAR(150) NOT NULL,
  description    VARCHAR(1000) NULL,
  due_at         DATETIME     NOT NULL,
  deadline_type  ENUM('HARD','SOFT') NOT NULL,
  status         ENUM('DRAFT','PUBLISHED') NOT NULL DEFAULT 'DRAFT',
  created_by     INT UNSIGNED NOT NULL,
  created_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_deadlines_period  FOREIGN KEY (period_id)  REFERENCES research_periods(period_id),
  CONSTRAINT fk_deadlines_creator FOREIGN KEY (created_by) REFERENCES users(user_id)
) ENGINE=InnoDB;

-- -------------------------------------------------------------
-- 4. Guidelines (notices, optionally with an attached file)
-- -------------------------------------------------------------
CREATE TABLE guidelines (
  guideline_id     INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  period_id        INT UNSIGNED NOT NULL,
  title            VARCHAR(150) NOT NULL,
  content          TEXT         NOT NULL,
  attachment_path  VARCHAR(255) NULL,   -- random file name under storage/uploads
  attachment_name  VARCHAR(255) NULL,   -- original file name shown to users
  status           ENUM('DRAFT','PUBLISHED') NOT NULL DEFAULT 'DRAFT',
  created_by       INT UNSIGNED NOT NULL,
  published_at     DATETIME NULL,
  created_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_guidelines_period  FOREIGN KEY (period_id)  REFERENCES research_periods(period_id),
  CONSTRAINT fk_guidelines_creator FOREIGN KEY (created_by) REFERENCES users(user_id)
) ENGINE=InnoDB;

-- -------------------------------------------------------------
-- 5. Extensions: a new due date for one student and one deadline
-- -------------------------------------------------------------
CREATE TABLE extensions (
  extension_id     INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  deadline_id      INT UNSIGNED NOT NULL,
  student_id       INT UNSIGNED NOT NULL,
  extended_due_at  DATETIME     NOT NULL,
  reason           VARCHAR(500) NOT NULL,
  granted_by       INT UNSIGNED NOT NULL,
  granted_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_extension_once (deadline_id, student_id),
  CONSTRAINT fk_ext_deadline FOREIGN KEY (deadline_id) REFERENCES deadlines(deadline_id),
  CONSTRAINT fk_ext_student  FOREIGN KEY (student_id)  REFERENCES users(user_id),
  CONSTRAINT fk_ext_granter  FOREIGN KEY (granted_by)  REFERENCES users(user_id)
) ENGINE=InnoDB;

-- -------------------------------------------------------------
-- 6. Projects: one active project per student per period
-- -------------------------------------------------------------
CREATE TABLE projects (
  project_id       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  period_id        INT UNSIGNED NOT NULL,
  student_id       INT UNSIGNED NOT NULL,
  supervisor_id    INT UNSIGNED NULL,               -- set only when an invitation is accepted
  title            VARCHAR(200) NOT NULL,
  research_area    VARCHAR(120) NOT NULL,
  description      TEXT         NOT NULL,
  status           ENUM('DRAFT','AWAITING_SUPERVISOR','SUPERVISOR_ASSIGNED','PROPOSAL_SUBMITTED',
                        'REVISION_REQUIRED','IN_PROGRESS','FINAL_SUBMITTED','COMPLETED')
                   NOT NULL DEFAULT 'DRAFT',
  is_deleted       TINYINT(1)   NOT NULL DEFAULT 0, -- set after an agreed supervisor change
  deleted_by       INT UNSIGNED NULL,
  deleted_at       DATETIME     NULL,
  deletion_reason  VARCHAR(500) NULL,
  created_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  active_student   INT UNSIGNED AS (IF(is_deleted = 0, student_id, NULL)) STORED,
  UNIQUE KEY uq_one_active_project (period_id, active_student),
  CONSTRAINT fk_projects_period     FOREIGN KEY (period_id)     REFERENCES research_periods(period_id),
  CONSTRAINT fk_projects_student    FOREIGN KEY (student_id)    REFERENCES users(user_id),
  CONSTRAINT fk_projects_supervisor FOREIGN KEY (supervisor_id) REFERENCES users(user_id),
  CONSTRAINT fk_projects_deleter    FOREIGN KEY (deleted_by)    REFERENCES users(user_id),
  CONSTRAINT chk_projects_supervisor CHECK (
    supervisor_id IS NOT NULL OR status IN ('DRAFT','AWAITING_SUPERVISOR')),
  CONSTRAINT chk_projects_deletion CHECK (
    is_deleted = 0 OR (deleted_by IS NOT NULL AND deleted_at IS NOT NULL AND deletion_reason IS NOT NULL))
) ENGINE=InnoDB;

-- -------------------------------------------------------------
-- 7. Supervisor invitations: only one PENDING per project
-- -------------------------------------------------------------
CREATE TABLE supervisor_invitations (
  invitation_id     INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  project_id        INT UNSIGNED NOT NULL,
  supervisor_id     INT UNSIGNED NOT NULL,
  message           VARCHAR(1000) NULL,
  status            ENUM('PENDING','ACCEPTED','REJECTED') NOT NULL DEFAULT 'PENDING',
  response_comment  VARCHAR(1000) NULL,
  sent_at           DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  responded_at      DATETIME NULL,
  pending_project   INT UNSIGNED AS (IF(status = 'PENDING', project_id, NULL)) STORED,
  UNIQUE KEY uq_one_pending_invitation (pending_project),
  CONSTRAINT fk_inv_project    FOREIGN KEY (project_id)    REFERENCES projects(project_id),
  CONSTRAINT fk_inv_supervisor FOREIGN KEY (supervisor_id) REFERENCES users(user_id),
  CONSTRAINT chk_inv_response CHECK (
    (status = 'PENDING' AND responded_at IS NULL) OR (status <> 'PENDING' AND responded_at IS NOT NULL))
) ENGINE=InnoDB;

-- -------------------------------------------------------------
-- 8. Programme milestones (apply to every project in a period)
-- -------------------------------------------------------------
CREATE TABLE milestones (
  milestone_id  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  period_id     INT UNSIGNED NOT NULL,
  title         VARCHAR(150) NOT NULL,
  description   VARCHAR(1000) NULL,
  due_date      DATE NOT NULL,
  is_mandatory  TINYINT(1) NOT NULL DEFAULT 1,
  created_by    INT UNSIGNED NOT NULL,
  created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_ms_period  FOREIGN KEY (period_id)  REFERENCES research_periods(period_id),
  CONSTRAINT fk_ms_creator FOREIGN KEY (created_by) REFERENCES users(user_id)
) ENGINE=InnoDB;

-- 9. The status of each programme milestone for each project
CREATE TABLE project_milestones (
  project_id    INT UNSIGNED NOT NULL,
  milestone_id  INT UNSIGNED NOT NULL,
  status        ENUM('PENDING','IN_PROGRESS','COMPLETED') NOT NULL DEFAULT 'PENDING',
  completed_at  DATETIME NULL,
  updated_by    INT UNSIGNED NULL,
  updated_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (project_id, milestone_id),
  CONSTRAINT fk_pm_project   FOREIGN KEY (project_id)   REFERENCES projects(project_id),
  CONSTRAINT fk_pm_milestone FOREIGN KEY (milestone_id) REFERENCES milestones(milestone_id),
  CONSTRAINT fk_pm_updater   FOREIGN KEY (updated_by)   REFERENCES users(user_id)
) ENGINE=InnoDB;

-- -------------------------------------------------------------
-- 10. Submissions and their immutable versions
-- -------------------------------------------------------------
CREATE TABLE submissions (
  submission_id    INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  project_id       INT UNSIGNED NOT NULL,
  type             ENUM('PROPOSAL','DOCUMENT','FINAL_REPORT') NOT NULL,
  deadline_id      INT UNSIGNED NULL,
  title            VARCHAR(200) NOT NULL,
  status           ENUM('DRAFT','SUBMITTED','REVISION_REQUESTED','APPROVED') NOT NULL DEFAULT 'DRAFT',
  current_version  INT UNSIGNED NOT NULL DEFAULT 0,
  created_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_sub_project  FOREIGN KEY (project_id)  REFERENCES projects(project_id),
  CONSTRAINT fk_sub_deadline FOREIGN KEY (deadline_id) REFERENCES deadlines(deadline_id)
) ENGINE=InnoDB;

CREATE TABLE submission_versions (
  version_id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  submission_id      INT UNSIGNED NOT NULL,
  version_no         INT UNSIGNED NOT NULL,
  summary            TEXT NOT NULL,
  change_notes       VARCHAR(1000) NULL,
  file_path          VARCHAR(255) NOT NULL,   -- random name under storage/uploads
  original_filename  VARCHAR(255) NOT NULL,
  file_size          INT UNSIGNED NOT NULL,
  is_late            TINYINT(1) NOT NULL DEFAULT 0,
  created_at         DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  submitted_at       DATETIME NULL,           -- NULL while the version is a draft
  UNIQUE KEY uq_version_no (submission_id, version_no),
  CONSTRAINT fk_ver_submission FOREIGN KEY (submission_id) REFERENCES submissions(submission_id),
  CONSTRAINT chk_ver_size CHECK (file_size <= 10485760)   -- 10 MB
) ENGINE=InnoDB;

-- -------------------------------------------------------------
-- 11. Progress reports
-- -------------------------------------------------------------
CREATE TABLE progress_reports (
  report_id       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  project_id      INT UNSIGNED NOT NULL,
  milestone_id    INT UNSIGNED NULL,
  deadline_id     INT UNSIGNED NULL,
  work_completed  TEXT NOT NULL,
  challenges      TEXT NULL,
  next_steps      TEXT NOT NULL,
  is_late         TINYINT(1) NOT NULL DEFAULT 0,
  submitted_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  reviewed_at     DATETIME NULL,
  CONSTRAINT fk_pr_project   FOREIGN KEY (project_id)   REFERENCES projects(project_id),
  CONSTRAINT fk_pr_milestone FOREIGN KEY (milestone_id) REFERENCES milestones(milestone_id),
  CONSTRAINT fk_pr_deadline  FOREIGN KEY (deadline_id)  REFERENCES deadlines(deadline_id)
) ENGINE=InnoDB;

-- -------------------------------------------------------------
-- 12. Feedback: on exactly one version OR one progress report
-- -------------------------------------------------------------
CREATE TABLE feedback (
  feedback_id  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  reviewer_id  INT UNSIGNED NOT NULL,
  version_id   INT UNSIGNED NULL,
  report_id    INT UNSIGNED NULL,
  comment      TEXT NOT NULL,
  decision     ENUM('COMMENT','REVISION_REQUESTED','APPROVED') NULL,  -- NULL for progress reports
  created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_fb_reviewer FOREIGN KEY (reviewer_id) REFERENCES users(user_id),
  CONSTRAINT fk_fb_version  FOREIGN KEY (version_id)  REFERENCES submission_versions(version_id),
  CONSTRAINT fk_fb_report   FOREIGN KEY (report_id)   REFERENCES progress_reports(report_id),
  CONSTRAINT chk_fb_one_target CHECK (
    (version_id IS NOT NULL AND report_id IS NULL AND decision IS NOT NULL) OR
    (version_id IS NULL AND report_id IS NOT NULL AND decision IS NULL))
) ENGINE=InnoDB;

-- -------------------------------------------------------------
-- 13. Project status history (audit trail of every status change)
-- -------------------------------------------------------------
CREATE TABLE project_status_history (
  history_id   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  project_id   INT UNSIGNED NOT NULL,
  from_status  VARCHAR(30) NULL,
  to_status    VARCHAR(30) NOT NULL,
  changed_by   INT UNSIGNED NOT NULL,
  note         VARCHAR(500) NULL,
  changed_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_hist_project FOREIGN KEY (project_id) REFERENCES projects(project_id),
  CONSTRAINT fk_hist_user    FOREIGN KEY (changed_by) REFERENCES users(user_id)
) ENGINE=InnoDB;

-- -------------------------------------------------------------
-- Application database user (least privilege: no DROP/ALTER/GRANT)
-- Change the password before use and put the same value in config/config.php
-- -------------------------------------------------------------
CREATE USER IF NOT EXISTS 'rpms_app'@'localhost' IDENTIFIED BY 'Chamindu123#';
GRANT SELECT, INSERT, UPDATE, DELETE ON rpms.* TO 'rpms_app'@'localhost';
FLUSH PRIVILEGES;
