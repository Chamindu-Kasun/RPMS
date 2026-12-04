-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 04, 2026 at 03:59 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `rpms`
--

-- --------------------------------------------------------

--
-- Table structure for table `deadlines`
--

CREATE TABLE `deadlines` (
  `deadline_id` int(10) UNSIGNED NOT NULL,
  `period_id` int(10) UNSIGNED NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` varchar(1000) DEFAULT NULL,
  `due_at` datetime NOT NULL,
  `deadline_type` enum('HARD','SOFT') NOT NULL,
  `status` enum('DRAFT','PUBLISHED') NOT NULL DEFAULT 'DRAFT',
  `created_by` int(10) UNSIGNED NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `deadlines`
--

INSERT INTO `deadlines` (`deadline_id`, `period_id`, `title`, `description`, `due_at`, `deadline_type`, `status`, `created_by`, `created_at`, `updated_at`) VALUES
(6, 1, 'Register Research Project and Topic', 'Formally register the research project and submit the proposed research topic/title.', '2026-10-16 23:59:00', 'SOFT', 'PUBLISHED', 1, '2026-11-18 11:52:08', '2026-11-18 14:29:26'),
(7, 1, 'Obtain Supervisor Acceptance', 'Identify a suitable supervisor, discuss the proposed research, and obtain supervision confirmation.', '2026-10-30 23:59:00', 'HARD', 'PUBLISHED', 1, '2026-11-18 11:52:08', '2026-11-18 14:28:23'),
(8, 1, 'Research Ethics Approval', 'Obtain ethical clearance for research involving human participants, surveys, or sensitive data.', '2026-11-13 23:59:00', 'HARD', 'DRAFT', 1, '2026-11-18 11:52:08', '2026-11-18 11:52:08'),
(9, 1, 'Submit Research Proposal', 'Prepare and submit the proposal: background, problem statement, objectives, research questions, scope, and methodology.', '2026-11-27 23:59:00', 'HARD', 'DRAFT', 1, '2026-11-18 11:52:08', '2026-11-18 11:52:08'),
(10, 1, 'Proposal Defence / Presentation', 'Present and justify the proposed research to the evaluation panel and address feedback.', '2026-12-11 23:59:00', 'HARD', 'DRAFT', 1, '2026-11-18 11:52:08', '2026-11-18 11:52:08'),
(11, 1, 'Complete Literature Review', 'Review relevant research papers, journals, and previous studies to identify gaps and establish the theoretical foundation.', '2026-12-31 23:59:00', 'SOFT', 'PUBLISHED', 1, '2026-11-18 11:52:08', '2026-11-20 09:45:03'),
(12, 1, 'Supervisor Progress Meetings', 'Conduct regular meetings to discuss research progress, resolve issues, and obtain academic guidance.', '2027-01-15 23:59:00', 'SOFT', 'DRAFT', 1, '2026-11-18 11:52:08', '2026-11-18 11:52:08'),
(13, 1, 'Submit Progress Report 1', 'Report completed activities, literature review findings, research progress, and challenges.', '2027-01-29 23:59:00', 'SOFT', 'DRAFT', 1, '2026-11-18 11:52:08', '2026-11-18 11:52:08'),
(14, 1, 'Complete System Design and Methodology', 'Finalise the research methodology, system architecture, conceptual framework, design specifications, and technologies.', '2027-02-12 23:59:00', 'SOFT', 'DRAFT', 1, '2026-11-18 11:52:08', '2026-11-18 11:52:08'),
(15, 1, 'Submit Progress Report 2', 'Provide an update on research progress, system design, implementation, experiments, or data collection.', '2027-02-26 23:59:00', 'SOFT', 'DRAFT', 1, '2026-11-18 11:52:08', '2026-11-18 11:52:08'),
(16, 1, 'Complete Research Development / Implementation', 'Develop the proposed system, implement the research model, conduct experiments, or carry out planned research activities.', '2027-03-12 23:59:00', 'SOFT', 'DRAFT', 1, '2026-11-18 11:52:08', '2026-11-18 11:52:08'),
(17, 1, 'Interim Evaluation', 'Present the current research progress and demonstrate completed work to the evaluation panel.', '2027-03-26 23:59:00', 'HARD', 'DRAFT', 1, '2026-11-18 11:52:08', '2026-11-18 11:52:08'),
(18, 1, 'Complete Testing and Data Collection', 'Conduct testing, experiments, surveys, or interviews and analyse collected data to evaluate outcomes.', '2027-04-09 23:59:00', 'SOFT', 'DRAFT', 1, '2026-11-18 11:52:08', '2026-11-18 11:52:08'),
(19, 1, 'Research Paper / Publication Submission', 'Prepare and submit a research paper based on the findings to a relevant conference or journal, if required.', '2027-04-23 23:59:00', 'SOFT', 'DRAFT', 1, '2026-11-18 11:52:08', '2026-11-18 11:52:08'),
(20, 1, 'Final Project Demonstration', 'Demonstrate the completed application, prototype, model, or proposed research solution.', '2027-05-14 23:59:00', 'HARD', 'DRAFT', 1, '2026-11-18 11:52:08', '2026-11-18 11:52:08'),
(21, 1, 'Submit Final Research Dissertation', 'Prepare and submit the complete dissertation including methodology, implementation, results, discussion, and conclusion.', '2027-05-28 23:59:00', 'HARD', 'DRAFT', 1, '2026-11-18 11:52:08', '2026-11-18 11:52:08'),
(22, 1, 'Final Research Presentation / Viva', 'Present the completed research, explain findings, and answer questions from the evaluation panel.', '2027-06-11 23:59:00', 'HARD', 'DRAFT', 1, '2026-11-18 11:52:08', '2026-11-18 11:52:08'),
(23, 1, 'Submit Revised Dissertation (Final Copy)', 'Incorporate corrections and recommendations from the evaluation panel and submit the final approved dissertation.', '2027-06-25 23:59:00', 'HARD', 'DRAFT', 1, '2026-11-18 11:52:08', '2026-11-18 11:52:08'),
(78, 5, 'Register Research Project and Topic', 'Formally register the research project and submit the proposed research topic/title.', '2027-09-16 23:59:00', 'SOFT', 'PUBLISHED', 1, '2026-12-01 16:11:57', '2026-12-01 16:12:35'),
(79, 5, 'Obtain Supervisor Acceptance', 'Identify a suitable supervisor, discuss the proposed research, and obtain supervision confirmation.', '2027-09-25 23:59:00', 'HARD', 'PUBLISHED', 1, '2026-12-01 16:11:57', '2026-12-01 16:12:35'),
(80, 5, 'Research Ethics Approval', 'Obtain ethical clearance for research involving human participants, surveys, or sensitive data.', '2027-10-16 23:59:00', 'HARD', 'PUBLISHED', 1, '2026-12-01 16:11:57', '2026-12-01 16:12:35'),
(81, 5, 'Submit Research Proposal', 'Prepare and submit the proposal: background, problem statement, objectives, research questions, scope, and methodology.', '2027-11-01 23:59:00', 'HARD', 'PUBLISHED', 1, '2026-12-01 16:11:57', '2026-12-01 16:12:35'),
(82, 5, 'Proposal Defence / Presentation', 'Present and justify the proposed research to the evaluation panel and address feedback.', '2027-11-16 23:59:00', 'HARD', 'PUBLISHED', 1, '2026-12-01 16:11:57', '2026-12-01 16:12:35'),
(83, 5, 'Complete Literature Review', 'Review relevant research papers, journals, and previous studies to identify gaps and establish the theoretical foundation.', '2027-12-16 23:59:00', 'SOFT', 'PUBLISHED', 1, '2026-12-01 16:11:57', '2026-12-01 16:12:35'),
(84, 5, 'Supervisor Progress Meetings', 'Conduct regular meetings to discuss research progress, resolve issues, and obtain academic guidance.', '2028-05-31 23:59:00', 'SOFT', 'PUBLISHED', 1, '2026-12-01 16:11:57', '2026-12-01 16:12:35'),
(85, 5, 'Submit Progress Report 1', 'Report completed activities, literature review findings, research progress, and challenges.', '2027-12-31 23:59:00', 'SOFT', 'PUBLISHED', 1, '2026-12-01 16:11:57', '2026-12-01 16:12:35'),
(86, 5, 'Complete System Design and Methodology', 'Finalise the research methodology, system architecture, conceptual framework, design specifications, and technologies.', '2028-01-31 23:59:00', 'SOFT', 'PUBLISHED', 1, '2026-12-01 16:11:57', '2026-12-01 16:12:35'),
(87, 5, 'Submit Progress Report 2', 'Provide an update on research progress, system design, implementation, experiments, or data collection.', '2028-03-01 23:59:00', 'SOFT', 'PUBLISHED', 1, '2026-12-01 16:11:57', '2026-12-01 16:12:35'),
(88, 5, 'Complete Research Development / Implementation', 'Develop the proposed system, implement the research model, conduct experiments, or carry out planned research activities.', '2028-04-15 23:59:00', 'SOFT', 'PUBLISHED', 1, '2026-12-01 16:11:57', '2026-12-01 16:12:35'),
(89, 5, 'Interim Evaluation', 'Present the current research progress and demonstrate completed work to the evaluation panel.', '2028-03-16 23:59:00', 'HARD', 'PUBLISHED', 1, '2026-12-01 16:11:57', '2026-12-01 16:12:35'),
(90, 5, 'Complete Testing and Data Collection', 'Conduct testing, experiments, surveys, or interviews and analyse collected data to evaluate outcomes.', '2028-04-30 23:59:00', 'SOFT', 'PUBLISHED', 1, '2026-12-01 16:11:57', '2026-12-01 16:12:35'),
(91, 5, 'Research Paper / Publication Submission', 'Prepare and submit a research paper based on the findings to a relevant conference or journal, if required.', '2028-05-16 23:59:00', 'SOFT', 'PUBLISHED', 1, '2026-12-01 16:11:57', '2026-12-01 16:12:35'),
(92, 5, 'Final Project Demonstration', 'Demonstrate the completed application, prototype, model, or proposed research solution.', '2028-05-31 23:59:00', 'HARD', 'PUBLISHED', 1, '2026-12-01 16:11:57', '2026-12-01 16:12:35'),
(93, 5, 'Submit Final Research Dissertation', 'Prepare and submit the complete dissertation including methodology, implementation, results, discussion, and conclusion.', '2028-06-15 23:59:00', 'HARD', 'PUBLISHED', 1, '2026-12-01 16:11:57', '2026-12-01 16:12:35'),
(94, 5, 'Final Research Presentation / Viva', 'Present the completed research, explain findings, and answer questions from the evaluation panel.', '2028-06-24 23:59:00', 'HARD', 'PUBLISHED', 1, '2026-12-01 16:11:57', '2026-12-01 16:12:35'),
(95, 5, 'Submit Revised Dissertation (Final Copy)', 'Incorporate corrections and recommendations from the evaluation panel and submit the final approved dissertation.', '2028-06-30 23:59:00', 'HARD', 'PUBLISHED', 1, '2026-12-01 16:11:57', '2026-12-01 16:12:35'),
(96, 6, 'Register Research Project and Topic', 'Formally register the research project and submit the proposed research topic/title.', '2023-09-19 23:59:00', 'SOFT', 'PUBLISHED', 1, '2026-12-04 12:53:11', '2026-12-04 12:53:11'),
(97, 7, 'Register Research Project and Topic', 'Formally register the research project and submit the proposed research topic/title.', '2024-09-19 23:59:00', 'SOFT', 'PUBLISHED', 1, '2026-12-04 12:53:11', '2026-12-04 12:53:11'),
(98, 8, 'Register Research Project and Topic', 'Formally register the research project and submit the proposed research topic/title.', '2025-09-19 23:59:00', 'SOFT', 'PUBLISHED', 1, '2026-12-04 12:53:11', '2026-12-04 12:53:11'),
(99, 6, 'Obtain Supervisor Acceptance', 'Identify a suitable supervisor, discuss the proposed research, and obtain supervision confirmation.', '2023-09-30 23:59:00', 'HARD', 'PUBLISHED', 1, '2026-12-04 12:53:11', '2026-12-04 12:53:11'),
(100, 7, 'Obtain Supervisor Acceptance', 'Identify a suitable supervisor, discuss the proposed research, and obtain supervision confirmation.', '2024-09-30 23:59:00', 'HARD', 'PUBLISHED', 1, '2026-12-04 12:53:11', '2026-12-04 12:53:11'),
(101, 8, 'Obtain Supervisor Acceptance', 'Identify a suitable supervisor, discuss the proposed research, and obtain supervision confirmation.', '2025-09-30 23:59:00', 'HARD', 'PUBLISHED', 1, '2026-12-04 12:53:11', '2026-12-04 12:53:11'),
(102, 6, 'Research Ethics Approval', 'Obtain ethical clearance for research involving human participants, surveys, or sensitive data.', '2023-10-26 23:59:00', 'HARD', 'PUBLISHED', 1, '2026-12-04 12:53:11', '2026-12-04 12:53:11'),
(103, 7, 'Research Ethics Approval', 'Obtain ethical clearance for research involving human participants, surveys, or sensitive data.', '2024-10-26 23:59:00', 'HARD', 'PUBLISHED', 1, '2026-12-04 12:53:11', '2026-12-04 12:53:11'),
(104, 8, 'Research Ethics Approval', 'Obtain ethical clearance for research involving human participants, surveys, or sensitive data.', '2025-10-26 23:59:00', 'HARD', 'PUBLISHED', 1, '2026-12-04 12:53:11', '2026-12-04 12:53:11'),
(105, 6, 'Submit Research Proposal', 'Prepare and submit the proposal: background, problem statement, objectives, research questions, scope, and methodology.', '2023-11-13 23:59:00', 'HARD', 'PUBLISHED', 1, '2026-12-04 12:53:11', '2026-12-04 12:53:11'),
(106, 7, 'Submit Research Proposal', 'Prepare and submit the proposal: background, problem statement, objectives, research questions, scope, and methodology.', '2024-11-13 23:59:00', 'HARD', 'PUBLISHED', 1, '2026-12-04 12:53:11', '2026-12-04 12:53:11'),
(107, 8, 'Submit Research Proposal', 'Prepare and submit the proposal: background, problem statement, objectives, research questions, scope, and methodology.', '2025-11-13 23:59:00', 'HARD', 'PUBLISHED', 1, '2026-12-04 12:53:11', '2026-12-04 12:53:11'),
(108, 6, 'Proposal Defence / Presentation', 'Present and justify the proposed research to the evaluation panel and address feedback.', '2023-12-01 23:59:00', 'HARD', 'PUBLISHED', 1, '2026-12-04 12:53:11', '2026-12-04 12:53:11'),
(109, 7, 'Proposal Defence / Presentation', 'Present and justify the proposed research to the evaluation panel and address feedback.', '2024-12-01 23:59:00', 'HARD', 'PUBLISHED', 1, '2026-12-04 12:53:11', '2026-12-04 12:53:11'),
(110, 8, 'Proposal Defence / Presentation', 'Present and justify the proposed research to the evaluation panel and address feedback.', '2025-12-01 23:59:00', 'HARD', 'PUBLISHED', 1, '2026-12-04 12:53:11', '2026-12-04 12:53:11'),
(111, 6, 'Complete Literature Review', 'Review relevant research papers, journals, and previous studies to identify gaps and establish the theoretical foundation.', '2024-01-07 23:59:00', 'SOFT', 'PUBLISHED', 1, '2026-12-04 12:53:11', '2026-12-04 12:53:11'),
(112, 7, 'Complete Literature Review', 'Review relevant research papers, journals, and previous studies to identify gaps and establish the theoretical foundation.', '2025-01-06 23:59:00', 'SOFT', 'PUBLISHED', 1, '2026-12-04 12:53:11', '2026-12-04 12:53:11'),
(113, 8, 'Complete Literature Review', 'Review relevant research papers, journals, and previous studies to identify gaps and establish the theoretical foundation.', '2026-01-06 23:59:00', 'SOFT', 'PUBLISHED', 1, '2026-12-04 12:53:11', '2026-12-04 12:53:11'),
(114, 6, 'Supervisor Progress Meetings', 'Conduct regular meetings to discuss research progress, resolve issues, and obtain academic guidance.', '2024-07-26 23:59:00', 'SOFT', 'PUBLISHED', 1, '2026-12-04 12:53:11', '2026-12-04 12:53:11'),
(115, 7, 'Supervisor Progress Meetings', 'Conduct regular meetings to discuss research progress, resolve issues, and obtain academic guidance.', '2025-07-26 23:59:00', 'SOFT', 'PUBLISHED', 1, '2026-12-04 12:53:11', '2026-12-04 12:53:11'),
(116, 8, 'Supervisor Progress Meetings', 'Conduct regular meetings to discuss research progress, resolve issues, and obtain academic guidance.', '2026-07-26 23:59:00', 'SOFT', 'PUBLISHED', 1, '2026-12-04 12:53:11', '2026-12-04 12:53:11'),
(117, 6, 'Submit Progress Report 1', 'Report completed activities, literature review findings, research progress, and challenges.', '2024-01-25 23:59:00', 'SOFT', 'PUBLISHED', 1, '2026-12-04 12:53:11', '2026-12-04 12:53:11'),
(118, 7, 'Submit Progress Report 1', 'Report completed activities, literature review findings, research progress, and challenges.', '2025-01-25 23:59:00', 'SOFT', 'PUBLISHED', 1, '2026-12-04 12:53:11', '2026-12-04 12:53:11'),
(119, 8, 'Submit Progress Report 1', 'Report completed activities, literature review findings, research progress, and challenges.', '2026-01-25 23:59:00', 'SOFT', 'PUBLISHED', 1, '2026-12-04 12:53:11', '2026-12-04 12:53:11'),
(120, 6, 'Complete System Design and Methodology', 'Finalise the research methodology, system architecture, conceptual framework, design specifications, and technologies.', '2024-03-02 23:59:00', 'SOFT', 'PUBLISHED', 1, '2026-12-04 12:53:11', '2026-12-04 12:53:11'),
(121, 7, 'Complete System Design and Methodology', 'Finalise the research methodology, system architecture, conceptual framework, design specifications, and technologies.', '2025-03-02 23:59:00', 'SOFT', 'PUBLISHED', 1, '2026-12-04 12:53:11', '2026-12-04 12:53:11'),
(122, 8, 'Complete System Design and Methodology', 'Finalise the research methodology, system architecture, conceptual framework, design specifications, and technologies.', '2026-03-02 23:59:00', 'SOFT', 'PUBLISHED', 1, '2026-12-04 12:53:11', '2026-12-04 12:53:11'),
(123, 6, 'Submit Progress Report 2', 'Provide an update on research progress, system design, implementation, experiments, or data collection.', '2024-04-07 23:59:00', 'SOFT', 'PUBLISHED', 1, '2026-12-04 12:53:11', '2026-12-04 12:53:11'),
(124, 7, 'Submit Progress Report 2', 'Provide an update on research progress, system design, implementation, experiments, or data collection.', '2025-04-07 23:59:00', 'SOFT', 'PUBLISHED', 1, '2026-12-04 12:53:11', '2026-12-04 12:53:11'),
(125, 8, 'Submit Progress Report 2', 'Provide an update on research progress, system design, implementation, experiments, or data collection.', '2026-04-07 23:59:00', 'SOFT', 'PUBLISHED', 1, '2026-12-04 12:53:11', '2026-12-04 12:53:11'),
(126, 6, 'Complete Research Development / Implementation', 'Develop the proposed system, implement the research model, conduct experiments, or carry out planned research activities.', '2024-06-01 23:59:00', 'SOFT', 'PUBLISHED', 1, '2026-12-04 12:53:11', '2026-12-04 12:53:11'),
(127, 7, 'Complete Research Development / Implementation', 'Develop the proposed system, implement the research model, conduct experiments, or carry out planned research activities.', '2025-06-01 23:59:00', 'SOFT', 'PUBLISHED', 1, '2026-12-04 12:53:11', '2026-12-04 12:53:11'),
(128, 8, 'Complete Research Development / Implementation', 'Develop the proposed system, implement the research model, conduct experiments, or carry out planned research activities.', '2026-06-01 23:59:00', 'SOFT', 'PUBLISHED', 1, '2026-12-04 12:53:11', '2026-12-04 12:53:11'),
(129, 6, 'Interim Evaluation', 'Present the current research progress and demonstrate completed work to the evaluation panel.', '2024-04-25 23:59:00', 'HARD', 'PUBLISHED', 1, '2026-12-04 12:53:11', '2026-12-04 12:53:11'),
(130, 7, 'Interim Evaluation', 'Present the current research progress and demonstrate completed work to the evaluation panel.', '2025-04-26 23:59:00', 'HARD', 'PUBLISHED', 1, '2026-12-04 12:53:11', '2026-12-04 12:53:11'),
(131, 8, 'Interim Evaluation', 'Present the current research progress and demonstrate completed work to the evaluation panel.', '2026-04-26 23:59:00', 'HARD', 'PUBLISHED', 1, '2026-12-04 12:53:11', '2026-12-04 12:53:11'),
(132, 6, 'Complete Testing and Data Collection', 'Conduct testing, experiments, surveys, or interviews and analyse collected data to evaluate outcomes.', '2024-06-19 23:59:00', 'SOFT', 'PUBLISHED', 1, '2026-12-04 12:53:11', '2026-12-04 12:53:11'),
(133, 7, 'Complete Testing and Data Collection', 'Conduct testing, experiments, surveys, or interviews and analyse collected data to evaluate outcomes.', '2025-06-19 23:59:00', 'SOFT', 'PUBLISHED', 1, '2026-12-04 12:53:11', '2026-12-04 12:53:11'),
(134, 8, 'Complete Testing and Data Collection', 'Conduct testing, experiments, surveys, or interviews and analyse collected data to evaluate outcomes.', '2026-06-19 23:59:00', 'SOFT', 'PUBLISHED', 1, '2026-12-04 12:53:11', '2026-12-04 12:53:11'),
(135, 6, 'Research Paper / Publication Submission', 'Prepare and submit a research paper based on the findings to a relevant conference or journal, if required.', '2024-07-07 23:59:00', 'SOFT', 'PUBLISHED', 1, '2026-12-04 12:53:11', '2026-12-04 12:53:11'),
(136, 7, 'Research Paper / Publication Submission', 'Prepare and submit a research paper based on the findings to a relevant conference or journal, if required.', '2025-07-07 23:59:00', 'SOFT', 'PUBLISHED', 1, '2026-12-04 12:53:11', '2026-12-04 12:53:11'),
(137, 8, 'Research Paper / Publication Submission', 'Prepare and submit a research paper based on the findings to a relevant conference or journal, if required.', '2026-07-07 23:59:00', 'SOFT', 'PUBLISHED', 1, '2026-12-04 12:53:11', '2026-12-04 12:53:11'),
(138, 6, 'Final Project Demonstration', 'Demonstrate the completed application, prototype, model, or proposed research solution.', '2024-07-26 23:59:00', 'HARD', 'PUBLISHED', 1, '2026-12-04 12:53:11', '2026-12-04 12:53:11'),
(139, 7, 'Final Project Demonstration', 'Demonstrate the completed application, prototype, model, or proposed research solution.', '2025-07-26 23:59:00', 'HARD', 'PUBLISHED', 1, '2026-12-04 12:53:11', '2026-12-04 12:53:11'),
(140, 8, 'Final Project Demonstration', 'Demonstrate the completed application, prototype, model, or proposed research solution.', '2026-07-26 23:59:00', 'HARD', 'PUBLISHED', 1, '2026-12-04 12:53:11', '2026-12-04 12:53:11'),
(141, 6, 'Submit Final Research Dissertation', 'Prepare and submit the complete dissertation including methodology, implementation, results, discussion, and conclusion.', '2024-08-13 23:59:00', 'HARD', 'PUBLISHED', 1, '2026-12-04 12:53:11', '2026-12-04 12:53:11'),
(142, 7, 'Submit Final Research Dissertation', 'Prepare and submit the complete dissertation including methodology, implementation, results, discussion, and conclusion.', '2025-08-13 23:59:00', 'HARD', 'PUBLISHED', 1, '2026-12-04 12:53:11', '2026-12-04 12:53:11'),
(143, 8, 'Submit Final Research Dissertation', 'Prepare and submit the complete dissertation including methodology, implementation, results, discussion, and conclusion.', '2026-08-13 23:59:00', 'HARD', 'PUBLISHED', 1, '2026-12-04 12:53:11', '2026-12-04 12:53:11'),
(144, 6, 'Final Research Presentation / Viva', 'Present the completed research, explain findings, and answer questions from the evaluation panel.', '2024-08-24 23:59:00', 'HARD', 'PUBLISHED', 1, '2026-12-04 12:53:11', '2026-12-04 12:53:11'),
(145, 7, 'Final Research Presentation / Viva', 'Present the completed research, explain findings, and answer questions from the evaluation panel.', '2025-08-24 23:59:00', 'HARD', 'PUBLISHED', 1, '2026-12-04 12:53:11', '2026-12-04 12:53:11'),
(146, 8, 'Final Research Presentation / Viva', 'Present the completed research, explain findings, and answer questions from the evaluation panel.', '2026-08-24 23:59:00', 'HARD', 'PUBLISHED', 1, '2026-12-04 12:53:11', '2026-12-04 12:53:11'),
(147, 6, 'Submit Revised Dissertation (Final Copy)', 'Incorporate corrections and recommendations from the evaluation panel and submit the final approved dissertation.', '2024-08-31 23:59:00', 'HARD', 'PUBLISHED', 1, '2026-12-04 12:53:11', '2026-12-04 12:53:11'),
(148, 7, 'Submit Revised Dissertation (Final Copy)', 'Incorporate corrections and recommendations from the evaluation panel and submit the final approved dissertation.', '2025-08-31 23:59:00', 'HARD', 'PUBLISHED', 1, '2026-12-04 12:53:11', '2026-12-04 12:53:11'),
(149, 8, 'Submit Revised Dissertation (Final Copy)', 'Incorporate corrections and recommendations from the evaluation panel and submit the final approved dissertation.', '2026-08-31 23:59:00', 'HARD', 'PUBLISHED', 1, '2026-12-04 12:53:11', '2026-12-04 12:53:11');

-- --------------------------------------------------------

--
-- Table structure for table `extensions`
--

CREATE TABLE `extensions` (
  `extension_id` int(10) UNSIGNED NOT NULL,
  `deadline_id` int(10) UNSIGNED NOT NULL,
  `student_id` int(10) UNSIGNED NOT NULL,
  `extended_due_at` datetime NOT NULL,
  `reason` varchar(500) NOT NULL,
  `granted_by` int(10) UNSIGNED NOT NULL,
  `granted_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `feedback_id` int(10) UNSIGNED NOT NULL,
  `reviewer_id` int(10) UNSIGNED NOT NULL,
  `version_id` int(10) UNSIGNED DEFAULT NULL,
  `report_id` int(10) UNSIGNED DEFAULT NULL,
  `comment` text NOT NULL,
  `decision` enum('COMMENT','REVISION_REQUESTED','APPROVED') DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`feedback_id`, `reviewer_id`, `version_id`, `report_id`, `comment`, `decision`, `created_at`) VALUES
(2, 4, 900, NULL, 'Need revision', 'REVISION_REQUESTED', '2026-11-20 16:27:11'),
(3, 547, 905, NULL, 'The submitted proposal requires further improvements. Please address the identified weaknesses, improve the supporting literature and clarify the research methodology before resubmission.', 'REVISION_REQUESTED', '2026-12-04 15:36:24'),
(4, 547, 906, NULL, 'The submitted proposal requires further improvements. Please address the identified weaknesses, improve the supporting literature and clarify the research methodology before resubmission.', 'REVISION_REQUESTED', '2026-12-04 15:36:24'),
(5, 547, 907, NULL, 'The submitted proposal requires further improvements. Please address the identified weaknesses, improve the supporting literature and clarify the research methodology before resubmission.', 'REVISION_REQUESTED', '2026-12-04 15:36:24'),
(6, 548, 908, NULL, 'The submitted proposal requires further improvements. Please address the identified weaknesses, improve the supporting literature and clarify the research methodology before resubmission.', 'REVISION_REQUESTED', '2026-12-04 15:36:24'),
(7, 548, 909, NULL, 'The submitted proposal has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(8, 2, 911, NULL, 'The submitted proposal has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(9, 3, 913, NULL, 'The submitted proposal has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(10, 3, 915, NULL, 'The submitted proposal has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(11, 4, 917, NULL, 'The submitted proposal has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(12, 4, 919, NULL, 'The submitted proposal has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(13, 544, 921, NULL, 'The submitted proposal has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(14, 544, 922, NULL, 'The submitted document has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(15, 544, 923, NULL, 'The submitted final_report has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(16, 544, 924, NULL, 'The submitted proposal has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(17, 544, 925, NULL, 'The submitted document has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(18, 544, 926, NULL, 'The submitted final_report has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(19, 544, 927, NULL, 'The submitted proposal has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(20, 544, 928, NULL, 'The submitted document has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(21, 544, 929, NULL, 'The submitted final_report has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(22, 544, 930, NULL, 'The submitted proposal has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(23, 544, 931, NULL, 'The submitted document has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(24, 544, 932, NULL, 'The submitted final_report has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(25, 545, 933, NULL, 'The submitted proposal has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(26, 545, 934, NULL, 'The submitted document has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(27, 545, 935, NULL, 'The submitted final_report has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(28, 545, 936, NULL, 'The submitted proposal has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(29, 545, 937, NULL, 'The submitted document has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(30, 545, 938, NULL, 'The submitted final_report has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(31, 545, 939, NULL, 'The submitted proposal has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(32, 545, 940, NULL, 'The submitted document has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(33, 545, 941, NULL, 'The submitted final_report has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(34, 546, 942, NULL, 'The submitted proposal has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(35, 546, 943, NULL, 'The submitted document has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(36, 546, 944, NULL, 'The submitted final_report has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(37, 546, 945, NULL, 'The submitted proposal has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(38, 546, 946, NULL, 'The submitted document has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(39, 546, 947, NULL, 'The submitted final_report has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(40, 546, 948, NULL, 'The submitted proposal has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(41, 546, 949, NULL, 'The submitted document has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(42, 546, 950, NULL, 'The submitted final_report has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(43, 547, 951, NULL, 'The submitted proposal has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(44, 547, 952, NULL, 'The submitted document has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(45, 547, 953, NULL, 'The submitted final_report has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(46, 547, 954, NULL, 'The submitted proposal has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(47, 547, 955, NULL, 'The submitted document has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(48, 547, 956, NULL, 'The submitted final_report has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(49, 547, 957, NULL, 'The submitted proposal has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(50, 547, 958, NULL, 'The submitted document has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(51, 547, 959, NULL, 'The submitted final_report has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(52, 548, 960, NULL, 'The submitted proposal has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(53, 548, 961, NULL, 'The submitted document has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(54, 548, 962, NULL, 'The submitted final_report has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(55, 548, 963, NULL, 'The submitted proposal has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(56, 548, 965, NULL, 'The submitted proposal requires further improvements. Please address the identified weaknesses, improve the supporting literature and clarify the research methodology before resubmission.', 'REVISION_REQUESTED', '2026-12-04 15:36:24'),
(57, 544, 966, NULL, 'The submitted proposal has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(58, 544, 967, NULL, 'The submitted document has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(59, 544, 968, NULL, 'The submitted final_report has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(60, 544, 969, NULL, 'The submitted proposal has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(61, 544, 970, NULL, 'The submitted document has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(62, 544, 971, NULL, 'The submitted final_report has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(63, 544, 972, NULL, 'The submitted proposal has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(64, 544, 973, NULL, 'The submitted document has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(65, 544, 974, NULL, 'The submitted final_report has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(66, 544, 975, NULL, 'The submitted proposal has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(67, 544, 976, NULL, 'The submitted document has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(68, 544, 977, NULL, 'The submitted final_report has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(69, 545, 978, NULL, 'The submitted proposal has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(70, 545, 979, NULL, 'The submitted document has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(71, 545, 980, NULL, 'The submitted final_report has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(72, 545, 981, NULL, 'The submitted proposal has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(73, 545, 982, NULL, 'The submitted document has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(74, 545, 983, NULL, 'The submitted final_report has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(75, 545, 984, NULL, 'The submitted proposal has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(76, 545, 985, NULL, 'The submitted document has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(77, 545, 986, NULL, 'The submitted final_report has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(78, 546, 987, NULL, 'The submitted proposal has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(79, 546, 988, NULL, 'The submitted document has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(80, 546, 989, NULL, 'The submitted final_report has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(81, 546, 990, NULL, 'The submitted proposal has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(82, 546, 991, NULL, 'The submitted document has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(83, 546, 992, NULL, 'The submitted final_report has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(84, 546, 993, NULL, 'The submitted proposal has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(85, 546, 994, NULL, 'The submitted document has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(86, 546, 995, NULL, 'The submitted final_report has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(87, 547, 996, NULL, 'The submitted proposal has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(88, 547, 997, NULL, 'The submitted document has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(89, 547, 998, NULL, 'The submitted final_report has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(90, 547, 999, NULL, 'The submitted proposal has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(91, 547, 1000, NULL, 'The submitted document has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(92, 547, 1001, NULL, 'The submitted final_report has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(93, 547, 1002, NULL, 'The submitted proposal has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(94, 547, 1003, NULL, 'The submitted document has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(95, 547, 1004, NULL, 'The submitted final_report has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(96, 548, 1005, NULL, 'The submitted proposal has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(97, 548, 1006, NULL, 'The submitted document has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(98, 548, 1007, NULL, 'The submitted final_report has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(99, 548, 1008, NULL, 'The submitted proposal has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(100, 548, 1010, NULL, 'The submitted proposal requires further improvements. Please address the identified weaknesses, improve the supporting literature and clarify the research methodology before resubmission.', 'REVISION_REQUESTED', '2026-12-04 15:36:24'),
(101, 544, 1011, NULL, 'The submitted proposal has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(102, 544, 1012, NULL, 'The submitted document has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(103, 544, 1013, NULL, 'The submitted final_report has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(104, 544, 1014, NULL, 'The submitted proposal has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(105, 544, 1015, NULL, 'The submitted document has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(106, 544, 1016, NULL, 'The submitted final_report has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(107, 544, 1017, NULL, 'The submitted proposal has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(108, 544, 1018, NULL, 'The submitted document has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(109, 544, 1019, NULL, 'The submitted final_report has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(110, 544, 1020, NULL, 'The submitted proposal has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(111, 544, 1021, NULL, 'The submitted document has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(112, 544, 1022, NULL, 'The submitted final_report has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(113, 545, 1023, NULL, 'The submitted proposal has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(114, 545, 1024, NULL, 'The submitted document has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(115, 545, 1025, NULL, 'The submitted final_report has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(116, 545, 1026, NULL, 'The submitted proposal has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(117, 545, 1027, NULL, 'The submitted document has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(118, 545, 1028, NULL, 'The submitted final_report has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(119, 545, 1029, NULL, 'The submitted proposal has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(120, 545, 1030, NULL, 'The submitted document has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(121, 545, 1031, NULL, 'The submitted final_report has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(122, 546, 1032, NULL, 'The submitted proposal has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(123, 546, 1033, NULL, 'The submitted document has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(124, 546, 1034, NULL, 'The submitted final_report has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(125, 546, 1035, NULL, 'The submitted proposal has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(126, 546, 1036, NULL, 'The submitted document has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(127, 546, 1037, NULL, 'The submitted final_report has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(128, 546, 1038, NULL, 'The submitted proposal has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(129, 546, 1039, NULL, 'The submitted document has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(130, 546, 1040, NULL, 'The submitted final_report has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(131, 547, 1041, NULL, 'The submitted proposal has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(132, 547, 1042, NULL, 'The submitted document has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(133, 547, 1043, NULL, 'The submitted final_report has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(134, 547, 1044, NULL, 'The submitted proposal has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(135, 547, 1045, NULL, 'The submitted document has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(136, 547, 1046, NULL, 'The submitted final_report has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(137, 547, 1047, NULL, 'The submitted proposal has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(138, 547, 1048, NULL, 'The submitted document has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(139, 547, 1049, NULL, 'The submitted final_report has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(140, 548, 1050, NULL, 'The submitted proposal has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(141, 548, 1051, NULL, 'The submitted document has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(142, 548, 1052, NULL, 'The submitted final_report has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(143, 548, 1053, NULL, 'The submitted proposal has been reviewed. The work is satisfactory and meets the expected academic requirements. Continue with the next research activities.', 'APPROVED', '2026-12-04 15:36:24'),
(144, 548, 1055, NULL, 'The submitted proposal requires further improvements. Please address the identified weaknesses, improve the supporting literature and clarify the research methodology before resubmission.', 'REVISION_REQUESTED', '2026-12-04 15:36:24'),
(258, 3, NULL, 640, 'Please address the reported challenges: Required additional time to resolve implementation issues and evaluate the proposed approach.', NULL, '2026-12-03 15:39:57'),
(259, 3, NULL, 641, 'Please address the reported challenges: Encountered difficulties identifying suitable research participants and collecting sufficient data.', NULL, '2026-11-27 00:00:00'),
(260, 3, NULL, 642, 'Progress report reviewed. Continue maintaining regular research progress and documentation.', NULL, '2026-12-02 15:39:57'),
(261, 3, NULL, 643, 'Please address the reported challenges: Required additional time to resolve implementation issues and evaluate the proposed approach.', NULL, '2026-11-27 00:00:00'),
(262, 4, NULL, 646, 'Please address the reported challenges: Experienced delays due to limited data availability and additional time required for research activities.', NULL, '2026-11-30 15:39:57'),
(263, 4, NULL, 647, 'Progress report reviewed. Continue maintaining regular research progress and documentation.', NULL, '2026-11-27 00:00:00'),
(264, 544, NULL, 648, 'Please address the reported challenges: Encountered difficulties identifying suitable research participants and collecting sufficient data.', NULL, '2024-08-12 00:00:00'),
(265, 544, NULL, 649, 'Progress report reviewed. Continue maintaining regular research progress and documentation.', NULL, '2024-05-31 00:00:00'),
(266, 544, NULL, 650, 'Please address the reported challenges: Required additional time to resolve implementation issues and evaluate the proposed approach.', NULL, '2024-01-17 00:00:00'),
(267, 544, NULL, 651, 'Please address the reported challenges: Required additional time to resolve implementation issues and evaluate the proposed approach.', NULL, '2024-08-14 00:00:00'),
(268, 544, NULL, 652, 'The progress report was submitted late. Please improve adherence to the research schedule.', NULL, '2024-06-02 00:00:00'),
(269, 544, NULL, 653, 'Progress report reviewed. Continue maintaining regular research progress and documentation.', NULL, '2024-01-19 00:00:00'),
(270, 544, NULL, 654, 'Progress report reviewed. Continue maintaining regular research progress and documentation.', NULL, '2024-08-13 00:00:00'),
(271, 544, NULL, 655, 'Please address the reported challenges: Encountered difficulties identifying suitable research participants and collecting sufficient data.', NULL, '2024-06-01 00:00:00'),
(272, 544, NULL, 656, 'Progress report reviewed. Continue maintaining regular research progress and documentation.', NULL, '2024-01-18 00:00:00'),
(273, 544, NULL, 657, 'Progress report reviewed. Continue maintaining regular research progress and documentation.', NULL, '2024-08-12 00:00:00'),
(274, 544, NULL, 658, 'Please address the reported challenges: Required additional time to resolve implementation issues and evaluate the proposed approach.', NULL, '2024-05-31 00:00:00'),
(275, 544, NULL, 659, 'The progress report was submitted late. Please improve adherence to the research schedule.', NULL, '2024-01-17 00:00:00'),
(276, 544, NULL, 694, 'Please address the reported challenges: Required additional time to resolve implementation issues and evaluate the proposed approach.', NULL, '2025-08-14 00:00:00'),
(277, 544, NULL, 695, 'The progress report was submitted late. Please improve adherence to the research schedule.', NULL, '2025-06-02 00:00:00'),
(278, 544, NULL, 696, 'Progress report reviewed. Continue maintaining regular research progress and documentation.', NULL, '2025-01-18 00:00:00'),
(279, 544, NULL, 697, 'Progress report reviewed. Continue maintaining regular research progress and documentation.', NULL, '2025-08-13 00:00:00'),
(280, 544, NULL, 698, 'Please address the reported challenges: Encountered difficulties identifying suitable research participants and collecting sufficient data.', NULL, '2025-06-01 00:00:00'),
(281, 544, NULL, 699, 'Progress report reviewed. Continue maintaining regular research progress and documentation.', NULL, '2025-01-17 00:00:00'),
(282, 544, NULL, 700, 'Progress report reviewed. Continue maintaining regular research progress and documentation.', NULL, '2025-08-12 00:00:00'),
(283, 544, NULL, 701, 'Please address the reported challenges: Required additional time to resolve implementation issues and evaluate the proposed approach.', NULL, '2025-05-31 00:00:00'),
(284, 544, NULL, 702, 'The progress report was submitted late. Please improve adherence to the research schedule.', NULL, '2025-01-16 00:00:00'),
(285, 544, NULL, 703, 'The progress report was submitted late. Please improve adherence to the research schedule.', NULL, '2025-08-14 00:00:00'),
(286, 544, NULL, 704, 'Progress report reviewed. Continue maintaining regular research progress and documentation.', NULL, '2025-06-02 00:00:00'),
(287, 544, NULL, 705, 'Please address the reported challenges: Encountered difficulties identifying suitable research participants and collecting sufficient data.', NULL, '2025-01-18 00:00:00'),
(288, 544, NULL, 740, 'Progress report reviewed. Continue maintaining regular research progress and documentation.', NULL, '2026-08-13 00:00:00'),
(289, 544, NULL, 741, 'Please address the reported challenges: Encountered difficulties identifying suitable research participants and collecting sufficient data.', NULL, '2026-06-01 00:00:00'),
(290, 544, NULL, 742, 'Progress report reviewed. Continue maintaining regular research progress and documentation.', NULL, '2026-01-17 00:00:00'),
(291, 544, NULL, 743, 'Progress report reviewed. Continue maintaining regular research progress and documentation.', NULL, '2026-08-12 00:00:00'),
(292, 544, NULL, 744, 'Please address the reported challenges: Required additional time to resolve implementation issues and evaluate the proposed approach.', NULL, '2026-05-31 00:00:00'),
(293, 544, NULL, 745, 'The progress report was submitted late. Please improve adherence to the research schedule.', NULL, '2026-01-16 00:00:00'),
(294, 544, NULL, 746, 'The progress report was submitted late. Please improve adherence to the research schedule.', NULL, '2026-08-14 00:00:00'),
(295, 544, NULL, 747, 'Progress report reviewed. Continue maintaining regular research progress and documentation.', NULL, '2026-06-02 00:00:00'),
(296, 544, NULL, 748, 'Please address the reported challenges: Encountered difficulties identifying suitable research participants and collecting sufficient data.', NULL, '2026-01-18 00:00:00'),
(297, 544, NULL, 749, 'Please address the reported challenges: Encountered difficulties identifying suitable research participants and collecting sufficient data.', NULL, '2026-08-13 00:00:00'),
(298, 544, NULL, 750, 'Progress report reviewed. Continue maintaining regular research progress and documentation.', NULL, '2026-06-01 00:00:00'),
(299, 544, NULL, 751, 'Please address the reported challenges: Required additional time to resolve implementation issues and evaluate the proposed approach.', NULL, '2026-01-17 00:00:00'),
(300, 545, NULL, 629, 'Please address the reported challenges: Required additional time to resolve implementation issues and evaluate the proposed approach.', NULL, '2026-11-27 00:00:00'),
(301, 545, NULL, 660, 'The progress report was submitted late. Please improve adherence to the research schedule.', NULL, '2024-08-14 00:00:00'),
(302, 545, NULL, 661, 'Progress report reviewed. Continue maintaining regular research progress and documentation.', NULL, '2024-06-02 00:00:00'),
(303, 545, NULL, 662, 'Please address the reported challenges: Encountered difficulties identifying suitable research participants and collecting sufficient data.', NULL, '2024-01-19 00:00:00'),
(304, 545, NULL, 663, 'Please address the reported challenges: Encountered difficulties identifying suitable research participants and collecting sufficient data.', NULL, '2024-08-13 00:00:00'),
(305, 545, NULL, 664, 'Progress report reviewed. Continue maintaining regular research progress and documentation.', NULL, '2024-06-01 00:00:00'),
(306, 545, NULL, 665, 'Please address the reported challenges: Required additional time to resolve implementation issues and evaluate the proposed approach.', NULL, '2024-01-18 00:00:00'),
(307, 545, NULL, 666, 'Please address the reported challenges: Required additional time to resolve implementation issues and evaluate the proposed approach.', NULL, '2024-08-12 00:00:00'),
(308, 545, NULL, 667, 'The progress report was submitted late. Please improve adherence to the research schedule.', NULL, '2024-05-31 00:00:00'),
(309, 545, NULL, 668, 'Progress report reviewed. Continue maintaining regular research progress and documentation.', NULL, '2024-01-17 00:00:00'),
(310, 545, NULL, 706, 'Please address the reported challenges: Encountered difficulties identifying suitable research participants and collecting sufficient data.', NULL, '2025-08-13 00:00:00'),
(311, 545, NULL, 707, 'Progress report reviewed. Continue maintaining regular research progress and documentation.', NULL, '2025-06-01 00:00:00'),
(312, 545, NULL, 708, 'Please address the reported challenges: Required additional time to resolve implementation issues and evaluate the proposed approach.', NULL, '2025-01-17 00:00:00'),
(313, 545, NULL, 709, 'Please address the reported challenges: Required additional time to resolve implementation issues and evaluate the proposed approach.', NULL, '2025-08-12 00:00:00'),
(314, 545, NULL, 710, 'The progress report was submitted late. Please improve adherence to the research schedule.', NULL, '2025-05-31 00:00:00'),
(315, 545, NULL, 711, 'Progress report reviewed. Continue maintaining regular research progress and documentation.', NULL, '2025-01-16 00:00:00'),
(316, 545, NULL, 712, 'Progress report reviewed. Continue maintaining regular research progress and documentation.', NULL, '2025-08-14 00:00:00'),
(317, 545, NULL, 713, 'Please address the reported challenges: Encountered difficulties identifying suitable research participants and collecting sufficient data.', NULL, '2025-06-02 00:00:00'),
(318, 545, NULL, 714, 'Progress report reviewed. Continue maintaining regular research progress and documentation.', NULL, '2025-01-18 00:00:00'),
(319, 545, NULL, 752, 'Please address the reported challenges: Required additional time to resolve implementation issues and evaluate the proposed approach.', NULL, '2026-08-12 00:00:00'),
(320, 545, NULL, 753, 'The progress report was submitted late. Please improve adherence to the research schedule.', NULL, '2026-05-31 00:00:00'),
(321, 545, NULL, 754, 'Progress report reviewed. Continue maintaining regular research progress and documentation.', NULL, '2026-01-16 00:00:00'),
(322, 545, NULL, 755, 'Progress report reviewed. Continue maintaining regular research progress and documentation.', NULL, '2026-08-14 00:00:00'),
(323, 545, NULL, 756, 'Please address the reported challenges: Encountered difficulties identifying suitable research participants and collecting sufficient data.', NULL, '2026-06-02 00:00:00'),
(324, 545, NULL, 757, 'Progress report reviewed. Continue maintaining regular research progress and documentation.', NULL, '2026-01-18 00:00:00'),
(325, 545, NULL, 758, 'Progress report reviewed. Continue maintaining regular research progress and documentation.', NULL, '2026-08-13 00:00:00'),
(326, 545, NULL, 759, 'Please address the reported challenges: Required additional time to resolve implementation issues and evaluate the proposed approach.', NULL, '2026-06-01 00:00:00'),
(327, 545, NULL, 760, 'The progress report was submitted late. Please improve adherence to the research schedule.', NULL, '2026-01-17 00:00:00'),
(328, 546, NULL, 630, 'Progress report reviewed. Continue maintaining regular research progress and documentation.', NULL, '2026-11-27 00:00:00'),
(329, 546, NULL, 669, 'Progress report reviewed. Continue maintaining regular research progress and documentation.', NULL, '2024-08-14 00:00:00'),
(330, 546, NULL, 670, 'Please address the reported challenges: Encountered difficulties identifying suitable research participants and collecting sufficient data.', NULL, '2024-06-02 00:00:00'),
(331, 546, NULL, 671, 'Progress report reviewed. Continue maintaining regular research progress and documentation.', NULL, '2024-01-19 00:00:00'),
(332, 546, NULL, 672, 'Progress report reviewed. Continue maintaining regular research progress and documentation.', NULL, '2024-08-13 00:00:00'),
(333, 546, NULL, 673, 'Please address the reported challenges: Required additional time to resolve implementation issues and evaluate the proposed approach.', NULL, '2024-06-01 00:00:00'),
(334, 546, NULL, 674, 'The progress report was submitted late. Please improve adherence to the research schedule.', NULL, '2024-01-18 00:00:00'),
(335, 546, NULL, 675, 'The progress report was submitted late. Please improve adherence to the research schedule.', NULL, '2024-08-12 00:00:00'),
(336, 546, NULL, 676, 'Progress report reviewed. Continue maintaining regular research progress and documentation.', NULL, '2024-05-31 00:00:00'),
(337, 546, NULL, 677, 'Please address the reported challenges: Encountered difficulties identifying suitable research participants and collecting sufficient data.', NULL, '2024-01-17 00:00:00'),
(338, 546, NULL, 715, 'Progress report reviewed. Continue maintaining regular research progress and documentation.', NULL, '2025-08-13 00:00:00'),
(339, 546, NULL, 716, 'Please address the reported challenges: Required additional time to resolve implementation issues and evaluate the proposed approach.', NULL, '2025-06-01 00:00:00'),
(340, 546, NULL, 717, 'The progress report was submitted late. Please improve adherence to the research schedule.', NULL, '2025-01-17 00:00:00'),
(341, 546, NULL, 718, 'The progress report was submitted late. Please improve adherence to the research schedule.', NULL, '2025-08-12 00:00:00'),
(342, 546, NULL, 719, 'Progress report reviewed. Continue maintaining regular research progress and documentation.', NULL, '2025-05-31 00:00:00'),
(343, 546, NULL, 720, 'Please address the reported challenges: Encountered difficulties identifying suitable research participants and collecting sufficient data.', NULL, '2025-01-16 00:00:00'),
(344, 546, NULL, 721, 'Please address the reported challenges: Encountered difficulties identifying suitable research participants and collecting sufficient data.', NULL, '2025-08-14 00:00:00'),
(345, 546, NULL, 722, 'Progress report reviewed. Continue maintaining regular research progress and documentation.', NULL, '2025-06-02 00:00:00'),
(346, 546, NULL, 723, 'Please address the reported challenges: Required additional time to resolve implementation issues and evaluate the proposed approach.', NULL, '2025-01-18 00:00:00'),
(347, 546, NULL, 761, 'The progress report was submitted late. Please improve adherence to the research schedule.', NULL, '2026-08-12 00:00:00'),
(348, 546, NULL, 762, 'Progress report reviewed. Continue maintaining regular research progress and documentation.', NULL, '2026-05-31 00:00:00'),
(349, 546, NULL, 763, 'Please address the reported challenges: Encountered difficulties identifying suitable research participants and collecting sufficient data.', NULL, '2026-01-16 00:00:00'),
(350, 546, NULL, 764, 'Please address the reported challenges: Encountered difficulties identifying suitable research participants and collecting sufficient data.', NULL, '2026-08-14 00:00:00'),
(351, 546, NULL, 765, 'Progress report reviewed. Continue maintaining regular research progress and documentation.', NULL, '2026-06-02 00:00:00'),
(352, 546, NULL, 766, 'Please address the reported challenges: Required additional time to resolve implementation issues and evaluate the proposed approach.', NULL, '2026-01-18 00:00:00'),
(353, 546, NULL, 767, 'Please address the reported challenges: Required additional time to resolve implementation issues and evaluate the proposed approach.', NULL, '2026-08-13 00:00:00'),
(354, 546, NULL, 768, 'The progress report was submitted late. Please improve adherence to the research schedule.', NULL, '2026-06-01 00:00:00'),
(355, 546, NULL, 769, 'Progress report reviewed. Continue maintaining regular research progress and documentation.', NULL, '2026-01-17 00:00:00'),
(356, 547, NULL, 632, 'Please address the reported challenges: Experienced delays due to limited data availability and additional time required for research activities.', NULL, '2026-11-27 00:00:00'),
(357, 547, NULL, 633, 'Please address the reported challenges: Encountered difficulties identifying suitable research participants and collecting sufficient data.', NULL, '2026-11-27 00:00:00'),
(358, 547, NULL, 678, 'Please address the reported challenges: Encountered difficulties identifying suitable research participants and collecting sufficient data.', NULL, '2024-08-14 00:00:00'),
(359, 547, NULL, 679, 'Progress report reviewed. Continue maintaining regular research progress and documentation.', NULL, '2024-06-02 00:00:00'),
(360, 547, NULL, 680, 'Please address the reported challenges: Required additional time to resolve implementation issues and evaluate the proposed approach.', NULL, '2024-01-19 00:00:00'),
(361, 547, NULL, 681, 'Please address the reported challenges: Required additional time to resolve implementation issues and evaluate the proposed approach.', NULL, '2024-08-13 00:00:00'),
(362, 547, NULL, 682, 'The progress report was submitted late. Please improve adherence to the research schedule.', NULL, '2024-06-01 00:00:00'),
(363, 547, NULL, 683, 'Progress report reviewed. Continue maintaining regular research progress and documentation.', NULL, '2024-01-18 00:00:00'),
(364, 547, NULL, 684, 'Progress report reviewed. Continue maintaining regular research progress and documentation.', NULL, '2024-08-12 00:00:00'),
(365, 547, NULL, 685, 'Please address the reported challenges: Encountered difficulties identifying suitable research participants and collecting sufficient data.', NULL, '2024-05-31 00:00:00'),
(366, 547, NULL, 686, 'Progress report reviewed. Continue maintaining regular research progress and documentation.', NULL, '2024-01-17 00:00:00'),
(367, 547, NULL, 724, 'Please address the reported challenges: Required additional time to resolve implementation issues and evaluate the proposed approach.', NULL, '2025-08-13 00:00:00'),
(368, 547, NULL, 725, 'The progress report was submitted late. Please improve adherence to the research schedule.', NULL, '2025-06-01 00:00:00'),
(369, 547, NULL, 726, 'Progress report reviewed. Continue maintaining regular research progress and documentation.', NULL, '2025-01-17 00:00:00'),
(370, 547, NULL, 727, 'Progress report reviewed. Continue maintaining regular research progress and documentation.', NULL, '2025-08-12 00:00:00'),
(371, 547, NULL, 728, 'Please address the reported challenges: Encountered difficulties identifying suitable research participants and collecting sufficient data.', NULL, '2025-05-31 00:00:00');
INSERT INTO `feedback` (`feedback_id`, `reviewer_id`, `version_id`, `report_id`, `comment`, `decision`, `created_at`) VALUES
(372, 547, NULL, 729, 'Progress report reviewed. Continue maintaining regular research progress and documentation.', NULL, '2025-01-16 00:00:00'),
(373, 547, NULL, 730, 'Progress report reviewed. Continue maintaining regular research progress and documentation.', NULL, '2025-08-14 00:00:00'),
(374, 547, NULL, 731, 'Please address the reported challenges: Required additional time to resolve implementation issues and evaluate the proposed approach.', NULL, '2025-06-02 00:00:00'),
(375, 547, NULL, 732, 'The progress report was submitted late. Please improve adherence to the research schedule.', NULL, '2025-01-18 00:00:00'),
(376, 547, NULL, 770, 'Progress report reviewed. Continue maintaining regular research progress and documentation.', NULL, '2026-08-12 00:00:00'),
(377, 547, NULL, 771, 'Please address the reported challenges: Encountered difficulties identifying suitable research participants and collecting sufficient data.', NULL, '2026-05-31 00:00:00'),
(378, 547, NULL, 772, 'Progress report reviewed. Continue maintaining regular research progress and documentation.', NULL, '2026-01-16 00:00:00'),
(379, 547, NULL, 773, 'Progress report reviewed. Continue maintaining regular research progress and documentation.', NULL, '2026-08-14 00:00:00'),
(380, 547, NULL, 774, 'Please address the reported challenges: Required additional time to resolve implementation issues and evaluate the proposed approach.', NULL, '2026-06-02 00:00:00'),
(381, 547, NULL, 775, 'The progress report was submitted late. Please improve adherence to the research schedule.', NULL, '2026-01-18 00:00:00'),
(382, 547, NULL, 776, 'The progress report was submitted late. Please improve adherence to the research schedule.', NULL, '2026-08-13 00:00:00'),
(383, 547, NULL, 777, 'Progress report reviewed. Continue maintaining regular research progress and documentation.', NULL, '2026-06-01 00:00:00'),
(384, 547, NULL, 778, 'Please address the reported challenges: Encountered difficulties identifying suitable research participants and collecting sufficient data.', NULL, '2026-01-17 00:00:00'),
(385, 548, NULL, 635, 'Progress report reviewed. Continue maintaining regular research progress and documentation.', NULL, '2026-11-27 00:00:00'),
(386, 548, NULL, 636, 'Please address the reported challenges: Experienced delays due to limited data availability and additional time required for research activities.', NULL, '2026-11-30 15:39:57'),
(387, 548, NULL, 637, 'Progress report reviewed. Continue maintaining regular research progress and documentation.', NULL, '2026-11-27 00:00:00'),
(388, 548, NULL, 687, 'Progress report reviewed. Continue maintaining regular research progress and documentation.', NULL, '2024-08-14 00:00:00'),
(389, 548, NULL, 688, 'Please address the reported challenges: Required additional time to resolve implementation issues and evaluate the proposed approach.', NULL, '2024-06-02 00:00:00'),
(390, 548, NULL, 689, 'The progress report was submitted late. Please improve adherence to the research schedule.', NULL, '2024-01-19 00:00:00'),
(391, 548, NULL, 690, 'Please address the reported challenges: Encountered difficulties identifying suitable research participants and collecting sufficient data.', NULL, '2024-01-18 00:00:00'),
(392, 548, NULL, 691, 'Progress report reviewed. Continue maintaining regular research progress and documentation.', NULL, '2023-11-13 00:00:00'),
(393, 548, NULL, 692, 'Please address the reported challenges: Required additional time to resolve implementation issues and evaluate the proposed approach.', NULL, '2024-01-17 00:00:00'),
(394, 548, NULL, 693, 'The progress report was submitted late. Please improve adherence to the research schedule.', NULL, '2023-11-12 00:00:00'),
(395, 548, NULL, 733, 'The progress report was submitted late. Please improve adherence to the research schedule.', NULL, '2025-08-13 00:00:00'),
(396, 548, NULL, 734, 'Progress report reviewed. Continue maintaining regular research progress and documentation.', NULL, '2025-06-01 00:00:00'),
(397, 548, NULL, 735, 'Please address the reported challenges: Encountered difficulties identifying suitable research participants and collecting sufficient data.', NULL, '2025-01-17 00:00:00'),
(398, 548, NULL, 736, 'Please address the reported challenges: Required additional time to resolve implementation issues and evaluate the proposed approach.', NULL, '2025-01-16 00:00:00'),
(399, 548, NULL, 737, 'The progress report was submitted late. Please improve adherence to the research schedule.', NULL, '2024-11-12 00:00:00'),
(400, 548, NULL, 738, 'Progress report reviewed. Continue maintaining regular research progress and documentation.', NULL, '2025-01-18 00:00:00'),
(401, 548, NULL, 739, 'Please address the reported challenges: Encountered difficulties identifying suitable research participants and collecting sufficient data.', NULL, '2024-11-14 00:00:00'),
(402, 548, NULL, 779, 'Please address the reported challenges: Encountered difficulties identifying suitable research participants and collecting sufficient data.', NULL, '2026-08-12 00:00:00'),
(403, 548, NULL, 780, 'Progress report reviewed. Continue maintaining regular research progress and documentation.', NULL, '2026-05-31 00:00:00'),
(404, 548, NULL, 781, 'Please address the reported challenges: Required additional time to resolve implementation issues and evaluate the proposed approach.', NULL, '2026-01-16 00:00:00'),
(405, 548, NULL, 782, 'Progress report reviewed. Continue maintaining regular research progress and documentation.', NULL, '2026-01-18 00:00:00'),
(406, 548, NULL, 783, 'Please address the reported challenges: Encountered difficulties identifying suitable research participants and collecting sufficient data.', NULL, '2025-11-14 00:00:00'),
(407, 548, NULL, 784, 'Progress report reviewed. Continue maintaining regular research progress and documentation.', NULL, '2026-01-17 00:00:00'),
(408, 548, NULL, 785, 'Please address the reported challenges: Required additional time to resolve implementation issues and evaluate the proposed approach.', NULL, '2025-11-13 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `guidelines`
--

CREATE TABLE `guidelines` (
  `guideline_id` int(10) UNSIGNED NOT NULL,
  `period_id` int(10) UNSIGNED NOT NULL,
  `title` varchar(150) NOT NULL,
  `content` text NOT NULL,
  `attachment_path` varchar(255) DEFAULT NULL,
  `attachment_name` varchar(255) DEFAULT NULL,
  `status` enum('DRAFT','PUBLISHED') NOT NULL DEFAULT 'DRAFT',
  `created_by` int(10) UNSIGNED NOT NULL,
  `published_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `milestones`
--

CREATE TABLE `milestones` (
  `milestone_id` int(10) UNSIGNED NOT NULL,
  `period_id` int(10) UNSIGNED NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` varchar(1000) DEFAULT NULL,
  `due_date` date NOT NULL,
  `is_mandatory` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` int(10) UNSIGNED NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `evaluator` enum('SUPERVISOR','PANEL') NOT NULL DEFAULT 'SUPERVISOR',
  `status` enum('DRAFT','PUBLISHED') NOT NULL DEFAULT 'PUBLISHED'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `milestones`
--

INSERT INTO `milestones` (`milestone_id`, `period_id`, `title`, `description`, `due_date`, `is_mandatory`, `created_by`, `created_at`, `evaluator`, `status`) VALUES
(5, 1, 'Proposal Submission', 'Submit the initial research proposal document (v1) covering the problem, objectives, methodology, and evaluation plan.', '2026-11-27', 1, 1, '2026-11-16 14:36:27', 'SUPERVISOR', 'PUBLISHED'),
(6, 1, 'Literature Review', 'Submit a draft of the literature review chapter, showing critical analysis of at least 30 sources relevant to the research area.', '2027-01-15', 1, 1, '2026-11-16 14:36:27', 'SUPERVISOR', 'PUBLISHED'),
(7, 1, 'Methodology and Design', 'Submit the methodology chapter, describing the research design, dataset, tools, and evaluation strategy in detail.', '2027-02-12', 1, 1, '2026-11-16 14:36:27', 'SUPERVISOR', 'PUBLISHED'),
(8, 1, 'Data Collection and Implementation', 'Complete data collection and the main implementation. Submit evidence of the dataset, code, and a progress summary.', '2027-03-05', 1, 1, '2026-11-16 14:36:27', 'SUPERVISOR', 'PUBLISHED'),
(9, 1, 'Final Report Submission', 'Submit the complete final report (draft) with all chapters, references, and appendices, ready for supervisor and panel review.', '2027-05-28', 1, 1, '2026-11-16 14:36:27', 'SUPERVISOR', 'PUBLISHED'),
(10, 1, 'Proposal Defence', 'Present the research proposal to the panel and respond to their questions. Submit the final approved version of the proposal.', '2026-12-10', 1, 1, '2026-11-16 14:36:28', 'PANEL', 'PUBLISHED'),
(11, 1, 'Interim Defence', 'Present a mid-project progress update to the panel. Show current results, challenges, and the revised plan for the remaining work.', '2027-03-20', 1, 1, '2026-11-16 14:36:28', 'PANEL', 'PUBLISHED'),
(12, 1, 'Final Defence', 'Present the complete research findings to the panel. Submit the final approved report and be ready to answer questions on the full project.', '2027-06-15', 1, 1, '2026-11-16 14:36:28', 'PANEL', 'PUBLISHED'),
(37, 5, 'Proposal Submission', 'Submit the initial research proposal document (v1) covering the problem, objectives, methodology, and evaluation plan.', '2027-11-01', 1, 1, '2026-12-01 16:11:57', 'SUPERVISOR', 'PUBLISHED'),
(38, 5, 'Proposal Defence', 'Present the research proposal to the panel and respond to their questions. Submit the final approved version of the proposal.', '2027-11-16', 1, 1, '2026-12-01 16:11:57', 'PANEL', 'PUBLISHED'),
(39, 5, 'Literature Review', 'Submit a draft of the literature review chapter, showing critical analysis of at least 30 sources relevant to the research area.', '2027-12-25', 1, 1, '2026-12-01 16:11:57', 'SUPERVISOR', 'PUBLISHED'),
(40, 5, 'Methodology and Design', 'Submit the methodology chapter, describing the research design, dataset, tools, and evaluation strategy in detail.', '2028-01-31', 1, 1, '2026-12-01 16:11:57', 'SUPERVISOR', 'PUBLISHED'),
(41, 5, 'Data Collection and Implementation', 'Complete data collection and the main implementation. Submit evidence of the dataset, code, and a progress summary.', '2028-04-15', 1, 1, '2026-12-01 16:11:57', 'SUPERVISOR', 'PUBLISHED'),
(42, 5, 'Interim Defence', 'Present a mid-project progress update to the panel. Show current results, challenges, and the revised plan for the remaining work.', '2028-03-16', 1, 1, '2026-12-01 16:11:57', 'PANEL', 'PUBLISHED'),
(43, 5, 'Final Report Submission', 'Submit the complete final report (draft) with all chapters, references, and appendices, ready for supervisor and panel review.', '2028-06-15', 1, 1, '2026-12-01 16:11:57', 'SUPERVISOR', 'PUBLISHED'),
(44, 5, 'Final Defence', 'Present the complete research findings to the panel. Submit the final approved report and be ready to answer questions on the full project.', '2028-06-24', 1, 1, '2026-12-01 16:11:57', 'PANEL', 'PUBLISHED'),
(45, 6, 'Proposal Submission', 'Submit the initial research proposal document (v1) covering the problem, objectives, methodology, and evaluation plan.', '2023-11-13', 1, 1, '2026-12-04 12:53:32', 'SUPERVISOR', 'PUBLISHED'),
(46, 7, 'Proposal Submission', 'Submit the initial research proposal document (v1) covering the problem, objectives, methodology, and evaluation plan.', '2024-11-13', 1, 1, '2026-12-04 12:53:32', 'SUPERVISOR', 'PUBLISHED'),
(47, 8, 'Proposal Submission', 'Submit the initial research proposal document (v1) covering the problem, objectives, methodology, and evaluation plan.', '2025-11-13', 1, 1, '2026-12-04 12:53:32', 'SUPERVISOR', 'PUBLISHED'),
(48, 6, 'Proposal Defence', 'Present the research proposal to the panel and respond to their questions. Submit the final approved version of the proposal.', '2023-12-01', 1, 1, '2026-12-04 12:53:32', 'PANEL', 'PUBLISHED'),
(49, 7, 'Proposal Defence', 'Present the research proposal to the panel and respond to their questions. Submit the final approved version of the proposal.', '2024-12-01', 1, 1, '2026-12-04 12:53:32', 'PANEL', 'PUBLISHED'),
(50, 8, 'Proposal Defence', 'Present the research proposal to the panel and respond to their questions. Submit the final approved version of the proposal.', '2025-12-01', 1, 1, '2026-12-04 12:53:32', 'PANEL', 'PUBLISHED'),
(51, 6, 'Literature Review', 'Submit a draft of the literature review chapter, showing critical analysis of at least 30 sources relevant to the research area.', '2024-01-18', 1, 1, '2026-12-04 12:53:32', 'SUPERVISOR', 'PUBLISHED'),
(52, 7, 'Literature Review', 'Submit a draft of the literature review chapter, showing critical analysis of at least 30 sources relevant to the research area.', '2025-01-17', 1, 1, '2026-12-04 12:53:32', 'SUPERVISOR', 'PUBLISHED'),
(53, 8, 'Literature Review', 'Submit a draft of the literature review chapter, showing critical analysis of at least 30 sources relevant to the research area.', '2026-01-17', 1, 1, '2026-12-04 12:53:32', 'SUPERVISOR', 'PUBLISHED'),
(54, 6, 'Methodology and Design', 'Submit the methodology chapter, describing the research design, dataset, tools, and evaluation strategy in detail.', '2024-03-02', 1, 1, '2026-12-04 12:53:32', 'SUPERVISOR', 'PUBLISHED'),
(55, 7, 'Methodology and Design', 'Submit the methodology chapter, describing the research design, dataset, tools, and evaluation strategy in detail.', '2025-03-02', 1, 1, '2026-12-04 12:53:32', 'SUPERVISOR', 'PUBLISHED'),
(56, 8, 'Methodology and Design', 'Submit the methodology chapter, describing the research design, dataset, tools, and evaluation strategy in detail.', '2026-03-02', 1, 1, '2026-12-04 12:53:32', 'SUPERVISOR', 'PUBLISHED'),
(57, 6, 'Data Collection and Implementation', 'Complete data collection and the main implementation. Submit evidence of the dataset, code, and a progress summary.', '2024-06-01', 1, 1, '2026-12-04 12:53:32', 'SUPERVISOR', 'PUBLISHED'),
(58, 7, 'Data Collection and Implementation', 'Complete data collection and the main implementation. Submit evidence of the dataset, code, and a progress summary.', '2025-06-01', 1, 1, '2026-12-04 12:53:32', 'SUPERVISOR', 'PUBLISHED'),
(59, 8, 'Data Collection and Implementation', 'Complete data collection and the main implementation. Submit evidence of the dataset, code, and a progress summary.', '2026-06-01', 1, 1, '2026-12-04 12:53:32', 'SUPERVISOR', 'PUBLISHED'),
(60, 6, 'Interim Defence', 'Present a mid-project progress update to the panel. Show current results, challenges, and the revised plan for the remaining work.', '2024-04-25', 1, 1, '2026-12-04 12:53:32', 'PANEL', 'PUBLISHED'),
(61, 7, 'Interim Defence', 'Present a mid-project progress update to the panel. Show current results, challenges, and the revised plan for the remaining work.', '2025-04-26', 1, 1, '2026-12-04 12:53:32', 'PANEL', 'PUBLISHED'),
(62, 8, 'Interim Defence', 'Present a mid-project progress update to the panel. Show current results, challenges, and the revised plan for the remaining work.', '2026-04-26', 1, 1, '2026-12-04 12:53:32', 'PANEL', 'PUBLISHED'),
(63, 6, 'Final Report Submission', 'Submit the complete final report (draft) with all chapters, references, and appendices, ready for supervisor and panel review.', '2024-08-13', 1, 1, '2026-12-04 12:53:32', 'SUPERVISOR', 'PUBLISHED'),
(64, 7, 'Final Report Submission', 'Submit the complete final report (draft) with all chapters, references, and appendices, ready for supervisor and panel review.', '2025-08-13', 1, 1, '2026-12-04 12:53:32', 'SUPERVISOR', 'PUBLISHED'),
(65, 8, 'Final Report Submission', 'Submit the complete final report (draft) with all chapters, references, and appendices, ready for supervisor and panel review.', '2026-08-13', 1, 1, '2026-12-04 12:53:32', 'SUPERVISOR', 'PUBLISHED'),
(66, 6, 'Final Defence', 'Present the complete research findings to the panel. Submit the final approved report and be ready to answer questions on the full project.', '2024-08-24', 1, 1, '2026-12-04 12:53:32', 'PANEL', 'PUBLISHED'),
(67, 7, 'Final Defence', 'Present the complete research findings to the panel. Submit the final approved report and be ready to answer questions on the full project.', '2025-08-24', 1, 1, '2026-12-04 12:53:32', 'PANEL', 'PUBLISHED'),
(68, 8, 'Final Defence', 'Present the complete research findings to the panel. Submit the final approved report and be ready to answer questions on the full project.', '2026-08-24', 1, 1, '2026-12-04 12:53:32', 'PANEL', 'PUBLISHED');

-- --------------------------------------------------------

--
-- Table structure for table `progress_reports`
--

CREATE TABLE `progress_reports` (
  `report_id` int(10) UNSIGNED NOT NULL,
  `project_id` int(10) UNSIGNED NOT NULL,
  `milestone_id` int(10) UNSIGNED DEFAULT NULL,
  `deadline_id` int(10) UNSIGNED DEFAULT NULL,
  `work_completed` text NOT NULL,
  `challenges` text DEFAULT NULL,
  `next_steps` text NOT NULL,
  `is_late` tinyint(1) NOT NULL DEFAULT 0,
  `submitted_at` datetime NOT NULL DEFAULT current_timestamp(),
  `reviewed_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `progress_reports`
--

INSERT INTO `progress_reports` (`report_id`, `project_id`, `milestone_id`, `deadline_id`, `work_completed`, `challenges`, `next_steps`, `is_late`, `submitted_at`, `reviewed_at`) VALUES
(628, 405, 5, NULL, 'Completed the initial research planning activities for Automated Testing Framework for Web-Based Information Systems (2026/2027). Reviewed the research background, refined the problem statement and established the initial research objectives.', 'Encountered difficulties identifying suitable research participants and collecting sufficient data.', 'Continue the literature review and refine the research methodology.', 0, '2026-11-26 00:00:00', NULL),
(629, 406, 5, NULL, 'Completed the initial research planning activities for Improving Software Quality Through Static Code Analysis (2026/2027). Reviewed the research background, refined the problem statement and established the initial research objectives.', 'Required additional time to resolve implementation issues and evaluate the proposed approach.', 'Continue the literature review and refine the research methodology.', 0, '2026-11-26 00:00:00', '2026-11-27 00:00:00'),
(630, 407, 5, NULL, 'Completed the initial research planning activities for Usability Evaluation of University Learning Management Systems (2026/2027). Reviewed the research background, refined the problem statement and established the initial research objectives.', NULL, 'Continue the literature review and refine the research methodology.', 0, '2026-11-26 00:00:00', '2026-11-27 00:00:00'),
(631, 408, 5, NULL, 'Completed the initial research planning activities for Detecting Phishing Websites Using Machine Learning (2026/2027). Reviewed the research background, refined the problem statement and established the initial research objectives.', NULL, 'Continue the literature review and refine the research methodology.', 0, '2026-11-26 00:00:00', NULL),
(632, 409, 5, NULL, 'Completed the initial research planning activities for Web Application Vulnerability Assessment Framework for SMEs (2026/2027). Reviewed the research background, refined the problem statement and established the initial research objectives.', 'Experienced delays due to limited data availability and additional time required for research activities.', 'Continue the literature review and refine the research methodology.', 0, '2026-11-26 00:00:00', '2026-11-27 00:00:00'),
(633, 410, 5, NULL, 'Completed the initial research planning activities for Secure Authentication Model for Web-Based Applications (2026/2027). Reviewed the research background, refined the problem statement and established the initial research objectives.', 'Encountered difficulties identifying suitable research participants and collecting sufficient data.', 'Continue the literature review and refine the research methodology.', 0, '2026-11-26 00:00:00', '2026-11-27 00:00:00'),
(634, 411, 5, NULL, 'Completed the initial research planning activities for Adoption of Digital Learning Platforms in Sri Lankan Universities (2026/2027). Reviewed the research background, refined the problem statement and established the initial research objectives.', 'Required additional time to resolve implementation issues and evaluate the proposed approach.', 'Continue the literature review and refine the research methodology.', 0, '2026-11-26 00:00:00', NULL),
(635, 412, 5, NULL, 'Completed the initial research planning activities for Factors Affecting Adoption of Mobile Banking Applications (2026/2027). Reviewed the research background, refined the problem statement and established the initial research objectives.', NULL, 'Continue the literature review and refine the research methodology.', 0, '2026-11-26 00:00:00', '2026-11-27 00:00:00'),
(636, 413, 6, NULL, 'Completed the research proposal preparation and initial literature review for Information System for Managing University Research Projects (2026/2027). Identified relevant academic sources and reviewed existing approaches.', 'Experienced delays due to limited data availability and additional time required for research activities.', 'Incorporate supervisor feedback and proceed with the proposed research methodology.', 0, '2026-11-29 15:39:57', '2026-11-30 15:39:57'),
(637, 413, 5, NULL, 'Completed the initial research planning activities for Information System for Managing University Research Projects (2026/2027). Reviewed the research background, refined the problem statement and established the initial research objectives.', NULL, 'Continue the literature review and refine the research methodology.', 0, '2026-11-26 00:00:00', '2026-11-27 00:00:00'),
(638, 414, 6, NULL, 'Completed the research proposal preparation and initial literature review for Cloud-Based Backup and Disaster Recovery for SMEs (2026/2027). Identified relevant academic sources and reviewed existing approaches.', 'Encountered difficulties identifying suitable research participants and collecting sufficient data.', 'Incorporate supervisor feedback and proceed with the proposed research methodology.', 0, '2026-11-28 15:39:57', NULL),
(639, 414, 5, NULL, 'Completed the initial research planning activities for Cloud-Based Backup and Disaster Recovery for SMEs (2026/2027). Reviewed the research background, refined the problem statement and established the initial research objectives.', 'Experienced delays due to limited data availability and additional time required for research activities.', 'Continue the literature review and refine the research methodology.', 0, '2026-11-26 00:00:00', NULL),
(640, 415, 6, NULL, 'Completed the research proposal preparation and initial literature review for Performance Evaluation of Containerised Web Applications (2026/2027). Identified relevant academic sources and reviewed existing approaches.', 'Required additional time to resolve implementation issues and evaluate the proposed approach.', 'Incorporate supervisor feedback and proceed with the proposed research methodology.', 0, '2026-12-02 15:39:57', '2026-12-03 15:39:57'),
(641, 415, 5, NULL, 'Completed the initial research planning activities for Performance Evaluation of Containerised Web Applications (2026/2027). Reviewed the research background, refined the problem statement and established the initial research objectives.', 'Encountered difficulties identifying suitable research participants and collecting sufficient data.', 'Continue the literature review and refine the research methodology.', 0, '2026-11-26 00:00:00', '2026-11-27 00:00:00'),
(642, 416, 6, NULL, 'Completed the research proposal preparation and initial literature review for Network Traffic Anomaly Detection for Enterprise Networks (2026/2027). Identified relevant academic sources and reviewed existing approaches.', NULL, 'Incorporate supervisor feedback and proceed with the proposed research methodology.', 0, '2026-12-01 15:39:57', '2026-12-02 15:39:57'),
(643, 416, 5, NULL, 'Completed the initial research planning activities for Network Traffic Anomaly Detection for Enterprise Networks (2026/2027). Reviewed the research background, refined the problem statement and established the initial research objectives.', 'Required additional time to resolve implementation issues and evaluate the proposed approach.', 'Continue the literature review and refine the research methodology.', 0, '2026-11-26 00:00:00', '2026-11-27 00:00:00'),
(644, 417, 6, NULL, 'Completed the research proposal preparation and initial literature review for Usability and Security of Digital Payment Applications (2026/2027). Identified relevant academic sources and reviewed existing approaches.', NULL, 'Incorporate supervisor feedback and proceed with the proposed research methodology.', 0, '2026-11-30 15:39:57', NULL),
(645, 417, 5, NULL, 'Completed the initial research planning activities for Usability and Security of Digital Payment Applications (2026/2027). Reviewed the research background, refined the problem statement and established the initial research objectives.', NULL, 'Continue the literature review and refine the research methodology.', 0, '2026-11-26 00:00:00', NULL),
(646, 418, 6, NULL, 'Completed the research proposal preparation and initial literature review for Fraud Detection in Digital Financial Transactions (2026/2027). Identified relevant academic sources and reviewed existing approaches.', 'Experienced delays due to limited data availability and additional time required for research activities.', 'Incorporate supervisor feedback and proceed with the proposed research methodology.', 0, '2026-11-29 15:39:57', '2026-11-30 15:39:57'),
(647, 418, 5, NULL, 'Completed the initial research planning activities for Fraud Detection in Digital Financial Transactions (2026/2027). Reviewed the research background, refined the problem statement and established the initial research objectives.', NULL, 'Continue the literature review and refine the research methodology.', 0, '2026-11-26 00:00:00', '2026-11-27 00:00:00'),
(648, 419, 63, NULL, 'Completed the main research activities, evaluated the findings and prepared the final research documentation for Predicting Student Performance Using Machine Learning (2023/2024).', 'Encountered difficulties identifying suitable research participants and collecting sufficient data.', 'Address the remaining feedback and prepare the final research presentation.', 0, '2024-08-10 00:00:00', '2024-08-12 00:00:00'),
(649, 419, 57, NULL, 'Progressed with the proposed methodology, implementation and research activities for Predicting Student Performance Using Machine Learning (2023/2024). Initial findings and observations have been documented.', NULL, 'Continue implementation, evaluate the findings and prepare the next progress report.', 0, '2024-05-29 00:00:00', '2024-05-31 00:00:00'),
(650, 419, 51, NULL, 'Completed the literature review and identified relevant research gaps. Evaluated existing approaches related to Artificial Intelligence and Machine Learning.', 'Required additional time to resolve implementation issues and evaluate the proposed approach.', 'Complete the methodology and begin the planned implementation or data collection.', 0, '2024-01-15 00:00:00', '2024-01-17 00:00:00'),
(651, 420, 63, NULL, 'Completed the main research activities, evaluated the findings and prepared the final research documentation for Sinhala News Classification Using Transformer Models (2023/2024).', 'Required additional time to resolve implementation issues and evaluate the proposed approach.', 'Address the remaining feedback and prepare the final research presentation.', 0, '2024-08-12 00:00:00', '2024-08-14 00:00:00'),
(652, 420, 57, NULL, 'Progressed with the proposed methodology, implementation and research activities for Sinhala News Classification Using Transformer Models (2023/2024). Initial findings and observations have been documented.', 'Experienced delays due to limited data availability and additional time required for research activities.', 'Continue implementation, evaluate the findings and prepare the next progress report.', 1, '2024-06-02 00:00:00', '2024-06-02 00:00:00'),
(653, 420, 51, NULL, 'Completed the literature review and identified relevant research gaps. Evaluated existing approaches related to Natural Language Processing.', NULL, 'Complete the methodology and begin the planned implementation or data collection.', 0, '2024-01-17 00:00:00', '2024-01-19 00:00:00'),
(654, 421, 63, NULL, 'Completed the main research activities, evaluated the findings and prepared the final research documentation for Early Detection of Student Dropout Risk Using Learning Analytics (2023/2024).', NULL, 'Address the remaining feedback and prepare the final research presentation.', 0, '2024-08-11 00:00:00', '2024-08-13 00:00:00'),
(655, 421, 57, NULL, 'Progressed with the proposed methodology, implementation and research activities for Early Detection of Student Dropout Risk Using Learning Analytics (2023/2024). Initial findings and observations have been documented.', 'Encountered difficulties identifying suitable research participants and collecting sufficient data.', 'Continue implementation, evaluate the findings and prepare the next progress report.', 0, '2024-05-30 00:00:00', '2024-06-01 00:00:00'),
(656, 421, 51, NULL, 'Completed the literature review and identified relevant research gaps. Evaluated existing approaches related to Artificial Intelligence and Machine Learning.', NULL, 'Complete the methodology and begin the planned implementation or data collection.', 0, '2024-01-16 00:00:00', '2024-01-18 00:00:00'),
(657, 422, 63, NULL, 'Completed the main research activities, evaluated the findings and prepared the final research documentation for Automated Sinhala Text Summarisation Using NLP (2023/2024).', NULL, 'Address the remaining feedback and prepare the final research presentation.', 0, '2024-08-10 00:00:00', '2024-08-12 00:00:00'),
(658, 422, 57, NULL, 'Progressed with the proposed methodology, implementation and research activities for Automated Sinhala Text Summarisation Using NLP (2023/2024). Initial findings and observations have been documented.', 'Required additional time to resolve implementation issues and evaluate the proposed approach.', 'Continue implementation, evaluate the findings and prepare the next progress report.', 0, '2024-05-29 00:00:00', '2024-05-31 00:00:00'),
(659, 422, 51, NULL, 'Completed the literature review and identified relevant research gaps. Evaluated existing approaches related to Natural Language Processing.', 'Experienced delays due to limited data availability and additional time required for research activities.', 'Complete the methodology and begin the planned implementation or data collection.', 1, '2024-01-21 00:00:00', '2024-01-17 00:00:00'),
(660, 423, 63, NULL, 'Completed the main research activities, evaluated the findings and prepared the final research documentation for Automated Testing Framework for Web-Based Information Systems (2023/2024).', 'Experienced delays due to limited data availability and additional time required for research activities.', 'Address the remaining feedback and prepare the final research presentation.', 1, '2024-08-14 00:00:00', '2024-08-14 00:00:00'),
(661, 423, 57, NULL, 'Progressed with the proposed methodology, implementation and research activities for Automated Testing Framework for Web-Based Information Systems (2023/2024). Initial findings and observations have been documented.', NULL, 'Continue implementation, evaluate the findings and prepare the next progress report.', 0, '2024-05-31 00:00:00', '2024-06-02 00:00:00'),
(662, 423, 51, NULL, 'Completed the literature review and identified relevant research gaps. Evaluated existing approaches related to Software Engineering.', 'Encountered difficulties identifying suitable research participants and collecting sufficient data.', 'Complete the methodology and begin the planned implementation or data collection.', 0, '2024-01-17 00:00:00', '2024-01-19 00:00:00'),
(663, 424, 63, NULL, 'Completed the main research activities, evaluated the findings and prepared the final research documentation for Improving Software Quality Through Static Code Analysis (2023/2024).', 'Encountered difficulties identifying suitable research participants and collecting sufficient data.', 'Address the remaining feedback and prepare the final research presentation.', 0, '2024-08-11 00:00:00', '2024-08-13 00:00:00'),
(664, 424, 57, NULL, 'Progressed with the proposed methodology, implementation and research activities for Improving Software Quality Through Static Code Analysis (2023/2024). Initial findings and observations have been documented.', NULL, 'Continue implementation, evaluate the findings and prepare the next progress report.', 0, '2024-05-30 00:00:00', '2024-06-01 00:00:00'),
(665, 424, 51, NULL, 'Completed the literature review and identified relevant research gaps. Evaluated existing approaches related to Software Engineering.', 'Required additional time to resolve implementation issues and evaluate the proposed approach.', 'Complete the methodology and begin the planned implementation or data collection.', 0, '2024-01-16 00:00:00', '2024-01-18 00:00:00'),
(666, 425, 63, NULL, 'Completed the main research activities, evaluated the findings and prepared the final research documentation for Usability Evaluation of University Learning Management Systems (2023/2024).', 'Required additional time to resolve implementation issues and evaluate the proposed approach.', 'Address the remaining feedback and prepare the final research presentation.', 0, '2024-08-10 00:00:00', '2024-08-12 00:00:00'),
(667, 425, 57, NULL, 'Progressed with the proposed methodology, implementation and research activities for Usability Evaluation of University Learning Management Systems (2023/2024). Initial findings and observations have been documented.', 'Experienced delays due to limited data availability and additional time required for research activities.', 'Continue implementation, evaluate the findings and prepare the next progress report.', 1, '2024-06-04 00:00:00', '2024-05-31 00:00:00'),
(668, 425, 51, NULL, 'Completed the literature review and identified relevant research gaps. Evaluated existing approaches related to Human Computer Interaction.', NULL, 'Complete the methodology and begin the planned implementation or data collection.', 0, '2024-01-15 00:00:00', '2024-01-17 00:00:00'),
(669, 426, 63, NULL, 'Completed the main research activities, evaluated the findings and prepared the final research documentation for Detecting Phishing Websites Using Machine Learning (2023/2024).', NULL, 'Address the remaining feedback and prepare the final research presentation.', 0, '2024-08-12 00:00:00', '2024-08-14 00:00:00'),
(670, 426, 57, NULL, 'Progressed with the proposed methodology, implementation and research activities for Detecting Phishing Websites Using Machine Learning (2023/2024). Initial findings and observations have been documented.', 'Encountered difficulties identifying suitable research participants and collecting sufficient data.', 'Continue implementation, evaluate the findings and prepare the next progress report.', 0, '2024-05-31 00:00:00', '2024-06-02 00:00:00'),
(671, 426, 51, NULL, 'Completed the literature review and identified relevant research gaps. Evaluated existing approaches related to Cybersecurity.', NULL, 'Complete the methodology and begin the planned implementation or data collection.', 0, '2024-01-17 00:00:00', '2024-01-19 00:00:00'),
(672, 427, 63, NULL, 'Completed the main research activities, evaluated the findings and prepared the final research documentation for Web Application Vulnerability Assessment Framework for SMEs (2023/2024).', NULL, 'Address the remaining feedback and prepare the final research presentation.', 0, '2024-08-11 00:00:00', '2024-08-13 00:00:00'),
(673, 427, 57, NULL, 'Progressed with the proposed methodology, implementation and research activities for Web Application Vulnerability Assessment Framework for SMEs (2023/2024). Initial findings and observations have been documented.', 'Required additional time to resolve implementation issues and evaluate the proposed approach.', 'Continue implementation, evaluate the findings and prepare the next progress report.', 0, '2024-05-30 00:00:00', '2024-06-01 00:00:00'),
(674, 427, 51, NULL, 'Completed the literature review and identified relevant research gaps. Evaluated existing approaches related to Cybersecurity.', 'Experienced delays due to limited data availability and additional time required for research activities.', 'Complete the methodology and begin the planned implementation or data collection.', 1, '2024-01-20 00:00:00', '2024-01-18 00:00:00'),
(675, 428, 63, NULL, 'Completed the main research activities, evaluated the findings and prepared the final research documentation for Secure Authentication Model for Web-Based Applications (2023/2024).', 'Experienced delays due to limited data availability and additional time required for research activities.', 'Address the remaining feedback and prepare the final research presentation.', 1, '2024-08-16 00:00:00', '2024-08-12 00:00:00'),
(676, 428, 57, NULL, 'Progressed with the proposed methodology, implementation and research activities for Secure Authentication Model for Web-Based Applications (2023/2024). Initial findings and observations have been documented.', NULL, 'Continue implementation, evaluate the findings and prepare the next progress report.', 0, '2024-05-29 00:00:00', '2024-05-31 00:00:00'),
(677, 428, 51, NULL, 'Completed the literature review and identified relevant research gaps. Evaluated existing approaches related to Cybersecurity.', 'Encountered difficulties identifying suitable research participants and collecting sufficient data.', 'Complete the methodology and begin the planned implementation or data collection.', 0, '2024-01-15 00:00:00', '2024-01-17 00:00:00'),
(678, 429, 63, NULL, 'Completed the main research activities, evaluated the findings and prepared the final research documentation for Adoption of Digital Learning Platforms in Sri Lankan Universities (2023/2024).', 'Encountered difficulties identifying suitable research participants and collecting sufficient data.', 'Address the remaining feedback and prepare the final research presentation.', 0, '2024-08-12 00:00:00', '2024-08-14 00:00:00'),
(679, 429, 57, NULL, 'Progressed with the proposed methodology, implementation and research activities for Adoption of Digital Learning Platforms in Sri Lankan Universities (2023/2024). Initial findings and observations have been documented.', NULL, 'Continue implementation, evaluate the findings and prepare the next progress report.', 0, '2024-05-31 00:00:00', '2024-06-02 00:00:00'),
(680, 429, 51, NULL, 'Completed the literature review and identified relevant research gaps. Evaluated existing approaches related to Information Systems.', 'Required additional time to resolve implementation issues and evaluate the proposed approach.', 'Complete the methodology and begin the planned implementation or data collection.', 0, '2024-01-17 00:00:00', '2024-01-19 00:00:00'),
(681, 430, 63, NULL, 'Completed the main research activities, evaluated the findings and prepared the final research documentation for Factors Affecting Adoption of Mobile Banking Applications (2023/2024).', 'Required additional time to resolve implementation issues and evaluate the proposed approach.', 'Address the remaining feedback and prepare the final research presentation.', 0, '2024-08-11 00:00:00', '2024-08-13 00:00:00'),
(682, 430, 57, NULL, 'Progressed with the proposed methodology, implementation and research activities for Factors Affecting Adoption of Mobile Banking Applications (2023/2024). Initial findings and observations have been documented.', 'Experienced delays due to limited data availability and additional time required for research activities.', 'Continue implementation, evaluate the findings and prepare the next progress report.', 1, '2024-06-03 00:00:00', '2024-06-01 00:00:00'),
(683, 430, 51, NULL, 'Completed the literature review and identified relevant research gaps. Evaluated existing approaches related to Information Systems.', NULL, 'Complete the methodology and begin the planned implementation or data collection.', 0, '2024-01-16 00:00:00', '2024-01-18 00:00:00'),
(684, 431, 63, NULL, 'Completed the main research activities, evaluated the findings and prepared the final research documentation for Information System for Managing University Research Projects (2023/2024).', NULL, 'Address the remaining feedback and prepare the final research presentation.', 0, '2024-08-10 00:00:00', '2024-08-12 00:00:00'),
(685, 431, 57, NULL, 'Progressed with the proposed methodology, implementation and research activities for Information System for Managing University Research Projects (2023/2024). Initial findings and observations have been documented.', 'Encountered difficulties identifying suitable research participants and collecting sufficient data.', 'Continue implementation, evaluate the findings and prepare the next progress report.', 0, '2024-05-29 00:00:00', '2024-05-31 00:00:00'),
(686, 431, 51, NULL, 'Completed the literature review and identified relevant research gaps. Evaluated existing approaches related to Information Systems.', NULL, 'Complete the methodology and begin the planned implementation or data collection.', 0, '2024-01-15 00:00:00', '2024-01-17 00:00:00'),
(687, 432, 63, NULL, 'Completed the main research activities, evaluated the findings and prepared the final research documentation for Cloud-Based Backup and Disaster Recovery for SMEs (2023/2024).', NULL, 'Address the remaining feedback and prepare the final research presentation.', 0, '2024-08-12 00:00:00', '2024-08-14 00:00:00'),
(688, 432, 57, NULL, 'Progressed with the proposed methodology, implementation and research activities for Cloud-Based Backup and Disaster Recovery for SMEs (2023/2024). Initial findings and observations have been documented.', 'Required additional time to resolve implementation issues and evaluate the proposed approach.', 'Continue implementation, evaluate the findings and prepare the next progress report.', 0, '2024-05-31 00:00:00', '2024-06-02 00:00:00'),
(689, 432, 51, NULL, 'Completed the literature review and identified relevant research gaps. Evaluated existing approaches related to Cloud Computing.', 'Experienced delays due to limited data availability and additional time required for research activities.', 'Complete the methodology and begin the planned implementation or data collection.', 1, '2024-01-19 00:00:00', '2024-01-19 00:00:00'),
(690, 433, 51, NULL, 'Completed the literature review and identified relevant research gaps. Evaluated existing approaches related to Cloud Computing.', 'Encountered difficulties identifying suitable research participants and collecting sufficient data.', 'Complete the methodology and begin the planned implementation or data collection.', 0, '2024-01-16 00:00:00', '2024-01-18 00:00:00'),
(691, 433, 45, NULL, 'Completed the initial research planning activities for Performance Evaluation of Containerised Web Applications (2023/2024). Reviewed the research background, refined the problem statement and established the initial research objectives.', NULL, 'Continue the literature review and refine the research methodology.', 0, '2023-11-11 00:00:00', '2023-11-13 00:00:00'),
(692, 434, 51, NULL, 'Completed the literature review and identified relevant research gaps. Evaluated existing approaches related to Computer Networks.', 'Required additional time to resolve implementation issues and evaluate the proposed approach.', 'Complete the methodology and begin the planned implementation or data collection.', 0, '2024-01-15 00:00:00', '2024-01-17 00:00:00'),
(693, 434, 45, NULL, 'Completed the initial research planning activities for Network Traffic Anomaly Detection for Enterprise Networks (2023/2024). Reviewed the research background, refined the problem statement and established the initial research objectives.', 'Experienced delays due to limited data availability and additional time required for research activities.', 'Continue the literature review and refine the research methodology.', 1, '2023-11-16 00:00:00', '2023-11-12 00:00:00'),
(694, 435, 64, NULL, 'Completed the main research activities, evaluated the findings and prepared the final research documentation for Predicting Student Performance Using Machine Learning (2024/2025).', 'Required additional time to resolve implementation issues and evaluate the proposed approach.', 'Address the remaining feedback and prepare the final research presentation.', 0, '2025-08-12 00:00:00', '2025-08-14 00:00:00'),
(695, 435, 58, NULL, 'Progressed with the proposed methodology, implementation and research activities for Predicting Student Performance Using Machine Learning (2024/2025). Initial findings and observations have been documented.', 'Experienced delays due to limited data availability and additional time required for research activities.', 'Continue implementation, evaluate the findings and prepare the next progress report.', 1, '2025-06-02 00:00:00', '2025-06-02 00:00:00'),
(696, 435, 52, NULL, 'Completed the literature review and identified relevant research gaps. Evaluated existing approaches related to Artificial Intelligence and Machine Learning.', NULL, 'Complete the methodology and begin the planned implementation or data collection.', 0, '2025-01-16 00:00:00', '2025-01-18 00:00:00'),
(697, 436, 64, NULL, 'Completed the main research activities, evaluated the findings and prepared the final research documentation for Sinhala News Classification Using Transformer Models (2024/2025).', NULL, 'Address the remaining feedback and prepare the final research presentation.', 0, '2025-08-11 00:00:00', '2025-08-13 00:00:00'),
(698, 436, 58, NULL, 'Progressed with the proposed methodology, implementation and research activities for Sinhala News Classification Using Transformer Models (2024/2025). Initial findings and observations have been documented.', 'Encountered difficulties identifying suitable research participants and collecting sufficient data.', 'Continue implementation, evaluate the findings and prepare the next progress report.', 0, '2025-05-30 00:00:00', '2025-06-01 00:00:00'),
(699, 436, 52, NULL, 'Completed the literature review and identified relevant research gaps. Evaluated existing approaches related to Natural Language Processing.', NULL, 'Complete the methodology and begin the planned implementation or data collection.', 0, '2025-01-15 00:00:00', '2025-01-17 00:00:00'),
(700, 437, 64, NULL, 'Completed the main research activities, evaluated the findings and prepared the final research documentation for Early Detection of Student Dropout Risk Using Learning Analytics (2024/2025).', NULL, 'Address the remaining feedback and prepare the final research presentation.', 0, '2025-08-10 00:00:00', '2025-08-12 00:00:00'),
(701, 437, 58, NULL, 'Progressed with the proposed methodology, implementation and research activities for Early Detection of Student Dropout Risk Using Learning Analytics (2024/2025). Initial findings and observations have been documented.', 'Required additional time to resolve implementation issues and evaluate the proposed approach.', 'Continue implementation, evaluate the findings and prepare the next progress report.', 0, '2025-05-29 00:00:00', '2025-05-31 00:00:00'),
(702, 437, 52, NULL, 'Completed the literature review and identified relevant research gaps. Evaluated existing approaches related to Artificial Intelligence and Machine Learning.', 'Experienced delays due to limited data availability and additional time required for research activities.', 'Complete the methodology and begin the planned implementation or data collection.', 1, '2025-01-20 00:00:00', '2025-01-16 00:00:00'),
(703, 438, 64, NULL, 'Completed the main research activities, evaluated the findings and prepared the final research documentation for Automated Sinhala Text Summarisation Using NLP (2024/2025).', 'Experienced delays due to limited data availability and additional time required for research activities.', 'Address the remaining feedback and prepare the final research presentation.', 1, '2025-08-14 00:00:00', '2025-08-14 00:00:00'),
(704, 438, 58, NULL, 'Progressed with the proposed methodology, implementation and research activities for Automated Sinhala Text Summarisation Using NLP (2024/2025). Initial findings and observations have been documented.', NULL, 'Continue implementation, evaluate the findings and prepare the next progress report.', 0, '2025-05-31 00:00:00', '2025-06-02 00:00:00'),
(705, 438, 52, NULL, 'Completed the literature review and identified relevant research gaps. Evaluated existing approaches related to Natural Language Processing.', 'Encountered difficulties identifying suitable research participants and collecting sufficient data.', 'Complete the methodology and begin the planned implementation or data collection.', 0, '2025-01-16 00:00:00', '2025-01-18 00:00:00'),
(706, 439, 64, NULL, 'Completed the main research activities, evaluated the findings and prepared the final research documentation for Automated Testing Framework for Web-Based Information Systems (2024/2025).', 'Encountered difficulties identifying suitable research participants and collecting sufficient data.', 'Address the remaining feedback and prepare the final research presentation.', 0, '2025-08-11 00:00:00', '2025-08-13 00:00:00'),
(707, 439, 58, NULL, 'Progressed with the proposed methodology, implementation and research activities for Automated Testing Framework for Web-Based Information Systems (2024/2025). Initial findings and observations have been documented.', NULL, 'Continue implementation, evaluate the findings and prepare the next progress report.', 0, '2025-05-30 00:00:00', '2025-06-01 00:00:00'),
(708, 439, 52, NULL, 'Completed the literature review and identified relevant research gaps. Evaluated existing approaches related to Software Engineering.', 'Required additional time to resolve implementation issues and evaluate the proposed approach.', 'Complete the methodology and begin the planned implementation or data collection.', 0, '2025-01-15 00:00:00', '2025-01-17 00:00:00'),
(709, 440, 64, NULL, 'Completed the main research activities, evaluated the findings and prepared the final research documentation for Improving Software Quality Through Static Code Analysis (2024/2025).', 'Required additional time to resolve implementation issues and evaluate the proposed approach.', 'Address the remaining feedback and prepare the final research presentation.', 0, '2025-08-10 00:00:00', '2025-08-12 00:00:00'),
(710, 440, 58, NULL, 'Progressed with the proposed methodology, implementation and research activities for Improving Software Quality Through Static Code Analysis (2024/2025). Initial findings and observations have been documented.', 'Experienced delays due to limited data availability and additional time required for research activities.', 'Continue implementation, evaluate the findings and prepare the next progress report.', 1, '2025-06-04 00:00:00', '2025-05-31 00:00:00'),
(711, 440, 52, NULL, 'Completed the literature review and identified relevant research gaps. Evaluated existing approaches related to Software Engineering.', NULL, 'Complete the methodology and begin the planned implementation or data collection.', 0, '2025-01-14 00:00:00', '2025-01-16 00:00:00'),
(712, 441, 64, NULL, 'Completed the main research activities, evaluated the findings and prepared the final research documentation for Usability Evaluation of University Learning Management Systems (2024/2025).', NULL, 'Address the remaining feedback and prepare the final research presentation.', 0, '2025-08-12 00:00:00', '2025-08-14 00:00:00'),
(713, 441, 58, NULL, 'Progressed with the proposed methodology, implementation and research activities for Usability Evaluation of University Learning Management Systems (2024/2025). Initial findings and observations have been documented.', 'Encountered difficulties identifying suitable research participants and collecting sufficient data.', 'Continue implementation, evaluate the findings and prepare the next progress report.', 0, '2025-05-31 00:00:00', '2025-06-02 00:00:00'),
(714, 441, 52, NULL, 'Completed the literature review and identified relevant research gaps. Evaluated existing approaches related to Human Computer Interaction.', NULL, 'Complete the methodology and begin the planned implementation or data collection.', 0, '2025-01-16 00:00:00', '2025-01-18 00:00:00'),
(715, 442, 64, NULL, 'Completed the main research activities, evaluated the findings and prepared the final research documentation for Detecting Phishing Websites Using Machine Learning (2024/2025).', NULL, 'Address the remaining feedback and prepare the final research presentation.', 0, '2025-08-11 00:00:00', '2025-08-13 00:00:00'),
(716, 442, 58, NULL, 'Progressed with the proposed methodology, implementation and research activities for Detecting Phishing Websites Using Machine Learning (2024/2025). Initial findings and observations have been documented.', 'Required additional time to resolve implementation issues and evaluate the proposed approach.', 'Continue implementation, evaluate the findings and prepare the next progress report.', 0, '2025-05-30 00:00:00', '2025-06-01 00:00:00'),
(717, 442, 52, NULL, 'Completed the literature review and identified relevant research gaps. Evaluated existing approaches related to Cybersecurity.', 'Experienced delays due to limited data availability and additional time required for research activities.', 'Complete the methodology and begin the planned implementation or data collection.', 1, '2025-01-19 00:00:00', '2025-01-17 00:00:00'),
(718, 443, 64, NULL, 'Completed the main research activities, evaluated the findings and prepared the final research documentation for Web Application Vulnerability Assessment Framework for SMEs (2024/2025).', 'Experienced delays due to limited data availability and additional time required for research activities.', 'Address the remaining feedback and prepare the final research presentation.', 1, '2025-08-16 00:00:00', '2025-08-12 00:00:00'),
(719, 443, 58, NULL, 'Progressed with the proposed methodology, implementation and research activities for Web Application Vulnerability Assessment Framework for SMEs (2024/2025). Initial findings and observations have been documented.', NULL, 'Continue implementation, evaluate the findings and prepare the next progress report.', 0, '2025-05-29 00:00:00', '2025-05-31 00:00:00'),
(720, 443, 52, NULL, 'Completed the literature review and identified relevant research gaps. Evaluated existing approaches related to Cybersecurity.', 'Encountered difficulties identifying suitable research participants and collecting sufficient data.', 'Complete the methodology and begin the planned implementation or data collection.', 0, '2025-01-14 00:00:00', '2025-01-16 00:00:00'),
(721, 444, 64, NULL, 'Completed the main research activities, evaluated the findings and prepared the final research documentation for Secure Authentication Model for Web-Based Applications (2024/2025).', 'Encountered difficulties identifying suitable research participants and collecting sufficient data.', 'Address the remaining feedback and prepare the final research presentation.', 0, '2025-08-12 00:00:00', '2025-08-14 00:00:00'),
(722, 444, 58, NULL, 'Progressed with the proposed methodology, implementation and research activities for Secure Authentication Model for Web-Based Applications (2024/2025). Initial findings and observations have been documented.', NULL, 'Continue implementation, evaluate the findings and prepare the next progress report.', 0, '2025-05-31 00:00:00', '2025-06-02 00:00:00'),
(723, 444, 52, NULL, 'Completed the literature review and identified relevant research gaps. Evaluated existing approaches related to Cybersecurity.', 'Required additional time to resolve implementation issues and evaluate the proposed approach.', 'Complete the methodology and begin the planned implementation or data collection.', 0, '2025-01-16 00:00:00', '2025-01-18 00:00:00'),
(724, 445, 64, NULL, 'Completed the main research activities, evaluated the findings and prepared the final research documentation for Adoption of Digital Learning Platforms in Sri Lankan Universities (2024/2025).', 'Required additional time to resolve implementation issues and evaluate the proposed approach.', 'Address the remaining feedback and prepare the final research presentation.', 0, '2025-08-11 00:00:00', '2025-08-13 00:00:00'),
(725, 445, 58, NULL, 'Progressed with the proposed methodology, implementation and research activities for Adoption of Digital Learning Platforms in Sri Lankan Universities (2024/2025). Initial findings and observations have been documented.', 'Experienced delays due to limited data availability and additional time required for research activities.', 'Continue implementation, evaluate the findings and prepare the next progress report.', 1, '2025-06-03 00:00:00', '2025-06-01 00:00:00'),
(726, 445, 52, NULL, 'Completed the literature review and identified relevant research gaps. Evaluated existing approaches related to Information Systems.', NULL, 'Complete the methodology and begin the planned implementation or data collection.', 0, '2025-01-15 00:00:00', '2025-01-17 00:00:00'),
(727, 446, 64, NULL, 'Completed the main research activities, evaluated the findings and prepared the final research documentation for Factors Affecting Adoption of Mobile Banking Applications (2024/2025).', NULL, 'Address the remaining feedback and prepare the final research presentation.', 0, '2025-08-10 00:00:00', '2025-08-12 00:00:00'),
(728, 446, 58, NULL, 'Progressed with the proposed methodology, implementation and research activities for Factors Affecting Adoption of Mobile Banking Applications (2024/2025). Initial findings and observations have been documented.', 'Encountered difficulties identifying suitable research participants and collecting sufficient data.', 'Continue implementation, evaluate the findings and prepare the next progress report.', 0, '2025-05-29 00:00:00', '2025-05-31 00:00:00'),
(729, 446, 52, NULL, 'Completed the literature review and identified relevant research gaps. Evaluated existing approaches related to Information Systems.', NULL, 'Complete the methodology and begin the planned implementation or data collection.', 0, '2025-01-14 00:00:00', '2025-01-16 00:00:00'),
(730, 447, 64, NULL, 'Completed the main research activities, evaluated the findings and prepared the final research documentation for Information System for Managing University Research Projects (2024/2025).', NULL, 'Address the remaining feedback and prepare the final research presentation.', 0, '2025-08-12 00:00:00', '2025-08-14 00:00:00'),
(731, 447, 58, NULL, 'Progressed with the proposed methodology, implementation and research activities for Information System for Managing University Research Projects (2024/2025). Initial findings and observations have been documented.', 'Required additional time to resolve implementation issues and evaluate the proposed approach.', 'Continue implementation, evaluate the findings and prepare the next progress report.', 0, '2025-05-31 00:00:00', '2025-06-02 00:00:00'),
(732, 447, 52, NULL, 'Completed the literature review and identified relevant research gaps. Evaluated existing approaches related to Information Systems.', 'Experienced delays due to limited data availability and additional time required for research activities.', 'Complete the methodology and begin the planned implementation or data collection.', 1, '2025-01-18 00:00:00', '2025-01-18 00:00:00'),
(733, 448, 64, NULL, 'Completed the main research activities, evaluated the findings and prepared the final research documentation for Cloud-Based Backup and Disaster Recovery for SMEs (2024/2025).', 'Experienced delays due to limited data availability and additional time required for research activities.', 'Address the remaining feedback and prepare the final research presentation.', 1, '2025-08-15 00:00:00', '2025-08-13 00:00:00'),
(734, 448, 58, NULL, 'Progressed with the proposed methodology, implementation and research activities for Cloud-Based Backup and Disaster Recovery for SMEs (2024/2025). Initial findings and observations have been documented.', NULL, 'Continue implementation, evaluate the findings and prepare the next progress report.', 0, '2025-05-30 00:00:00', '2025-06-01 00:00:00'),
(735, 448, 52, NULL, 'Completed the literature review and identified relevant research gaps. Evaluated existing approaches related to Cloud Computing.', 'Encountered difficulties identifying suitable research participants and collecting sufficient data.', 'Complete the methodology and begin the planned implementation or data collection.', 0, '2025-01-15 00:00:00', '2025-01-17 00:00:00'),
(736, 449, 52, NULL, 'Completed the literature review and identified relevant research gaps. Evaluated existing approaches related to Cloud Computing.', 'Required additional time to resolve implementation issues and evaluate the proposed approach.', 'Complete the methodology and begin the planned implementation or data collection.', 0, '2025-01-14 00:00:00', '2025-01-16 00:00:00'),
(737, 449, 46, NULL, 'Completed the initial research planning activities for Performance Evaluation of Containerised Web Applications (2024/2025). Reviewed the research background, refined the problem statement and established the initial research objectives.', 'Experienced delays due to limited data availability and additional time required for research activities.', 'Continue the literature review and refine the research methodology.', 1, '2024-11-16 00:00:00', '2024-11-12 00:00:00'),
(738, 450, 52, NULL, 'Completed the literature review and identified relevant research gaps. Evaluated existing approaches related to Computer Networks.', NULL, 'Complete the methodology and begin the planned implementation or data collection.', 0, '2025-01-16 00:00:00', '2025-01-18 00:00:00'),
(739, 450, 46, NULL, 'Completed the initial research planning activities for Network Traffic Anomaly Detection for Enterprise Networks (2024/2025). Reviewed the research background, refined the problem statement and established the initial research objectives.', 'Encountered difficulties identifying suitable research participants and collecting sufficient data.', 'Continue the literature review and refine the research methodology.', 0, '2024-11-12 00:00:00', '2024-11-14 00:00:00'),
(740, 451, 65, NULL, 'Completed the main research activities, evaluated the findings and prepared the final research documentation for Predicting Student Performance Using Machine Learning (2025/2026).', NULL, 'Address the remaining feedback and prepare the final research presentation.', 0, '2026-08-11 00:00:00', '2026-08-13 00:00:00'),
(741, 451, 59, NULL, 'Progressed with the proposed methodology, implementation and research activities for Predicting Student Performance Using Machine Learning (2025/2026). Initial findings and observations have been documented.', 'Encountered difficulties identifying suitable research participants and collecting sufficient data.', 'Continue implementation, evaluate the findings and prepare the next progress report.', 0, '2026-05-30 00:00:00', '2026-06-01 00:00:00'),
(742, 451, 53, NULL, 'Completed the literature review and identified relevant research gaps. Evaluated existing approaches related to Artificial Intelligence and Machine Learning.', NULL, 'Complete the methodology and begin the planned implementation or data collection.', 0, '2026-01-15 00:00:00', '2026-01-17 00:00:00'),
(743, 452, 65, NULL, 'Completed the main research activities, evaluated the findings and prepared the final research documentation for Sinhala News Classification Using Transformer Models (2025/2026).', NULL, 'Address the remaining feedback and prepare the final research presentation.', 0, '2026-08-10 00:00:00', '2026-08-12 00:00:00'),
(744, 452, 59, NULL, 'Progressed with the proposed methodology, implementation and research activities for Sinhala News Classification Using Transformer Models (2025/2026). Initial findings and observations have been documented.', 'Required additional time to resolve implementation issues and evaluate the proposed approach.', 'Continue implementation, evaluate the findings and prepare the next progress report.', 0, '2026-05-29 00:00:00', '2026-05-31 00:00:00'),
(745, 452, 53, NULL, 'Completed the literature review and identified relevant research gaps. Evaluated existing approaches related to Natural Language Processing.', 'Experienced delays due to limited data availability and additional time required for research activities.', 'Complete the methodology and begin the planned implementation or data collection.', 1, '2026-01-20 00:00:00', '2026-01-16 00:00:00'),
(746, 453, 65, NULL, 'Completed the main research activities, evaluated the findings and prepared the final research documentation for Early Detection of Student Dropout Risk Using Learning Analytics (2025/2026).', 'Experienced delays due to limited data availability and additional time required for research activities.', 'Address the remaining feedback and prepare the final research presentation.', 1, '2026-08-14 00:00:00', '2026-08-14 00:00:00'),
(747, 453, 59, NULL, 'Progressed with the proposed methodology, implementation and research activities for Early Detection of Student Dropout Risk Using Learning Analytics (2025/2026). Initial findings and observations have been documented.', NULL, 'Continue implementation, evaluate the findings and prepare the next progress report.', 0, '2026-05-31 00:00:00', '2026-06-02 00:00:00'),
(748, 453, 53, NULL, 'Completed the literature review and identified relevant research gaps. Evaluated existing approaches related to Artificial Intelligence and Machine Learning.', 'Encountered difficulties identifying suitable research participants and collecting sufficient data.', 'Complete the methodology and begin the planned implementation or data collection.', 0, '2026-01-16 00:00:00', '2026-01-18 00:00:00'),
(749, 454, 65, NULL, 'Completed the main research activities, evaluated the findings and prepared the final research documentation for Automated Sinhala Text Summarisation Using NLP (2025/2026).', 'Encountered difficulties identifying suitable research participants and collecting sufficient data.', 'Address the remaining feedback and prepare the final research presentation.', 0, '2026-08-11 00:00:00', '2026-08-13 00:00:00'),
(750, 454, 59, NULL, 'Progressed with the proposed methodology, implementation and research activities for Automated Sinhala Text Summarisation Using NLP (2025/2026). Initial findings and observations have been documented.', NULL, 'Continue implementation, evaluate the findings and prepare the next progress report.', 0, '2026-05-30 00:00:00', '2026-06-01 00:00:00');
INSERT INTO `progress_reports` (`report_id`, `project_id`, `milestone_id`, `deadline_id`, `work_completed`, `challenges`, `next_steps`, `is_late`, `submitted_at`, `reviewed_at`) VALUES
(751, 454, 53, NULL, 'Completed the literature review and identified relevant research gaps. Evaluated existing approaches related to Natural Language Processing.', 'Required additional time to resolve implementation issues and evaluate the proposed approach.', 'Complete the methodology and begin the planned implementation or data collection.', 0, '2026-01-15 00:00:00', '2026-01-17 00:00:00'),
(752, 455, 65, NULL, 'Completed the main research activities, evaluated the findings and prepared the final research documentation for Automated Testing Framework for Web-Based Information Systems (2025/2026).', 'Required additional time to resolve implementation issues and evaluate the proposed approach.', 'Address the remaining feedback and prepare the final research presentation.', 0, '2026-08-10 00:00:00', '2026-08-12 00:00:00'),
(753, 455, 59, NULL, 'Progressed with the proposed methodology, implementation and research activities for Automated Testing Framework for Web-Based Information Systems (2025/2026). Initial findings and observations have been documented.', 'Experienced delays due to limited data availability and additional time required for research activities.', 'Continue implementation, evaluate the findings and prepare the next progress report.', 1, '2026-06-04 00:00:00', '2026-05-31 00:00:00'),
(754, 455, 53, NULL, 'Completed the literature review and identified relevant research gaps. Evaluated existing approaches related to Software Engineering.', NULL, 'Complete the methodology and begin the planned implementation or data collection.', 0, '2026-01-14 00:00:00', '2026-01-16 00:00:00'),
(755, 456, 65, NULL, 'Completed the main research activities, evaluated the findings and prepared the final research documentation for Improving Software Quality Through Static Code Analysis (2025/2026).', NULL, 'Address the remaining feedback and prepare the final research presentation.', 0, '2026-08-12 00:00:00', '2026-08-14 00:00:00'),
(756, 456, 59, NULL, 'Progressed with the proposed methodology, implementation and research activities for Improving Software Quality Through Static Code Analysis (2025/2026). Initial findings and observations have been documented.', 'Encountered difficulties identifying suitable research participants and collecting sufficient data.', 'Continue implementation, evaluate the findings and prepare the next progress report.', 0, '2026-05-31 00:00:00', '2026-06-02 00:00:00'),
(757, 456, 53, NULL, 'Completed the literature review and identified relevant research gaps. Evaluated existing approaches related to Software Engineering.', NULL, 'Complete the methodology and begin the planned implementation or data collection.', 0, '2026-01-16 00:00:00', '2026-01-18 00:00:00'),
(758, 457, 65, NULL, 'Completed the main research activities, evaluated the findings and prepared the final research documentation for Usability Evaluation of University Learning Management Systems (2025/2026).', NULL, 'Address the remaining feedback and prepare the final research presentation.', 0, '2026-08-11 00:00:00', '2026-08-13 00:00:00'),
(759, 457, 59, NULL, 'Progressed with the proposed methodology, implementation and research activities for Usability Evaluation of University Learning Management Systems (2025/2026). Initial findings and observations have been documented.', 'Required additional time to resolve implementation issues and evaluate the proposed approach.', 'Continue implementation, evaluate the findings and prepare the next progress report.', 0, '2026-05-30 00:00:00', '2026-06-01 00:00:00'),
(760, 457, 53, NULL, 'Completed the literature review and identified relevant research gaps. Evaluated existing approaches related to Human Computer Interaction.', 'Experienced delays due to limited data availability and additional time required for research activities.', 'Complete the methodology and begin the planned implementation or data collection.', 1, '2026-01-19 00:00:00', '2026-01-17 00:00:00'),
(761, 458, 65, NULL, 'Completed the main research activities, evaluated the findings and prepared the final research documentation for Detecting Phishing Websites Using Machine Learning (2025/2026).', 'Experienced delays due to limited data availability and additional time required for research activities.', 'Address the remaining feedback and prepare the final research presentation.', 1, '2026-08-16 00:00:00', '2026-08-12 00:00:00'),
(762, 458, 59, NULL, 'Progressed with the proposed methodology, implementation and research activities for Detecting Phishing Websites Using Machine Learning (2025/2026). Initial findings and observations have been documented.', NULL, 'Continue implementation, evaluate the findings and prepare the next progress report.', 0, '2026-05-29 00:00:00', '2026-05-31 00:00:00'),
(763, 458, 53, NULL, 'Completed the literature review and identified relevant research gaps. Evaluated existing approaches related to Cybersecurity.', 'Encountered difficulties identifying suitable research participants and collecting sufficient data.', 'Complete the methodology and begin the planned implementation or data collection.', 0, '2026-01-14 00:00:00', '2026-01-16 00:00:00'),
(764, 459, 65, NULL, 'Completed the main research activities, evaluated the findings and prepared the final research documentation for Web Application Vulnerability Assessment Framework for SMEs (2025/2026).', 'Encountered difficulties identifying suitable research participants and collecting sufficient data.', 'Address the remaining feedback and prepare the final research presentation.', 0, '2026-08-12 00:00:00', '2026-08-14 00:00:00'),
(765, 459, 59, NULL, 'Progressed with the proposed methodology, implementation and research activities for Web Application Vulnerability Assessment Framework for SMEs (2025/2026). Initial findings and observations have been documented.', NULL, 'Continue implementation, evaluate the findings and prepare the next progress report.', 0, '2026-05-31 00:00:00', '2026-06-02 00:00:00'),
(766, 459, 53, NULL, 'Completed the literature review and identified relevant research gaps. Evaluated existing approaches related to Cybersecurity.', 'Required additional time to resolve implementation issues and evaluate the proposed approach.', 'Complete the methodology and begin the planned implementation or data collection.', 0, '2026-01-16 00:00:00', '2026-01-18 00:00:00'),
(767, 460, 65, NULL, 'Completed the main research activities, evaluated the findings and prepared the final research documentation for Secure Authentication Model for Web-Based Applications (2025/2026).', 'Required additional time to resolve implementation issues and evaluate the proposed approach.', 'Address the remaining feedback and prepare the final research presentation.', 0, '2026-08-11 00:00:00', '2026-08-13 00:00:00'),
(768, 460, 59, NULL, 'Progressed with the proposed methodology, implementation and research activities for Secure Authentication Model for Web-Based Applications (2025/2026). Initial findings and observations have been documented.', 'Experienced delays due to limited data availability and additional time required for research activities.', 'Continue implementation, evaluate the findings and prepare the next progress report.', 1, '2026-06-03 00:00:00', '2026-06-01 00:00:00'),
(769, 460, 53, NULL, 'Completed the literature review and identified relevant research gaps. Evaluated existing approaches related to Cybersecurity.', NULL, 'Complete the methodology and begin the planned implementation or data collection.', 0, '2026-01-15 00:00:00', '2026-01-17 00:00:00'),
(770, 461, 65, NULL, 'Completed the main research activities, evaluated the findings and prepared the final research documentation for Adoption of Digital Learning Platforms in Sri Lankan Universities (2025/2026).', NULL, 'Address the remaining feedback and prepare the final research presentation.', 0, '2026-08-10 00:00:00', '2026-08-12 00:00:00'),
(771, 461, 59, NULL, 'Progressed with the proposed methodology, implementation and research activities for Adoption of Digital Learning Platforms in Sri Lankan Universities (2025/2026). Initial findings and observations have been documented.', 'Encountered difficulties identifying suitable research participants and collecting sufficient data.', 'Continue implementation, evaluate the findings and prepare the next progress report.', 0, '2026-05-29 00:00:00', '2026-05-31 00:00:00'),
(772, 461, 53, NULL, 'Completed the literature review and identified relevant research gaps. Evaluated existing approaches related to Information Systems.', NULL, 'Complete the methodology and begin the planned implementation or data collection.', 0, '2026-01-14 00:00:00', '2026-01-16 00:00:00'),
(773, 462, 65, NULL, 'Completed the main research activities, evaluated the findings and prepared the final research documentation for Factors Affecting Adoption of Mobile Banking Applications (2025/2026).', NULL, 'Address the remaining feedback and prepare the final research presentation.', 0, '2026-08-12 00:00:00', '2026-08-14 00:00:00'),
(774, 462, 59, NULL, 'Progressed with the proposed methodology, implementation and research activities for Factors Affecting Adoption of Mobile Banking Applications (2025/2026). Initial findings and observations have been documented.', 'Required additional time to resolve implementation issues and evaluate the proposed approach.', 'Continue implementation, evaluate the findings and prepare the next progress report.', 0, '2026-05-31 00:00:00', '2026-06-02 00:00:00'),
(775, 462, 53, NULL, 'Completed the literature review and identified relevant research gaps. Evaluated existing approaches related to Information Systems.', 'Experienced delays due to limited data availability and additional time required for research activities.', 'Complete the methodology and begin the planned implementation or data collection.', 1, '2026-01-18 00:00:00', '2026-01-18 00:00:00'),
(776, 463, 65, NULL, 'Completed the main research activities, evaluated the findings and prepared the final research documentation for Information System for Managing University Research Projects (2025/2026).', 'Experienced delays due to limited data availability and additional time required for research activities.', 'Address the remaining feedback and prepare the final research presentation.', 1, '2026-08-15 00:00:00', '2026-08-13 00:00:00'),
(777, 463, 59, NULL, 'Progressed with the proposed methodology, implementation and research activities for Information System for Managing University Research Projects (2025/2026). Initial findings and observations have been documented.', NULL, 'Continue implementation, evaluate the findings and prepare the next progress report.', 0, '2026-05-30 00:00:00', '2026-06-01 00:00:00'),
(778, 463, 53, NULL, 'Completed the literature review and identified relevant research gaps. Evaluated existing approaches related to Information Systems.', 'Encountered difficulties identifying suitable research participants and collecting sufficient data.', 'Complete the methodology and begin the planned implementation or data collection.', 0, '2026-01-15 00:00:00', '2026-01-17 00:00:00'),
(779, 464, 65, NULL, 'Completed the main research activities, evaluated the findings and prepared the final research documentation for Cloud-Based Backup and Disaster Recovery for SMEs (2025/2026).', 'Encountered difficulties identifying suitable research participants and collecting sufficient data.', 'Address the remaining feedback and prepare the final research presentation.', 0, '2026-08-10 00:00:00', '2026-08-12 00:00:00'),
(780, 464, 59, NULL, 'Progressed with the proposed methodology, implementation and research activities for Cloud-Based Backup and Disaster Recovery for SMEs (2025/2026). Initial findings and observations have been documented.', NULL, 'Continue implementation, evaluate the findings and prepare the next progress report.', 0, '2026-05-29 00:00:00', '2026-05-31 00:00:00'),
(781, 464, 53, NULL, 'Completed the literature review and identified relevant research gaps. Evaluated existing approaches related to Cloud Computing.', 'Required additional time to resolve implementation issues and evaluate the proposed approach.', 'Complete the methodology and begin the planned implementation or data collection.', 0, '2026-01-14 00:00:00', '2026-01-16 00:00:00'),
(782, 465, 53, NULL, 'Completed the literature review and identified relevant research gaps. Evaluated existing approaches related to Cloud Computing.', NULL, 'Complete the methodology and begin the planned implementation or data collection.', 0, '2026-01-16 00:00:00', '2026-01-18 00:00:00'),
(783, 465, 47, NULL, 'Completed the initial research planning activities for Performance Evaluation of Containerised Web Applications (2025/2026). Reviewed the research background, refined the problem statement and established the initial research objectives.', 'Encountered difficulties identifying suitable research participants and collecting sufficient data.', 'Continue the literature review and refine the research methodology.', 0, '2025-11-12 00:00:00', '2025-11-14 00:00:00'),
(784, 466, 53, NULL, 'Completed the literature review and identified relevant research gaps. Evaluated existing approaches related to Computer Networks.', NULL, 'Complete the methodology and begin the planned implementation or data collection.', 0, '2026-01-15 00:00:00', '2026-01-17 00:00:00'),
(785, 466, 47, NULL, 'Completed the initial research planning activities for Network Traffic Anomaly Detection for Enterprise Networks (2025/2026). Reviewed the research background, refined the problem statement and established the initial research objectives.', 'Required additional time to resolve implementation issues and evaluate the proposed approach.', 'Continue the literature review and refine the research methodology.', 0, '2025-11-11 00:00:00', '2025-11-13 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

CREATE TABLE `projects` (
  `project_id` int(10) UNSIGNED NOT NULL,
  `period_id` int(10) UNSIGNED NOT NULL,
  `student_id` int(10) UNSIGNED NOT NULL,
  `supervisor_id` int(10) UNSIGNED DEFAULT NULL,
  `title` varchar(200) NOT NULL,
  `research_area` varchar(120) NOT NULL,
  `description` text NOT NULL,
  `status` enum('DRAFT','AWAITING_SUPERVISOR','SUPERVISOR_ASSIGNED','PROPOSAL_SUBMITTED','REVISION_REQUIRED','IN_PROGRESS','FINAL_SUBMITTED','COMPLETED') NOT NULL DEFAULT 'DRAFT',
  `is_deleted` tinyint(1) NOT NULL DEFAULT 0,
  `deleted_by` int(10) UNSIGNED DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `deletion_reason` varchar(500) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `active_student` int(10) UNSIGNED GENERATED ALWAYS AS (if(`is_deleted` = 0,`student_id`,NULL)) STORED
) ;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`project_id`, `period_id`, `student_id`, `supervisor_id`, `title`, `research_area`, `description`, `status`, `is_deleted`, `deleted_by`, `deleted_at`, `deletion_reason`, `created_at`, `updated_at`) VALUES
(1, 1, 5, 2, 'Abstractive Summarisation of Sinhala News Articles Using Transformer Models', 'Natural Language Processing', 'Fine-tune a multilingual transformer on Sinhala news articles and evaluate the summaries with ROUGE and human judges.', 'SUPERVISOR_ASSIGNED', 0, NULL, NULL, NULL, '2026-10-29 16:04:30', '2026-10-29 16:04:30'),
(2, 1, 6, 4, 'The Impact of AI-Based Chatbots on Student Learning Experiences in Higher Education', 'Machine Learning', 'This research investigates the impact of AI-based chatbots on student learning experiences in higher education. It focuses on how chatbots support students through instant academic assistance, personalized learning guidance, improved access to information, and continuous learning support. The study also examines challenges such as response accuracy, privacy, and student acceptance.', 'SUPERVISOR_ASSIGNED', 0, NULL, NULL, NULL, '2026-10-29 16:04:30', '2026-11-20 11:50:13'),
(401, 1, 9, 544, 'Predicting Student Performance Using Machine Learning (2026/2027)', 'Artificial Intelligence and Machine Learning', 'Developing a predictive model using academic and engagement data to identify students who may require academic support. This is a synthetic research project record for the 2026/2027 academic cohort.', 'SUPERVISOR_ASSIGNED', 0, NULL, NULL, NULL, '2026-09-03 00:00:00', '2026-12-04 10:00:00'),
(402, 1, 431, 544, 'Sinhala News Classification Using Transformer Models (2026/2027)', 'Natural Language Processing', 'Investigating transformer-based approaches for automatically classifying Sinhala-language news articles. This is a synthetic research project record for the 2026/2027 academic cohort.', 'SUPERVISOR_ASSIGNED', 0, NULL, NULL, NULL, '2026-09-05 00:00:00', '2026-12-04 10:00:00'),
(403, 1, 420, 544, 'Early Detection of Student Dropout Risk Using Learning Analytics (2026/2027)', 'Artificial Intelligence and Machine Learning', 'Using learning analytics and predictive modelling to identify patterns associated with student dropout risk. This is a synthetic research project record for the 2026/2027 academic cohort.', 'SUPERVISOR_ASSIGNED', 0, NULL, NULL, NULL, '2026-09-07 00:00:00', '2026-12-04 10:00:00'),
(404, 1, 436, 545, 'Automated Sinhala Text Summarisation Using NLP (2026/2027)', 'Natural Language Processing', 'Designing and evaluating an automated text summarisation approach for Sinhala-language documents. This is a synthetic research project record for the 2026/2027 academic cohort.', 'SUPERVISOR_ASSIGNED', 0, NULL, NULL, NULL, '2026-09-09 00:00:00', '2026-12-04 10:00:00'),
(405, 1, 418, 545, 'Automated Testing Framework for Web-Based Information Systems (2026/2027)', 'Software Engineering', 'Designing an automated testing framework to improve the reliability and maintainability of web applications. This is a synthetic research project record for the 2026/2027 academic cohort.', 'PROPOSAL_SUBMITTED', 0, NULL, NULL, NULL, '2026-09-11 00:00:00', '2026-12-04 10:00:00'),
(406, 1, 425, 545, 'Improving Software Quality Through Static Code Analysis (2026/2027)', 'Software Engineering', 'Evaluating static code analysis techniques for identifying software defects and improving code quality. This is a synthetic research project record for the 2026/2027 academic cohort.', 'PROPOSAL_SUBMITTED', 0, NULL, NULL, NULL, '2026-09-13 00:00:00', '2026-12-04 10:00:00'),
(407, 1, 423, 546, 'Usability Evaluation of University Learning Management Systems (2026/2027)', 'Human Computer Interaction', 'Evaluating the usability and user experience of learning management systems used in higher education. This is a synthetic research project record for the 2026/2027 academic cohort.', 'PROPOSAL_SUBMITTED', 0, NULL, NULL, NULL, '2026-09-15 00:00:00', '2026-12-04 10:00:00'),
(408, 1, 434, 546, 'Detecting Phishing Websites Using Machine Learning (2026/2027)', 'Cybersecurity', 'Developing a machine learning approach for identifying potentially fraudulent websites. This is a synthetic research project record for the 2026/2027 academic cohort.', 'PROPOSAL_SUBMITTED', 0, NULL, NULL, NULL, '2026-09-17 00:00:00', '2026-12-04 10:00:00'),
(409, 1, 429, 547, 'Web Application Vulnerability Assessment Framework for SMEs (2026/2027)', 'Cybersecurity', 'Developing a structured approach for assessing common security weaknesses in small and medium enterprise web applications. This is a synthetic research project record for the 2026/2027 academic cohort.', 'REVISION_REQUIRED', 0, NULL, NULL, NULL, '2026-09-19 00:00:00', '2026-12-04 10:00:00'),
(410, 1, 428, 547, 'Secure Authentication Model for Web-Based Applications (2026/2027)', 'Cybersecurity', 'Investigating secure authentication mechanisms and access control practices for web-based information systems. This is a synthetic research project record for the 2026/2027 academic cohort.', 'REVISION_REQUIRED', 0, NULL, NULL, NULL, '2026-09-21 00:00:00', '2026-12-04 10:00:00'),
(411, 1, 421, 547, 'Adoption of Digital Learning Platforms in Sri Lankan Universities (2026/2027)', 'Information Systems', 'Investigating the factors that influence the adoption and continued use of digital learning platforms. This is a synthetic research project record for the 2026/2027 academic cohort.', 'REVISION_REQUIRED', 0, NULL, NULL, NULL, '2026-09-23 00:00:00', '2026-12-04 10:00:00'),
(412, 1, 419, 548, 'Factors Affecting Adoption of Mobile Banking Applications (2026/2027)', 'Information Systems', 'Examining the technological and behavioural factors influencing mobile banking application adoption. This is a synthetic research project record for the 2026/2027 academic cohort.', 'REVISION_REQUIRED', 0, NULL, NULL, NULL, '2026-09-25 00:00:00', '2026-12-04 10:00:00'),
(413, 1, 430, 548, 'Information System for Managing University Research Projects (2026/2027)', 'Information Systems', 'Designing an information system to support research project administration, milestone tracking and academic supervision. This is a synthetic research project record for the 2026/2027 academic cohort.', 'IN_PROGRESS', 0, NULL, NULL, NULL, '2026-09-27 00:00:00', '2026-12-04 10:00:00'),
(414, 1, 433, 2, 'Cloud-Based Backup and Disaster Recovery for SMEs (2026/2027)', 'Cloud Computing', 'Evaluating cloud-based backup and disaster recovery approaches for small and medium enterprises. This is a synthetic research project record for the 2026/2027 academic cohort.', 'IN_PROGRESS', 0, NULL, NULL, NULL, '2026-09-29 00:00:00', '2026-12-04 10:00:00'),
(415, 1, 424, 3, 'Performance Evaluation of Containerised Web Applications (2026/2027)', 'Cloud Computing', 'Evaluating the performance and resource utilisation of containerised web application deployments. This is a synthetic research project record for the 2026/2027 academic cohort.', 'IN_PROGRESS', 0, NULL, NULL, NULL, '2026-10-01 00:00:00', '2026-12-04 10:00:00'),
(416, 1, 7, 3, 'Network Traffic Anomaly Detection for Enterprise Networks (2026/2027)', 'Computer Networks', 'Investigating techniques for identifying unusual traffic patterns in enterprise networks. This is a synthetic research project record for the 2026/2027 academic cohort.', 'IN_PROGRESS', 0, NULL, NULL, NULL, '2026-10-03 00:00:00', '2026-12-04 10:00:00'),
(417, 1, 435, 4, 'Usability and Security of Digital Payment Applications (2026/2027)', 'Digital Payments and Security', 'Investigating usability, security awareness and user trust in digital payment applications. This is a synthetic research project record for the 2026/2027 academic cohort.', 'IN_PROGRESS', 0, NULL, NULL, NULL, '2026-10-05 00:00:00', '2026-12-04 10:00:00'),
(418, 1, 426, 4, 'Fraud Detection in Digital Financial Transactions (2026/2027)', 'Cybersecurity and Financial Technology', 'Investigating analytical approaches for identifying potentially fraudulent digital financial transactions. This is a synthetic research project record for the 2026/2027 academic cohort.', 'IN_PROGRESS', 0, NULL, NULL, NULL, '2026-10-07 00:00:00', '2026-12-04 10:00:00'),
(419, 6, 476, 544, 'Predicting Student Performance Using Machine Learning (2023/2024)', 'Artificial Intelligence and Machine Learning', 'Developing a predictive model using academic and engagement data to identify students who may require academic support. This is a synthetic research project record for the 2023/2024 academic cohort.', 'COMPLETED', 0, NULL, NULL, NULL, '2023-09-03 00:00:00', '2024-08-24 00:00:00'),
(420, 6, 458, 544, 'Sinhala News Classification Using Transformer Models (2023/2024)', 'Natural Language Processing', 'Investigating transformer-based approaches for automatically classifying Sinhala-language news articles. This is a synthetic research project record for the 2023/2024 academic cohort.', 'COMPLETED', 0, NULL, NULL, NULL, '2023-09-05 00:00:00', '2024-08-24 00:00:00'),
(421, 6, 459, 544, 'Early Detection of Student Dropout Risk Using Learning Analytics (2023/2024)', 'Artificial Intelligence and Machine Learning', 'Using learning analytics and predictive modelling to identify patterns associated with student dropout risk. This is a synthetic research project record for the 2023/2024 academic cohort.', 'COMPLETED', 0, NULL, NULL, NULL, '2023-09-07 00:00:00', '2024-08-24 00:00:00'),
(422, 6, 468, 544, 'Automated Sinhala Text Summarisation Using NLP (2023/2024)', 'Natural Language Processing', 'Designing and evaluating an automated text summarisation approach for Sinhala-language documents. This is a synthetic research project record for the 2023/2024 academic cohort.', 'COMPLETED', 0, NULL, NULL, NULL, '2023-09-09 00:00:00', '2024-08-24 00:00:00'),
(423, 6, 473, 545, 'Automated Testing Framework for Web-Based Information Systems (2023/2024)', 'Software Engineering', 'Designing an automated testing framework to improve the reliability and maintainability of web applications. This is a synthetic research project record for the 2023/2024 academic cohort.', 'COMPLETED', 0, NULL, NULL, NULL, '2023-09-11 00:00:00', '2024-08-24 00:00:00'),
(424, 6, 471, 545, 'Improving Software Quality Through Static Code Analysis (2023/2024)', 'Software Engineering', 'Evaluating static code analysis techniques for identifying software defects and improving code quality. This is a synthetic research project record for the 2023/2024 academic cohort.', 'COMPLETED', 0, NULL, NULL, NULL, '2023-09-13 00:00:00', '2024-08-24 00:00:00'),
(425, 6, 465, 545, 'Usability Evaluation of University Learning Management Systems (2023/2024)', 'Human Computer Interaction', 'Evaluating the usability and user experience of learning management systems used in higher education. This is a synthetic research project record for the 2023/2024 academic cohort.', 'COMPLETED', 0, NULL, NULL, NULL, '2023-09-15 00:00:00', '2024-08-24 00:00:00'),
(426, 6, 466, 546, 'Detecting Phishing Websites Using Machine Learning (2023/2024)', 'Cybersecurity', 'Developing a machine learning approach for identifying potentially fraudulent websites. This is a synthetic research project record for the 2023/2024 academic cohort.', 'COMPLETED', 0, NULL, NULL, NULL, '2023-09-17 00:00:00', '2024-08-24 00:00:00'),
(427, 6, 464, 546, 'Web Application Vulnerability Assessment Framework for SMEs (2023/2024)', 'Cybersecurity', 'Developing a structured approach for assessing common security weaknesses in small and medium enterprise web applications. This is a synthetic research project record for the 2023/2024 academic cohort.', 'COMPLETED', 0, NULL, NULL, NULL, '2023-09-19 00:00:00', '2024-08-24 00:00:00'),
(428, 6, 475, 546, 'Secure Authentication Model for Web-Based Applications (2023/2024)', 'Cybersecurity', 'Investigating secure authentication mechanisms and access control practices for web-based information systems. This is a synthetic research project record for the 2023/2024 academic cohort.', 'COMPLETED', 0, NULL, NULL, NULL, '2023-09-21 00:00:00', '2024-08-24 00:00:00'),
(429, 6, 460, 547, 'Adoption of Digital Learning Platforms in Sri Lankan Universities (2023/2024)', 'Information Systems', 'Investigating the factors that influence the adoption and continued use of digital learning platforms. This is a synthetic research project record for the 2023/2024 academic cohort.', 'COMPLETED', 0, NULL, NULL, NULL, '2023-09-23 00:00:00', '2024-08-24 00:00:00'),
(430, 6, 470, 547, 'Factors Affecting Adoption of Mobile Banking Applications (2023/2024)', 'Information Systems', 'Examining the technological and behavioural factors influencing mobile banking application adoption. This is a synthetic research project record for the 2023/2024 academic cohort.', 'COMPLETED', 0, NULL, NULL, NULL, '2023-09-25 00:00:00', '2024-08-24 00:00:00'),
(431, 6, 469, 547, 'Information System for Managing University Research Projects (2023/2024)', 'Information Systems', 'Designing an information system to support research project administration, milestone tracking and academic supervision. This is a synthetic research project record for the 2023/2024 academic cohort.', 'COMPLETED', 0, NULL, NULL, NULL, '2023-09-27 00:00:00', '2024-08-24 00:00:00'),
(432, 6, 461, 548, 'Cloud-Based Backup and Disaster Recovery for SMEs (2023/2024)', 'Cloud Computing', 'Evaluating cloud-based backup and disaster recovery approaches for small and medium enterprises. This is a synthetic research project record for the 2023/2024 academic cohort.', 'COMPLETED', 0, NULL, NULL, NULL, '2023-09-29 00:00:00', '2024-08-24 00:00:00'),
(433, 6, 474, 548, 'Performance Evaluation of Containerised Web Applications (2023/2024)', 'Cloud Computing', 'Evaluating the performance and resource utilisation of containerised web application deployments. This is a synthetic research project record for the 2023/2024 academic cohort.', 'IN_PROGRESS', 0, NULL, NULL, NULL, '2023-10-01 00:00:00', '2024-08-24 00:00:00'),
(434, 6, 463, 548, 'Network Traffic Anomaly Detection for Enterprise Networks (2023/2024)', 'Computer Networks', 'Investigating techniques for identifying unusual traffic patterns in enterprise networks. This is a synthetic research project record for the 2023/2024 academic cohort.', 'REVISION_REQUIRED', 0, NULL, NULL, NULL, '2023-10-03 00:00:00', '2024-08-24 00:00:00'),
(435, 7, 493, 544, 'Predicting Student Performance Using Machine Learning (2024/2025)', 'Artificial Intelligence and Machine Learning', 'Developing a predictive model using academic and engagement data to identify students who may require academic support. This is a synthetic research project record for the 2024/2025 academic cohort.', 'COMPLETED', 0, NULL, NULL, NULL, '2024-09-03 00:00:00', '2025-08-24 00:00:00'),
(436, 7, 481, 544, 'Sinhala News Classification Using Transformer Models (2024/2025)', 'Natural Language Processing', 'Investigating transformer-based approaches for automatically classifying Sinhala-language news articles. This is a synthetic research project record for the 2024/2025 academic cohort.', 'COMPLETED', 0, NULL, NULL, NULL, '2024-09-05 00:00:00', '2025-08-24 00:00:00'),
(437, 7, 483, 544, 'Early Detection of Student Dropout Risk Using Learning Analytics (2024/2025)', 'Artificial Intelligence and Machine Learning', 'Using learning analytics and predictive modelling to identify patterns associated with student dropout risk. This is a synthetic research project record for the 2024/2025 academic cohort.', 'COMPLETED', 0, NULL, NULL, NULL, '2024-09-07 00:00:00', '2025-08-24 00:00:00'),
(438, 7, 489, 544, 'Automated Sinhala Text Summarisation Using NLP (2024/2025)', 'Natural Language Processing', 'Designing and evaluating an automated text summarisation approach for Sinhala-language documents. This is a synthetic research project record for the 2024/2025 academic cohort.', 'COMPLETED', 0, NULL, NULL, NULL, '2024-09-09 00:00:00', '2025-08-24 00:00:00'),
(439, 7, 484, 545, 'Automated Testing Framework for Web-Based Information Systems (2024/2025)', 'Software Engineering', 'Designing an automated testing framework to improve the reliability and maintainability of web applications. This is a synthetic research project record for the 2024/2025 academic cohort.', 'COMPLETED', 0, NULL, NULL, NULL, '2024-09-11 00:00:00', '2025-08-24 00:00:00'),
(440, 7, 495, 545, 'Improving Software Quality Through Static Code Analysis (2024/2025)', 'Software Engineering', 'Evaluating static code analysis techniques for identifying software defects and improving code quality. This is a synthetic research project record for the 2024/2025 academic cohort.', 'COMPLETED', 0, NULL, NULL, NULL, '2024-09-13 00:00:00', '2025-08-24 00:00:00'),
(441, 7, 488, 545, 'Usability Evaluation of University Learning Management Systems (2024/2025)', 'Human Computer Interaction', 'Evaluating the usability and user experience of learning management systems used in higher education. This is a synthetic research project record for the 2024/2025 academic cohort.', 'COMPLETED', 0, NULL, NULL, NULL, '2024-09-15 00:00:00', '2025-08-24 00:00:00'),
(442, 7, 478, 546, 'Detecting Phishing Websites Using Machine Learning (2024/2025)', 'Cybersecurity', 'Developing a machine learning approach for identifying potentially fraudulent websites. This is a synthetic research project record for the 2024/2025 academic cohort.', 'COMPLETED', 0, NULL, NULL, NULL, '2024-09-17 00:00:00', '2025-08-24 00:00:00'),
(443, 7, 480, 546, 'Web Application Vulnerability Assessment Framework for SMEs (2024/2025)', 'Cybersecurity', 'Developing a structured approach for assessing common security weaknesses in small and medium enterprise web applications. This is a synthetic research project record for the 2024/2025 academic cohort.', 'COMPLETED', 0, NULL, NULL, NULL, '2024-09-19 00:00:00', '2025-08-24 00:00:00'),
(444, 7, 485, 546, 'Secure Authentication Model for Web-Based Applications (2024/2025)', 'Cybersecurity', 'Investigating secure authentication mechanisms and access control practices for web-based information systems. This is a synthetic research project record for the 2024/2025 academic cohort.', 'COMPLETED', 0, NULL, NULL, NULL, '2024-09-21 00:00:00', '2025-08-24 00:00:00'),
(445, 7, 486, 547, 'Adoption of Digital Learning Platforms in Sri Lankan Universities (2024/2025)', 'Information Systems', 'Investigating the factors that influence the adoption and continued use of digital learning platforms. This is a synthetic research project record for the 2024/2025 academic cohort.', 'COMPLETED', 0, NULL, NULL, NULL, '2024-09-23 00:00:00', '2025-08-24 00:00:00'),
(446, 7, 491, 547, 'Factors Affecting Adoption of Mobile Banking Applications (2024/2025)', 'Information Systems', 'Examining the technological and behavioural factors influencing mobile banking application adoption. This is a synthetic research project record for the 2024/2025 academic cohort.', 'COMPLETED', 0, NULL, NULL, NULL, '2024-09-25 00:00:00', '2025-08-24 00:00:00'),
(447, 7, 479, 547, 'Information System for Managing University Research Projects (2024/2025)', 'Information Systems', 'Designing an information system to support research project administration, milestone tracking and academic supervision. This is a synthetic research project record for the 2024/2025 academic cohort.', 'COMPLETED', 0, NULL, NULL, NULL, '2024-09-27 00:00:00', '2025-08-24 00:00:00'),
(448, 7, 494, 548, 'Cloud-Based Backup and Disaster Recovery for SMEs (2024/2025)', 'Cloud Computing', 'Evaluating cloud-based backup and disaster recovery approaches for small and medium enterprises. This is a synthetic research project record for the 2024/2025 academic cohort.', 'COMPLETED', 0, NULL, NULL, NULL, '2024-09-29 00:00:00', '2025-08-24 00:00:00'),
(449, 7, 490, 548, 'Performance Evaluation of Containerised Web Applications (2024/2025)', 'Cloud Computing', 'Evaluating the performance and resource utilisation of containerised web application deployments. This is a synthetic research project record for the 2024/2025 academic cohort.', 'IN_PROGRESS', 0, NULL, NULL, NULL, '2024-10-01 00:00:00', '2025-08-24 00:00:00'),
(450, 7, 496, 548, 'Network Traffic Anomaly Detection for Enterprise Networks (2024/2025)', 'Computer Networks', 'Investigating techniques for identifying unusual traffic patterns in enterprise networks. This is a synthetic research project record for the 2024/2025 academic cohort.', 'REVISION_REQUIRED', 0, NULL, NULL, NULL, '2024-10-03 00:00:00', '2025-08-24 00:00:00'),
(451, 8, 516, 544, 'Predicting Student Performance Using Machine Learning (2025/2026)', 'Artificial Intelligence and Machine Learning', 'Developing a predictive model using academic and engagement data to identify students who may require academic support. This is a synthetic research project record for the 2025/2026 academic cohort.', 'COMPLETED', 0, NULL, NULL, NULL, '2025-09-03 00:00:00', '2026-08-24 00:00:00'),
(452, 8, 498, 544, 'Sinhala News Classification Using Transformer Models (2025/2026)', 'Natural Language Processing', 'Investigating transformer-based approaches for automatically classifying Sinhala-language news articles. This is a synthetic research project record for the 2025/2026 academic cohort.', 'COMPLETED', 0, NULL, NULL, NULL, '2025-09-05 00:00:00', '2026-08-24 00:00:00'),
(453, 8, 515, 544, 'Early Detection of Student Dropout Risk Using Learning Analytics (2025/2026)', 'Artificial Intelligence and Machine Learning', 'Using learning analytics and predictive modelling to identify patterns associated with student dropout risk. This is a synthetic research project record for the 2025/2026 academic cohort.', 'COMPLETED', 0, NULL, NULL, NULL, '2025-09-07 00:00:00', '2026-08-24 00:00:00'),
(454, 8, 506, 544, 'Automated Sinhala Text Summarisation Using NLP (2025/2026)', 'Natural Language Processing', 'Designing and evaluating an automated text summarisation approach for Sinhala-language documents. This is a synthetic research project record for the 2025/2026 academic cohort.', 'COMPLETED', 0, NULL, NULL, NULL, '2025-09-09 00:00:00', '2026-08-24 00:00:00'),
(455, 8, 514, 545, 'Automated Testing Framework for Web-Based Information Systems (2025/2026)', 'Software Engineering', 'Designing an automated testing framework to improve the reliability and maintainability of web applications. This is a synthetic research project record for the 2025/2026 academic cohort.', 'COMPLETED', 0, NULL, NULL, NULL, '2025-09-11 00:00:00', '2026-08-24 00:00:00'),
(456, 8, 501, 545, 'Improving Software Quality Through Static Code Analysis (2025/2026)', 'Software Engineering', 'Evaluating static code analysis techniques for identifying software defects and improving code quality. This is a synthetic research project record for the 2025/2026 academic cohort.', 'COMPLETED', 0, NULL, NULL, NULL, '2025-09-13 00:00:00', '2026-08-24 00:00:00'),
(457, 8, 511, 545, 'Usability Evaluation of University Learning Management Systems (2025/2026)', 'Human Computer Interaction', 'Evaluating the usability and user experience of learning management systems used in higher education. This is a synthetic research project record for the 2025/2026 academic cohort.', 'COMPLETED', 0, NULL, NULL, NULL, '2025-09-15 00:00:00', '2026-08-24 00:00:00'),
(458, 8, 509, 546, 'Detecting Phishing Websites Using Machine Learning (2025/2026)', 'Cybersecurity', 'Developing a machine learning approach for identifying potentially fraudulent websites. This is a synthetic research project record for the 2025/2026 academic cohort.', 'COMPLETED', 0, NULL, NULL, NULL, '2025-09-17 00:00:00', '2026-08-24 00:00:00'),
(459, 8, 504, 546, 'Web Application Vulnerability Assessment Framework for SMEs (2025/2026)', 'Cybersecurity', 'Developing a structured approach for assessing common security weaknesses in small and medium enterprise web applications. This is a synthetic research project record for the 2025/2026 academic cohort.', 'COMPLETED', 0, NULL, NULL, NULL, '2025-09-19 00:00:00', '2026-08-24 00:00:00'),
(460, 8, 499, 546, 'Secure Authentication Model for Web-Based Applications (2025/2026)', 'Cybersecurity', 'Investigating secure authentication mechanisms and access control practices for web-based information systems. This is a synthetic research project record for the 2025/2026 academic cohort.', 'COMPLETED', 0, NULL, NULL, NULL, '2025-09-21 00:00:00', '2026-08-24 00:00:00'),
(461, 8, 503, 547, 'Adoption of Digital Learning Platforms in Sri Lankan Universities (2025/2026)', 'Information Systems', 'Investigating the factors that influence the adoption and continued use of digital learning platforms. This is a synthetic research project record for the 2025/2026 academic cohort.', 'COMPLETED', 0, NULL, NULL, NULL, '2025-09-23 00:00:00', '2026-08-24 00:00:00'),
(462, 8, 510, 547, 'Factors Affecting Adoption of Mobile Banking Applications (2025/2026)', 'Information Systems', 'Examining the technological and behavioural factors influencing mobile banking application adoption. This is a synthetic research project record for the 2025/2026 academic cohort.', 'COMPLETED', 0, NULL, NULL, NULL, '2025-09-25 00:00:00', '2026-08-24 00:00:00'),
(463, 8, 513, 547, 'Information System for Managing University Research Projects (2025/2026)', 'Information Systems', 'Designing an information system to support research project administration, milestone tracking and academic supervision. This is a synthetic research project record for the 2025/2026 academic cohort.', 'COMPLETED', 0, NULL, NULL, NULL, '2025-09-27 00:00:00', '2026-08-24 00:00:00'),
(464, 8, 500, 548, 'Cloud-Based Backup and Disaster Recovery for SMEs (2025/2026)', 'Cloud Computing', 'Evaluating cloud-based backup and disaster recovery approaches for small and medium enterprises. This is a synthetic research project record for the 2025/2026 academic cohort.', 'COMPLETED', 0, NULL, NULL, NULL, '2025-09-29 00:00:00', '2026-08-24 00:00:00'),
(465, 8, 505, 548, 'Performance Evaluation of Containerised Web Applications (2025/2026)', 'Cloud Computing', 'Evaluating the performance and resource utilisation of containerised web application deployments. This is a synthetic research project record for the 2025/2026 academic cohort.', 'IN_PROGRESS', 0, NULL, NULL, NULL, '2025-10-01 00:00:00', '2026-08-24 00:00:00'),
(466, 8, 508, 548, 'Network Traffic Anomaly Detection for Enterprise Networks (2025/2026)', 'Computer Networks', 'Investigating techniques for identifying unusual traffic patterns in enterprise networks. This is a synthetic research project record for the 2025/2026 academic cohort.', 'REVISION_REQUIRED', 0, NULL, NULL, NULL, '2025-10-03 00:00:00', '2026-08-24 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `project_milestones`
--

CREATE TABLE `project_milestones` (
  `project_id` int(10) UNSIGNED NOT NULL,
  `milestone_id` int(10) UNSIGNED NOT NULL,
  `status` enum('PENDING','IN_PROGRESS','COMPLETED') NOT NULL DEFAULT 'PENDING',
  `completed_at` datetime DEFAULT NULL,
  `updated_by` int(10) UNSIGNED DEFAULT NULL,
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `project_milestones`
--

INSERT INTO `project_milestones` (`project_id`, `milestone_id`, `status`, `completed_at`, `updated_by`, `updated_at`) VALUES
(1, 5, 'PENDING', NULL, NULL, '2026-11-16 14:36:48'),
(1, 6, 'PENDING', NULL, NULL, '2026-11-16 14:36:48'),
(1, 7, 'PENDING', NULL, NULL, '2026-11-16 14:36:48'),
(1, 8, 'PENDING', NULL, NULL, '2026-11-16 14:36:48'),
(1, 9, 'PENDING', NULL, NULL, '2026-11-16 14:36:48'),
(1, 10, 'PENDING', NULL, NULL, '2026-11-16 14:36:48'),
(1, 11, 'PENDING', NULL, NULL, '2026-11-16 14:36:48'),
(1, 12, 'PENDING', NULL, NULL, '2026-11-16 14:36:48'),
(2, 5, 'PENDING', NULL, NULL, '2026-11-16 14:36:48'),
(2, 6, 'PENDING', NULL, NULL, '2026-11-16 14:36:48'),
(2, 7, 'PENDING', NULL, NULL, '2026-11-16 14:36:48'),
(2, 8, 'PENDING', NULL, NULL, '2026-11-16 14:36:48'),
(2, 9, 'PENDING', NULL, NULL, '2026-11-16 14:36:48'),
(2, 10, 'PENDING', NULL, NULL, '2026-11-16 14:36:48'),
(2, 11, 'PENDING', NULL, NULL, '2026-11-16 14:36:48'),
(2, 12, 'PENDING', NULL, NULL, '2026-11-16 14:36:48'),
(401, 5, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(401, 6, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(401, 7, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(401, 8, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(401, 9, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(401, 10, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(401, 11, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(401, 12, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(402, 5, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(402, 6, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(402, 7, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(402, 8, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(402, 9, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(402, 10, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(402, 11, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(402, 12, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(403, 5, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(403, 6, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(403, 7, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(403, 8, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(403, 9, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(403, 10, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(403, 11, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(403, 12, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(404, 5, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(404, 6, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(404, 7, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(404, 8, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(404, 9, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(404, 10, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(404, 11, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(404, 12, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(405, 5, 'COMPLETED', '2026-11-27 16:00:00', 1, '2026-12-04 13:17:18'),
(405, 6, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(405, 7, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(405, 8, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(405, 9, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(405, 10, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(405, 11, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(405, 12, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(406, 5, 'COMPLETED', '2026-11-27 16:00:00', 1, '2026-12-04 13:17:18'),
(406, 6, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(406, 7, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(406, 8, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(406, 9, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(406, 10, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(406, 11, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(406, 12, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(407, 5, 'COMPLETED', '2026-11-27 16:00:00', 1, '2026-12-04 13:17:18'),
(407, 6, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(407, 7, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(407, 8, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(407, 9, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(407, 10, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(407, 11, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(407, 12, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(408, 5, 'COMPLETED', '2026-11-27 16:00:00', 1, '2026-12-04 13:17:18'),
(408, 6, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(408, 7, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(408, 8, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(408, 9, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(408, 10, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(408, 11, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(408, 12, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(409, 5, 'COMPLETED', '2026-11-27 16:00:00', 1, '2026-12-04 13:17:18'),
(409, 6, 'IN_PROGRESS', NULL, 1, '2026-12-04 13:17:18'),
(409, 7, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(409, 8, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(409, 9, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(409, 10, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(409, 11, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(409, 12, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(410, 5, 'COMPLETED', '2026-11-27 16:00:00', 1, '2026-12-04 13:17:18'),
(410, 6, 'IN_PROGRESS', NULL, 1, '2026-12-04 13:17:18'),
(410, 7, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(410, 8, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(410, 9, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(410, 10, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(410, 11, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(410, 12, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(411, 5, 'COMPLETED', '2026-11-27 16:00:00', 1, '2026-12-04 13:17:18'),
(411, 6, 'IN_PROGRESS', NULL, 1, '2026-12-04 13:17:18'),
(411, 7, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(411, 8, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(411, 9, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(411, 10, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(411, 11, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(411, 12, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(412, 5, 'COMPLETED', '2026-11-27 16:00:00', 1, '2026-12-04 13:17:18'),
(412, 6, 'IN_PROGRESS', NULL, 1, '2026-12-04 13:17:18'),
(412, 7, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(412, 8, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(412, 9, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(412, 10, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(412, 11, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(412, 12, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(413, 5, 'COMPLETED', '2026-11-27 16:00:00', 1, '2026-12-04 13:17:18'),
(413, 6, 'COMPLETED', '2027-01-15 16:00:00', 1, '2026-12-04 13:17:18'),
(413, 7, 'IN_PROGRESS', NULL, 1, '2026-12-04 13:17:18'),
(413, 8, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(413, 9, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(413, 10, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(413, 11, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(413, 12, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(414, 5, 'COMPLETED', '2026-11-27 16:00:00', 1, '2026-12-04 13:17:18'),
(414, 6, 'COMPLETED', '2027-01-15 16:00:00', 1, '2026-12-04 13:17:18'),
(414, 7, 'IN_PROGRESS', NULL, 1, '2026-12-04 13:17:18'),
(414, 8, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(414, 9, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(414, 10, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(414, 11, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(414, 12, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(415, 5, 'COMPLETED', '2026-11-27 16:00:00', 1, '2026-12-04 13:17:18'),
(415, 6, 'COMPLETED', '2027-01-15 16:00:00', 1, '2026-12-04 13:17:18'),
(415, 7, 'IN_PROGRESS', NULL, 1, '2026-12-04 13:17:18'),
(415, 8, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(415, 9, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(415, 10, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(415, 11, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(415, 12, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(416, 5, 'COMPLETED', '2026-11-27 16:00:00', 1, '2026-12-04 13:17:18'),
(416, 6, 'COMPLETED', '2027-01-15 16:00:00', 1, '2026-12-04 13:17:18'),
(416, 7, 'IN_PROGRESS', NULL, 1, '2026-12-04 13:17:18'),
(416, 8, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(416, 9, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(416, 10, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(416, 11, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(416, 12, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(417, 5, 'COMPLETED', '2026-11-27 16:00:00', 1, '2026-12-04 13:17:18'),
(417, 6, 'COMPLETED', '2027-01-15 16:00:00', 1, '2026-12-04 13:17:18'),
(417, 7, 'IN_PROGRESS', NULL, 1, '2026-12-04 13:17:18'),
(417, 8, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(417, 9, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(417, 10, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(417, 11, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(417, 12, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(418, 5, 'COMPLETED', '2026-11-27 16:00:00', 1, '2026-12-04 13:17:18'),
(418, 6, 'COMPLETED', '2027-01-15 16:00:00', 1, '2026-12-04 13:17:18'),
(418, 7, 'IN_PROGRESS', NULL, 1, '2026-12-04 13:17:18'),
(418, 8, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(418, 9, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(418, 10, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(418, 11, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(418, 12, 'PENDING', NULL, NULL, '2026-12-04 13:17:18'),
(419, 45, 'COMPLETED', '2023-11-14 16:00:00', 1, '2026-12-04 13:17:18'),
(419, 48, 'COMPLETED', '2023-12-02 16:00:00', 1, '2026-12-04 13:17:18'),
(419, 51, 'COMPLETED', '2024-01-19 16:00:00', 1, '2026-12-04 13:17:18'),
(419, 54, 'COMPLETED', '2024-03-03 16:00:00', 1, '2026-12-04 13:17:18'),
(419, 57, 'COMPLETED', '2024-06-02 16:00:00', 1, '2026-12-04 13:17:18'),
(419, 60, 'COMPLETED', '2024-04-26 16:00:00', 1, '2026-12-04 13:17:18'),
(419, 63, 'COMPLETED', '2024-08-14 16:00:00', 1, '2026-12-04 13:17:18'),
(419, 66, 'COMPLETED', '2024-08-25 16:00:00', 1, '2026-12-04 13:17:18'),
(420, 45, 'COMPLETED', '2023-11-14 16:00:00', 1, '2026-12-04 13:17:18'),
(420, 48, 'COMPLETED', '2023-12-02 16:00:00', 1, '2026-12-04 13:17:18'),
(420, 51, 'COMPLETED', '2024-01-19 16:00:00', 1, '2026-12-04 13:17:18'),
(420, 54, 'COMPLETED', '2024-03-03 16:00:00', 1, '2026-12-04 13:17:18'),
(420, 57, 'COMPLETED', '2024-06-02 16:00:00', 1, '2026-12-04 13:17:18'),
(420, 60, 'COMPLETED', '2024-04-26 16:00:00', 1, '2026-12-04 13:17:18'),
(420, 63, 'COMPLETED', '2024-08-14 16:00:00', 1, '2026-12-04 13:17:18'),
(420, 66, 'COMPLETED', '2024-08-25 16:00:00', 1, '2026-12-04 13:17:18'),
(421, 45, 'COMPLETED', '2023-11-14 16:00:00', 1, '2026-12-04 13:17:18'),
(421, 48, 'COMPLETED', '2023-12-02 16:00:00', 1, '2026-12-04 13:17:18'),
(421, 51, 'COMPLETED', '2024-01-19 16:00:00', 1, '2026-12-04 13:17:18'),
(421, 54, 'COMPLETED', '2024-03-03 16:00:00', 1, '2026-12-04 13:17:18'),
(421, 57, 'COMPLETED', '2024-06-02 16:00:00', 1, '2026-12-04 13:17:18'),
(421, 60, 'COMPLETED', '2024-04-26 16:00:00', 1, '2026-12-04 13:17:18'),
(421, 63, 'COMPLETED', '2024-08-14 16:00:00', 1, '2026-12-04 13:17:18'),
(421, 66, 'COMPLETED', '2024-08-25 16:00:00', 1, '2026-12-04 13:17:18'),
(422, 45, 'COMPLETED', '2023-11-14 16:00:00', 1, '2026-12-04 13:17:18'),
(422, 48, 'COMPLETED', '2023-12-02 16:00:00', 1, '2026-12-04 13:17:18'),
(422, 51, 'COMPLETED', '2024-01-19 16:00:00', 1, '2026-12-04 13:17:18'),
(422, 54, 'COMPLETED', '2024-03-03 16:00:00', 1, '2026-12-04 13:17:18'),
(422, 57, 'COMPLETED', '2024-06-02 16:00:00', 1, '2026-12-04 13:17:18'),
(422, 60, 'COMPLETED', '2024-04-26 16:00:00', 1, '2026-12-04 13:17:18'),
(422, 63, 'COMPLETED', '2024-08-14 16:00:00', 1, '2026-12-04 13:17:18'),
(422, 66, 'COMPLETED', '2024-08-25 16:00:00', 1, '2026-12-04 13:17:18'),
(423, 45, 'COMPLETED', '2023-11-14 16:00:00', 1, '2026-12-04 13:17:18'),
(423, 48, 'COMPLETED', '2023-12-02 16:00:00', 1, '2026-12-04 13:17:18'),
(423, 51, 'COMPLETED', '2024-01-19 16:00:00', 1, '2026-12-04 13:17:18'),
(423, 54, 'COMPLETED', '2024-03-03 16:00:00', 1, '2026-12-04 13:17:18'),
(423, 57, 'COMPLETED', '2024-06-02 16:00:00', 1, '2026-12-04 13:17:18'),
(423, 60, 'COMPLETED', '2024-04-26 16:00:00', 1, '2026-12-04 13:17:18'),
(423, 63, 'COMPLETED', '2024-08-14 16:00:00', 1, '2026-12-04 13:17:18'),
(423, 66, 'COMPLETED', '2024-08-25 16:00:00', 1, '2026-12-04 13:17:18'),
(424, 45, 'COMPLETED', '2023-11-14 16:00:00', 1, '2026-12-04 13:17:18'),
(424, 48, 'COMPLETED', '2023-12-02 16:00:00', 1, '2026-12-04 13:17:18'),
(424, 51, 'COMPLETED', '2024-01-19 16:00:00', 1, '2026-12-04 13:17:18'),
(424, 54, 'COMPLETED', '2024-03-03 16:00:00', 1, '2026-12-04 13:17:18'),
(424, 57, 'COMPLETED', '2024-06-02 16:00:00', 1, '2026-12-04 13:17:18'),
(424, 60, 'COMPLETED', '2024-04-26 16:00:00', 1, '2026-12-04 13:17:18'),
(424, 63, 'COMPLETED', '2024-08-14 16:00:00', 1, '2026-12-04 13:17:18'),
(424, 66, 'COMPLETED', '2024-08-25 16:00:00', 1, '2026-12-04 13:17:18'),
(425, 45, 'COMPLETED', '2023-11-14 16:00:00', 1, '2026-12-04 13:17:18'),
(425, 48, 'COMPLETED', '2023-12-02 16:00:00', 1, '2026-12-04 13:17:18'),
(425, 51, 'COMPLETED', '2024-01-19 16:00:00', 1, '2026-12-04 13:17:18'),
(425, 54, 'COMPLETED', '2024-03-03 16:00:00', 1, '2026-12-04 13:17:18'),
(425, 57, 'COMPLETED', '2024-06-02 16:00:00', 1, '2026-12-04 13:17:18'),
(425, 60, 'COMPLETED', '2024-04-26 16:00:00', 1, '2026-12-04 13:17:18'),
(425, 63, 'COMPLETED', '2024-08-14 16:00:00', 1, '2026-12-04 13:17:18'),
(425, 66, 'COMPLETED', '2024-08-25 16:00:00', 1, '2026-12-04 13:17:18'),
(426, 45, 'COMPLETED', '2023-11-14 16:00:00', 1, '2026-12-04 13:17:18'),
(426, 48, 'COMPLETED', '2023-12-02 16:00:00', 1, '2026-12-04 13:17:18'),
(426, 51, 'COMPLETED', '2024-01-19 16:00:00', 1, '2026-12-04 13:17:18'),
(426, 54, 'COMPLETED', '2024-03-03 16:00:00', 1, '2026-12-04 13:17:18'),
(426, 57, 'COMPLETED', '2024-06-02 16:00:00', 1, '2026-12-04 13:17:18'),
(426, 60, 'COMPLETED', '2024-04-26 16:00:00', 1, '2026-12-04 13:17:18'),
(426, 63, 'COMPLETED', '2024-08-14 16:00:00', 1, '2026-12-04 13:17:18'),
(426, 66, 'COMPLETED', '2024-08-25 16:00:00', 1, '2026-12-04 13:17:18'),
(427, 45, 'COMPLETED', '2023-11-14 16:00:00', 1, '2026-12-04 13:17:18'),
(427, 48, 'COMPLETED', '2023-12-02 16:00:00', 1, '2026-12-04 13:17:18'),
(427, 51, 'COMPLETED', '2024-01-19 16:00:00', 1, '2026-12-04 13:17:18'),
(427, 54, 'COMPLETED', '2024-03-03 16:00:00', 1, '2026-12-04 13:17:18'),
(427, 57, 'COMPLETED', '2024-06-02 16:00:00', 1, '2026-12-04 13:17:18'),
(427, 60, 'COMPLETED', '2024-04-26 16:00:00', 1, '2026-12-04 13:17:18'),
(427, 63, 'COMPLETED', '2024-08-14 16:00:00', 1, '2026-12-04 13:17:18'),
(427, 66, 'COMPLETED', '2024-08-25 16:00:00', 1, '2026-12-04 13:17:18'),
(428, 45, 'COMPLETED', '2023-11-14 16:00:00', 1, '2026-12-04 13:17:18'),
(428, 48, 'COMPLETED', '2023-12-02 16:00:00', 1, '2026-12-04 13:17:18'),
(428, 51, 'COMPLETED', '2024-01-19 16:00:00', 1, '2026-12-04 13:17:18'),
(428, 54, 'COMPLETED', '2024-03-03 16:00:00', 1, '2026-12-04 13:17:18'),
(428, 57, 'COMPLETED', '2024-06-02 16:00:00', 1, '2026-12-04 13:17:18'),
(428, 60, 'COMPLETED', '2024-04-26 16:00:00', 1, '2026-12-04 13:17:18'),
(428, 63, 'COMPLETED', '2024-08-14 16:00:00', 1, '2026-12-04 13:17:18'),
(428, 66, 'COMPLETED', '2024-08-25 16:00:00', 1, '2026-12-04 13:17:18'),
(429, 45, 'COMPLETED', '2023-11-14 16:00:00', 1, '2026-12-04 13:17:18'),
(429, 48, 'COMPLETED', '2023-12-02 16:00:00', 1, '2026-12-04 13:17:18'),
(429, 51, 'COMPLETED', '2024-01-19 16:00:00', 1, '2026-12-04 13:17:18'),
(429, 54, 'COMPLETED', '2024-03-03 16:00:00', 1, '2026-12-04 13:17:18'),
(429, 57, 'COMPLETED', '2024-06-02 16:00:00', 1, '2026-12-04 13:17:18'),
(429, 60, 'COMPLETED', '2024-04-26 16:00:00', 1, '2026-12-04 13:17:18'),
(429, 63, 'COMPLETED', '2024-08-14 16:00:00', 1, '2026-12-04 13:17:18'),
(429, 66, 'COMPLETED', '2024-08-25 16:00:00', 1, '2026-12-04 13:17:18'),
(430, 45, 'COMPLETED', '2023-11-14 16:00:00', 1, '2026-12-04 13:17:18'),
(430, 48, 'COMPLETED', '2023-12-02 16:00:00', 1, '2026-12-04 13:17:18'),
(430, 51, 'COMPLETED', '2024-01-19 16:00:00', 1, '2026-12-04 13:17:18'),
(430, 54, 'COMPLETED', '2024-03-03 16:00:00', 1, '2026-12-04 13:17:18'),
(430, 57, 'COMPLETED', '2024-06-02 16:00:00', 1, '2026-12-04 13:17:18'),
(430, 60, 'COMPLETED', '2024-04-26 16:00:00', 1, '2026-12-04 13:17:18'),
(430, 63, 'COMPLETED', '2024-08-14 16:00:00', 1, '2026-12-04 13:17:18'),
(430, 66, 'COMPLETED', '2024-08-25 16:00:00', 1, '2026-12-04 13:17:18'),
(431, 45, 'COMPLETED', '2023-11-14 16:00:00', 1, '2026-12-04 13:17:18'),
(431, 48, 'COMPLETED', '2023-12-02 16:00:00', 1, '2026-12-04 13:17:18'),
(431, 51, 'COMPLETED', '2024-01-19 16:00:00', 1, '2026-12-04 13:17:18'),
(431, 54, 'COMPLETED', '2024-03-03 16:00:00', 1, '2026-12-04 13:17:18'),
(431, 57, 'COMPLETED', '2024-06-02 16:00:00', 1, '2026-12-04 13:17:18'),
(431, 60, 'COMPLETED', '2024-04-26 16:00:00', 1, '2026-12-04 13:17:18'),
(431, 63, 'COMPLETED', '2024-08-14 16:00:00', 1, '2026-12-04 13:17:18'),
(431, 66, 'COMPLETED', '2024-08-25 16:00:00', 1, '2026-12-04 13:17:18'),
(432, 45, 'COMPLETED', '2023-11-14 16:00:00', 1, '2026-12-04 13:17:18'),
(432, 48, 'COMPLETED', '2023-12-02 16:00:00', 1, '2026-12-04 13:17:18'),
(432, 51, 'COMPLETED', '2024-01-19 16:00:00', 1, '2026-12-04 13:17:18'),
(432, 54, 'COMPLETED', '2024-03-03 16:00:00', 1, '2026-12-04 13:17:18'),
(432, 57, 'COMPLETED', '2024-06-02 16:00:00', 1, '2026-12-04 13:17:18'),
(432, 60, 'COMPLETED', '2024-04-26 16:00:00', 1, '2026-12-04 13:17:18'),
(432, 63, 'COMPLETED', '2024-08-14 16:00:00', 1, '2026-12-04 13:17:18'),
(432, 66, 'COMPLETED', '2024-08-25 16:00:00', 1, '2026-12-04 13:17:18'),
(433, 45, 'COMPLETED', '2023-11-14 16:00:00', 1, '2026-12-04 13:17:18'),
(433, 48, 'COMPLETED', '2023-12-02 16:00:00', 1, '2026-12-04 13:17:18'),
(433, 51, 'COMPLETED', '2024-01-19 16:00:00', 1, '2026-12-04 13:17:18'),
(433, 54, 'PENDING', NULL, 1, '2026-12-04 13:17:18'),
(433, 57, 'PENDING', NULL, 1, '2026-12-04 13:17:18'),
(433, 60, 'PENDING', NULL, 1, '2026-12-04 13:17:18'),
(433, 63, 'PENDING', NULL, 1, '2026-12-04 13:17:18'),
(433, 66, 'PENDING', NULL, 1, '2026-12-04 13:17:18'),
(434, 45, 'COMPLETED', '2023-11-14 16:00:00', 1, '2026-12-04 13:17:18'),
(434, 48, 'COMPLETED', '2023-12-02 16:00:00', 1, '2026-12-04 13:17:18'),
(434, 51, 'COMPLETED', '2024-01-19 16:00:00', 1, '2026-12-04 13:17:18'),
(434, 54, 'COMPLETED', '2024-03-03 16:00:00', 1, '2026-12-04 13:17:18'),
(434, 57, 'COMPLETED', '2024-06-02 16:00:00', 1, '2026-12-04 13:17:18'),
(434, 60, 'PENDING', NULL, 1, '2026-12-04 13:17:18'),
(434, 63, 'PENDING', NULL, 1, '2026-12-04 13:17:18'),
(434, 66, 'PENDING', NULL, 1, '2026-12-04 13:17:18'),
(435, 46, 'COMPLETED', '2024-11-14 16:00:00', 1, '2026-12-04 13:17:18'),
(435, 49, 'COMPLETED', '2024-12-02 16:00:00', 1, '2026-12-04 13:17:18'),
(435, 52, 'COMPLETED', '2025-01-18 16:00:00', 1, '2026-12-04 13:17:18'),
(435, 55, 'COMPLETED', '2025-03-03 16:00:00', 1, '2026-12-04 13:17:18'),
(435, 58, 'COMPLETED', '2025-06-02 16:00:00', 1, '2026-12-04 13:17:18'),
(435, 61, 'COMPLETED', '2025-04-27 16:00:00', 1, '2026-12-04 13:17:18'),
(435, 64, 'COMPLETED', '2025-08-14 16:00:00', 1, '2026-12-04 13:17:18'),
(435, 67, 'COMPLETED', '2025-08-25 16:00:00', 1, '2026-12-04 13:17:18'),
(436, 46, 'COMPLETED', '2024-11-14 16:00:00', 1, '2026-12-04 13:17:18'),
(436, 49, 'COMPLETED', '2024-12-02 16:00:00', 1, '2026-12-04 13:17:18'),
(436, 52, 'COMPLETED', '2025-01-18 16:00:00', 1, '2026-12-04 13:17:18'),
(436, 55, 'COMPLETED', '2025-03-03 16:00:00', 1, '2026-12-04 13:17:18'),
(436, 58, 'COMPLETED', '2025-06-02 16:00:00', 1, '2026-12-04 13:17:18'),
(436, 61, 'COMPLETED', '2025-04-27 16:00:00', 1, '2026-12-04 13:17:18'),
(436, 64, 'COMPLETED', '2025-08-14 16:00:00', 1, '2026-12-04 13:17:18'),
(436, 67, 'COMPLETED', '2025-08-25 16:00:00', 1, '2026-12-04 13:17:18'),
(437, 46, 'COMPLETED', '2024-11-14 16:00:00', 1, '2026-12-04 13:17:18'),
(437, 49, 'COMPLETED', '2024-12-02 16:00:00', 1, '2026-12-04 13:17:18'),
(437, 52, 'COMPLETED', '2025-01-18 16:00:00', 1, '2026-12-04 13:17:18'),
(437, 55, 'COMPLETED', '2025-03-03 16:00:00', 1, '2026-12-04 13:17:18'),
(437, 58, 'COMPLETED', '2025-06-02 16:00:00', 1, '2026-12-04 13:17:18'),
(437, 61, 'COMPLETED', '2025-04-27 16:00:00', 1, '2026-12-04 13:17:18'),
(437, 64, 'COMPLETED', '2025-08-14 16:00:00', 1, '2026-12-04 13:17:18'),
(437, 67, 'COMPLETED', '2025-08-25 16:00:00', 1, '2026-12-04 13:17:18'),
(438, 46, 'COMPLETED', '2024-11-14 16:00:00', 1, '2026-12-04 13:17:18'),
(438, 49, 'COMPLETED', '2024-12-02 16:00:00', 1, '2026-12-04 13:17:18'),
(438, 52, 'COMPLETED', '2025-01-18 16:00:00', 1, '2026-12-04 13:17:18'),
(438, 55, 'COMPLETED', '2025-03-03 16:00:00', 1, '2026-12-04 13:17:18'),
(438, 58, 'COMPLETED', '2025-06-02 16:00:00', 1, '2026-12-04 13:17:18'),
(438, 61, 'COMPLETED', '2025-04-27 16:00:00', 1, '2026-12-04 13:17:18'),
(438, 64, 'COMPLETED', '2025-08-14 16:00:00', 1, '2026-12-04 13:17:18'),
(438, 67, 'COMPLETED', '2025-08-25 16:00:00', 1, '2026-12-04 13:17:18'),
(439, 46, 'COMPLETED', '2024-11-14 16:00:00', 1, '2026-12-04 13:17:18'),
(439, 49, 'COMPLETED', '2024-12-02 16:00:00', 1, '2026-12-04 13:17:18'),
(439, 52, 'COMPLETED', '2025-01-18 16:00:00', 1, '2026-12-04 13:17:18'),
(439, 55, 'COMPLETED', '2025-03-03 16:00:00', 1, '2026-12-04 13:17:18'),
(439, 58, 'COMPLETED', '2025-06-02 16:00:00', 1, '2026-12-04 13:17:18'),
(439, 61, 'COMPLETED', '2025-04-27 16:00:00', 1, '2026-12-04 13:17:18'),
(439, 64, 'COMPLETED', '2025-08-14 16:00:00', 1, '2026-12-04 13:17:18'),
(439, 67, 'COMPLETED', '2025-08-25 16:00:00', 1, '2026-12-04 13:17:18'),
(440, 46, 'COMPLETED', '2024-11-14 16:00:00', 1, '2026-12-04 13:17:18'),
(440, 49, 'COMPLETED', '2024-12-02 16:00:00', 1, '2026-12-04 13:17:18'),
(440, 52, 'COMPLETED', '2025-01-18 16:00:00', 1, '2026-12-04 13:17:18'),
(440, 55, 'COMPLETED', '2025-03-03 16:00:00', 1, '2026-12-04 13:17:18'),
(440, 58, 'COMPLETED', '2025-06-02 16:00:00', 1, '2026-12-04 13:17:18'),
(440, 61, 'COMPLETED', '2025-04-27 16:00:00', 1, '2026-12-04 13:17:18'),
(440, 64, 'COMPLETED', '2025-08-14 16:00:00', 1, '2026-12-04 13:17:18'),
(440, 67, 'COMPLETED', '2025-08-25 16:00:00', 1, '2026-12-04 13:17:18'),
(441, 46, 'COMPLETED', '2024-11-14 16:00:00', 1, '2026-12-04 13:17:18'),
(441, 49, 'COMPLETED', '2024-12-02 16:00:00', 1, '2026-12-04 13:17:18'),
(441, 52, 'COMPLETED', '2025-01-18 16:00:00', 1, '2026-12-04 13:17:18'),
(441, 55, 'COMPLETED', '2025-03-03 16:00:00', 1, '2026-12-04 13:17:18'),
(441, 58, 'COMPLETED', '2025-06-02 16:00:00', 1, '2026-12-04 13:17:18'),
(441, 61, 'COMPLETED', '2025-04-27 16:00:00', 1, '2026-12-04 13:17:18'),
(441, 64, 'COMPLETED', '2025-08-14 16:00:00', 1, '2026-12-04 13:17:18'),
(441, 67, 'COMPLETED', '2025-08-25 16:00:00', 1, '2026-12-04 13:17:18'),
(442, 46, 'COMPLETED', '2024-11-14 16:00:00', 1, '2026-12-04 13:17:18'),
(442, 49, 'COMPLETED', '2024-12-02 16:00:00', 1, '2026-12-04 13:17:18'),
(442, 52, 'COMPLETED', '2025-01-18 16:00:00', 1, '2026-12-04 13:17:18'),
(442, 55, 'COMPLETED', '2025-03-03 16:00:00', 1, '2026-12-04 13:17:18'),
(442, 58, 'COMPLETED', '2025-06-02 16:00:00', 1, '2026-12-04 13:17:18'),
(442, 61, 'COMPLETED', '2025-04-27 16:00:00', 1, '2026-12-04 13:17:18'),
(442, 64, 'COMPLETED', '2025-08-14 16:00:00', 1, '2026-12-04 13:17:18'),
(442, 67, 'COMPLETED', '2025-08-25 16:00:00', 1, '2026-12-04 13:17:18'),
(443, 46, 'COMPLETED', '2024-11-14 16:00:00', 1, '2026-12-04 13:17:18'),
(443, 49, 'COMPLETED', '2024-12-02 16:00:00', 1, '2026-12-04 13:17:18'),
(443, 52, 'COMPLETED', '2025-01-18 16:00:00', 1, '2026-12-04 13:17:18'),
(443, 55, 'COMPLETED', '2025-03-03 16:00:00', 1, '2026-12-04 13:17:18'),
(443, 58, 'COMPLETED', '2025-06-02 16:00:00', 1, '2026-12-04 13:17:18'),
(443, 61, 'COMPLETED', '2025-04-27 16:00:00', 1, '2026-12-04 13:17:18'),
(443, 64, 'COMPLETED', '2025-08-14 16:00:00', 1, '2026-12-04 13:17:18'),
(443, 67, 'COMPLETED', '2025-08-25 16:00:00', 1, '2026-12-04 13:17:18'),
(444, 46, 'COMPLETED', '2024-11-14 16:00:00', 1, '2026-12-04 13:17:18'),
(444, 49, 'COMPLETED', '2024-12-02 16:00:00', 1, '2026-12-04 13:17:18'),
(444, 52, 'COMPLETED', '2025-01-18 16:00:00', 1, '2026-12-04 13:17:18'),
(444, 55, 'COMPLETED', '2025-03-03 16:00:00', 1, '2026-12-04 13:17:18'),
(444, 58, 'COMPLETED', '2025-06-02 16:00:00', 1, '2026-12-04 13:17:18'),
(444, 61, 'COMPLETED', '2025-04-27 16:00:00', 1, '2026-12-04 13:17:18'),
(444, 64, 'COMPLETED', '2025-08-14 16:00:00', 1, '2026-12-04 13:17:18'),
(444, 67, 'COMPLETED', '2025-08-25 16:00:00', 1, '2026-12-04 13:17:18'),
(445, 46, 'COMPLETED', '2024-11-14 16:00:00', 1, '2026-12-04 13:17:18'),
(445, 49, 'COMPLETED', '2024-12-02 16:00:00', 1, '2026-12-04 13:17:18'),
(445, 52, 'COMPLETED', '2025-01-18 16:00:00', 1, '2026-12-04 13:17:18'),
(445, 55, 'COMPLETED', '2025-03-03 16:00:00', 1, '2026-12-04 13:17:18'),
(445, 58, 'COMPLETED', '2025-06-02 16:00:00', 1, '2026-12-04 13:17:18'),
(445, 61, 'COMPLETED', '2025-04-27 16:00:00', 1, '2026-12-04 13:17:18'),
(445, 64, 'COMPLETED', '2025-08-14 16:00:00', 1, '2026-12-04 13:17:18'),
(445, 67, 'COMPLETED', '2025-08-25 16:00:00', 1, '2026-12-04 13:17:18'),
(446, 46, 'COMPLETED', '2024-11-14 16:00:00', 1, '2026-12-04 13:17:18'),
(446, 49, 'COMPLETED', '2024-12-02 16:00:00', 1, '2026-12-04 13:17:18'),
(446, 52, 'COMPLETED', '2025-01-18 16:00:00', 1, '2026-12-04 13:17:18'),
(446, 55, 'COMPLETED', '2025-03-03 16:00:00', 1, '2026-12-04 13:17:18'),
(446, 58, 'COMPLETED', '2025-06-02 16:00:00', 1, '2026-12-04 13:17:18'),
(446, 61, 'COMPLETED', '2025-04-27 16:00:00', 1, '2026-12-04 13:17:18'),
(446, 64, 'COMPLETED', '2025-08-14 16:00:00', 1, '2026-12-04 13:17:18'),
(446, 67, 'COMPLETED', '2025-08-25 16:00:00', 1, '2026-12-04 13:17:18'),
(447, 46, 'COMPLETED', '2024-11-14 16:00:00', 1, '2026-12-04 13:17:18'),
(447, 49, 'COMPLETED', '2024-12-02 16:00:00', 1, '2026-12-04 13:17:18'),
(447, 52, 'COMPLETED', '2025-01-18 16:00:00', 1, '2026-12-04 13:17:18'),
(447, 55, 'COMPLETED', '2025-03-03 16:00:00', 1, '2026-12-04 13:17:18'),
(447, 58, 'COMPLETED', '2025-06-02 16:00:00', 1, '2026-12-04 13:17:18'),
(447, 61, 'COMPLETED', '2025-04-27 16:00:00', 1, '2026-12-04 13:17:18'),
(447, 64, 'COMPLETED', '2025-08-14 16:00:00', 1, '2026-12-04 13:17:18'),
(447, 67, 'COMPLETED', '2025-08-25 16:00:00', 1, '2026-12-04 13:17:18'),
(448, 46, 'COMPLETED', '2024-11-14 16:00:00', 1, '2026-12-04 13:17:18'),
(448, 49, 'COMPLETED', '2024-12-02 16:00:00', 1, '2026-12-04 13:17:18'),
(448, 52, 'COMPLETED', '2025-01-18 16:00:00', 1, '2026-12-04 13:17:18'),
(448, 55, 'COMPLETED', '2025-03-03 16:00:00', 1, '2026-12-04 13:17:18'),
(448, 58, 'COMPLETED', '2025-06-02 16:00:00', 1, '2026-12-04 13:17:18'),
(448, 61, 'COMPLETED', '2025-04-27 16:00:00', 1, '2026-12-04 13:17:18'),
(448, 64, 'COMPLETED', '2025-08-14 16:00:00', 1, '2026-12-04 13:17:18'),
(448, 67, 'COMPLETED', '2025-08-25 16:00:00', 1, '2026-12-04 13:17:18'),
(449, 46, 'COMPLETED', '2024-11-14 16:00:00', 1, '2026-12-04 13:17:18'),
(449, 49, 'COMPLETED', '2024-12-02 16:00:00', 1, '2026-12-04 13:17:18'),
(449, 52, 'COMPLETED', '2025-01-18 16:00:00', 1, '2026-12-04 13:17:18'),
(449, 55, 'PENDING', NULL, 1, '2026-12-04 13:17:18'),
(449, 58, 'PENDING', NULL, 1, '2026-12-04 13:17:18'),
(449, 61, 'PENDING', NULL, 1, '2026-12-04 13:17:18'),
(449, 64, 'PENDING', NULL, 1, '2026-12-04 13:17:18'),
(449, 67, 'PENDING', NULL, 1, '2026-12-04 13:17:18'),
(450, 46, 'COMPLETED', '2024-11-14 16:00:00', 1, '2026-12-04 13:17:18'),
(450, 49, 'COMPLETED', '2024-12-02 16:00:00', 1, '2026-12-04 13:17:18'),
(450, 52, 'COMPLETED', '2025-01-18 16:00:00', 1, '2026-12-04 13:17:18'),
(450, 55, 'COMPLETED', '2025-03-03 16:00:00', 1, '2026-12-04 13:17:18'),
(450, 58, 'COMPLETED', '2025-06-02 16:00:00', 1, '2026-12-04 13:17:18'),
(450, 61, 'PENDING', NULL, 1, '2026-12-04 13:17:18'),
(450, 64, 'PENDING', NULL, 1, '2026-12-04 13:17:18'),
(450, 67, 'PENDING', NULL, 1, '2026-12-04 13:17:18'),
(451, 47, 'COMPLETED', '2025-11-14 16:00:00', 1, '2026-12-04 13:17:18'),
(451, 50, 'COMPLETED', '2025-12-02 16:00:00', 1, '2026-12-04 13:17:18'),
(451, 53, 'COMPLETED', '2026-01-18 16:00:00', 1, '2026-12-04 13:17:18'),
(451, 56, 'COMPLETED', '2026-03-03 16:00:00', 1, '2026-12-04 13:17:18'),
(451, 59, 'COMPLETED', '2026-06-02 16:00:00', 1, '2026-12-04 13:17:18'),
(451, 62, 'COMPLETED', '2026-04-27 16:00:00', 1, '2026-12-04 13:17:18'),
(451, 65, 'COMPLETED', '2026-08-14 16:00:00', 1, '2026-12-04 13:17:18'),
(451, 68, 'COMPLETED', '2026-08-25 16:00:00', 1, '2026-12-04 13:17:18'),
(452, 47, 'COMPLETED', '2025-11-14 16:00:00', 1, '2026-12-04 13:17:18'),
(452, 50, 'COMPLETED', '2025-12-02 16:00:00', 1, '2026-12-04 13:17:18'),
(452, 53, 'COMPLETED', '2026-01-18 16:00:00', 1, '2026-12-04 13:17:18'),
(452, 56, 'COMPLETED', '2026-03-03 16:00:00', 1, '2026-12-04 13:17:18'),
(452, 59, 'COMPLETED', '2026-06-02 16:00:00', 1, '2026-12-04 13:17:18'),
(452, 62, 'COMPLETED', '2026-04-27 16:00:00', 1, '2026-12-04 13:17:18'),
(452, 65, 'COMPLETED', '2026-08-14 16:00:00', 1, '2026-12-04 13:17:18'),
(452, 68, 'COMPLETED', '2026-08-25 16:00:00', 1, '2026-12-04 13:17:18'),
(453, 47, 'COMPLETED', '2025-11-14 16:00:00', 1, '2026-12-04 13:17:18'),
(453, 50, 'COMPLETED', '2025-12-02 16:00:00', 1, '2026-12-04 13:17:18'),
(453, 53, 'COMPLETED', '2026-01-18 16:00:00', 1, '2026-12-04 13:17:18'),
(453, 56, 'COMPLETED', '2026-03-03 16:00:00', 1, '2026-12-04 13:17:18'),
(453, 59, 'COMPLETED', '2026-06-02 16:00:00', 1, '2026-12-04 13:17:18'),
(453, 62, 'COMPLETED', '2026-04-27 16:00:00', 1, '2026-12-04 13:17:18'),
(453, 65, 'COMPLETED', '2026-08-14 16:00:00', 1, '2026-12-04 13:17:18'),
(453, 68, 'COMPLETED', '2026-08-25 16:00:00', 1, '2026-12-04 13:17:18'),
(454, 47, 'COMPLETED', '2025-11-14 16:00:00', 1, '2026-12-04 13:17:18'),
(454, 50, 'COMPLETED', '2025-12-02 16:00:00', 1, '2026-12-04 13:17:18'),
(454, 53, 'COMPLETED', '2026-01-18 16:00:00', 1, '2026-12-04 13:17:18'),
(454, 56, 'COMPLETED', '2026-03-03 16:00:00', 1, '2026-12-04 13:17:18'),
(454, 59, 'COMPLETED', '2026-06-02 16:00:00', 1, '2026-12-04 13:17:18'),
(454, 62, 'COMPLETED', '2026-04-27 16:00:00', 1, '2026-12-04 13:17:18'),
(454, 65, 'COMPLETED', '2026-08-14 16:00:00', 1, '2026-12-04 13:17:18'),
(454, 68, 'COMPLETED', '2026-08-25 16:00:00', 1, '2026-12-04 13:17:18'),
(455, 47, 'COMPLETED', '2025-11-14 16:00:00', 1, '2026-12-04 13:17:18'),
(455, 50, 'COMPLETED', '2025-12-02 16:00:00', 1, '2026-12-04 13:17:18'),
(455, 53, 'COMPLETED', '2026-01-18 16:00:00', 1, '2026-12-04 13:17:18'),
(455, 56, 'COMPLETED', '2026-03-03 16:00:00', 1, '2026-12-04 13:17:18'),
(455, 59, 'COMPLETED', '2026-06-02 16:00:00', 1, '2026-12-04 13:17:18'),
(455, 62, 'COMPLETED', '2026-04-27 16:00:00', 1, '2026-12-04 13:17:18'),
(455, 65, 'COMPLETED', '2026-08-14 16:00:00', 1, '2026-12-04 13:17:18'),
(455, 68, 'COMPLETED', '2026-08-25 16:00:00', 1, '2026-12-04 13:17:18'),
(456, 47, 'COMPLETED', '2025-11-14 16:00:00', 1, '2026-12-04 13:17:18'),
(456, 50, 'COMPLETED', '2025-12-02 16:00:00', 1, '2026-12-04 13:17:18'),
(456, 53, 'COMPLETED', '2026-01-18 16:00:00', 1, '2026-12-04 13:17:18'),
(456, 56, 'COMPLETED', '2026-03-03 16:00:00', 1, '2026-12-04 13:17:18'),
(456, 59, 'COMPLETED', '2026-06-02 16:00:00', 1, '2026-12-04 13:17:18'),
(456, 62, 'COMPLETED', '2026-04-27 16:00:00', 1, '2026-12-04 13:17:18'),
(456, 65, 'COMPLETED', '2026-08-14 16:00:00', 1, '2026-12-04 13:17:18'),
(456, 68, 'COMPLETED', '2026-08-25 16:00:00', 1, '2026-12-04 13:17:18'),
(457, 47, 'COMPLETED', '2025-11-14 16:00:00', 1, '2026-12-04 13:17:18'),
(457, 50, 'COMPLETED', '2025-12-02 16:00:00', 1, '2026-12-04 13:17:18'),
(457, 53, 'COMPLETED', '2026-01-18 16:00:00', 1, '2026-12-04 13:17:18'),
(457, 56, 'COMPLETED', '2026-03-03 16:00:00', 1, '2026-12-04 13:17:18'),
(457, 59, 'COMPLETED', '2026-06-02 16:00:00', 1, '2026-12-04 13:17:18'),
(457, 62, 'COMPLETED', '2026-04-27 16:00:00', 1, '2026-12-04 13:17:18'),
(457, 65, 'COMPLETED', '2026-08-14 16:00:00', 1, '2026-12-04 13:17:18'),
(457, 68, 'COMPLETED', '2026-08-25 16:00:00', 1, '2026-12-04 13:17:18'),
(458, 47, 'COMPLETED', '2025-11-14 16:00:00', 1, '2026-12-04 13:17:18'),
(458, 50, 'COMPLETED', '2025-12-02 16:00:00', 1, '2026-12-04 13:17:18'),
(458, 53, 'COMPLETED', '2026-01-18 16:00:00', 1, '2026-12-04 13:17:18'),
(458, 56, 'COMPLETED', '2026-03-03 16:00:00', 1, '2026-12-04 13:17:18'),
(458, 59, 'COMPLETED', '2026-06-02 16:00:00', 1, '2026-12-04 13:17:18'),
(458, 62, 'COMPLETED', '2026-04-27 16:00:00', 1, '2026-12-04 13:17:18'),
(458, 65, 'COMPLETED', '2026-08-14 16:00:00', 1, '2026-12-04 13:17:18'),
(458, 68, 'COMPLETED', '2026-08-25 16:00:00', 1, '2026-12-04 13:17:18'),
(459, 47, 'COMPLETED', '2025-11-14 16:00:00', 1, '2026-12-04 13:17:18'),
(459, 50, 'COMPLETED', '2025-12-02 16:00:00', 1, '2026-12-04 13:17:18'),
(459, 53, 'COMPLETED', '2026-01-18 16:00:00', 1, '2026-12-04 13:17:18'),
(459, 56, 'COMPLETED', '2026-03-03 16:00:00', 1, '2026-12-04 13:17:18'),
(459, 59, 'COMPLETED', '2026-06-02 16:00:00', 1, '2026-12-04 13:17:18'),
(459, 62, 'COMPLETED', '2026-04-27 16:00:00', 1, '2026-12-04 13:17:18'),
(459, 65, 'COMPLETED', '2026-08-14 16:00:00', 1, '2026-12-04 13:17:18'),
(459, 68, 'COMPLETED', '2026-08-25 16:00:00', 1, '2026-12-04 13:17:18'),
(460, 47, 'COMPLETED', '2025-11-14 16:00:00', 1, '2026-12-04 13:17:18'),
(460, 50, 'COMPLETED', '2025-12-02 16:00:00', 1, '2026-12-04 13:17:18'),
(460, 53, 'COMPLETED', '2026-01-18 16:00:00', 1, '2026-12-04 13:17:18'),
(460, 56, 'COMPLETED', '2026-03-03 16:00:00', 1, '2026-12-04 13:17:18'),
(460, 59, 'COMPLETED', '2026-06-02 16:00:00', 1, '2026-12-04 13:17:18'),
(460, 62, 'COMPLETED', '2026-04-27 16:00:00', 1, '2026-12-04 13:17:18'),
(460, 65, 'COMPLETED', '2026-08-14 16:00:00', 1, '2026-12-04 13:17:18'),
(460, 68, 'COMPLETED', '2026-08-25 16:00:00', 1, '2026-12-04 13:17:18'),
(461, 47, 'COMPLETED', '2025-11-14 16:00:00', 1, '2026-12-04 13:17:18'),
(461, 50, 'COMPLETED', '2025-12-02 16:00:00', 1, '2026-12-04 13:17:18'),
(461, 53, 'COMPLETED', '2026-01-18 16:00:00', 1, '2026-12-04 13:17:18'),
(461, 56, 'COMPLETED', '2026-03-03 16:00:00', 1, '2026-12-04 13:17:18'),
(461, 59, 'COMPLETED', '2026-06-02 16:00:00', 1, '2026-12-04 13:17:18'),
(461, 62, 'COMPLETED', '2026-04-27 16:00:00', 1, '2026-12-04 13:17:18'),
(461, 65, 'COMPLETED', '2026-08-14 16:00:00', 1, '2026-12-04 13:17:18'),
(461, 68, 'COMPLETED', '2026-08-25 16:00:00', 1, '2026-12-04 13:17:18'),
(462, 47, 'COMPLETED', '2025-11-14 16:00:00', 1, '2026-12-04 13:17:18'),
(462, 50, 'COMPLETED', '2025-12-02 16:00:00', 1, '2026-12-04 13:17:18'),
(462, 53, 'COMPLETED', '2026-01-18 16:00:00', 1, '2026-12-04 13:17:18'),
(462, 56, 'COMPLETED', '2026-03-03 16:00:00', 1, '2026-12-04 13:17:18'),
(462, 59, 'COMPLETED', '2026-06-02 16:00:00', 1, '2026-12-04 13:17:18'),
(462, 62, 'COMPLETED', '2026-04-27 16:00:00', 1, '2026-12-04 13:17:18'),
(462, 65, 'COMPLETED', '2026-08-14 16:00:00', 1, '2026-12-04 13:17:18'),
(462, 68, 'COMPLETED', '2026-08-25 16:00:00', 1, '2026-12-04 13:17:18'),
(463, 47, 'COMPLETED', '2025-11-14 16:00:00', 1, '2026-12-04 13:17:18'),
(463, 50, 'COMPLETED', '2025-12-02 16:00:00', 1, '2026-12-04 13:17:18'),
(463, 53, 'COMPLETED', '2026-01-18 16:00:00', 1, '2026-12-04 13:17:18'),
(463, 56, 'COMPLETED', '2026-03-03 16:00:00', 1, '2026-12-04 13:17:18'),
(463, 59, 'COMPLETED', '2026-06-02 16:00:00', 1, '2026-12-04 13:17:18'),
(463, 62, 'COMPLETED', '2026-04-27 16:00:00', 1, '2026-12-04 13:17:18'),
(463, 65, 'COMPLETED', '2026-08-14 16:00:00', 1, '2026-12-04 13:17:18'),
(463, 68, 'COMPLETED', '2026-08-25 16:00:00', 1, '2026-12-04 13:17:18'),
(464, 47, 'COMPLETED', '2025-11-14 16:00:00', 1, '2026-12-04 13:17:18'),
(464, 50, 'COMPLETED', '2025-12-02 16:00:00', 1, '2026-12-04 13:17:18'),
(464, 53, 'COMPLETED', '2026-01-18 16:00:00', 1, '2026-12-04 13:17:18'),
(464, 56, 'COMPLETED', '2026-03-03 16:00:00', 1, '2026-12-04 13:17:18'),
(464, 59, 'COMPLETED', '2026-06-02 16:00:00', 1, '2026-12-04 13:17:18'),
(464, 62, 'COMPLETED', '2026-04-27 16:00:00', 1, '2026-12-04 13:17:18'),
(464, 65, 'COMPLETED', '2026-08-14 16:00:00', 1, '2026-12-04 13:17:18'),
(464, 68, 'COMPLETED', '2026-08-25 16:00:00', 1, '2026-12-04 13:17:18'),
(465, 47, 'COMPLETED', '2025-11-14 16:00:00', 1, '2026-12-04 13:17:18'),
(465, 50, 'COMPLETED', '2025-12-02 16:00:00', 1, '2026-12-04 13:17:18'),
(465, 53, 'COMPLETED', '2026-01-18 16:00:00', 1, '2026-12-04 13:17:18'),
(465, 56, 'PENDING', NULL, 1, '2026-12-04 13:17:18'),
(465, 59, 'PENDING', NULL, 1, '2026-12-04 13:17:18'),
(465, 62, 'PENDING', NULL, 1, '2026-12-04 13:17:18'),
(465, 65, 'PENDING', NULL, 1, '2026-12-04 13:17:18'),
(465, 68, 'PENDING', NULL, 1, '2026-12-04 13:17:18'),
(466, 47, 'COMPLETED', '2025-11-14 16:00:00', 1, '2026-12-04 13:17:18'),
(466, 50, 'COMPLETED', '2025-12-02 16:00:00', 1, '2026-12-04 13:17:18'),
(466, 53, 'COMPLETED', '2026-01-18 16:00:00', 1, '2026-12-04 13:17:18'),
(466, 56, 'COMPLETED', '2026-03-03 16:00:00', 1, '2026-12-04 13:17:18'),
(466, 59, 'COMPLETED', '2026-06-02 16:00:00', 1, '2026-12-04 13:17:18'),
(466, 62, 'PENDING', NULL, 1, '2026-12-04 13:17:18'),
(466, 65, 'PENDING', NULL, 1, '2026-12-04 13:17:18'),
(466, 68, 'PENDING', NULL, 1, '2026-12-04 13:17:18');

-- --------------------------------------------------------

--
-- Table structure for table `project_results`
--

CREATE TABLE `project_results` (
  `project_id` int(10) UNSIGNED NOT NULL,
  `outcome` enum('PASSED','FAILED','WITHDRAWN','INCOMPLETE') NOT NULL,
  `final_grade` enum('A+','A','A-','B+','B','B-','C+','C','C-','D','F') DEFAULT NULL,
  `final_mark` decimal(5,2) DEFAULT NULL,
  `result_date` date DEFAULT NULL,
  `remarks` varchar(1000) DEFAULT NULL,
  `recorded_by` int(10) UNSIGNED NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `project_results`
--

INSERT INTO `project_results` (`project_id`, `outcome`, `final_grade`, `final_mark`, `result_date`, `remarks`, `recorded_by`, `created_at`) VALUES
(419, 'PASSED', 'A+', 92.00, '2024-08-21', 'Successfully completed the research project and satisfied the assessment requirements.', 1, '2026-12-04 13:17:18'),
(420, 'PASSED', 'A', 88.00, '2024-08-21', 'Successfully completed the research project and satisfied the assessment requirements.', 1, '2026-12-04 13:17:18'),
(421, 'PASSED', 'A-', 85.00, '2024-08-21', 'Successfully completed the research project and satisfied the assessment requirements.', 1, '2026-12-04 13:17:18'),
(422, 'PASSED', 'B+', 82.00, '2024-08-21', 'Successfully completed the research project and satisfied the assessment requirements.', 1, '2026-12-04 13:17:18'),
(423, 'PASSED', 'B', 79.00, '2024-08-21', 'Successfully completed the research project and satisfied the assessment requirements.', 1, '2026-12-04 13:17:18'),
(424, 'PASSED', 'B-', 76.00, '2024-08-21', 'Successfully completed the research project and satisfied the assessment requirements.', 1, '2026-12-04 13:17:18'),
(425, 'PASSED', 'A', 84.00, '2024-08-21', 'Successfully completed the research project and satisfied the assessment requirements.', 1, '2026-12-04 13:17:18'),
(426, 'PASSED', 'A-', 81.00, '2024-08-21', 'Successfully completed the research project and satisfied the assessment requirements.', 1, '2026-12-04 13:17:18'),
(427, 'PASSED', 'B+', 78.00, '2024-08-21', 'Successfully completed the research project and satisfied the assessment requirements.', 1, '2026-12-04 13:17:18'),
(428, 'PASSED', 'B', 75.00, '2024-08-21', 'Successfully completed the research project and satisfied the assessment requirements.', 1, '2026-12-04 13:17:18'),
(429, 'PASSED', 'B-', 72.00, '2024-08-21', 'Successfully completed the research project and satisfied the assessment requirements.', 1, '2026-12-04 13:17:18'),
(430, 'PASSED', 'C+', 70.00, '2024-08-21', 'Successfully completed the research project and satisfied the assessment requirements.', 1, '2026-12-04 13:17:18'),
(431, 'FAILED', 'D', 38.00, '2024-08-21', 'Final assessment completed, but the required pass criteria were not achieved.', 1, '2026-12-04 13:17:18'),
(432, 'FAILED', 'F', 25.00, '2024-08-21', 'Final assessment completed, but the required pass criteria were not achieved.', 1, '2026-12-04 13:17:18'),
(433, 'WITHDRAWN', NULL, NULL, '2024-08-21', 'Research project officially withdrawn before final completion.', 1, '2026-12-04 13:17:18'),
(434, 'INCOMPLETE', NULL, NULL, '2024-08-21', 'Required project work or assessment components were not completed.', 1, '2026-12-04 13:17:18'),
(435, 'PASSED', 'A+', 92.00, '2025-08-21', 'Successfully completed the research project and satisfied the assessment requirements.', 1, '2026-12-04 13:17:18'),
(436, 'PASSED', 'A', 88.00, '2025-08-21', 'Successfully completed the research project and satisfied the assessment requirements.', 1, '2026-12-04 13:17:18'),
(437, 'PASSED', 'A-', 85.00, '2025-08-21', 'Successfully completed the research project and satisfied the assessment requirements.', 1, '2026-12-04 13:17:18'),
(438, 'PASSED', 'B+', 82.00, '2025-08-21', 'Successfully completed the research project and satisfied the assessment requirements.', 1, '2026-12-04 13:17:18'),
(439, 'PASSED', 'B', 79.00, '2025-08-21', 'Successfully completed the research project and satisfied the assessment requirements.', 1, '2026-12-04 13:17:18'),
(440, 'PASSED', 'B-', 76.00, '2025-08-21', 'Successfully completed the research project and satisfied the assessment requirements.', 1, '2026-12-04 13:17:18'),
(441, 'PASSED', 'A', 84.00, '2025-08-21', 'Successfully completed the research project and satisfied the assessment requirements.', 1, '2026-12-04 13:17:18'),
(442, 'PASSED', 'A-', 81.00, '2025-08-21', 'Successfully completed the research project and satisfied the assessment requirements.', 1, '2026-12-04 13:17:18'),
(443, 'PASSED', 'B+', 78.00, '2025-08-21', 'Successfully completed the research project and satisfied the assessment requirements.', 1, '2026-12-04 13:17:18'),
(444, 'PASSED', 'B', 75.00, '2025-08-21', 'Successfully completed the research project and satisfied the assessment requirements.', 1, '2026-12-04 13:17:18'),
(445, 'PASSED', 'B-', 72.00, '2025-08-21', 'Successfully completed the research project and satisfied the assessment requirements.', 1, '2026-12-04 13:17:18'),
(446, 'PASSED', 'C+', 70.00, '2025-08-21', 'Successfully completed the research project and satisfied the assessment requirements.', 1, '2026-12-04 13:17:18'),
(447, 'FAILED', 'D', 38.00, '2025-08-21', 'Final assessment completed, but the required pass criteria were not achieved.', 1, '2026-12-04 13:17:18'),
(448, 'FAILED', 'F', 25.00, '2025-08-21', 'Final assessment completed, but the required pass criteria were not achieved.', 1, '2026-12-04 13:17:18'),
(449, 'WITHDRAWN', NULL, NULL, '2025-08-21', 'Research project officially withdrawn before final completion.', 1, '2026-12-04 13:17:18'),
(450, 'INCOMPLETE', NULL, NULL, '2025-08-21', 'Required project work or assessment components were not completed.', 1, '2026-12-04 13:17:18'),
(451, 'PASSED', 'A+', 92.00, '2026-08-21', 'Successfully completed the research project and satisfied the assessment requirements.', 1, '2026-12-04 13:17:18'),
(452, 'PASSED', 'A', 88.00, '2026-08-21', 'Successfully completed the research project and satisfied the assessment requirements.', 1, '2026-12-04 13:17:18'),
(453, 'PASSED', 'A-', 85.00, '2026-08-21', 'Successfully completed the research project and satisfied the assessment requirements.', 1, '2026-12-04 13:17:18'),
(454, 'PASSED', 'B+', 82.00, '2026-08-21', 'Successfully completed the research project and satisfied the assessment requirements.', 1, '2026-12-04 13:17:18'),
(455, 'PASSED', 'B', 79.00, '2026-08-21', 'Successfully completed the research project and satisfied the assessment requirements.', 1, '2026-12-04 13:17:18'),
(456, 'PASSED', 'B-', 76.00, '2026-08-21', 'Successfully completed the research project and satisfied the assessment requirements.', 1, '2026-12-04 13:17:18'),
(457, 'PASSED', 'A', 84.00, '2026-08-21', 'Successfully completed the research project and satisfied the assessment requirements.', 1, '2026-12-04 13:17:18'),
(458, 'PASSED', 'A-', 81.00, '2026-08-21', 'Successfully completed the research project and satisfied the assessment requirements.', 1, '2026-12-04 13:17:18'),
(459, 'PASSED', 'B+', 78.00, '2026-08-21', 'Successfully completed the research project and satisfied the assessment requirements.', 1, '2026-12-04 13:17:18'),
(460, 'PASSED', 'B', 75.00, '2026-08-21', 'Successfully completed the research project and satisfied the assessment requirements.', 1, '2026-12-04 13:17:18'),
(461, 'PASSED', 'B-', 72.00, '2026-08-21', 'Successfully completed the research project and satisfied the assessment requirements.', 1, '2026-12-04 13:17:18'),
(462, 'PASSED', 'C+', 70.00, '2026-08-21', 'Successfully completed the research project and satisfied the assessment requirements.', 1, '2026-12-04 13:17:18'),
(463, 'FAILED', 'D', 38.00, '2026-08-21', 'Final assessment completed, but the required pass criteria were not achieved.', 1, '2026-12-04 13:17:18'),
(464, 'FAILED', 'F', 25.00, '2026-08-21', 'Final assessment completed, but the required pass criteria were not achieved.', 1, '2026-12-04 13:17:18'),
(465, 'WITHDRAWN', NULL, NULL, '2026-08-21', 'Research project officially withdrawn before final completion.', 1, '2026-12-04 13:17:18'),
(466, 'INCOMPLETE', NULL, NULL, '2026-08-21', 'Required project work or assessment components were not completed.', 1, '2026-12-04 13:17:18');

-- --------------------------------------------------------

--
-- Table structure for table `project_status_history`
--

CREATE TABLE `project_status_history` (
  `history_id` int(10) UNSIGNED NOT NULL,
  `project_id` int(10) UNSIGNED NOT NULL,
  `from_status` varchar(30) DEFAULT NULL,
  `to_status` varchar(30) NOT NULL,
  `changed_by` int(10) UNSIGNED NOT NULL,
  `note` varchar(500) DEFAULT NULL,
  `changed_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `project_status_history`
--

INSERT INTO `project_status_history` (`history_id`, `project_id`, `from_status`, `to_status`, `changed_by`, `note`, `changed_at`) VALUES
(1, 1, NULL, 'DRAFT', 5, 'Project created', '2026-10-29 16:04:31'),
(2, 1, 'DRAFT', 'AWAITING_SUPERVISOR', 5, 'Invited Prof. Gunasekara', '2026-10-29 16:04:31'),
(3, 1, 'AWAITING_SUPERVISOR', 'DRAFT', 3, 'Invitation rejected', '2026-10-29 16:04:31'),
(4, 1, 'DRAFT', 'AWAITING_SUPERVISOR', 5, 'Invited Dr. Jayasinghe', '2026-10-29 16:04:31'),
(5, 1, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 2, 'Invitation accepted', '2026-10-29 16:04:31'),
(6, 2, NULL, 'DRAFT', 6, 'Project created', '2026-10-29 16:04:31'),
(7, 2, 'DRAFT', 'AWAITING_SUPERVISOR', 6, 'Invited Dr. Wickramasinghe', '2026-10-29 16:04:31'),
(728, 401, NULL, 'DRAFT', 9, 'Research project created by student.', '2026-09-04 00:00:00'),
(729, 401, 'DRAFT', 'AWAITING_SUPERVISOR', 9, 'Student submitted the project for supervisor allocation.', '2026-09-06 00:00:00'),
(730, 401, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 544, 'Supervisor accepted the supervision invitation.', '2026-09-10 00:00:00'),
(731, 402, NULL, 'DRAFT', 431, 'Research project created by student.', '2026-09-06 00:00:00'),
(732, 402, 'DRAFT', 'AWAITING_SUPERVISOR', 431, 'Student submitted the project for supervisor allocation.', '2026-09-08 00:00:00'),
(733, 402, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 544, 'Supervisor accepted the supervision invitation.', '2026-09-12 00:00:00'),
(734, 403, NULL, 'DRAFT', 420, 'Research project created by student.', '2026-09-08 00:00:00'),
(735, 403, 'DRAFT', 'AWAITING_SUPERVISOR', 420, 'Student submitted the project for supervisor allocation.', '2026-09-10 00:00:00'),
(736, 403, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 544, 'Supervisor accepted the supervision invitation.', '2026-09-14 00:00:00'),
(737, 404, NULL, 'DRAFT', 436, 'Research project created by student.', '2026-09-10 00:00:00'),
(738, 404, 'DRAFT', 'AWAITING_SUPERVISOR', 436, 'Student submitted the project for supervisor allocation.', '2026-09-12 00:00:00'),
(739, 404, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 545, 'Supervisor accepted the supervision invitation.', '2026-09-16 00:00:00'),
(740, 405, NULL, 'DRAFT', 418, 'Research project created by student.', '2026-09-12 00:00:00'),
(741, 405, 'DRAFT', 'AWAITING_SUPERVISOR', 418, 'Student submitted the project for supervisor allocation.', '2026-09-14 00:00:00'),
(742, 405, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 545, 'Supervisor accepted the supervision invitation.', '2026-09-18 00:00:00'),
(743, 405, 'SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', 418, 'Student submitted the research proposal.', '2026-10-06 00:00:00'),
(744, 406, NULL, 'DRAFT', 425, 'Research project created by student.', '2026-09-14 00:00:00'),
(745, 406, 'DRAFT', 'AWAITING_SUPERVISOR', 425, 'Student submitted the project for supervisor allocation.', '2026-09-16 00:00:00'),
(746, 406, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 545, 'Supervisor accepted the supervision invitation.', '2026-09-20 00:00:00'),
(747, 406, 'SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', 425, 'Student submitted the research proposal.', '2026-10-08 00:00:00'),
(748, 407, NULL, 'DRAFT', 423, 'Research project created by student.', '2026-09-16 00:00:00'),
(749, 407, 'DRAFT', 'AWAITING_SUPERVISOR', 423, 'Student submitted the project for supervisor allocation.', '2026-09-18 00:00:00'),
(750, 407, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 546, 'Supervisor accepted the supervision invitation.', '2026-09-22 00:00:00'),
(751, 407, 'SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', 423, 'Student submitted the research proposal.', '2026-10-10 00:00:00'),
(752, 408, NULL, 'DRAFT', 434, 'Research project created by student.', '2026-09-18 00:00:00'),
(753, 408, 'DRAFT', 'AWAITING_SUPERVISOR', 434, 'Student submitted the project for supervisor allocation.', '2026-09-20 00:00:00'),
(754, 408, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 546, 'Supervisor accepted the supervision invitation.', '2026-09-24 00:00:00'),
(755, 408, 'SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', 434, 'Student submitted the research proposal.', '2026-10-12 00:00:00'),
(756, 409, NULL, 'DRAFT', 429, 'Research project created by student.', '2026-09-20 00:00:00'),
(757, 409, 'DRAFT', 'AWAITING_SUPERVISOR', 429, 'Student submitted the project for supervisor allocation.', '2026-09-22 00:00:00'),
(758, 409, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 547, 'Supervisor accepted the supervision invitation.', '2026-09-26 00:00:00'),
(759, 409, 'SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', 429, 'Student submitted the research proposal.', '2026-10-14 00:00:00'),
(760, 409, 'PROPOSAL_SUBMITTED', 'REVISION_REQUIRED', 547, 'Supervisor reviewed the proposal and requested revisions.', '2026-11-03 00:00:00'),
(761, 410, NULL, 'DRAFT', 428, 'Research project created by student.', '2026-09-22 00:00:00'),
(762, 410, 'DRAFT', 'AWAITING_SUPERVISOR', 428, 'Student submitted the project for supervisor allocation.', '2026-09-24 00:00:00'),
(763, 410, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 547, 'Supervisor accepted the supervision invitation.', '2026-09-28 00:00:00'),
(764, 410, 'SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', 428, 'Student submitted the research proposal.', '2026-10-16 00:00:00'),
(765, 410, 'PROPOSAL_SUBMITTED', 'REVISION_REQUIRED', 547, 'Supervisor reviewed the proposal and requested revisions.', '2026-11-05 00:00:00'),
(766, 411, NULL, 'DRAFT', 421, 'Research project created by student.', '2026-09-24 00:00:00'),
(767, 411, 'DRAFT', 'AWAITING_SUPERVISOR', 421, 'Student submitted the project for supervisor allocation.', '2026-09-26 00:00:00'),
(768, 411, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 547, 'Supervisor accepted the supervision invitation.', '2026-09-30 00:00:00'),
(769, 411, 'SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', 421, 'Student submitted the research proposal.', '2026-10-18 00:00:00'),
(770, 411, 'PROPOSAL_SUBMITTED', 'REVISION_REQUIRED', 547, 'Supervisor reviewed the proposal and requested revisions.', '2026-11-07 00:00:00'),
(771, 412, NULL, 'DRAFT', 419, 'Research project created by student.', '2026-09-26 00:00:00'),
(772, 412, 'DRAFT', 'AWAITING_SUPERVISOR', 419, 'Student submitted the project for supervisor allocation.', '2026-09-28 00:00:00'),
(773, 412, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 548, 'Supervisor accepted the supervision invitation.', '2026-10-02 00:00:00'),
(774, 412, 'SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', 419, 'Student submitted the research proposal.', '2026-10-20 00:00:00'),
(775, 412, 'PROPOSAL_SUBMITTED', 'REVISION_REQUIRED', 548, 'Supervisor reviewed the proposal and requested revisions.', '2026-11-09 00:00:00'),
(776, 413, NULL, 'DRAFT', 430, 'Research project created by student.', '2026-09-28 00:00:00'),
(777, 413, 'DRAFT', 'AWAITING_SUPERVISOR', 430, 'Student submitted the project for supervisor allocation.', '2026-09-30 00:00:00'),
(778, 413, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 548, 'Supervisor accepted the supervision invitation.', '2026-10-04 00:00:00'),
(779, 413, 'SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', 430, 'Student submitted the research proposal.', '2026-10-22 00:00:00'),
(780, 413, 'PROPOSAL_SUBMITTED', 'IN_PROGRESS', 430, 'Project progressed to the research implementation stage.', '2026-11-11 00:00:00'),
(781, 414, NULL, 'DRAFT', 433, 'Research project created by student.', '2026-09-30 00:00:00'),
(782, 414, 'DRAFT', 'AWAITING_SUPERVISOR', 433, 'Student submitted the project for supervisor allocation.', '2026-10-02 00:00:00'),
(783, 414, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 2, 'Supervisor accepted the supervision invitation.', '2026-10-06 00:00:00'),
(784, 414, 'SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', 433, 'Student submitted the research proposal.', '2026-10-24 00:00:00'),
(785, 414, 'PROPOSAL_SUBMITTED', 'IN_PROGRESS', 433, 'Project progressed to the research implementation stage.', '2026-11-13 00:00:00'),
(786, 415, NULL, 'DRAFT', 424, 'Research project created by student.', '2026-10-02 00:00:00'),
(787, 415, 'DRAFT', 'AWAITING_SUPERVISOR', 424, 'Student submitted the project for supervisor allocation.', '2026-10-04 00:00:00'),
(788, 415, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 3, 'Supervisor accepted the supervision invitation.', '2026-10-08 00:00:00'),
(789, 415, 'SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', 424, 'Student submitted the research proposal.', '2026-10-26 00:00:00'),
(790, 415, 'PROPOSAL_SUBMITTED', 'IN_PROGRESS', 424, 'Project progressed to the research implementation stage.', '2026-11-15 00:00:00'),
(791, 416, NULL, 'DRAFT', 7, 'Research project created by student.', '2026-10-04 00:00:00'),
(792, 416, 'DRAFT', 'AWAITING_SUPERVISOR', 7, 'Student submitted the project for supervisor allocation.', '2026-10-06 00:00:00'),
(793, 416, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 3, 'Supervisor accepted the supervision invitation.', '2026-10-10 00:00:00'),
(794, 416, 'SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', 7, 'Student submitted the research proposal.', '2026-10-28 00:00:00'),
(795, 416, 'PROPOSAL_SUBMITTED', 'IN_PROGRESS', 7, 'Project progressed to the research implementation stage.', '2026-11-17 00:00:00'),
(796, 417, NULL, 'DRAFT', 435, 'Research project created by student.', '2026-10-06 00:00:00'),
(797, 417, 'DRAFT', 'AWAITING_SUPERVISOR', 435, 'Student submitted the project for supervisor allocation.', '2026-10-08 00:00:00'),
(798, 417, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 4, 'Supervisor accepted the supervision invitation.', '2026-10-12 00:00:00'),
(799, 417, 'SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', 435, 'Student submitted the research proposal.', '2026-10-30 00:00:00'),
(800, 417, 'PROPOSAL_SUBMITTED', 'IN_PROGRESS', 435, 'Project progressed to the research implementation stage.', '2026-11-19 00:00:00'),
(801, 418, NULL, 'DRAFT', 426, 'Research project created by student.', '2026-10-08 00:00:00'),
(802, 418, 'DRAFT', 'AWAITING_SUPERVISOR', 426, 'Student submitted the project for supervisor allocation.', '2026-10-10 00:00:00'),
(803, 418, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 4, 'Supervisor accepted the supervision invitation.', '2026-10-14 00:00:00'),
(804, 418, 'SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', 426, 'Student submitted the research proposal.', '2026-11-01 00:00:00'),
(805, 418, 'PROPOSAL_SUBMITTED', 'IN_PROGRESS', 426, 'Project progressed to the research implementation stage.', '2026-11-21 00:00:00'),
(806, 419, NULL, 'DRAFT', 476, 'Research project created by student.', '2023-09-04 00:00:00'),
(807, 419, 'DRAFT', 'AWAITING_SUPERVISOR', 476, 'Student submitted the project for supervisor allocation.', '2023-09-06 00:00:00'),
(808, 419, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 544, 'Supervisor accepted the supervision invitation.', '2023-09-10 00:00:00'),
(809, 419, 'SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', 476, 'Student submitted the research proposal.', '2023-09-28 00:00:00'),
(810, 419, 'PROPOSAL_SUBMITTED', 'IN_PROGRESS', 476, 'Project progressed to the research implementation stage.', '2024-01-31 00:00:00'),
(811, 419, 'IN_PROGRESS', 'FINAL_SUBMITTED', 476, 'Student submitted the final research report.', '2024-04-10 00:00:00'),
(812, 419, 'FINAL_SUBMITTED', 'COMPLETED', 1, 'Coordinator recorded the completed project workflow.', '2024-04-30 00:00:00'),
(813, 420, NULL, 'DRAFT', 458, 'Research project created by student.', '2023-09-06 00:00:00'),
(814, 420, 'DRAFT', 'AWAITING_SUPERVISOR', 458, 'Student submitted the project for supervisor allocation.', '2023-09-08 00:00:00'),
(815, 420, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 544, 'Supervisor accepted the supervision invitation.', '2023-09-12 00:00:00'),
(816, 420, 'SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', 458, 'Student submitted the research proposal.', '2023-09-30 00:00:00'),
(817, 420, 'PROPOSAL_SUBMITTED', 'IN_PROGRESS', 458, 'Project progressed to the research implementation stage.', '2024-02-02 00:00:00'),
(818, 420, 'IN_PROGRESS', 'FINAL_SUBMITTED', 458, 'Student submitted the final research report.', '2024-04-12 00:00:00'),
(819, 420, 'FINAL_SUBMITTED', 'COMPLETED', 1, 'Coordinator recorded the completed project workflow.', '2024-05-02 00:00:00'),
(820, 421, NULL, 'DRAFT', 459, 'Research project created by student.', '2023-09-08 00:00:00'),
(821, 421, 'DRAFT', 'AWAITING_SUPERVISOR', 459, 'Student submitted the project for supervisor allocation.', '2023-09-10 00:00:00'),
(822, 421, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 544, 'Supervisor accepted the supervision invitation.', '2023-09-14 00:00:00'),
(823, 421, 'SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', 459, 'Student submitted the research proposal.', '2023-10-02 00:00:00'),
(824, 421, 'PROPOSAL_SUBMITTED', 'IN_PROGRESS', 459, 'Project progressed to the research implementation stage.', '2024-02-04 00:00:00'),
(825, 421, 'IN_PROGRESS', 'FINAL_SUBMITTED', 459, 'Student submitted the final research report.', '2024-04-14 00:00:00'),
(826, 421, 'FINAL_SUBMITTED', 'COMPLETED', 1, 'Coordinator recorded the completed project workflow.', '2024-05-04 00:00:00'),
(827, 422, NULL, 'DRAFT', 468, 'Research project created by student.', '2023-09-10 00:00:00'),
(828, 422, 'DRAFT', 'AWAITING_SUPERVISOR', 468, 'Student submitted the project for supervisor allocation.', '2023-09-12 00:00:00'),
(829, 422, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 544, 'Supervisor accepted the supervision invitation.', '2023-09-16 00:00:00'),
(830, 422, 'SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', 468, 'Student submitted the research proposal.', '2023-10-04 00:00:00'),
(831, 422, 'PROPOSAL_SUBMITTED', 'IN_PROGRESS', 468, 'Project progressed to the research implementation stage.', '2024-02-06 00:00:00'),
(832, 422, 'IN_PROGRESS', 'FINAL_SUBMITTED', 468, 'Student submitted the final research report.', '2024-04-16 00:00:00'),
(833, 422, 'FINAL_SUBMITTED', 'COMPLETED', 1, 'Coordinator recorded the completed project workflow.', '2024-05-06 00:00:00'),
(834, 423, NULL, 'DRAFT', 473, 'Research project created by student.', '2023-09-12 00:00:00'),
(835, 423, 'DRAFT', 'AWAITING_SUPERVISOR', 473, 'Student submitted the project for supervisor allocation.', '2023-09-14 00:00:00'),
(836, 423, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 545, 'Supervisor accepted the supervision invitation.', '2023-09-18 00:00:00'),
(837, 423, 'SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', 473, 'Student submitted the research proposal.', '2023-10-06 00:00:00'),
(838, 423, 'PROPOSAL_SUBMITTED', 'IN_PROGRESS', 473, 'Project progressed to the research implementation stage.', '2024-02-08 00:00:00'),
(839, 423, 'IN_PROGRESS', 'FINAL_SUBMITTED', 473, 'Student submitted the final research report.', '2024-04-18 00:00:00'),
(840, 423, 'FINAL_SUBMITTED', 'COMPLETED', 1, 'Coordinator recorded the completed project workflow.', '2024-05-08 00:00:00'),
(841, 424, NULL, 'DRAFT', 471, 'Research project created by student.', '2023-09-14 00:00:00'),
(842, 424, 'DRAFT', 'AWAITING_SUPERVISOR', 471, 'Student submitted the project for supervisor allocation.', '2023-09-16 00:00:00'),
(843, 424, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 545, 'Supervisor accepted the supervision invitation.', '2023-09-20 00:00:00'),
(844, 424, 'SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', 471, 'Student submitted the research proposal.', '2023-10-08 00:00:00'),
(845, 424, 'PROPOSAL_SUBMITTED', 'IN_PROGRESS', 471, 'Project progressed to the research implementation stage.', '2024-02-10 00:00:00'),
(846, 424, 'IN_PROGRESS', 'FINAL_SUBMITTED', 471, 'Student submitted the final research report.', '2024-04-20 00:00:00'),
(847, 424, 'FINAL_SUBMITTED', 'COMPLETED', 1, 'Coordinator recorded the completed project workflow.', '2024-05-10 00:00:00'),
(848, 425, NULL, 'DRAFT', 465, 'Research project created by student.', '2023-09-16 00:00:00'),
(849, 425, 'DRAFT', 'AWAITING_SUPERVISOR', 465, 'Student submitted the project for supervisor allocation.', '2023-09-18 00:00:00'),
(850, 425, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 545, 'Supervisor accepted the supervision invitation.', '2023-09-22 00:00:00'),
(851, 425, 'SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', 465, 'Student submitted the research proposal.', '2023-10-10 00:00:00'),
(852, 425, 'PROPOSAL_SUBMITTED', 'IN_PROGRESS', 465, 'Project progressed to the research implementation stage.', '2024-02-12 00:00:00'),
(853, 425, 'IN_PROGRESS', 'FINAL_SUBMITTED', 465, 'Student submitted the final research report.', '2024-04-22 00:00:00'),
(854, 425, 'FINAL_SUBMITTED', 'COMPLETED', 1, 'Coordinator recorded the completed project workflow.', '2024-05-12 00:00:00'),
(855, 426, NULL, 'DRAFT', 466, 'Research project created by student.', '2023-09-18 00:00:00'),
(856, 426, 'DRAFT', 'AWAITING_SUPERVISOR', 466, 'Student submitted the project for supervisor allocation.', '2023-09-20 00:00:00'),
(857, 426, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 546, 'Supervisor accepted the supervision invitation.', '2023-09-24 00:00:00'),
(858, 426, 'SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', 466, 'Student submitted the research proposal.', '2023-10-12 00:00:00'),
(859, 426, 'PROPOSAL_SUBMITTED', 'IN_PROGRESS', 466, 'Project progressed to the research implementation stage.', '2024-02-14 00:00:00'),
(860, 426, 'IN_PROGRESS', 'FINAL_SUBMITTED', 466, 'Student submitted the final research report.', '2024-04-24 00:00:00'),
(861, 426, 'FINAL_SUBMITTED', 'COMPLETED', 1, 'Coordinator recorded the completed project workflow.', '2024-05-14 00:00:00'),
(862, 427, NULL, 'DRAFT', 464, 'Research project created by student.', '2023-09-20 00:00:00'),
(863, 427, 'DRAFT', 'AWAITING_SUPERVISOR', 464, 'Student submitted the project for supervisor allocation.', '2023-09-22 00:00:00'),
(864, 427, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 546, 'Supervisor accepted the supervision invitation.', '2023-09-26 00:00:00'),
(865, 427, 'SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', 464, 'Student submitted the research proposal.', '2023-10-14 00:00:00'),
(866, 427, 'PROPOSAL_SUBMITTED', 'IN_PROGRESS', 464, 'Project progressed to the research implementation stage.', '2024-02-16 00:00:00'),
(867, 427, 'IN_PROGRESS', 'FINAL_SUBMITTED', 464, 'Student submitted the final research report.', '2024-04-26 00:00:00'),
(868, 427, 'FINAL_SUBMITTED', 'COMPLETED', 1, 'Coordinator recorded the completed project workflow.', '2024-05-16 00:00:00'),
(869, 428, NULL, 'DRAFT', 475, 'Research project created by student.', '2023-09-22 00:00:00'),
(870, 428, 'DRAFT', 'AWAITING_SUPERVISOR', 475, 'Student submitted the project for supervisor allocation.', '2023-09-24 00:00:00'),
(871, 428, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 546, 'Supervisor accepted the supervision invitation.', '2023-09-28 00:00:00'),
(872, 428, 'SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', 475, 'Student submitted the research proposal.', '2023-10-16 00:00:00'),
(873, 428, 'PROPOSAL_SUBMITTED', 'IN_PROGRESS', 475, 'Project progressed to the research implementation stage.', '2024-02-18 00:00:00'),
(874, 428, 'IN_PROGRESS', 'FINAL_SUBMITTED', 475, 'Student submitted the final research report.', '2024-04-28 00:00:00'),
(875, 428, 'FINAL_SUBMITTED', 'COMPLETED', 1, 'Coordinator recorded the completed project workflow.', '2024-05-18 00:00:00'),
(876, 429, NULL, 'DRAFT', 460, 'Research project created by student.', '2023-09-24 00:00:00'),
(877, 429, 'DRAFT', 'AWAITING_SUPERVISOR', 460, 'Student submitted the project for supervisor allocation.', '2023-09-26 00:00:00'),
(878, 429, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 547, 'Supervisor accepted the supervision invitation.', '2023-09-30 00:00:00'),
(879, 429, 'SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', 460, 'Student submitted the research proposal.', '2023-10-18 00:00:00'),
(880, 429, 'PROPOSAL_SUBMITTED', 'IN_PROGRESS', 460, 'Project progressed to the research implementation stage.', '2024-02-20 00:00:00'),
(881, 429, 'IN_PROGRESS', 'FINAL_SUBMITTED', 460, 'Student submitted the final research report.', '2024-04-30 00:00:00'),
(882, 429, 'FINAL_SUBMITTED', 'COMPLETED', 1, 'Coordinator recorded the completed project workflow.', '2024-05-20 00:00:00'),
(883, 430, NULL, 'DRAFT', 470, 'Research project created by student.', '2023-09-26 00:00:00'),
(884, 430, 'DRAFT', 'AWAITING_SUPERVISOR', 470, 'Student submitted the project for supervisor allocation.', '2023-09-28 00:00:00'),
(885, 430, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 547, 'Supervisor accepted the supervision invitation.', '2023-10-02 00:00:00'),
(886, 430, 'SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', 470, 'Student submitted the research proposal.', '2023-10-20 00:00:00'),
(887, 430, 'PROPOSAL_SUBMITTED', 'IN_PROGRESS', 470, 'Project progressed to the research implementation stage.', '2024-02-22 00:00:00'),
(888, 430, 'IN_PROGRESS', 'FINAL_SUBMITTED', 470, 'Student submitted the final research report.', '2024-05-02 00:00:00'),
(889, 430, 'FINAL_SUBMITTED', 'COMPLETED', 1, 'Coordinator recorded the completed project workflow.', '2024-05-22 00:00:00'),
(890, 431, NULL, 'DRAFT', 469, 'Research project created by student.', '2023-09-28 00:00:00'),
(891, 431, 'DRAFT', 'AWAITING_SUPERVISOR', 469, 'Student submitted the project for supervisor allocation.', '2023-09-30 00:00:00'),
(892, 431, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 547, 'Supervisor accepted the supervision invitation.', '2023-10-04 00:00:00'),
(893, 431, 'SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', 469, 'Student submitted the research proposal.', '2023-10-22 00:00:00'),
(894, 431, 'PROPOSAL_SUBMITTED', 'IN_PROGRESS', 469, 'Project progressed to the research implementation stage.', '2024-02-24 00:00:00'),
(895, 431, 'IN_PROGRESS', 'FINAL_SUBMITTED', 469, 'Student submitted the final research report.', '2024-05-04 00:00:00'),
(896, 431, 'FINAL_SUBMITTED', 'COMPLETED', 1, 'Coordinator recorded the completed project workflow.', '2024-05-24 00:00:00'),
(897, 432, NULL, 'DRAFT', 461, 'Research project created by student.', '2023-09-30 00:00:00'),
(898, 432, 'DRAFT', 'AWAITING_SUPERVISOR', 461, 'Student submitted the project for supervisor allocation.', '2023-10-02 00:00:00'),
(899, 432, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 548, 'Supervisor accepted the supervision invitation.', '2023-10-06 00:00:00'),
(900, 432, 'SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', 461, 'Student submitted the research proposal.', '2023-10-24 00:00:00'),
(901, 432, 'PROPOSAL_SUBMITTED', 'IN_PROGRESS', 461, 'Project progressed to the research implementation stage.', '2024-02-26 00:00:00'),
(902, 432, 'IN_PROGRESS', 'FINAL_SUBMITTED', 461, 'Student submitted the final research report.', '2024-05-06 00:00:00'),
(903, 432, 'FINAL_SUBMITTED', 'COMPLETED', 1, 'Coordinator recorded the completed project workflow.', '2024-05-26 00:00:00'),
(904, 433, NULL, 'DRAFT', 474, 'Research project created by student.', '2023-10-02 00:00:00'),
(905, 433, 'DRAFT', 'AWAITING_SUPERVISOR', 474, 'Student submitted the project for supervisor allocation.', '2023-10-04 00:00:00'),
(906, 433, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 548, 'Supervisor accepted the supervision invitation.', '2023-10-08 00:00:00'),
(907, 433, 'SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', 474, 'Student submitted the research proposal.', '2023-10-26 00:00:00'),
(908, 433, 'PROPOSAL_SUBMITTED', 'IN_PROGRESS', 474, 'Project progressed to the research implementation stage.', '2024-02-28 00:00:00'),
(909, 434, NULL, 'DRAFT', 463, 'Research project created by student.', '2023-10-04 00:00:00'),
(910, 434, 'DRAFT', 'AWAITING_SUPERVISOR', 463, 'Student submitted the project for supervisor allocation.', '2023-10-06 00:00:00'),
(911, 434, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 548, 'Supervisor accepted the supervision invitation.', '2023-10-10 00:00:00'),
(912, 434, 'SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', 463, 'Student submitted the research proposal.', '2023-10-28 00:00:00'),
(913, 434, 'PROPOSAL_SUBMITTED', 'REVISION_REQUIRED', 548, 'Supervisor reviewed the proposal and requested revisions.', '2024-03-01 00:00:00'),
(914, 435, NULL, 'DRAFT', 493, 'Research project created by student.', '2024-09-04 00:00:00'),
(915, 435, 'DRAFT', 'AWAITING_SUPERVISOR', 493, 'Student submitted the project for supervisor allocation.', '2024-09-06 00:00:00'),
(916, 435, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 544, 'Supervisor accepted the supervision invitation.', '2024-09-10 00:00:00'),
(917, 435, 'SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', 493, 'Student submitted the research proposal.', '2024-09-28 00:00:00'),
(918, 435, 'PROPOSAL_SUBMITTED', 'IN_PROGRESS', 493, 'Project progressed to the research implementation stage.', '2025-01-31 00:00:00'),
(919, 435, 'IN_PROGRESS', 'FINAL_SUBMITTED', 493, 'Student submitted the final research report.', '2025-04-11 00:00:00'),
(920, 435, 'FINAL_SUBMITTED', 'COMPLETED', 1, 'Coordinator recorded the completed project workflow.', '2025-05-01 00:00:00'),
(921, 436, NULL, 'DRAFT', 481, 'Research project created by student.', '2024-09-06 00:00:00'),
(922, 436, 'DRAFT', 'AWAITING_SUPERVISOR', 481, 'Student submitted the project for supervisor allocation.', '2024-09-08 00:00:00'),
(923, 436, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 544, 'Supervisor accepted the supervision invitation.', '2024-09-12 00:00:00'),
(924, 436, 'SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', 481, 'Student submitted the research proposal.', '2024-09-30 00:00:00'),
(925, 436, 'PROPOSAL_SUBMITTED', 'IN_PROGRESS', 481, 'Project progressed to the research implementation stage.', '2025-02-02 00:00:00'),
(926, 436, 'IN_PROGRESS', 'FINAL_SUBMITTED', 481, 'Student submitted the final research report.', '2025-04-13 00:00:00'),
(927, 436, 'FINAL_SUBMITTED', 'COMPLETED', 1, 'Coordinator recorded the completed project workflow.', '2025-05-03 00:00:00'),
(928, 437, NULL, 'DRAFT', 483, 'Research project created by student.', '2024-09-08 00:00:00'),
(929, 437, 'DRAFT', 'AWAITING_SUPERVISOR', 483, 'Student submitted the project for supervisor allocation.', '2024-09-10 00:00:00'),
(930, 437, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 544, 'Supervisor accepted the supervision invitation.', '2024-09-14 00:00:00'),
(931, 437, 'SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', 483, 'Student submitted the research proposal.', '2024-10-02 00:00:00'),
(932, 437, 'PROPOSAL_SUBMITTED', 'IN_PROGRESS', 483, 'Project progressed to the research implementation stage.', '2025-02-04 00:00:00'),
(933, 437, 'IN_PROGRESS', 'FINAL_SUBMITTED', 483, 'Student submitted the final research report.', '2025-04-15 00:00:00'),
(934, 437, 'FINAL_SUBMITTED', 'COMPLETED', 1, 'Coordinator recorded the completed project workflow.', '2025-05-05 00:00:00'),
(935, 438, NULL, 'DRAFT', 489, 'Research project created by student.', '2024-09-10 00:00:00'),
(936, 438, 'DRAFT', 'AWAITING_SUPERVISOR', 489, 'Student submitted the project for supervisor allocation.', '2024-09-12 00:00:00'),
(937, 438, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 544, 'Supervisor accepted the supervision invitation.', '2024-09-16 00:00:00'),
(938, 438, 'SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', 489, 'Student submitted the research proposal.', '2024-10-04 00:00:00'),
(939, 438, 'PROPOSAL_SUBMITTED', 'IN_PROGRESS', 489, 'Project progressed to the research implementation stage.', '2025-02-06 00:00:00'),
(940, 438, 'IN_PROGRESS', 'FINAL_SUBMITTED', 489, 'Student submitted the final research report.', '2025-04-17 00:00:00'),
(941, 438, 'FINAL_SUBMITTED', 'COMPLETED', 1, 'Coordinator recorded the completed project workflow.', '2025-05-07 00:00:00'),
(942, 439, NULL, 'DRAFT', 484, 'Research project created by student.', '2024-09-12 00:00:00'),
(943, 439, 'DRAFT', 'AWAITING_SUPERVISOR', 484, 'Student submitted the project for supervisor allocation.', '2024-09-14 00:00:00'),
(944, 439, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 545, 'Supervisor accepted the supervision invitation.', '2024-09-18 00:00:00'),
(945, 439, 'SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', 484, 'Student submitted the research proposal.', '2024-10-06 00:00:00'),
(946, 439, 'PROPOSAL_SUBMITTED', 'IN_PROGRESS', 484, 'Project progressed to the research implementation stage.', '2025-02-08 00:00:00'),
(947, 439, 'IN_PROGRESS', 'FINAL_SUBMITTED', 484, 'Student submitted the final research report.', '2025-04-19 00:00:00'),
(948, 439, 'FINAL_SUBMITTED', 'COMPLETED', 1, 'Coordinator recorded the completed project workflow.', '2025-05-09 00:00:00'),
(949, 440, NULL, 'DRAFT', 495, 'Research project created by student.', '2024-09-14 00:00:00'),
(950, 440, 'DRAFT', 'AWAITING_SUPERVISOR', 495, 'Student submitted the project for supervisor allocation.', '2024-09-16 00:00:00'),
(951, 440, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 545, 'Supervisor accepted the supervision invitation.', '2024-09-20 00:00:00'),
(952, 440, 'SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', 495, 'Student submitted the research proposal.', '2024-10-08 00:00:00'),
(953, 440, 'PROPOSAL_SUBMITTED', 'IN_PROGRESS', 495, 'Project progressed to the research implementation stage.', '2025-02-10 00:00:00'),
(954, 440, 'IN_PROGRESS', 'FINAL_SUBMITTED', 495, 'Student submitted the final research report.', '2025-04-21 00:00:00'),
(955, 440, 'FINAL_SUBMITTED', 'COMPLETED', 1, 'Coordinator recorded the completed project workflow.', '2025-05-11 00:00:00'),
(956, 441, NULL, 'DRAFT', 488, 'Research project created by student.', '2024-09-16 00:00:00'),
(957, 441, 'DRAFT', 'AWAITING_SUPERVISOR', 488, 'Student submitted the project for supervisor allocation.', '2024-09-18 00:00:00'),
(958, 441, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 545, 'Supervisor accepted the supervision invitation.', '2024-09-22 00:00:00'),
(959, 441, 'SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', 488, 'Student submitted the research proposal.', '2024-10-10 00:00:00'),
(960, 441, 'PROPOSAL_SUBMITTED', 'IN_PROGRESS', 488, 'Project progressed to the research implementation stage.', '2025-02-12 00:00:00'),
(961, 441, 'IN_PROGRESS', 'FINAL_SUBMITTED', 488, 'Student submitted the final research report.', '2025-04-23 00:00:00'),
(962, 441, 'FINAL_SUBMITTED', 'COMPLETED', 1, 'Coordinator recorded the completed project workflow.', '2025-05-13 00:00:00'),
(963, 442, NULL, 'DRAFT', 478, 'Research project created by student.', '2024-09-18 00:00:00'),
(964, 442, 'DRAFT', 'AWAITING_SUPERVISOR', 478, 'Student submitted the project for supervisor allocation.', '2024-09-20 00:00:00'),
(965, 442, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 546, 'Supervisor accepted the supervision invitation.', '2024-09-24 00:00:00'),
(966, 442, 'SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', 478, 'Student submitted the research proposal.', '2024-10-12 00:00:00'),
(967, 442, 'PROPOSAL_SUBMITTED', 'IN_PROGRESS', 478, 'Project progressed to the research implementation stage.', '2025-02-14 00:00:00'),
(968, 442, 'IN_PROGRESS', 'FINAL_SUBMITTED', 478, 'Student submitted the final research report.', '2025-04-25 00:00:00'),
(969, 442, 'FINAL_SUBMITTED', 'COMPLETED', 1, 'Coordinator recorded the completed project workflow.', '2025-05-15 00:00:00'),
(970, 443, NULL, 'DRAFT', 480, 'Research project created by student.', '2024-09-20 00:00:00'),
(971, 443, 'DRAFT', 'AWAITING_SUPERVISOR', 480, 'Student submitted the project for supervisor allocation.', '2024-09-22 00:00:00'),
(972, 443, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 546, 'Supervisor accepted the supervision invitation.', '2024-09-26 00:00:00'),
(973, 443, 'SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', 480, 'Student submitted the research proposal.', '2024-10-14 00:00:00'),
(974, 443, 'PROPOSAL_SUBMITTED', 'IN_PROGRESS', 480, 'Project progressed to the research implementation stage.', '2025-02-16 00:00:00'),
(975, 443, 'IN_PROGRESS', 'FINAL_SUBMITTED', 480, 'Student submitted the final research report.', '2025-04-27 00:00:00'),
(976, 443, 'FINAL_SUBMITTED', 'COMPLETED', 1, 'Coordinator recorded the completed project workflow.', '2025-05-17 00:00:00'),
(977, 444, NULL, 'DRAFT', 485, 'Research project created by student.', '2024-09-22 00:00:00'),
(978, 444, 'DRAFT', 'AWAITING_SUPERVISOR', 485, 'Student submitted the project for supervisor allocation.', '2024-09-24 00:00:00'),
(979, 444, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 546, 'Supervisor accepted the supervision invitation.', '2024-09-28 00:00:00'),
(980, 444, 'SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', 485, 'Student submitted the research proposal.', '2024-10-16 00:00:00'),
(981, 444, 'PROPOSAL_SUBMITTED', 'IN_PROGRESS', 485, 'Project progressed to the research implementation stage.', '2025-02-18 00:00:00'),
(982, 444, 'IN_PROGRESS', 'FINAL_SUBMITTED', 485, 'Student submitted the final research report.', '2025-04-29 00:00:00'),
(983, 444, 'FINAL_SUBMITTED', 'COMPLETED', 1, 'Coordinator recorded the completed project workflow.', '2025-05-19 00:00:00'),
(984, 445, NULL, 'DRAFT', 486, 'Research project created by student.', '2024-09-24 00:00:00'),
(985, 445, 'DRAFT', 'AWAITING_SUPERVISOR', 486, 'Student submitted the project for supervisor allocation.', '2024-09-26 00:00:00'),
(986, 445, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 547, 'Supervisor accepted the supervision invitation.', '2024-09-30 00:00:00'),
(987, 445, 'SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', 486, 'Student submitted the research proposal.', '2024-10-18 00:00:00'),
(988, 445, 'PROPOSAL_SUBMITTED', 'IN_PROGRESS', 486, 'Project progressed to the research implementation stage.', '2025-02-20 00:00:00'),
(989, 445, 'IN_PROGRESS', 'FINAL_SUBMITTED', 486, 'Student submitted the final research report.', '2025-05-01 00:00:00'),
(990, 445, 'FINAL_SUBMITTED', 'COMPLETED', 1, 'Coordinator recorded the completed project workflow.', '2025-05-21 00:00:00'),
(991, 446, NULL, 'DRAFT', 491, 'Research project created by student.', '2024-09-26 00:00:00'),
(992, 446, 'DRAFT', 'AWAITING_SUPERVISOR', 491, 'Student submitted the project for supervisor allocation.', '2024-09-28 00:00:00'),
(993, 446, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 547, 'Supervisor accepted the supervision invitation.', '2024-10-02 00:00:00'),
(994, 446, 'SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', 491, 'Student submitted the research proposal.', '2024-10-20 00:00:00'),
(995, 446, 'PROPOSAL_SUBMITTED', 'IN_PROGRESS', 491, 'Project progressed to the research implementation stage.', '2025-02-22 00:00:00'),
(996, 446, 'IN_PROGRESS', 'FINAL_SUBMITTED', 491, 'Student submitted the final research report.', '2025-05-03 00:00:00'),
(997, 446, 'FINAL_SUBMITTED', 'COMPLETED', 1, 'Coordinator recorded the completed project workflow.', '2025-05-23 00:00:00'),
(998, 447, NULL, 'DRAFT', 479, 'Research project created by student.', '2024-09-28 00:00:00'),
(999, 447, 'DRAFT', 'AWAITING_SUPERVISOR', 479, 'Student submitted the project for supervisor allocation.', '2024-09-30 00:00:00'),
(1000, 447, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 547, 'Supervisor accepted the supervision invitation.', '2024-10-04 00:00:00'),
(1001, 447, 'SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', 479, 'Student submitted the research proposal.', '2024-10-22 00:00:00'),
(1002, 447, 'PROPOSAL_SUBMITTED', 'IN_PROGRESS', 479, 'Project progressed to the research implementation stage.', '2025-02-24 00:00:00'),
(1003, 447, 'IN_PROGRESS', 'FINAL_SUBMITTED', 479, 'Student submitted the final research report.', '2025-05-05 00:00:00'),
(1004, 447, 'FINAL_SUBMITTED', 'COMPLETED', 1, 'Coordinator recorded the completed project workflow.', '2025-05-25 00:00:00'),
(1005, 448, NULL, 'DRAFT', 494, 'Research project created by student.', '2024-09-30 00:00:00'),
(1006, 448, 'DRAFT', 'AWAITING_SUPERVISOR', 494, 'Student submitted the project for supervisor allocation.', '2024-10-02 00:00:00'),
(1007, 448, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 548, 'Supervisor accepted the supervision invitation.', '2024-10-06 00:00:00'),
(1008, 448, 'SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', 494, 'Student submitted the research proposal.', '2024-10-24 00:00:00'),
(1009, 448, 'PROPOSAL_SUBMITTED', 'IN_PROGRESS', 494, 'Project progressed to the research implementation stage.', '2025-02-26 00:00:00'),
(1010, 448, 'IN_PROGRESS', 'FINAL_SUBMITTED', 494, 'Student submitted the final research report.', '2025-05-07 00:00:00'),
(1011, 448, 'FINAL_SUBMITTED', 'COMPLETED', 1, 'Coordinator recorded the completed project workflow.', '2025-05-27 00:00:00'),
(1012, 449, NULL, 'DRAFT', 490, 'Research project created by student.', '2024-10-02 00:00:00'),
(1013, 449, 'DRAFT', 'AWAITING_SUPERVISOR', 490, 'Student submitted the project for supervisor allocation.', '2024-10-04 00:00:00'),
(1014, 449, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 548, 'Supervisor accepted the supervision invitation.', '2024-10-08 00:00:00'),
(1015, 449, 'SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', 490, 'Student submitted the research proposal.', '2024-10-26 00:00:00'),
(1016, 449, 'PROPOSAL_SUBMITTED', 'IN_PROGRESS', 490, 'Project progressed to the research implementation stage.', '2025-02-28 00:00:00'),
(1017, 450, NULL, 'DRAFT', 496, 'Research project created by student.', '2024-10-04 00:00:00'),
(1018, 450, 'DRAFT', 'AWAITING_SUPERVISOR', 496, 'Student submitted the project for supervisor allocation.', '2024-10-06 00:00:00'),
(1019, 450, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 548, 'Supervisor accepted the supervision invitation.', '2024-10-10 00:00:00'),
(1020, 450, 'SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', 496, 'Student submitted the research proposal.', '2024-10-28 00:00:00'),
(1021, 450, 'PROPOSAL_SUBMITTED', 'REVISION_REQUIRED', 548, 'Supervisor reviewed the proposal and requested revisions.', '2025-03-02 00:00:00'),
(1022, 451, NULL, 'DRAFT', 516, 'Research project created by student.', '2025-09-04 00:00:00'),
(1023, 451, 'DRAFT', 'AWAITING_SUPERVISOR', 516, 'Student submitted the project for supervisor allocation.', '2025-09-06 00:00:00'),
(1024, 451, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 544, 'Supervisor accepted the supervision invitation.', '2025-09-10 00:00:00'),
(1025, 451, 'SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', 516, 'Student submitted the research proposal.', '2025-09-28 00:00:00'),
(1026, 451, 'PROPOSAL_SUBMITTED', 'IN_PROGRESS', 516, 'Project progressed to the research implementation stage.', '2026-01-31 00:00:00'),
(1027, 451, 'IN_PROGRESS', 'FINAL_SUBMITTED', 516, 'Student submitted the final research report.', '2026-04-11 00:00:00'),
(1028, 451, 'FINAL_SUBMITTED', 'COMPLETED', 1, 'Coordinator recorded the completed project workflow.', '2026-05-01 00:00:00'),
(1029, 452, NULL, 'DRAFT', 498, 'Research project created by student.', '2025-09-06 00:00:00'),
(1030, 452, 'DRAFT', 'AWAITING_SUPERVISOR', 498, 'Student submitted the project for supervisor allocation.', '2025-09-08 00:00:00'),
(1031, 452, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 544, 'Supervisor accepted the supervision invitation.', '2025-09-12 00:00:00'),
(1032, 452, 'SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', 498, 'Student submitted the research proposal.', '2025-09-30 00:00:00'),
(1033, 452, 'PROPOSAL_SUBMITTED', 'IN_PROGRESS', 498, 'Project progressed to the research implementation stage.', '2026-02-02 00:00:00'),
(1034, 452, 'IN_PROGRESS', 'FINAL_SUBMITTED', 498, 'Student submitted the final research report.', '2026-04-13 00:00:00'),
(1035, 452, 'FINAL_SUBMITTED', 'COMPLETED', 1, 'Coordinator recorded the completed project workflow.', '2026-05-03 00:00:00'),
(1036, 453, NULL, 'DRAFT', 515, 'Research project created by student.', '2025-09-08 00:00:00'),
(1037, 453, 'DRAFT', 'AWAITING_SUPERVISOR', 515, 'Student submitted the project for supervisor allocation.', '2025-09-10 00:00:00'),
(1038, 453, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 544, 'Supervisor accepted the supervision invitation.', '2025-09-14 00:00:00'),
(1039, 453, 'SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', 515, 'Student submitted the research proposal.', '2025-10-02 00:00:00'),
(1040, 453, 'PROPOSAL_SUBMITTED', 'IN_PROGRESS', 515, 'Project progressed to the research implementation stage.', '2026-02-04 00:00:00'),
(1041, 453, 'IN_PROGRESS', 'FINAL_SUBMITTED', 515, 'Student submitted the final research report.', '2026-04-15 00:00:00'),
(1042, 453, 'FINAL_SUBMITTED', 'COMPLETED', 1, 'Coordinator recorded the completed project workflow.', '2026-05-05 00:00:00'),
(1043, 454, NULL, 'DRAFT', 506, 'Research project created by student.', '2025-09-10 00:00:00'),
(1044, 454, 'DRAFT', 'AWAITING_SUPERVISOR', 506, 'Student submitted the project for supervisor allocation.', '2025-09-12 00:00:00'),
(1045, 454, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 544, 'Supervisor accepted the supervision invitation.', '2025-09-16 00:00:00'),
(1046, 454, 'SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', 506, 'Student submitted the research proposal.', '2025-10-04 00:00:00'),
(1047, 454, 'PROPOSAL_SUBMITTED', 'IN_PROGRESS', 506, 'Project progressed to the research implementation stage.', '2026-02-06 00:00:00'),
(1048, 454, 'IN_PROGRESS', 'FINAL_SUBMITTED', 506, 'Student submitted the final research report.', '2026-04-17 00:00:00'),
(1049, 454, 'FINAL_SUBMITTED', 'COMPLETED', 1, 'Coordinator recorded the completed project workflow.', '2026-05-07 00:00:00'),
(1050, 455, NULL, 'DRAFT', 514, 'Research project created by student.', '2025-09-12 00:00:00'),
(1051, 455, 'DRAFT', 'AWAITING_SUPERVISOR', 514, 'Student submitted the project for supervisor allocation.', '2025-09-14 00:00:00'),
(1052, 455, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 545, 'Supervisor accepted the supervision invitation.', '2025-09-18 00:00:00'),
(1053, 455, 'SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', 514, 'Student submitted the research proposal.', '2025-10-06 00:00:00'),
(1054, 455, 'PROPOSAL_SUBMITTED', 'IN_PROGRESS', 514, 'Project progressed to the research implementation stage.', '2026-02-08 00:00:00'),
(1055, 455, 'IN_PROGRESS', 'FINAL_SUBMITTED', 514, 'Student submitted the final research report.', '2026-04-19 00:00:00'),
(1056, 455, 'FINAL_SUBMITTED', 'COMPLETED', 1, 'Coordinator recorded the completed project workflow.', '2026-05-09 00:00:00'),
(1057, 456, NULL, 'DRAFT', 501, 'Research project created by student.', '2025-09-14 00:00:00'),
(1058, 456, 'DRAFT', 'AWAITING_SUPERVISOR', 501, 'Student submitted the project for supervisor allocation.', '2025-09-16 00:00:00'),
(1059, 456, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 545, 'Supervisor accepted the supervision invitation.', '2025-09-20 00:00:00'),
(1060, 456, 'SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', 501, 'Student submitted the research proposal.', '2025-10-08 00:00:00'),
(1061, 456, 'PROPOSAL_SUBMITTED', 'IN_PROGRESS', 501, 'Project progressed to the research implementation stage.', '2026-02-10 00:00:00'),
(1062, 456, 'IN_PROGRESS', 'FINAL_SUBMITTED', 501, 'Student submitted the final research report.', '2026-04-21 00:00:00'),
(1063, 456, 'FINAL_SUBMITTED', 'COMPLETED', 1, 'Coordinator recorded the completed project workflow.', '2026-05-11 00:00:00'),
(1064, 457, NULL, 'DRAFT', 511, 'Research project created by student.', '2025-09-16 00:00:00'),
(1065, 457, 'DRAFT', 'AWAITING_SUPERVISOR', 511, 'Student submitted the project for supervisor allocation.', '2025-09-18 00:00:00'),
(1066, 457, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 545, 'Supervisor accepted the supervision invitation.', '2025-09-22 00:00:00'),
(1067, 457, 'SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', 511, 'Student submitted the research proposal.', '2025-10-10 00:00:00'),
(1068, 457, 'PROPOSAL_SUBMITTED', 'IN_PROGRESS', 511, 'Project progressed to the research implementation stage.', '2026-02-12 00:00:00'),
(1069, 457, 'IN_PROGRESS', 'FINAL_SUBMITTED', 511, 'Student submitted the final research report.', '2026-04-23 00:00:00'),
(1070, 457, 'FINAL_SUBMITTED', 'COMPLETED', 1, 'Coordinator recorded the completed project workflow.', '2026-05-13 00:00:00'),
(1071, 458, NULL, 'DRAFT', 509, 'Research project created by student.', '2025-09-18 00:00:00'),
(1072, 458, 'DRAFT', 'AWAITING_SUPERVISOR', 509, 'Student submitted the project for supervisor allocation.', '2025-09-20 00:00:00'),
(1073, 458, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 546, 'Supervisor accepted the supervision invitation.', '2025-09-24 00:00:00'),
(1074, 458, 'SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', 509, 'Student submitted the research proposal.', '2025-10-12 00:00:00'),
(1075, 458, 'PROPOSAL_SUBMITTED', 'IN_PROGRESS', 509, 'Project progressed to the research implementation stage.', '2026-02-14 00:00:00'),
(1076, 458, 'IN_PROGRESS', 'FINAL_SUBMITTED', 509, 'Student submitted the final research report.', '2026-04-25 00:00:00'),
(1077, 458, 'FINAL_SUBMITTED', 'COMPLETED', 1, 'Coordinator recorded the completed project workflow.', '2026-05-15 00:00:00'),
(1078, 459, NULL, 'DRAFT', 504, 'Research project created by student.', '2025-09-20 00:00:00'),
(1079, 459, 'DRAFT', 'AWAITING_SUPERVISOR', 504, 'Student submitted the project for supervisor allocation.', '2025-09-22 00:00:00'),
(1080, 459, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 546, 'Supervisor accepted the supervision invitation.', '2025-09-26 00:00:00'),
(1081, 459, 'SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', 504, 'Student submitted the research proposal.', '2025-10-14 00:00:00'),
(1082, 459, 'PROPOSAL_SUBMITTED', 'IN_PROGRESS', 504, 'Project progressed to the research implementation stage.', '2026-02-16 00:00:00'),
(1083, 459, 'IN_PROGRESS', 'FINAL_SUBMITTED', 504, 'Student submitted the final research report.', '2026-04-27 00:00:00'),
(1084, 459, 'FINAL_SUBMITTED', 'COMPLETED', 1, 'Coordinator recorded the completed project workflow.', '2026-05-17 00:00:00'),
(1085, 460, NULL, 'DRAFT', 499, 'Research project created by student.', '2025-09-22 00:00:00'),
(1086, 460, 'DRAFT', 'AWAITING_SUPERVISOR', 499, 'Student submitted the project for supervisor allocation.', '2025-09-24 00:00:00'),
(1087, 460, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 546, 'Supervisor accepted the supervision invitation.', '2025-09-28 00:00:00'),
(1088, 460, 'SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', 499, 'Student submitted the research proposal.', '2025-10-16 00:00:00'),
(1089, 460, 'PROPOSAL_SUBMITTED', 'IN_PROGRESS', 499, 'Project progressed to the research implementation stage.', '2026-02-18 00:00:00'),
(1090, 460, 'IN_PROGRESS', 'FINAL_SUBMITTED', 499, 'Student submitted the final research report.', '2026-04-29 00:00:00'),
(1091, 460, 'FINAL_SUBMITTED', 'COMPLETED', 1, 'Coordinator recorded the completed project workflow.', '2026-05-19 00:00:00'),
(1092, 461, NULL, 'DRAFT', 503, 'Research project created by student.', '2025-09-24 00:00:00'),
(1093, 461, 'DRAFT', 'AWAITING_SUPERVISOR', 503, 'Student submitted the project for supervisor allocation.', '2025-09-26 00:00:00'),
(1094, 461, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 547, 'Supervisor accepted the supervision invitation.', '2025-09-30 00:00:00'),
(1095, 461, 'SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', 503, 'Student submitted the research proposal.', '2025-10-18 00:00:00'),
(1096, 461, 'PROPOSAL_SUBMITTED', 'IN_PROGRESS', 503, 'Project progressed to the research implementation stage.', '2026-02-20 00:00:00'),
(1097, 461, 'IN_PROGRESS', 'FINAL_SUBMITTED', 503, 'Student submitted the final research report.', '2026-05-01 00:00:00'),
(1098, 461, 'FINAL_SUBMITTED', 'COMPLETED', 1, 'Coordinator recorded the completed project workflow.', '2026-05-21 00:00:00'),
(1099, 462, NULL, 'DRAFT', 510, 'Research project created by student.', '2025-09-26 00:00:00'),
(1100, 462, 'DRAFT', 'AWAITING_SUPERVISOR', 510, 'Student submitted the project for supervisor allocation.', '2025-09-28 00:00:00'),
(1101, 462, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 547, 'Supervisor accepted the supervision invitation.', '2025-10-02 00:00:00'),
(1102, 462, 'SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', 510, 'Student submitted the research proposal.', '2025-10-20 00:00:00'),
(1103, 462, 'PROPOSAL_SUBMITTED', 'IN_PROGRESS', 510, 'Project progressed to the research implementation stage.', '2026-02-22 00:00:00'),
(1104, 462, 'IN_PROGRESS', 'FINAL_SUBMITTED', 510, 'Student submitted the final research report.', '2026-05-03 00:00:00'),
(1105, 462, 'FINAL_SUBMITTED', 'COMPLETED', 1, 'Coordinator recorded the completed project workflow.', '2026-05-23 00:00:00'),
(1106, 463, NULL, 'DRAFT', 513, 'Research project created by student.', '2025-09-28 00:00:00'),
(1107, 463, 'DRAFT', 'AWAITING_SUPERVISOR', 513, 'Student submitted the project for supervisor allocation.', '2025-09-30 00:00:00'),
(1108, 463, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 547, 'Supervisor accepted the supervision invitation.', '2025-10-04 00:00:00'),
(1109, 463, 'SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', 513, 'Student submitted the research proposal.', '2025-10-22 00:00:00'),
(1110, 463, 'PROPOSAL_SUBMITTED', 'IN_PROGRESS', 513, 'Project progressed to the research implementation stage.', '2026-02-24 00:00:00'),
(1111, 463, 'IN_PROGRESS', 'FINAL_SUBMITTED', 513, 'Student submitted the final research report.', '2026-05-05 00:00:00'),
(1112, 463, 'FINAL_SUBMITTED', 'COMPLETED', 1, 'Coordinator recorded the completed project workflow.', '2026-05-25 00:00:00'),
(1113, 464, NULL, 'DRAFT', 500, 'Research project created by student.', '2025-09-30 00:00:00'),
(1114, 464, 'DRAFT', 'AWAITING_SUPERVISOR', 500, 'Student submitted the project for supervisor allocation.', '2025-10-02 00:00:00'),
(1115, 464, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 548, 'Supervisor accepted the supervision invitation.', '2025-10-06 00:00:00'),
(1116, 464, 'SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', 500, 'Student submitted the research proposal.', '2025-10-24 00:00:00'),
(1117, 464, 'PROPOSAL_SUBMITTED', 'IN_PROGRESS', 500, 'Project progressed to the research implementation stage.', '2026-02-26 00:00:00'),
(1118, 464, 'IN_PROGRESS', 'FINAL_SUBMITTED', 500, 'Student submitted the final research report.', '2026-05-07 00:00:00'),
(1119, 464, 'FINAL_SUBMITTED', 'COMPLETED', 1, 'Coordinator recorded the completed project workflow.', '2026-05-27 00:00:00'),
(1120, 465, NULL, 'DRAFT', 505, 'Research project created by student.', '2025-10-02 00:00:00'),
(1121, 465, 'DRAFT', 'AWAITING_SUPERVISOR', 505, 'Student submitted the project for supervisor allocation.', '2025-10-04 00:00:00'),
(1122, 465, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 548, 'Supervisor accepted the supervision invitation.', '2025-10-08 00:00:00'),
(1123, 465, 'SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', 505, 'Student submitted the research proposal.', '2025-10-26 00:00:00'),
(1124, 465, 'PROPOSAL_SUBMITTED', 'IN_PROGRESS', 505, 'Project progressed to the research implementation stage.', '2026-02-28 00:00:00'),
(1125, 466, NULL, 'DRAFT', 508, 'Research project created by student.', '2025-10-04 00:00:00');
INSERT INTO `project_status_history` (`history_id`, `project_id`, `from_status`, `to_status`, `changed_by`, `note`, `changed_at`) VALUES
(1126, 466, 'DRAFT', 'AWAITING_SUPERVISOR', 508, 'Student submitted the project for supervisor allocation.', '2025-10-06 00:00:00'),
(1127, 466, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 548, 'Supervisor accepted the supervision invitation.', '2025-10-10 00:00:00'),
(1128, 466, 'SUPERVISOR_ASSIGNED', 'PROPOSAL_SUBMITTED', 508, 'Student submitted the research proposal.', '2025-10-28 00:00:00'),
(1129, 466, 'PROPOSAL_SUBMITTED', 'REVISION_REQUIRED', 548, 'Supervisor reviewed the proposal and requested revisions.', '2026-03-02 00:00:00'),
(1239, 2, 'AWAITING_SUPERVISOR', 'SUPERVISOR_ASSIGNED', 4, 'Supervisor assignment confirmed. Project moved to supervisor-assigned status.', '2026-10-29 16:05:31');

-- --------------------------------------------------------

--
-- Table structure for table `research_periods`
--

CREATE TABLE `research_periods` (
  `period_id` int(10) UNSIGNED NOT NULL,
  `name` varchar(40) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `active_key` tinyint(1) GENERATED ALWAYS AS (if(`is_active` = 1,1,NULL)) STORED
) ;

--
-- Dumping data for table `research_periods`
--

INSERT INTO `research_periods` (`period_id`, `name`, `start_date`, `end_date`, `is_active`, `created_at`) VALUES
(1, '2026/2027', '2026-09-01', '2027-06-30', 1, '2026-10-29 16:04:28'),
(5, '2027/2028', '2027-09-01', '2028-06-30', 0, '2026-12-01 16:11:24'),
(6, '2023/2024', '2023-09-01', '2024-08-31', 0, '2026-12-03 11:09:28'),
(7, '2024/2025', '2024-09-01', '2025-08-31', 0, '2026-12-03 11:09:28'),
(8, '2025/2026', '2025-09-01', '2026-08-31', 0, '2026-12-03 11:09:28');

-- --------------------------------------------------------

--
-- Table structure for table `research_period_users`
--

CREATE TABLE `research_period_users` (
  `period_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `role` enum('STUDENT','SUPERVISOR','COORDINATOR') NOT NULL,
  `is_eligible` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `research_period_users`
--

INSERT INTO `research_period_users` (`period_id`, `user_id`, `role`, `is_eligible`, `is_active`, `created_at`) VALUES
(1, 2, 'SUPERVISOR', 0, 1, '2026-12-02 09:10:25'),
(1, 3, 'SUPERVISOR', 0, 1, '2026-12-02 09:10:25'),
(1, 4, 'SUPERVISOR', 0, 1, '2026-12-02 09:10:25'),
(1, 5, 'STUDENT', 1, 1, '2026-12-02 09:10:25'),
(1, 6, 'STUDENT', 1, 1, '2026-12-02 09:10:25'),
(1, 7, 'STUDENT', 1, 1, '2026-12-02 09:10:25'),
(1, 8, 'STUDENT', 0, 1, '2026-12-02 09:10:25'),
(1, 9, 'STUDENT', 1, 1, '2026-12-02 09:10:25'),
(1, 417, 'STUDENT', 0, 1, '2026-12-03 11:05:05'),
(1, 418, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(1, 419, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(1, 420, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(1, 421, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(1, 422, 'STUDENT', 0, 1, '2026-12-03 11:05:05'),
(1, 423, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(1, 424, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(1, 425, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(1, 426, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(1, 427, 'STUDENT', 0, 1, '2026-12-03 11:05:05'),
(1, 428, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(1, 429, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(1, 430, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(1, 431, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(1, 432, 'STUDENT', 0, 1, '2026-12-03 11:05:05'),
(1, 433, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(1, 434, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(1, 435, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(1, 436, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(1, 544, 'SUPERVISOR', 0, 1, '2026-12-03 11:07:34'),
(1, 545, 'SUPERVISOR', 0, 1, '2026-12-03 11:07:34'),
(1, 546, 'SUPERVISOR', 0, 1, '2026-12-03 11:07:34'),
(1, 547, 'SUPERVISOR', 0, 1, '2026-12-03 11:07:34'),
(1, 548, 'SUPERVISOR', 0, 1, '2026-12-03 11:07:34'),
(5, 437, 'STUDENT', 0, 1, '2026-12-03 11:05:05'),
(5, 438, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(5, 439, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(5, 440, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(5, 441, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(5, 442, 'STUDENT', 0, 1, '2026-12-03 11:05:05'),
(5, 443, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(5, 444, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(5, 445, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(5, 446, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(5, 447, 'STUDENT', 0, 1, '2026-12-03 11:05:05'),
(5, 448, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(5, 449, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(5, 450, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(5, 451, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(5, 452, 'STUDENT', 0, 1, '2026-12-03 11:05:05'),
(5, 453, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(5, 454, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(5, 455, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(5, 456, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(5, 544, 'SUPERVISOR', 0, 1, '2026-12-03 11:07:34'),
(5, 545, 'SUPERVISOR', 0, 1, '2026-12-03 11:07:34'),
(5, 546, 'SUPERVISOR', 0, 1, '2026-12-03 11:07:34'),
(5, 547, 'SUPERVISOR', 0, 1, '2026-12-03 11:07:34'),
(5, 548, 'SUPERVISOR', 0, 1, '2026-12-03 11:07:34'),
(6, 457, 'STUDENT', 0, 1, '2026-12-03 11:05:05'),
(6, 458, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(6, 459, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(6, 460, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(6, 461, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(6, 462, 'STUDENT', 0, 1, '2026-12-03 11:05:05'),
(6, 463, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(6, 464, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(6, 465, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(6, 466, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(6, 467, 'STUDENT', 0, 1, '2026-12-03 11:05:05'),
(6, 468, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(6, 469, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(6, 470, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(6, 471, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(6, 472, 'STUDENT', 0, 1, '2026-12-03 11:05:05'),
(6, 473, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(6, 474, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(6, 475, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(6, 476, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(6, 544, 'SUPERVISOR', 0, 1, '2026-12-03 11:07:34'),
(6, 545, 'SUPERVISOR', 0, 1, '2026-12-03 11:07:34'),
(6, 546, 'SUPERVISOR', 0, 1, '2026-12-03 11:07:34'),
(6, 547, 'SUPERVISOR', 0, 1, '2026-12-03 11:07:34'),
(6, 548, 'SUPERVISOR', 0, 1, '2026-12-03 11:07:34'),
(7, 477, 'STUDENT', 0, 1, '2026-12-03 11:05:05'),
(7, 478, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(7, 479, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(7, 480, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(7, 481, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(7, 482, 'STUDENT', 0, 1, '2026-12-03 11:05:05'),
(7, 483, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(7, 484, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(7, 485, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(7, 486, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(7, 487, 'STUDENT', 0, 1, '2026-12-03 11:05:05'),
(7, 488, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(7, 489, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(7, 490, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(7, 491, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(7, 492, 'STUDENT', 0, 1, '2026-12-03 11:05:05'),
(7, 493, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(7, 494, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(7, 495, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(7, 496, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(7, 544, 'SUPERVISOR', 0, 1, '2026-12-03 11:07:34'),
(7, 545, 'SUPERVISOR', 0, 1, '2026-12-03 11:07:34'),
(7, 546, 'SUPERVISOR', 0, 1, '2026-12-03 11:07:34'),
(7, 547, 'SUPERVISOR', 0, 1, '2026-12-03 11:07:34'),
(7, 548, 'SUPERVISOR', 0, 1, '2026-12-03 11:07:34'),
(8, 497, 'STUDENT', 0, 1, '2026-12-03 11:05:05'),
(8, 498, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(8, 499, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(8, 500, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(8, 501, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(8, 502, 'STUDENT', 0, 1, '2026-12-03 11:05:05'),
(8, 503, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(8, 504, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(8, 505, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(8, 506, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(8, 507, 'STUDENT', 0, 1, '2026-12-03 11:05:05'),
(8, 508, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(8, 509, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(8, 510, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(8, 511, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(8, 512, 'STUDENT', 0, 1, '2026-12-03 11:05:05'),
(8, 513, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(8, 514, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(8, 515, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(8, 516, 'STUDENT', 1, 1, '2026-12-03 11:05:05'),
(8, 544, 'SUPERVISOR', 0, 1, '2026-12-03 11:07:34'),
(8, 545, 'SUPERVISOR', 0, 1, '2026-12-03 11:07:34'),
(8, 546, 'SUPERVISOR', 0, 1, '2026-12-03 11:07:34'),
(8, 547, 'SUPERVISOR', 0, 1, '2026-12-03 11:07:34'),
(8, 548, 'SUPERVISOR', 0, 1, '2026-12-03 11:07:34');

-- --------------------------------------------------------

--
-- Table structure for table `standard_deadlines`
--

CREATE TABLE `standard_deadlines` (
  `standard_deadline_id` int(10) UNSIGNED NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `deadline_type` enum('HARD','SOFT') NOT NULL DEFAULT 'SOFT',
  `display_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `schedule_percent` decimal(5,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `standard_deadlines`
--

INSERT INTO `standard_deadlines` (`standard_deadline_id`, `title`, `description`, `deadline_type`, `display_order`, `schedule_percent`) VALUES
(1, 'Register Research Project and Topic', 'Formally register the research project and submit the proposed research topic/title.', 'SOFT', 1, 5.00),
(2, 'Obtain Supervisor Acceptance', 'Identify a suitable supervisor, discuss the proposed research, and obtain supervision confirmation.', 'HARD', 2, 8.00),
(3, 'Research Ethics Approval', 'Obtain ethical clearance for research involving human participants, surveys, or sensitive data.', 'HARD', 3, 15.00),
(4, 'Submit Research Proposal', 'Prepare and submit the proposal: background, problem statement, objectives, research questions, scope, and methodology.', 'HARD', 4, 20.00),
(5, 'Proposal Defence / Presentation', 'Present and justify the proposed research to the evaluation panel and address feedback.', 'HARD', 5, 25.00),
(6, 'Complete Literature Review', 'Review relevant research papers, journals, and previous studies to identify gaps and establish the theoretical foundation.', 'SOFT', 6, 35.00),
(7, 'Supervisor Progress Meetings', 'Conduct regular meetings to discuss research progress, resolve issues, and obtain academic guidance.', 'SOFT', 7, 90.00),
(8, 'Submit Progress Report 1', 'Report completed activities, literature review findings, research progress, and challenges.', 'SOFT', 8, 40.00),
(9, 'Complete System Design and Methodology', 'Finalise the research methodology, system architecture, conceptual framework, design specifications, and technologies.', 'SOFT', 9, 50.00),
(10, 'Submit Progress Report 2', 'Provide an update on research progress, system design, implementation, experiments, or data collection.', 'SOFT', 10, 60.00),
(11, 'Complete Research Development / Implementation', 'Develop the proposed system, implement the research model, conduct experiments, or carry out planned research activities.', 'SOFT', 11, 75.00),
(12, 'Interim Evaluation', 'Present the current research progress and demonstrate completed work to the evaluation panel.', 'HARD', 12, 65.00),
(13, 'Complete Testing and Data Collection', 'Conduct testing, experiments, surveys, or interviews and analyse collected data to evaluate outcomes.', 'SOFT', 13, 80.00),
(14, 'Research Paper / Publication Submission', 'Prepare and submit a research paper based on the findings to a relevant conference or journal, if required.', 'SOFT', 14, 85.00),
(15, 'Final Project Demonstration', 'Demonstrate the completed application, prototype, model, or proposed research solution.', 'HARD', 15, 90.00),
(16, 'Submit Final Research Dissertation', 'Prepare and submit the complete dissertation including methodology, implementation, results, discussion, and conclusion.', 'HARD', 16, 95.00),
(17, 'Final Research Presentation / Viva', 'Present the completed research, explain findings, and answer questions from the evaluation panel.', 'HARD', 17, 98.00),
(18, 'Submit Revised Dissertation (Final Copy)', 'Incorporate corrections and recommendations from the evaluation panel and submit the final approved dissertation.', 'HARD', 18, 100.00);

-- --------------------------------------------------------

--
-- Table structure for table `standard_milestones`
--

CREATE TABLE `standard_milestones` (
  `standard_milestone_id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `evaluator` enum('SUPERVISOR','PANEL') NOT NULL DEFAULT 'SUPERVISOR',
  `sequence_no` int(11) NOT NULL,
  `schedule_percent` decimal(5,2) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `standard_milestones`
--

INSERT INTO `standard_milestones` (`standard_milestone_id`, `title`, `description`, `evaluator`, `sequence_no`, `schedule_percent`, `is_active`, `created_at`) VALUES
(1, 'Proposal Submission', 'Submit the initial research proposal document (v1) covering the problem, objectives, methodology, and evaluation plan.', 'SUPERVISOR', 1, 20.00, 1, '2026-11-18 08:11:53'),
(2, 'Proposal Defence', 'Present the research proposal to the panel and respond to their questions. Submit the final approved version of the proposal.', 'PANEL', 2, 25.00, 1, '2026-11-18 08:11:53'),
(3, 'Literature Review', 'Submit a draft of the literature review chapter, showing critical analysis of at least 30 sources relevant to the research area.', 'SUPERVISOR', 3, 38.00, 1, '2026-11-18 08:11:53'),
(4, 'Methodology and Design', 'Submit the methodology chapter, describing the research design, dataset, tools, and evaluation strategy in detail.', 'SUPERVISOR', 4, 50.00, 1, '2026-11-18 08:11:53'),
(5, 'Data Collection and Implementation', 'Complete data collection and the main implementation. Submit evidence of the dataset, code, and a progress summary.', 'SUPERVISOR', 5, 75.00, 1, '2026-11-18 08:11:53'),
(6, 'Interim Defence', 'Present a mid-project progress update to the panel. Show current results, challenges, and the revised plan for the remaining work.', 'PANEL', 6, 65.00, 1, '2026-11-18 08:11:53'),
(7, 'Final Report Submission', 'Submit the complete final report (draft) with all chapters, references, and appendices, ready for supervisor and panel review.', 'SUPERVISOR', 7, 95.00, 1, '2026-11-18 08:11:53'),
(8, 'Final Defence', 'Present the complete research findings to the panel. Submit the final approved report and be ready to answer questions on the full project.', 'PANEL', 8, 98.00, 1, '2026-11-18 08:11:53');

-- --------------------------------------------------------

--
-- Table structure for table `submissions`
--

CREATE TABLE `submissions` (
  `submission_id` int(10) UNSIGNED NOT NULL,
  `project_id` int(10) UNSIGNED NOT NULL,
  `type` enum('PROPOSAL','DOCUMENT','FINAL_REPORT') NOT NULL,
  `deadline_id` int(10) UNSIGNED DEFAULT NULL,
  `title` varchar(200) NOT NULL,
  `status` enum('DRAFT','SUBMITTED','REVISION_REQUESTED','APPROVED') NOT NULL DEFAULT 'DRAFT',
  `current_version` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `submission_stage` enum('DRAFT','FINAL') NOT NULL DEFAULT 'DRAFT'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `submissions`
--

INSERT INTO `submissions` (`submission_id`, `project_id`, `type`, `deadline_id`, `title`, `status`, `current_version`, `created_at`, `updated_at`, `submission_stage`) VALUES
(598, 2, 'DOCUMENT', 11, 'Literature Review – AI Chatbots in Higher Education', 'REVISION_REQUESTED', 1, '2026-11-20 10:17:57', '2026-11-20 16:27:11', 'DRAFT'),
(599, 405, 'PROPOSAL', NULL, 'Research Proposal - Automated Testing Framework for Web-Based Information Systems (2026/2027)', 'SUBMITTED', 1, '2026-10-01 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(600, 406, 'PROPOSAL', NULL, 'Research Proposal - Improving Software Quality Through Static Code Analysis (2026/2027)', 'SUBMITTED', 1, '2026-10-03 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(601, 407, 'PROPOSAL', NULL, 'Research Proposal - Usability Evaluation of University Learning Management Systems (2026/2027)', 'SUBMITTED', 1, '2026-10-05 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(602, 408, 'PROPOSAL', NULL, 'Research Proposal - Detecting Phishing Websites Using Machine Learning (2026/2027)', 'SUBMITTED', 1, '2026-10-07 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(603, 409, 'PROPOSAL', NULL, 'Research Proposal - Web Application Vulnerability Assessment Framework for SMEs (2026/2027)', 'REVISION_REQUESTED', 1, '2026-10-09 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(604, 410, 'PROPOSAL', NULL, 'Research Proposal - Secure Authentication Model for Web-Based Applications (2026/2027)', 'REVISION_REQUESTED', 1, '2026-10-11 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(605, 411, 'PROPOSAL', NULL, 'Research Proposal - Adoption of Digital Learning Platforms in Sri Lankan Universities (2026/2027)', 'REVISION_REQUESTED', 1, '2026-10-13 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(606, 412, 'PROPOSAL', NULL, 'Research Proposal - Factors Affecting Adoption of Mobile Banking Applications (2026/2027)', 'REVISION_REQUESTED', 1, '2026-10-15 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(607, 413, 'PROPOSAL', NULL, 'Research Proposal - Information System for Managing University Research Projects (2026/2027)', 'APPROVED', 1, '2026-10-17 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(608, 413, 'DOCUMENT', NULL, 'Research Progress Document - Information System for Managing University Research Projects (2026/2027)', 'SUBMITTED', 1, '2026-11-11 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(609, 414, 'PROPOSAL', NULL, 'Research Proposal - Cloud-Based Backup and Disaster Recovery for SMEs (2026/2027)', 'APPROVED', 1, '2026-10-19 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(610, 414, 'DOCUMENT', NULL, 'Research Progress Document - Cloud-Based Backup and Disaster Recovery for SMEs (2026/2027)', 'SUBMITTED', 1, '2026-11-13 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(611, 415, 'PROPOSAL', NULL, 'Research Proposal - Performance Evaluation of Containerised Web Applications (2026/2027)', 'APPROVED', 1, '2026-10-21 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(612, 415, 'DOCUMENT', NULL, 'Research Progress Document - Performance Evaluation of Containerised Web Applications (2026/2027)', 'SUBMITTED', 1, '2026-11-15 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(613, 416, 'PROPOSAL', NULL, 'Research Proposal - Network Traffic Anomaly Detection for Enterprise Networks (2026/2027)', 'APPROVED', 1, '2026-10-23 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(614, 416, 'DOCUMENT', NULL, 'Research Progress Document - Network Traffic Anomaly Detection for Enterprise Networks (2026/2027)', 'SUBMITTED', 1, '2026-11-17 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(615, 417, 'PROPOSAL', NULL, 'Research Proposal - Usability and Security of Digital Payment Applications (2026/2027)', 'APPROVED', 1, '2026-10-25 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(616, 417, 'DOCUMENT', NULL, 'Research Progress Document - Usability and Security of Digital Payment Applications (2026/2027)', 'SUBMITTED', 1, '2026-11-19 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(617, 418, 'PROPOSAL', NULL, 'Research Proposal - Fraud Detection in Digital Financial Transactions (2026/2027)', 'APPROVED', 1, '2026-10-27 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(618, 418, 'DOCUMENT', NULL, 'Research Progress Document - Fraud Detection in Digital Financial Transactions (2026/2027)', 'SUBMITTED', 1, '2026-11-21 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(619, 419, 'PROPOSAL', NULL, 'Research Proposal - Predicting Student Performance Using Machine Learning (2023/2024)', 'APPROVED', 1, '2023-09-23 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(620, 419, 'DOCUMENT', NULL, 'Research Progress Document - Predicting Student Performance Using Machine Learning (2023/2024)', 'APPROVED', 1, '2023-12-12 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(621, 419, 'FINAL_REPORT', NULL, 'Final Research Report - Predicting Student Performance Using Machine Learning (2023/2024)', 'APPROVED', 1, '2024-04-20 00:00:00', '2026-12-04 15:36:24', 'FINAL'),
(622, 420, 'PROPOSAL', NULL, 'Research Proposal - Sinhala News Classification Using Transformer Models (2023/2024)', 'APPROVED', 1, '2023-09-25 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(623, 420, 'DOCUMENT', NULL, 'Research Progress Document - Sinhala News Classification Using Transformer Models (2023/2024)', 'APPROVED', 1, '2023-12-14 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(624, 420, 'FINAL_REPORT', NULL, 'Final Research Report - Sinhala News Classification Using Transformer Models (2023/2024)', 'APPROVED', 1, '2024-04-22 00:00:00', '2026-12-04 15:36:24', 'FINAL'),
(625, 421, 'PROPOSAL', NULL, 'Research Proposal - Early Detection of Student Dropout Risk Using Learning Analytics (2023/2024)', 'APPROVED', 1, '2023-09-27 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(626, 421, 'DOCUMENT', NULL, 'Research Progress Document - Early Detection of Student Dropout Risk Using Learning Analytics (2023/2024)', 'APPROVED', 1, '2023-12-16 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(627, 421, 'FINAL_REPORT', NULL, 'Final Research Report - Early Detection of Student Dropout Risk Using Learning Analytics (2023/2024)', 'APPROVED', 1, '2024-04-24 00:00:00', '2026-12-04 15:36:24', 'FINAL'),
(628, 422, 'PROPOSAL', NULL, 'Research Proposal - Automated Sinhala Text Summarisation Using NLP (2023/2024)', 'APPROVED', 1, '2023-09-29 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(629, 422, 'DOCUMENT', NULL, 'Research Progress Document - Automated Sinhala Text Summarisation Using NLP (2023/2024)', 'APPROVED', 1, '2023-12-18 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(630, 422, 'FINAL_REPORT', NULL, 'Final Research Report - Automated Sinhala Text Summarisation Using NLP (2023/2024)', 'APPROVED', 1, '2024-04-26 00:00:00', '2026-12-04 15:36:24', 'FINAL'),
(631, 423, 'PROPOSAL', NULL, 'Research Proposal - Automated Testing Framework for Web-Based Information Systems (2023/2024)', 'APPROVED', 1, '2023-10-01 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(632, 423, 'DOCUMENT', NULL, 'Research Progress Document - Automated Testing Framework for Web-Based Information Systems (2023/2024)', 'APPROVED', 1, '2023-12-20 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(633, 423, 'FINAL_REPORT', NULL, 'Final Research Report - Automated Testing Framework for Web-Based Information Systems (2023/2024)', 'APPROVED', 1, '2024-04-28 00:00:00', '2026-12-04 15:36:24', 'FINAL'),
(634, 424, 'PROPOSAL', NULL, 'Research Proposal - Improving Software Quality Through Static Code Analysis (2023/2024)', 'APPROVED', 1, '2023-10-03 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(635, 424, 'DOCUMENT', NULL, 'Research Progress Document - Improving Software Quality Through Static Code Analysis (2023/2024)', 'APPROVED', 1, '2023-12-22 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(636, 424, 'FINAL_REPORT', NULL, 'Final Research Report - Improving Software Quality Through Static Code Analysis (2023/2024)', 'APPROVED', 1, '2024-04-30 00:00:00', '2026-12-04 15:36:24', 'FINAL'),
(637, 425, 'PROPOSAL', NULL, 'Research Proposal - Usability Evaluation of University Learning Management Systems (2023/2024)', 'APPROVED', 1, '2023-10-05 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(638, 425, 'DOCUMENT', NULL, 'Research Progress Document - Usability Evaluation of University Learning Management Systems (2023/2024)', 'APPROVED', 1, '2023-12-24 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(639, 425, 'FINAL_REPORT', NULL, 'Final Research Report - Usability Evaluation of University Learning Management Systems (2023/2024)', 'APPROVED', 1, '2024-05-02 00:00:00', '2026-12-04 15:36:24', 'FINAL'),
(640, 426, 'PROPOSAL', NULL, 'Research Proposal - Detecting Phishing Websites Using Machine Learning (2023/2024)', 'APPROVED', 1, '2023-10-07 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(641, 426, 'DOCUMENT', NULL, 'Research Progress Document - Detecting Phishing Websites Using Machine Learning (2023/2024)', 'APPROVED', 1, '2023-12-26 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(642, 426, 'FINAL_REPORT', NULL, 'Final Research Report - Detecting Phishing Websites Using Machine Learning (2023/2024)', 'APPROVED', 1, '2024-05-04 00:00:00', '2026-12-04 15:36:24', 'FINAL'),
(643, 427, 'PROPOSAL', NULL, 'Research Proposal - Web Application Vulnerability Assessment Framework for SMEs (2023/2024)', 'APPROVED', 1, '2023-10-09 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(644, 427, 'DOCUMENT', NULL, 'Research Progress Document - Web Application Vulnerability Assessment Framework for SMEs (2023/2024)', 'APPROVED', 1, '2023-12-28 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(645, 427, 'FINAL_REPORT', NULL, 'Final Research Report - Web Application Vulnerability Assessment Framework for SMEs (2023/2024)', 'APPROVED', 1, '2024-05-06 00:00:00', '2026-12-04 15:36:24', 'FINAL'),
(646, 428, 'PROPOSAL', NULL, 'Research Proposal - Secure Authentication Model for Web-Based Applications (2023/2024)', 'APPROVED', 1, '2023-10-11 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(647, 428, 'DOCUMENT', NULL, 'Research Progress Document - Secure Authentication Model for Web-Based Applications (2023/2024)', 'APPROVED', 1, '2023-12-30 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(648, 428, 'FINAL_REPORT', NULL, 'Final Research Report - Secure Authentication Model for Web-Based Applications (2023/2024)', 'APPROVED', 1, '2024-05-08 00:00:00', '2026-12-04 15:36:24', 'FINAL'),
(649, 429, 'PROPOSAL', NULL, 'Research Proposal - Adoption of Digital Learning Platforms in Sri Lankan Universities (2023/2024)', 'APPROVED', 1, '2023-10-13 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(650, 429, 'DOCUMENT', NULL, 'Research Progress Document - Adoption of Digital Learning Platforms in Sri Lankan Universities (2023/2024)', 'APPROVED', 1, '2024-01-01 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(651, 429, 'FINAL_REPORT', NULL, 'Final Research Report - Adoption of Digital Learning Platforms in Sri Lankan Universities (2023/2024)', 'APPROVED', 1, '2024-05-10 00:00:00', '2026-12-04 15:36:24', 'FINAL'),
(652, 430, 'PROPOSAL', NULL, 'Research Proposal - Factors Affecting Adoption of Mobile Banking Applications (2023/2024)', 'APPROVED', 1, '2023-10-15 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(653, 430, 'DOCUMENT', NULL, 'Research Progress Document - Factors Affecting Adoption of Mobile Banking Applications (2023/2024)', 'APPROVED', 1, '2024-01-03 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(654, 430, 'FINAL_REPORT', NULL, 'Final Research Report - Factors Affecting Adoption of Mobile Banking Applications (2023/2024)', 'APPROVED', 1, '2024-05-12 00:00:00', '2026-12-04 15:36:24', 'FINAL'),
(655, 431, 'PROPOSAL', NULL, 'Research Proposal - Information System for Managing University Research Projects (2023/2024)', 'APPROVED', 1, '2023-10-17 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(656, 431, 'DOCUMENT', NULL, 'Research Progress Document - Information System for Managing University Research Projects (2023/2024)', 'APPROVED', 1, '2024-01-05 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(657, 431, 'FINAL_REPORT', NULL, 'Final Research Report - Information System for Managing University Research Projects (2023/2024)', 'APPROVED', 1, '2024-05-14 00:00:00', '2026-12-04 15:36:24', 'FINAL'),
(658, 432, 'PROPOSAL', NULL, 'Research Proposal - Cloud-Based Backup and Disaster Recovery for SMEs (2023/2024)', 'APPROVED', 1, '2023-10-19 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(659, 432, 'DOCUMENT', NULL, 'Research Progress Document - Cloud-Based Backup and Disaster Recovery for SMEs (2023/2024)', 'APPROVED', 1, '2024-01-07 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(660, 432, 'FINAL_REPORT', NULL, 'Final Research Report - Cloud-Based Backup and Disaster Recovery for SMEs (2023/2024)', 'APPROVED', 1, '2024-05-16 00:00:00', '2026-12-04 15:36:24', 'FINAL'),
(661, 433, 'PROPOSAL', NULL, 'Research Proposal - Performance Evaluation of Containerised Web Applications (2023/2024)', 'APPROVED', 1, '2023-10-21 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(662, 433, 'DOCUMENT', NULL, 'Research Progress Document - Performance Evaluation of Containerised Web Applications (2023/2024)', 'SUBMITTED', 1, '2024-01-09 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(663, 434, 'PROPOSAL', NULL, 'Research Proposal - Network Traffic Anomaly Detection for Enterprise Networks (2023/2024)', 'REVISION_REQUESTED', 1, '2023-10-23 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(664, 435, 'PROPOSAL', NULL, 'Research Proposal - Predicting Student Performance Using Machine Learning (2024/2025)', 'APPROVED', 1, '2024-09-23 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(665, 435, 'DOCUMENT', NULL, 'Research Progress Document - Predicting Student Performance Using Machine Learning (2024/2025)', 'APPROVED', 1, '2024-12-12 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(666, 435, 'FINAL_REPORT', NULL, 'Final Research Report - Predicting Student Performance Using Machine Learning (2024/2025)', 'APPROVED', 1, '2025-04-21 00:00:00', '2026-12-04 15:36:24', 'FINAL'),
(667, 436, 'PROPOSAL', NULL, 'Research Proposal - Sinhala News Classification Using Transformer Models (2024/2025)', 'APPROVED', 1, '2024-09-25 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(668, 436, 'DOCUMENT', NULL, 'Research Progress Document - Sinhala News Classification Using Transformer Models (2024/2025)', 'APPROVED', 1, '2024-12-14 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(669, 436, 'FINAL_REPORT', NULL, 'Final Research Report - Sinhala News Classification Using Transformer Models (2024/2025)', 'APPROVED', 1, '2025-04-23 00:00:00', '2026-12-04 15:36:24', 'FINAL'),
(670, 437, 'PROPOSAL', NULL, 'Research Proposal - Early Detection of Student Dropout Risk Using Learning Analytics (2024/2025)', 'APPROVED', 1, '2024-09-27 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(671, 437, 'DOCUMENT', NULL, 'Research Progress Document - Early Detection of Student Dropout Risk Using Learning Analytics (2024/2025)', 'APPROVED', 1, '2024-12-16 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(672, 437, 'FINAL_REPORT', NULL, 'Final Research Report - Early Detection of Student Dropout Risk Using Learning Analytics (2024/2025)', 'APPROVED', 1, '2025-04-25 00:00:00', '2026-12-04 15:36:24', 'FINAL'),
(673, 438, 'PROPOSAL', NULL, 'Research Proposal - Automated Sinhala Text Summarisation Using NLP (2024/2025)', 'APPROVED', 1, '2024-09-29 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(674, 438, 'DOCUMENT', NULL, 'Research Progress Document - Automated Sinhala Text Summarisation Using NLP (2024/2025)', 'APPROVED', 1, '2024-12-18 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(675, 438, 'FINAL_REPORT', NULL, 'Final Research Report - Automated Sinhala Text Summarisation Using NLP (2024/2025)', 'APPROVED', 1, '2025-04-27 00:00:00', '2026-12-04 15:36:24', 'FINAL'),
(676, 439, 'PROPOSAL', NULL, 'Research Proposal - Automated Testing Framework for Web-Based Information Systems (2024/2025)', 'APPROVED', 1, '2024-10-01 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(677, 439, 'DOCUMENT', NULL, 'Research Progress Document - Automated Testing Framework for Web-Based Information Systems (2024/2025)', 'APPROVED', 1, '2024-12-20 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(678, 439, 'FINAL_REPORT', NULL, 'Final Research Report - Automated Testing Framework for Web-Based Information Systems (2024/2025)', 'APPROVED', 1, '2025-04-29 00:00:00', '2026-12-04 15:36:24', 'FINAL'),
(679, 440, 'PROPOSAL', NULL, 'Research Proposal - Improving Software Quality Through Static Code Analysis (2024/2025)', 'APPROVED', 1, '2024-10-03 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(680, 440, 'DOCUMENT', NULL, 'Research Progress Document - Improving Software Quality Through Static Code Analysis (2024/2025)', 'APPROVED', 1, '2024-12-22 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(681, 440, 'FINAL_REPORT', NULL, 'Final Research Report - Improving Software Quality Through Static Code Analysis (2024/2025)', 'APPROVED', 1, '2025-05-01 00:00:00', '2026-12-04 15:36:24', 'FINAL'),
(682, 441, 'PROPOSAL', NULL, 'Research Proposal - Usability Evaluation of University Learning Management Systems (2024/2025)', 'APPROVED', 1, '2024-10-05 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(683, 441, 'DOCUMENT', NULL, 'Research Progress Document - Usability Evaluation of University Learning Management Systems (2024/2025)', 'APPROVED', 1, '2024-12-24 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(684, 441, 'FINAL_REPORT', NULL, 'Final Research Report - Usability Evaluation of University Learning Management Systems (2024/2025)', 'APPROVED', 1, '2025-05-03 00:00:00', '2026-12-04 15:36:24', 'FINAL'),
(685, 442, 'PROPOSAL', NULL, 'Research Proposal - Detecting Phishing Websites Using Machine Learning (2024/2025)', 'APPROVED', 1, '2024-10-07 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(686, 442, 'DOCUMENT', NULL, 'Research Progress Document - Detecting Phishing Websites Using Machine Learning (2024/2025)', 'APPROVED', 1, '2024-12-26 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(687, 442, 'FINAL_REPORT', NULL, 'Final Research Report - Detecting Phishing Websites Using Machine Learning (2024/2025)', 'APPROVED', 1, '2025-05-05 00:00:00', '2026-12-04 15:36:24', 'FINAL'),
(688, 443, 'PROPOSAL', NULL, 'Research Proposal - Web Application Vulnerability Assessment Framework for SMEs (2024/2025)', 'APPROVED', 1, '2024-10-09 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(689, 443, 'DOCUMENT', NULL, 'Research Progress Document - Web Application Vulnerability Assessment Framework for SMEs (2024/2025)', 'APPROVED', 1, '2024-12-28 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(690, 443, 'FINAL_REPORT', NULL, 'Final Research Report - Web Application Vulnerability Assessment Framework for SMEs (2024/2025)', 'APPROVED', 1, '2025-05-07 00:00:00', '2026-12-04 15:36:24', 'FINAL'),
(691, 444, 'PROPOSAL', NULL, 'Research Proposal - Secure Authentication Model for Web-Based Applications (2024/2025)', 'APPROVED', 1, '2024-10-11 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(692, 444, 'DOCUMENT', NULL, 'Research Progress Document - Secure Authentication Model for Web-Based Applications (2024/2025)', 'APPROVED', 1, '2024-12-30 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(693, 444, 'FINAL_REPORT', NULL, 'Final Research Report - Secure Authentication Model for Web-Based Applications (2024/2025)', 'APPROVED', 1, '2025-05-09 00:00:00', '2026-12-04 15:36:24', 'FINAL'),
(694, 445, 'PROPOSAL', NULL, 'Research Proposal - Adoption of Digital Learning Platforms in Sri Lankan Universities (2024/2025)', 'APPROVED', 1, '2024-10-13 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(695, 445, 'DOCUMENT', NULL, 'Research Progress Document - Adoption of Digital Learning Platforms in Sri Lankan Universities (2024/2025)', 'APPROVED', 1, '2025-01-01 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(696, 445, 'FINAL_REPORT', NULL, 'Final Research Report - Adoption of Digital Learning Platforms in Sri Lankan Universities (2024/2025)', 'APPROVED', 1, '2025-05-11 00:00:00', '2026-12-04 15:36:24', 'FINAL'),
(697, 446, 'PROPOSAL', NULL, 'Research Proposal - Factors Affecting Adoption of Mobile Banking Applications (2024/2025)', 'APPROVED', 1, '2024-10-15 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(698, 446, 'DOCUMENT', NULL, 'Research Progress Document - Factors Affecting Adoption of Mobile Banking Applications (2024/2025)', 'APPROVED', 1, '2025-01-03 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(699, 446, 'FINAL_REPORT', NULL, 'Final Research Report - Factors Affecting Adoption of Mobile Banking Applications (2024/2025)', 'APPROVED', 1, '2025-05-13 00:00:00', '2026-12-04 15:36:24', 'FINAL'),
(700, 447, 'PROPOSAL', NULL, 'Research Proposal - Information System for Managing University Research Projects (2024/2025)', 'APPROVED', 1, '2024-10-17 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(701, 447, 'DOCUMENT', NULL, 'Research Progress Document - Information System for Managing University Research Projects (2024/2025)', 'APPROVED', 1, '2025-01-05 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(702, 447, 'FINAL_REPORT', NULL, 'Final Research Report - Information System for Managing University Research Projects (2024/2025)', 'APPROVED', 1, '2025-05-15 00:00:00', '2026-12-04 15:36:24', 'FINAL'),
(703, 448, 'PROPOSAL', NULL, 'Research Proposal - Cloud-Based Backup and Disaster Recovery for SMEs (2024/2025)', 'APPROVED', 1, '2024-10-19 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(704, 448, 'DOCUMENT', NULL, 'Research Progress Document - Cloud-Based Backup and Disaster Recovery for SMEs (2024/2025)', 'APPROVED', 1, '2025-01-07 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(705, 448, 'FINAL_REPORT', NULL, 'Final Research Report - Cloud-Based Backup and Disaster Recovery for SMEs (2024/2025)', 'APPROVED', 1, '2025-05-17 00:00:00', '2026-12-04 15:36:24', 'FINAL'),
(706, 449, 'PROPOSAL', NULL, 'Research Proposal - Performance Evaluation of Containerised Web Applications (2024/2025)', 'APPROVED', 1, '2024-10-21 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(707, 449, 'DOCUMENT', NULL, 'Research Progress Document - Performance Evaluation of Containerised Web Applications (2024/2025)', 'SUBMITTED', 1, '2025-01-09 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(708, 450, 'PROPOSAL', NULL, 'Research Proposal - Network Traffic Anomaly Detection for Enterprise Networks (2024/2025)', 'REVISION_REQUESTED', 1, '2024-10-23 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(709, 451, 'PROPOSAL', NULL, 'Research Proposal - Predicting Student Performance Using Machine Learning (2025/2026)', 'APPROVED', 1, '2025-09-23 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(710, 451, 'DOCUMENT', NULL, 'Research Progress Document - Predicting Student Performance Using Machine Learning (2025/2026)', 'APPROVED', 1, '2025-12-12 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(711, 451, 'FINAL_REPORT', NULL, 'Final Research Report - Predicting Student Performance Using Machine Learning (2025/2026)', 'APPROVED', 1, '2026-04-21 00:00:00', '2026-12-04 15:36:24', 'FINAL'),
(712, 452, 'PROPOSAL', NULL, 'Research Proposal - Sinhala News Classification Using Transformer Models (2025/2026)', 'APPROVED', 1, '2025-09-25 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(713, 452, 'DOCUMENT', NULL, 'Research Progress Document - Sinhala News Classification Using Transformer Models (2025/2026)', 'APPROVED', 1, '2025-12-14 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(714, 452, 'FINAL_REPORT', NULL, 'Final Research Report - Sinhala News Classification Using Transformer Models (2025/2026)', 'APPROVED', 1, '2026-04-23 00:00:00', '2026-12-04 15:36:24', 'FINAL'),
(715, 453, 'PROPOSAL', NULL, 'Research Proposal - Early Detection of Student Dropout Risk Using Learning Analytics (2025/2026)', 'APPROVED', 1, '2025-09-27 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(716, 453, 'DOCUMENT', NULL, 'Research Progress Document - Early Detection of Student Dropout Risk Using Learning Analytics (2025/2026)', 'APPROVED', 1, '2025-12-16 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(717, 453, 'FINAL_REPORT', NULL, 'Final Research Report - Early Detection of Student Dropout Risk Using Learning Analytics (2025/2026)', 'APPROVED', 1, '2026-04-25 00:00:00', '2026-12-04 15:36:24', 'FINAL'),
(718, 454, 'PROPOSAL', NULL, 'Research Proposal - Automated Sinhala Text Summarisation Using NLP (2025/2026)', 'APPROVED', 1, '2025-09-29 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(719, 454, 'DOCUMENT', NULL, 'Research Progress Document - Automated Sinhala Text Summarisation Using NLP (2025/2026)', 'APPROVED', 1, '2025-12-18 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(720, 454, 'FINAL_REPORT', NULL, 'Final Research Report - Automated Sinhala Text Summarisation Using NLP (2025/2026)', 'APPROVED', 1, '2026-04-27 00:00:00', '2026-12-04 15:36:24', 'FINAL'),
(721, 455, 'PROPOSAL', NULL, 'Research Proposal - Automated Testing Framework for Web-Based Information Systems (2025/2026)', 'APPROVED', 1, '2025-10-01 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(722, 455, 'DOCUMENT', NULL, 'Research Progress Document - Automated Testing Framework for Web-Based Information Systems (2025/2026)', 'APPROVED', 1, '2025-12-20 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(723, 455, 'FINAL_REPORT', NULL, 'Final Research Report - Automated Testing Framework for Web-Based Information Systems (2025/2026)', 'APPROVED', 1, '2026-04-29 00:00:00', '2026-12-04 15:36:24', 'FINAL'),
(724, 456, 'PROPOSAL', NULL, 'Research Proposal - Improving Software Quality Through Static Code Analysis (2025/2026)', 'APPROVED', 1, '2025-10-03 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(725, 456, 'DOCUMENT', NULL, 'Research Progress Document - Improving Software Quality Through Static Code Analysis (2025/2026)', 'APPROVED', 1, '2025-12-22 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(726, 456, 'FINAL_REPORT', NULL, 'Final Research Report - Improving Software Quality Through Static Code Analysis (2025/2026)', 'APPROVED', 1, '2026-05-01 00:00:00', '2026-12-04 15:36:24', 'FINAL'),
(727, 457, 'PROPOSAL', NULL, 'Research Proposal - Usability Evaluation of University Learning Management Systems (2025/2026)', 'APPROVED', 1, '2025-10-05 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(728, 457, 'DOCUMENT', NULL, 'Research Progress Document - Usability Evaluation of University Learning Management Systems (2025/2026)', 'APPROVED', 1, '2025-12-24 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(729, 457, 'FINAL_REPORT', NULL, 'Final Research Report - Usability Evaluation of University Learning Management Systems (2025/2026)', 'APPROVED', 1, '2026-05-03 00:00:00', '2026-12-04 15:36:24', 'FINAL'),
(730, 458, 'PROPOSAL', NULL, 'Research Proposal - Detecting Phishing Websites Using Machine Learning (2025/2026)', 'APPROVED', 1, '2025-10-07 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(731, 458, 'DOCUMENT', NULL, 'Research Progress Document - Detecting Phishing Websites Using Machine Learning (2025/2026)', 'APPROVED', 1, '2025-12-26 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(732, 458, 'FINAL_REPORT', NULL, 'Final Research Report - Detecting Phishing Websites Using Machine Learning (2025/2026)', 'APPROVED', 1, '2026-05-05 00:00:00', '2026-12-04 15:36:24', 'FINAL'),
(733, 459, 'PROPOSAL', NULL, 'Research Proposal - Web Application Vulnerability Assessment Framework for SMEs (2025/2026)', 'APPROVED', 1, '2025-10-09 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(734, 459, 'DOCUMENT', NULL, 'Research Progress Document - Web Application Vulnerability Assessment Framework for SMEs (2025/2026)', 'APPROVED', 1, '2025-12-28 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(735, 459, 'FINAL_REPORT', NULL, 'Final Research Report - Web Application Vulnerability Assessment Framework for SMEs (2025/2026)', 'APPROVED', 1, '2026-05-07 00:00:00', '2026-12-04 15:36:24', 'FINAL'),
(736, 460, 'PROPOSAL', NULL, 'Research Proposal - Secure Authentication Model for Web-Based Applications (2025/2026)', 'APPROVED', 1, '2025-10-11 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(737, 460, 'DOCUMENT', NULL, 'Research Progress Document - Secure Authentication Model for Web-Based Applications (2025/2026)', 'APPROVED', 1, '2025-12-30 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(738, 460, 'FINAL_REPORT', NULL, 'Final Research Report - Secure Authentication Model for Web-Based Applications (2025/2026)', 'APPROVED', 1, '2026-05-09 00:00:00', '2026-12-04 15:36:24', 'FINAL'),
(739, 461, 'PROPOSAL', NULL, 'Research Proposal - Adoption of Digital Learning Platforms in Sri Lankan Universities (2025/2026)', 'APPROVED', 1, '2025-10-13 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(740, 461, 'DOCUMENT', NULL, 'Research Progress Document - Adoption of Digital Learning Platforms in Sri Lankan Universities (2025/2026)', 'APPROVED', 1, '2026-01-01 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(741, 461, 'FINAL_REPORT', NULL, 'Final Research Report - Adoption of Digital Learning Platforms in Sri Lankan Universities (2025/2026)', 'APPROVED', 1, '2026-05-11 00:00:00', '2026-12-04 15:36:24', 'FINAL'),
(742, 462, 'PROPOSAL', NULL, 'Research Proposal - Factors Affecting Adoption of Mobile Banking Applications (2025/2026)', 'APPROVED', 1, '2025-10-15 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(743, 462, 'DOCUMENT', NULL, 'Research Progress Document - Factors Affecting Adoption of Mobile Banking Applications (2025/2026)', 'APPROVED', 1, '2026-01-03 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(744, 462, 'FINAL_REPORT', NULL, 'Final Research Report - Factors Affecting Adoption of Mobile Banking Applications (2025/2026)', 'APPROVED', 1, '2026-05-13 00:00:00', '2026-12-04 15:36:24', 'FINAL'),
(745, 463, 'PROPOSAL', NULL, 'Research Proposal - Information System for Managing University Research Projects (2025/2026)', 'APPROVED', 1, '2025-10-17 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(746, 463, 'DOCUMENT', NULL, 'Research Progress Document - Information System for Managing University Research Projects (2025/2026)', 'APPROVED', 1, '2026-01-05 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(747, 463, 'FINAL_REPORT', NULL, 'Final Research Report - Information System for Managing University Research Projects (2025/2026)', 'APPROVED', 1, '2026-05-15 00:00:00', '2026-12-04 15:36:24', 'FINAL'),
(748, 464, 'PROPOSAL', NULL, 'Research Proposal - Cloud-Based Backup and Disaster Recovery for SMEs (2025/2026)', 'APPROVED', 1, '2025-10-19 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(749, 464, 'DOCUMENT', NULL, 'Research Progress Document - Cloud-Based Backup and Disaster Recovery for SMEs (2025/2026)', 'APPROVED', 1, '2026-01-07 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(750, 464, 'FINAL_REPORT', NULL, 'Final Research Report - Cloud-Based Backup and Disaster Recovery for SMEs (2025/2026)', 'APPROVED', 1, '2026-05-17 00:00:00', '2026-12-04 15:36:24', 'FINAL'),
(751, 465, 'PROPOSAL', NULL, 'Research Proposal - Performance Evaluation of Containerised Web Applications (2025/2026)', 'APPROVED', 1, '2025-10-21 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(752, 465, 'DOCUMENT', NULL, 'Research Progress Document - Performance Evaluation of Containerised Web Applications (2025/2026)', 'SUBMITTED', 1, '2026-01-09 00:00:00', '2026-12-04 15:36:24', 'DRAFT'),
(753, 466, 'PROPOSAL', NULL, 'Research Proposal - Network Traffic Anomaly Detection for Enterprise Networks (2025/2026)', 'REVISION_REQUESTED', 1, '2025-10-23 00:00:00', '2026-12-04 15:36:24', 'DRAFT');

-- --------------------------------------------------------

--
-- Table structure for table `submission_versions`
--

CREATE TABLE `submission_versions` (
  `version_id` int(10) UNSIGNED NOT NULL,
  `submission_id` int(10) UNSIGNED NOT NULL,
  `version_no` int(10) UNSIGNED NOT NULL,
  `summary` text NOT NULL,
  `change_notes` varchar(1000) DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `original_filename` varchar(255) DEFAULT NULL,
  `file_size` int(10) UNSIGNED DEFAULT NULL,
  `is_late` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `submitted_at` datetime DEFAULT NULL
) ;

--
-- Dumping data for table `submission_versions`
--

INSERT INTO `submission_versions` (`version_id`, `submission_id`, `version_no`, `summary`, `change_notes`, `file_path`, `original_filename`, `file_size`, `is_late`, `created_at`, `submitted_at`) VALUES
(900, 598, 1, 'This chapter reviews existing research on AI-based chatbots in higher education, their applications, benefits, limitations, and impact on student learning experiences.', 'Initial literature review draft submitted for supervisor evaluation.', 'storage/submissions/4ca444eb0c9de0078973db84de86ea33.docx', 'Test Liturature Review.docx', 15378, 0, '2026-11-20 10:17:57', '2026-11-20 10:17:57'),
(901, 599, 1, 'This research proposal presents the research background, problem statement, research objectives, research questions, proposed methodology and expected outcomes for Automated Testing Framework for Web-Based Information Systems (2026/2027).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 1, '2026-10-01 00:00:00', '2026-10-01 00:00:00'),
(902, 600, 1, 'This research proposal presents the research background, problem statement, research objectives, research questions, proposed methodology and expected outcomes for Improving Software Quality Through Static Code Analysis (2026/2027).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2026-10-03 00:00:00', '2026-10-03 00:00:00'),
(903, 601, 1, 'This research proposal presents the research background, problem statement, research objectives, research questions, proposed methodology and expected outcomes for Usability Evaluation of University Learning Management Systems (2026/2027).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2026-10-05 00:00:00', '2026-10-05 00:00:00'),
(904, 602, 1, 'This research proposal presents the research background, problem statement, research objectives, research questions, proposed methodology and expected outcomes for Detecting Phishing Websites Using Machine Learning (2026/2027).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2026-10-07 00:00:00', '2026-10-07 00:00:00'),
(905, 603, 1, 'This research proposal presents the research background, problem statement, research objectives, research questions, proposed methodology and expected outcomes for Web Application Vulnerability Assessment Framework for SMEs (2026/2027).', 'Initial version submitted for supervisor review. Revisions requested.', NULL, NULL, NULL, 0, '2026-10-09 00:00:00', '2026-10-09 00:00:00'),
(906, 604, 1, 'This research proposal presents the research background, problem statement, research objectives, research questions, proposed methodology and expected outcomes for Secure Authentication Model for Web-Based Applications (2026/2027).', 'Initial version submitted for supervisor review. Revisions requested.', NULL, NULL, NULL, 1, '2026-10-11 00:00:00', '2026-10-11 00:00:00'),
(907, 605, 1, 'This research proposal presents the research background, problem statement, research objectives, research questions, proposed methodology and expected outcomes for Adoption of Digital Learning Platforms in Sri Lankan Universities (2026/2027).', 'Initial version submitted for supervisor review. Revisions requested.', NULL, NULL, NULL, 0, '2026-10-13 00:00:00', '2026-10-13 00:00:00'),
(908, 606, 1, 'This research proposal presents the research background, problem statement, research objectives, research questions, proposed methodology and expected outcomes for Factors Affecting Adoption of Mobile Banking Applications (2026/2027).', 'Initial version submitted for supervisor review. Revisions requested.', NULL, NULL, NULL, 0, '2026-10-15 00:00:00', '2026-10-15 00:00:00'),
(909, 607, 1, 'This research proposal presents the research background, problem statement, research objectives, research questions, proposed methodology and expected outcomes for Information System for Managing University Research Projects (2026/2027).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2026-10-17 00:00:00', '2026-10-17 00:00:00'),
(910, 608, 1, 'This research document presents the literature review, research methodology, implementation progress and relevant findings for Information System for Managing University Research Projects (2026/2027).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2026-11-11 00:00:00', '2026-11-11 00:00:00'),
(911, 609, 1, 'This research proposal presents the research background, problem statement, research objectives, research questions, proposed methodology and expected outcomes for Cloud-Based Backup and Disaster Recovery for SMEs (2026/2027).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2026-10-19 00:00:00', '2026-10-19 00:00:00'),
(912, 610, 1, 'This research document presents the literature review, research methodology, implementation progress and relevant findings for Cloud-Based Backup and Disaster Recovery for SMEs (2026/2027).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2026-11-13 00:00:00', '2026-11-13 00:00:00'),
(913, 611, 1, 'This research proposal presents the research background, problem statement, research objectives, research questions, proposed methodology and expected outcomes for Performance Evaluation of Containerised Web Applications (2026/2027).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 1, '2026-10-21 00:00:00', '2026-10-21 00:00:00'),
(914, 612, 1, 'This research document presents the literature review, research methodology, implementation progress and relevant findings for Performance Evaluation of Containerised Web Applications (2026/2027).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 1, '2026-11-15 00:00:00', '2026-11-15 00:00:00'),
(915, 613, 1, 'This research proposal presents the research background, problem statement, research objectives, research questions, proposed methodology and expected outcomes for Network Traffic Anomaly Detection for Enterprise Networks (2026/2027).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2026-10-23 00:00:00', '2026-10-23 00:00:00'),
(916, 614, 1, 'This research document presents the literature review, research methodology, implementation progress and relevant findings for Network Traffic Anomaly Detection for Enterprise Networks (2026/2027).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2026-11-17 00:00:00', '2026-11-17 00:00:00'),
(917, 615, 1, 'This research proposal presents the research background, problem statement, research objectives, research questions, proposed methodology and expected outcomes for Usability and Security of Digital Payment Applications (2026/2027).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2026-10-25 00:00:00', '2026-10-25 00:00:00'),
(918, 616, 1, 'This research document presents the literature review, research methodology, implementation progress and relevant findings for Usability and Security of Digital Payment Applications (2026/2027).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2026-11-19 00:00:00', '2026-11-19 00:00:00'),
(919, 617, 1, 'This research proposal presents the research background, problem statement, research objectives, research questions, proposed methodology and expected outcomes for Fraud Detection in Digital Financial Transactions (2026/2027).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2026-10-27 00:00:00', '2026-10-27 00:00:00'),
(920, 618, 1, 'This research document presents the literature review, research methodology, implementation progress and relevant findings for Fraud Detection in Digital Financial Transactions (2026/2027).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2026-11-21 00:00:00', '2026-11-21 00:00:00'),
(921, 619, 1, 'This research proposal presents the research background, problem statement, research objectives, research questions, proposed methodology and expected outcomes for Predicting Student Performance Using Machine Learning (2023/2024).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2023-09-23 00:00:00', '2023-09-23 00:00:00'),
(922, 620, 1, 'This research document presents the literature review, research methodology, implementation progress and relevant findings for Predicting Student Performance Using Machine Learning (2023/2024).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2023-12-12 00:00:00', '2023-12-12 00:00:00'),
(923, 621, 1, 'This final dissertation documents the completed research, literature review, methodology, implementation, results, discussion, conclusions and recommendations for Predicting Student Performance Using Machine Learning (2023/2024).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2024-04-20 00:00:00', '2024-04-20 00:00:00'),
(924, 622, 1, 'This research proposal presents the research background, problem statement, research objectives, research questions, proposed methodology and expected outcomes for Sinhala News Classification Using Transformer Models (2023/2024).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 1, '2023-09-25 00:00:00', '2023-09-25 00:00:00'),
(925, 623, 1, 'This research document presents the literature review, research methodology, implementation progress and relevant findings for Sinhala News Classification Using Transformer Models (2023/2024).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 1, '2023-12-14 00:00:00', '2023-12-14 00:00:00'),
(926, 624, 1, 'This final dissertation documents the completed research, literature review, methodology, implementation, results, discussion, conclusions and recommendations for Sinhala News Classification Using Transformer Models (2023/2024).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 1, '2024-04-22 00:00:00', '2024-04-22 00:00:00'),
(927, 625, 1, 'This research proposal presents the research background, problem statement, research objectives, research questions, proposed methodology and expected outcomes for Early Detection of Student Dropout Risk Using Learning Analytics (2023/2024).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2023-09-27 00:00:00', '2023-09-27 00:00:00'),
(928, 626, 1, 'This research document presents the literature review, research methodology, implementation progress and relevant findings for Early Detection of Student Dropout Risk Using Learning Analytics (2023/2024).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2023-12-16 00:00:00', '2023-12-16 00:00:00'),
(929, 627, 1, 'This final dissertation documents the completed research, literature review, methodology, implementation, results, discussion, conclusions and recommendations for Early Detection of Student Dropout Risk Using Learning Analytics (2023/2024).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2024-04-24 00:00:00', '2024-04-24 00:00:00'),
(930, 628, 1, 'This research proposal presents the research background, problem statement, research objectives, research questions, proposed methodology and expected outcomes for Automated Sinhala Text Summarisation Using NLP (2023/2024).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2023-09-29 00:00:00', '2023-09-29 00:00:00'),
(931, 629, 1, 'This research document presents the literature review, research methodology, implementation progress and relevant findings for Automated Sinhala Text Summarisation Using NLP (2023/2024).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2023-12-18 00:00:00', '2023-12-18 00:00:00'),
(932, 630, 1, 'This final dissertation documents the completed research, literature review, methodology, implementation, results, discussion, conclusions and recommendations for Automated Sinhala Text Summarisation Using NLP (2023/2024).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2024-04-26 00:00:00', '2024-04-26 00:00:00'),
(933, 631, 1, 'This research proposal presents the research background, problem statement, research objectives, research questions, proposed methodology and expected outcomes for Automated Testing Framework for Web-Based Information Systems (2023/2024).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2023-10-01 00:00:00', '2023-10-01 00:00:00'),
(934, 632, 1, 'This research document presents the literature review, research methodology, implementation progress and relevant findings for Automated Testing Framework for Web-Based Information Systems (2023/2024).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2023-12-20 00:00:00', '2023-12-20 00:00:00'),
(935, 633, 1, 'This final dissertation documents the completed research, literature review, methodology, implementation, results, discussion, conclusions and recommendations for Automated Testing Framework for Web-Based Information Systems (2023/2024).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2024-04-28 00:00:00', '2024-04-28 00:00:00'),
(936, 634, 1, 'This research proposal presents the research background, problem statement, research objectives, research questions, proposed methodology and expected outcomes for Improving Software Quality Through Static Code Analysis (2023/2024).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2023-10-03 00:00:00', '2023-10-03 00:00:00'),
(937, 635, 1, 'This research document presents the literature review, research methodology, implementation progress and relevant findings for Improving Software Quality Through Static Code Analysis (2023/2024).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2023-12-22 00:00:00', '2023-12-22 00:00:00'),
(938, 636, 1, 'This final dissertation documents the completed research, literature review, methodology, implementation, results, discussion, conclusions and recommendations for Improving Software Quality Through Static Code Analysis (2023/2024).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2024-04-30 00:00:00', '2024-04-30 00:00:00'),
(939, 637, 1, 'This research proposal presents the research background, problem statement, research objectives, research questions, proposed methodology and expected outcomes for Usability Evaluation of University Learning Management Systems (2023/2024).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 1, '2023-10-05 00:00:00', '2023-10-05 00:00:00'),
(940, 638, 1, 'This research document presents the literature review, research methodology, implementation progress and relevant findings for Usability Evaluation of University Learning Management Systems (2023/2024).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 1, '2023-12-24 00:00:00', '2023-12-24 00:00:00'),
(941, 639, 1, 'This final dissertation documents the completed research, literature review, methodology, implementation, results, discussion, conclusions and recommendations for Usability Evaluation of University Learning Management Systems (2023/2024).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 1, '2024-05-02 00:00:00', '2024-05-02 00:00:00'),
(942, 640, 1, 'This research proposal presents the research background, problem statement, research objectives, research questions, proposed methodology and expected outcomes for Detecting Phishing Websites Using Machine Learning (2023/2024).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2023-10-07 00:00:00', '2023-10-07 00:00:00'),
(943, 641, 1, 'This research document presents the literature review, research methodology, implementation progress and relevant findings for Detecting Phishing Websites Using Machine Learning (2023/2024).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2023-12-26 00:00:00', '2023-12-26 00:00:00'),
(944, 642, 1, 'This final dissertation documents the completed research, literature review, methodology, implementation, results, discussion, conclusions and recommendations for Detecting Phishing Websites Using Machine Learning (2023/2024).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2024-05-04 00:00:00', '2024-05-04 00:00:00'),
(945, 643, 1, 'This research proposal presents the research background, problem statement, research objectives, research questions, proposed methodology and expected outcomes for Web Application Vulnerability Assessment Framework for SMEs (2023/2024).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2023-10-09 00:00:00', '2023-10-09 00:00:00'),
(946, 644, 1, 'This research document presents the literature review, research methodology, implementation progress and relevant findings for Web Application Vulnerability Assessment Framework for SMEs (2023/2024).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2023-12-28 00:00:00', '2023-12-28 00:00:00'),
(947, 645, 1, 'This final dissertation documents the completed research, literature review, methodology, implementation, results, discussion, conclusions and recommendations for Web Application Vulnerability Assessment Framework for SMEs (2023/2024).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2024-05-06 00:00:00', '2024-05-06 00:00:00'),
(948, 646, 1, 'This research proposal presents the research background, problem statement, research objectives, research questions, proposed methodology and expected outcomes for Secure Authentication Model for Web-Based Applications (2023/2024).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2023-10-11 00:00:00', '2023-10-11 00:00:00'),
(949, 647, 1, 'This research document presents the literature review, research methodology, implementation progress and relevant findings for Secure Authentication Model for Web-Based Applications (2023/2024).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2023-12-30 00:00:00', '2023-12-30 00:00:00'),
(950, 648, 1, 'This final dissertation documents the completed research, literature review, methodology, implementation, results, discussion, conclusions and recommendations for Secure Authentication Model for Web-Based Applications (2023/2024).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2024-05-08 00:00:00', '2024-05-08 00:00:00'),
(951, 649, 1, 'This research proposal presents the research background, problem statement, research objectives, research questions, proposed methodology and expected outcomes for Adoption of Digital Learning Platforms in Sri Lankan Universities (2023/2024).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2023-10-13 00:00:00', '2023-10-13 00:00:00'),
(952, 650, 1, 'This research document presents the literature review, research methodology, implementation progress and relevant findings for Adoption of Digital Learning Platforms in Sri Lankan Universities (2023/2024).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2024-01-01 00:00:00', '2024-01-01 00:00:00'),
(953, 651, 1, 'This final dissertation documents the completed research, literature review, methodology, implementation, results, discussion, conclusions and recommendations for Adoption of Digital Learning Platforms in Sri Lankan Universities (2023/2024).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2024-05-10 00:00:00', '2024-05-10 00:00:00'),
(954, 652, 1, 'This research proposal presents the research background, problem statement, research objectives, research questions, proposed methodology and expected outcomes for Factors Affecting Adoption of Mobile Banking Applications (2023/2024).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 1, '2023-10-15 00:00:00', '2023-10-15 00:00:00'),
(955, 653, 1, 'This research document presents the literature review, research methodology, implementation progress and relevant findings for Factors Affecting Adoption of Mobile Banking Applications (2023/2024).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 1, '2024-01-03 00:00:00', '2024-01-03 00:00:00'),
(956, 654, 1, 'This final dissertation documents the completed research, literature review, methodology, implementation, results, discussion, conclusions and recommendations for Factors Affecting Adoption of Mobile Banking Applications (2023/2024).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 1, '2024-05-12 00:00:00', '2024-05-12 00:00:00'),
(957, 655, 1, 'This research proposal presents the research background, problem statement, research objectives, research questions, proposed methodology and expected outcomes for Information System for Managing University Research Projects (2023/2024).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2023-10-17 00:00:00', '2023-10-17 00:00:00'),
(958, 656, 1, 'This research document presents the literature review, research methodology, implementation progress and relevant findings for Information System for Managing University Research Projects (2023/2024).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2024-01-05 00:00:00', '2024-01-05 00:00:00'),
(959, 657, 1, 'This final dissertation documents the completed research, literature review, methodology, implementation, results, discussion, conclusions and recommendations for Information System for Managing University Research Projects (2023/2024).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2024-05-14 00:00:00', '2024-05-14 00:00:00'),
(960, 658, 1, 'This research proposal presents the research background, problem statement, research objectives, research questions, proposed methodology and expected outcomes for Cloud-Based Backup and Disaster Recovery for SMEs (2023/2024).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2023-10-19 00:00:00', '2023-10-19 00:00:00'),
(961, 659, 1, 'This research document presents the literature review, research methodology, implementation progress and relevant findings for Cloud-Based Backup and Disaster Recovery for SMEs (2023/2024).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2024-01-07 00:00:00', '2024-01-07 00:00:00'),
(962, 660, 1, 'This final dissertation documents the completed research, literature review, methodology, implementation, results, discussion, conclusions and recommendations for Cloud-Based Backup and Disaster Recovery for SMEs (2023/2024).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2024-05-16 00:00:00', '2024-05-16 00:00:00'),
(963, 661, 1, 'This research proposal presents the research background, problem statement, research objectives, research questions, proposed methodology and expected outcomes for Performance Evaluation of Containerised Web Applications (2023/2024).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2023-10-21 00:00:00', '2023-10-21 00:00:00'),
(964, 662, 1, 'This research document presents the literature review, research methodology, implementation progress and relevant findings for Performance Evaluation of Containerised Web Applications (2023/2024).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2024-01-09 00:00:00', '2024-01-09 00:00:00'),
(965, 663, 1, 'This research proposal presents the research background, problem statement, research objectives, research questions, proposed methodology and expected outcomes for Network Traffic Anomaly Detection for Enterprise Networks (2023/2024).', 'Initial version submitted for supervisor review. Revisions requested.', NULL, NULL, NULL, 0, '2023-10-23 00:00:00', '2023-10-23 00:00:00'),
(966, 664, 1, 'This research proposal presents the research background, problem statement, research objectives, research questions, proposed methodology and expected outcomes for Predicting Student Performance Using Machine Learning (2024/2025).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 1, '2024-09-23 00:00:00', '2024-09-23 00:00:00'),
(967, 665, 1, 'This research document presents the literature review, research methodology, implementation progress and relevant findings for Predicting Student Performance Using Machine Learning (2024/2025).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 1, '2024-12-12 00:00:00', '2024-12-12 00:00:00'),
(968, 666, 1, 'This final dissertation documents the completed research, literature review, methodology, implementation, results, discussion, conclusions and recommendations for Predicting Student Performance Using Machine Learning (2024/2025).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 1, '2025-04-21 00:00:00', '2025-04-21 00:00:00'),
(969, 667, 1, 'This research proposal presents the research background, problem statement, research objectives, research questions, proposed methodology and expected outcomes for Sinhala News Classification Using Transformer Models (2024/2025).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2024-09-25 00:00:00', '2024-09-25 00:00:00'),
(970, 668, 1, 'This research document presents the literature review, research methodology, implementation progress and relevant findings for Sinhala News Classification Using Transformer Models (2024/2025).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2024-12-14 00:00:00', '2024-12-14 00:00:00'),
(971, 669, 1, 'This final dissertation documents the completed research, literature review, methodology, implementation, results, discussion, conclusions and recommendations for Sinhala News Classification Using Transformer Models (2024/2025).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2025-04-23 00:00:00', '2025-04-23 00:00:00'),
(972, 670, 1, 'This research proposal presents the research background, problem statement, research objectives, research questions, proposed methodology and expected outcomes for Early Detection of Student Dropout Risk Using Learning Analytics (2024/2025).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2024-09-27 00:00:00', '2024-09-27 00:00:00'),
(973, 671, 1, 'This research document presents the literature review, research methodology, implementation progress and relevant findings for Early Detection of Student Dropout Risk Using Learning Analytics (2024/2025).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2024-12-16 00:00:00', '2024-12-16 00:00:00'),
(974, 672, 1, 'This final dissertation documents the completed research, literature review, methodology, implementation, results, discussion, conclusions and recommendations for Early Detection of Student Dropout Risk Using Learning Analytics (2024/2025).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2025-04-25 00:00:00', '2025-04-25 00:00:00'),
(975, 673, 1, 'This research proposal presents the research background, problem statement, research objectives, research questions, proposed methodology and expected outcomes for Automated Sinhala Text Summarisation Using NLP (2024/2025).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2024-09-29 00:00:00', '2024-09-29 00:00:00'),
(976, 674, 1, 'This research document presents the literature review, research methodology, implementation progress and relevant findings for Automated Sinhala Text Summarisation Using NLP (2024/2025).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2024-12-18 00:00:00', '2024-12-18 00:00:00'),
(977, 675, 1, 'This final dissertation documents the completed research, literature review, methodology, implementation, results, discussion, conclusions and recommendations for Automated Sinhala Text Summarisation Using NLP (2024/2025).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2025-04-27 00:00:00', '2025-04-27 00:00:00'),
(978, 676, 1, 'This research proposal presents the research background, problem statement, research objectives, research questions, proposed methodology and expected outcomes for Automated Testing Framework for Web-Based Information Systems (2024/2025).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2024-10-01 00:00:00', '2024-10-01 00:00:00'),
(979, 677, 1, 'This research document presents the literature review, research methodology, implementation progress and relevant findings for Automated Testing Framework for Web-Based Information Systems (2024/2025).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2024-12-20 00:00:00', '2024-12-20 00:00:00'),
(980, 678, 1, 'This final dissertation documents the completed research, literature review, methodology, implementation, results, discussion, conclusions and recommendations for Automated Testing Framework for Web-Based Information Systems (2024/2025).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2025-04-29 00:00:00', '2025-04-29 00:00:00'),
(981, 679, 1, 'This research proposal presents the research background, problem statement, research objectives, research questions, proposed methodology and expected outcomes for Improving Software Quality Through Static Code Analysis (2024/2025).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 1, '2024-10-03 00:00:00', '2024-10-03 00:00:00'),
(982, 680, 1, 'This research document presents the literature review, research methodology, implementation progress and relevant findings for Improving Software Quality Through Static Code Analysis (2024/2025).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 1, '2024-12-22 00:00:00', '2024-12-22 00:00:00'),
(983, 681, 1, 'This final dissertation documents the completed research, literature review, methodology, implementation, results, discussion, conclusions and recommendations for Improving Software Quality Through Static Code Analysis (2024/2025).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 1, '2025-05-01 00:00:00', '2025-05-01 00:00:00'),
(984, 682, 1, 'This research proposal presents the research background, problem statement, research objectives, research questions, proposed methodology and expected outcomes for Usability Evaluation of University Learning Management Systems (2024/2025).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2024-10-05 00:00:00', '2024-10-05 00:00:00'),
(985, 683, 1, 'This research document presents the literature review, research methodology, implementation progress and relevant findings for Usability Evaluation of University Learning Management Systems (2024/2025).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2024-12-24 00:00:00', '2024-12-24 00:00:00'),
(986, 684, 1, 'This final dissertation documents the completed research, literature review, methodology, implementation, results, discussion, conclusions and recommendations for Usability Evaluation of University Learning Management Systems (2024/2025).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2025-05-03 00:00:00', '2025-05-03 00:00:00'),
(987, 685, 1, 'This research proposal presents the research background, problem statement, research objectives, research questions, proposed methodology and expected outcomes for Detecting Phishing Websites Using Machine Learning (2024/2025).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2024-10-07 00:00:00', '2024-10-07 00:00:00'),
(988, 686, 1, 'This research document presents the literature review, research methodology, implementation progress and relevant findings for Detecting Phishing Websites Using Machine Learning (2024/2025).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2024-12-26 00:00:00', '2024-12-26 00:00:00'),
(989, 687, 1, 'This final dissertation documents the completed research, literature review, methodology, implementation, results, discussion, conclusions and recommendations for Detecting Phishing Websites Using Machine Learning (2024/2025).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2025-05-05 00:00:00', '2025-05-05 00:00:00'),
(990, 688, 1, 'This research proposal presents the research background, problem statement, research objectives, research questions, proposed methodology and expected outcomes for Web Application Vulnerability Assessment Framework for SMEs (2024/2025).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2024-10-09 00:00:00', '2024-10-09 00:00:00'),
(991, 689, 1, 'This research document presents the literature review, research methodology, implementation progress and relevant findings for Web Application Vulnerability Assessment Framework for SMEs (2024/2025).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2024-12-28 00:00:00', '2024-12-28 00:00:00'),
(992, 690, 1, 'This final dissertation documents the completed research, literature review, methodology, implementation, results, discussion, conclusions and recommendations for Web Application Vulnerability Assessment Framework for SMEs (2024/2025).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2025-05-07 00:00:00', '2025-05-07 00:00:00'),
(993, 691, 1, 'This research proposal presents the research background, problem statement, research objectives, research questions, proposed methodology and expected outcomes for Secure Authentication Model for Web-Based Applications (2024/2025).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2024-10-11 00:00:00', '2024-10-11 00:00:00'),
(994, 692, 1, 'This research document presents the literature review, research methodology, implementation progress and relevant findings for Secure Authentication Model for Web-Based Applications (2024/2025).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2024-12-30 00:00:00', '2024-12-30 00:00:00'),
(995, 693, 1, 'This final dissertation documents the completed research, literature review, methodology, implementation, results, discussion, conclusions and recommendations for Secure Authentication Model for Web-Based Applications (2024/2025).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2025-05-09 00:00:00', '2025-05-09 00:00:00'),
(996, 694, 1, 'This research proposal presents the research background, problem statement, research objectives, research questions, proposed methodology and expected outcomes for Adoption of Digital Learning Platforms in Sri Lankan Universities (2024/2025).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 1, '2024-10-13 00:00:00', '2024-10-13 00:00:00'),
(997, 695, 1, 'This research document presents the literature review, research methodology, implementation progress and relevant findings for Adoption of Digital Learning Platforms in Sri Lankan Universities (2024/2025).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 1, '2025-01-01 00:00:00', '2025-01-01 00:00:00'),
(998, 696, 1, 'This final dissertation documents the completed research, literature review, methodology, implementation, results, discussion, conclusions and recommendations for Adoption of Digital Learning Platforms in Sri Lankan Universities (2024/2025).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 1, '2025-05-11 00:00:00', '2025-05-11 00:00:00'),
(999, 697, 1, 'This research proposal presents the research background, problem statement, research objectives, research questions, proposed methodology and expected outcomes for Factors Affecting Adoption of Mobile Banking Applications (2024/2025).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2024-10-15 00:00:00', '2024-10-15 00:00:00'),
(1000, 698, 1, 'This research document presents the literature review, research methodology, implementation progress and relevant findings for Factors Affecting Adoption of Mobile Banking Applications (2024/2025).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2025-01-03 00:00:00', '2025-01-03 00:00:00'),
(1001, 699, 1, 'This final dissertation documents the completed research, literature review, methodology, implementation, results, discussion, conclusions and recommendations for Factors Affecting Adoption of Mobile Banking Applications (2024/2025).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2025-05-13 00:00:00', '2025-05-13 00:00:00'),
(1002, 700, 1, 'This research proposal presents the research background, problem statement, research objectives, research questions, proposed methodology and expected outcomes for Information System for Managing University Research Projects (2024/2025).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2024-10-17 00:00:00', '2024-10-17 00:00:00'),
(1003, 701, 1, 'This research document presents the literature review, research methodology, implementation progress and relevant findings for Information System for Managing University Research Projects (2024/2025).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2025-01-05 00:00:00', '2025-01-05 00:00:00'),
(1004, 702, 1, 'This final dissertation documents the completed research, literature review, methodology, implementation, results, discussion, conclusions and recommendations for Information System for Managing University Research Projects (2024/2025).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2025-05-15 00:00:00', '2025-05-15 00:00:00'),
(1005, 703, 1, 'This research proposal presents the research background, problem statement, research objectives, research questions, proposed methodology and expected outcomes for Cloud-Based Backup and Disaster Recovery for SMEs (2024/2025).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2024-10-19 00:00:00', '2024-10-19 00:00:00'),
(1006, 704, 1, 'This research document presents the literature review, research methodology, implementation progress and relevant findings for Cloud-Based Backup and Disaster Recovery for SMEs (2024/2025).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2025-01-07 00:00:00', '2025-01-07 00:00:00'),
(1007, 705, 1, 'This final dissertation documents the completed research, literature review, methodology, implementation, results, discussion, conclusions and recommendations for Cloud-Based Backup and Disaster Recovery for SMEs (2024/2025).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2025-05-17 00:00:00', '2025-05-17 00:00:00'),
(1008, 706, 1, 'This research proposal presents the research background, problem statement, research objectives, research questions, proposed methodology and expected outcomes for Performance Evaluation of Containerised Web Applications (2024/2025).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2024-10-21 00:00:00', '2024-10-21 00:00:00'),
(1009, 707, 1, 'This research document presents the literature review, research methodology, implementation progress and relevant findings for Performance Evaluation of Containerised Web Applications (2024/2025).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2025-01-09 00:00:00', '2025-01-09 00:00:00'),
(1010, 708, 1, 'This research proposal presents the research background, problem statement, research objectives, research questions, proposed methodology and expected outcomes for Network Traffic Anomaly Detection for Enterprise Networks (2024/2025).', 'Initial version submitted for supervisor review. Revisions requested.', NULL, NULL, NULL, 1, '2024-10-23 00:00:00', '2024-10-23 00:00:00'),
(1011, 709, 1, 'This research proposal presents the research background, problem statement, research objectives, research questions, proposed methodology and expected outcomes for Predicting Student Performance Using Machine Learning (2025/2026).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2025-09-23 00:00:00', '2025-09-23 00:00:00'),
(1012, 710, 1, 'This research document presents the literature review, research methodology, implementation progress and relevant findings for Predicting Student Performance Using Machine Learning (2025/2026).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2025-12-12 00:00:00', '2025-12-12 00:00:00'),
(1013, 711, 1, 'This final dissertation documents the completed research, literature review, methodology, implementation, results, discussion, conclusions and recommendations for Predicting Student Performance Using Machine Learning (2025/2026).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2026-04-21 00:00:00', '2026-04-21 00:00:00'),
(1014, 712, 1, 'This research proposal presents the research background, problem statement, research objectives, research questions, proposed methodology and expected outcomes for Sinhala News Classification Using Transformer Models (2025/2026).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2025-09-25 00:00:00', '2025-09-25 00:00:00'),
(1015, 713, 1, 'This research document presents the literature review, research methodology, implementation progress and relevant findings for Sinhala News Classification Using Transformer Models (2025/2026).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2025-12-14 00:00:00', '2025-12-14 00:00:00'),
(1016, 714, 1, 'This final dissertation documents the completed research, literature review, methodology, implementation, results, discussion, conclusions and recommendations for Sinhala News Classification Using Transformer Models (2025/2026).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2026-04-23 00:00:00', '2026-04-23 00:00:00'),
(1017, 715, 1, 'This research proposal presents the research background, problem statement, research objectives, research questions, proposed methodology and expected outcomes for Early Detection of Student Dropout Risk Using Learning Analytics (2025/2026).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2025-09-27 00:00:00', '2025-09-27 00:00:00'),
(1018, 716, 1, 'This research document presents the literature review, research methodology, implementation progress and relevant findings for Early Detection of Student Dropout Risk Using Learning Analytics (2025/2026).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2025-12-16 00:00:00', '2025-12-16 00:00:00'),
(1019, 717, 1, 'This final dissertation documents the completed research, literature review, methodology, implementation, results, discussion, conclusions and recommendations for Early Detection of Student Dropout Risk Using Learning Analytics (2025/2026).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2026-04-25 00:00:00', '2026-04-25 00:00:00'),
(1020, 718, 1, 'This research proposal presents the research background, problem statement, research objectives, research questions, proposed methodology and expected outcomes for Automated Sinhala Text Summarisation Using NLP (2025/2026).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2025-09-29 00:00:00', '2025-09-29 00:00:00'),
(1021, 719, 1, 'This research document presents the literature review, research methodology, implementation progress and relevant findings for Automated Sinhala Text Summarisation Using NLP (2025/2026).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2025-12-18 00:00:00', '2025-12-18 00:00:00'),
(1022, 720, 1, 'This final dissertation documents the completed research, literature review, methodology, implementation, results, discussion, conclusions and recommendations for Automated Sinhala Text Summarisation Using NLP (2025/2026).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2026-04-27 00:00:00', '2026-04-27 00:00:00'),
(1023, 721, 1, 'This research proposal presents the research background, problem statement, research objectives, research questions, proposed methodology and expected outcomes for Automated Testing Framework for Web-Based Information Systems (2025/2026).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 1, '2025-10-01 00:00:00', '2025-10-01 00:00:00'),
(1024, 722, 1, 'This research document presents the literature review, research methodology, implementation progress and relevant findings for Automated Testing Framework for Web-Based Information Systems (2025/2026).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 1, '2025-12-20 00:00:00', '2025-12-20 00:00:00'),
(1025, 723, 1, 'This final dissertation documents the completed research, literature review, methodology, implementation, results, discussion, conclusions and recommendations for Automated Testing Framework for Web-Based Information Systems (2025/2026).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 1, '2026-04-29 00:00:00', '2026-04-29 00:00:00'),
(1026, 724, 1, 'This research proposal presents the research background, problem statement, research objectives, research questions, proposed methodology and expected outcomes for Improving Software Quality Through Static Code Analysis (2025/2026).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2025-10-03 00:00:00', '2025-10-03 00:00:00'),
(1027, 725, 1, 'This research document presents the literature review, research methodology, implementation progress and relevant findings for Improving Software Quality Through Static Code Analysis (2025/2026).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2025-12-22 00:00:00', '2025-12-22 00:00:00'),
(1028, 726, 1, 'This final dissertation documents the completed research, literature review, methodology, implementation, results, discussion, conclusions and recommendations for Improving Software Quality Through Static Code Analysis (2025/2026).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2026-05-01 00:00:00', '2026-05-01 00:00:00'),
(1029, 727, 1, 'This research proposal presents the research background, problem statement, research objectives, research questions, proposed methodology and expected outcomes for Usability Evaluation of University Learning Management Systems (2025/2026).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2025-10-05 00:00:00', '2025-10-05 00:00:00'),
(1030, 728, 1, 'This research document presents the literature review, research methodology, implementation progress and relevant findings for Usability Evaluation of University Learning Management Systems (2025/2026).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2025-12-24 00:00:00', '2025-12-24 00:00:00'),
(1031, 729, 1, 'This final dissertation documents the completed research, literature review, methodology, implementation, results, discussion, conclusions and recommendations for Usability Evaluation of University Learning Management Systems (2025/2026).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2026-05-03 00:00:00', '2026-05-03 00:00:00'),
(1032, 730, 1, 'This research proposal presents the research background, problem statement, research objectives, research questions, proposed methodology and expected outcomes for Detecting Phishing Websites Using Machine Learning (2025/2026).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2025-10-07 00:00:00', '2025-10-07 00:00:00'),
(1033, 731, 1, 'This research document presents the literature review, research methodology, implementation progress and relevant findings for Detecting Phishing Websites Using Machine Learning (2025/2026).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2025-12-26 00:00:00', '2025-12-26 00:00:00'),
(1034, 732, 1, 'This final dissertation documents the completed research, literature review, methodology, implementation, results, discussion, conclusions and recommendations for Detecting Phishing Websites Using Machine Learning (2025/2026).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2026-05-05 00:00:00', '2026-05-05 00:00:00'),
(1035, 733, 1, 'This research proposal presents the research background, problem statement, research objectives, research questions, proposed methodology and expected outcomes for Web Application Vulnerability Assessment Framework for SMEs (2025/2026).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2025-10-09 00:00:00', '2025-10-09 00:00:00');
INSERT INTO `submission_versions` (`version_id`, `submission_id`, `version_no`, `summary`, `change_notes`, `file_path`, `original_filename`, `file_size`, `is_late`, `created_at`, `submitted_at`) VALUES
(1036, 734, 1, 'This research document presents the literature review, research methodology, implementation progress and relevant findings for Web Application Vulnerability Assessment Framework for SMEs (2025/2026).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2025-12-28 00:00:00', '2025-12-28 00:00:00'),
(1037, 735, 1, 'This final dissertation documents the completed research, literature review, methodology, implementation, results, discussion, conclusions and recommendations for Web Application Vulnerability Assessment Framework for SMEs (2025/2026).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2026-05-07 00:00:00', '2026-05-07 00:00:00'),
(1038, 736, 1, 'This research proposal presents the research background, problem statement, research objectives, research questions, proposed methodology and expected outcomes for Secure Authentication Model for Web-Based Applications (2025/2026).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 1, '2025-10-11 00:00:00', '2025-10-11 00:00:00'),
(1039, 737, 1, 'This research document presents the literature review, research methodology, implementation progress and relevant findings for Secure Authentication Model for Web-Based Applications (2025/2026).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 1, '2025-12-30 00:00:00', '2025-12-30 00:00:00'),
(1040, 738, 1, 'This final dissertation documents the completed research, literature review, methodology, implementation, results, discussion, conclusions and recommendations for Secure Authentication Model for Web-Based Applications (2025/2026).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 1, '2026-05-09 00:00:00', '2026-05-09 00:00:00'),
(1041, 739, 1, 'This research proposal presents the research background, problem statement, research objectives, research questions, proposed methodology and expected outcomes for Adoption of Digital Learning Platforms in Sri Lankan Universities (2025/2026).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2025-10-13 00:00:00', '2025-10-13 00:00:00'),
(1042, 740, 1, 'This research document presents the literature review, research methodology, implementation progress and relevant findings for Adoption of Digital Learning Platforms in Sri Lankan Universities (2025/2026).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2026-01-01 00:00:00', '2026-01-01 00:00:00'),
(1043, 741, 1, 'This final dissertation documents the completed research, literature review, methodology, implementation, results, discussion, conclusions and recommendations for Adoption of Digital Learning Platforms in Sri Lankan Universities (2025/2026).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2026-05-11 00:00:00', '2026-05-11 00:00:00'),
(1044, 742, 1, 'This research proposal presents the research background, problem statement, research objectives, research questions, proposed methodology and expected outcomes for Factors Affecting Adoption of Mobile Banking Applications (2025/2026).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2025-10-15 00:00:00', '2025-10-15 00:00:00'),
(1045, 743, 1, 'This research document presents the literature review, research methodology, implementation progress and relevant findings for Factors Affecting Adoption of Mobile Banking Applications (2025/2026).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2026-01-03 00:00:00', '2026-01-03 00:00:00'),
(1046, 744, 1, 'This final dissertation documents the completed research, literature review, methodology, implementation, results, discussion, conclusions and recommendations for Factors Affecting Adoption of Mobile Banking Applications (2025/2026).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2026-05-13 00:00:00', '2026-05-13 00:00:00'),
(1047, 745, 1, 'This research proposal presents the research background, problem statement, research objectives, research questions, proposed methodology and expected outcomes for Information System for Managing University Research Projects (2025/2026).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2025-10-17 00:00:00', '2025-10-17 00:00:00'),
(1048, 746, 1, 'This research document presents the literature review, research methodology, implementation progress and relevant findings for Information System for Managing University Research Projects (2025/2026).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2026-01-05 00:00:00', '2026-01-05 00:00:00'),
(1049, 747, 1, 'This final dissertation documents the completed research, literature review, methodology, implementation, results, discussion, conclusions and recommendations for Information System for Managing University Research Projects (2025/2026).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2026-05-15 00:00:00', '2026-05-15 00:00:00'),
(1050, 748, 1, 'This research proposal presents the research background, problem statement, research objectives, research questions, proposed methodology and expected outcomes for Cloud-Based Backup and Disaster Recovery for SMEs (2025/2026).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2025-10-19 00:00:00', '2025-10-19 00:00:00'),
(1051, 749, 1, 'This research document presents the literature review, research methodology, implementation progress and relevant findings for Cloud-Based Backup and Disaster Recovery for SMEs (2025/2026).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2026-01-07 00:00:00', '2026-01-07 00:00:00'),
(1052, 750, 1, 'This final dissertation documents the completed research, literature review, methodology, implementation, results, discussion, conclusions and recommendations for Cloud-Based Backup and Disaster Recovery for SMEs (2025/2026).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 0, '2026-05-17 00:00:00', '2026-05-17 00:00:00'),
(1053, 751, 1, 'This research proposal presents the research background, problem statement, research objectives, research questions, proposed methodology and expected outcomes for Performance Evaluation of Containerised Web Applications (2025/2026).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 1, '2025-10-21 00:00:00', '2025-10-21 00:00:00'),
(1054, 752, 1, 'This research document presents the literature review, research methodology, implementation progress and relevant findings for Performance Evaluation of Containerised Web Applications (2025/2026).', 'Initial document version submitted for academic review.', NULL, NULL, NULL, 1, '2026-01-09 00:00:00', '2026-01-09 00:00:00'),
(1055, 753, 1, 'This research proposal presents the research background, problem statement, research objectives, research questions, proposed methodology and expected outcomes for Network Traffic Anomaly Detection for Enterprise Networks (2025/2026).', 'Initial version submitted for supervisor review. Revisions requested.', NULL, NULL, NULL, 0, '2025-10-23 00:00:00', '2025-10-23 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `supervisor_invitations`
--

CREATE TABLE `supervisor_invitations` (
  `invitation_id` int(10) UNSIGNED NOT NULL,
  `project_id` int(10) UNSIGNED NOT NULL,
  `supervisor_id` int(10) UNSIGNED NOT NULL,
  `message` varchar(1000) DEFAULT NULL,
  `status` enum('PENDING','ACCEPTED','REJECTED') NOT NULL DEFAULT 'PENDING',
  `response_comment` varchar(1000) DEFAULT NULL,
  `sent_at` datetime NOT NULL DEFAULT current_timestamp(),
  `responded_at` datetime DEFAULT NULL,
  `pending_project` int(10) UNSIGNED GENERATED ALWAYS AS (if(`status` = 'PENDING',`project_id`,NULL)) STORED
) ;

--
-- Dumping data for table `supervisor_invitations`
--

INSERT INTO `supervisor_invitations` (`invitation_id`, `project_id`, `supervisor_id`, `message`, `status`, `response_comment`, `sent_at`, `responded_at`) VALUES
(1, 1, 3, 'We discussed this topic on 2 October.', 'REJECTED', 'The topic is outside my research area.', '2026-10-03 09:10:00', '2026-10-05 14:20:00'),
(2, 1, 2, 'We discussed this topic on 6 October.', 'ACCEPTED', 'Happy to supervise.', '2026-10-06 10:00:00', '2026-10-07 08:45:00'),
(3, 2, 4, 'I would like to work on fake review detection.', 'ACCEPTED', NULL, '2026-10-29 16:04:31', '2026-11-20 11:50:13');

-- --------------------------------------------------------

--
-- Table structure for table `supervisor_period_profiles`
--

CREATE TABLE `supervisor_period_profiles` (
  `period_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `education` text DEFAULT NULL,
  `research_interests` varchar(500) DEFAULT NULL,
  `supervision_conditions` text DEFAULT NULL,
  `google_scholar` varchar(255) DEFAULT NULL,
  `research_gate` varchar(255) DEFAULT NULL,
  `orcid` varchar(255) DEFAULT NULL,
  `linkedin` varchar(255) DEFAULT NULL,
  `max_slots` int(10) UNSIGNED NOT NULL DEFAULT 5,
  `is_confirmed` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `supervisor_period_profiles`
--

INSERT INTO `supervisor_period_profiles` (`period_id`, `user_id`, `education`, `research_interests`, `supervision_conditions`, `google_scholar`, `research_gate`, `orcid`, `linkedin`, `max_slots`, `is_confirmed`, `created_at`, `updated_at`) VALUES
(1, 2, 'PhD in Computer Science, University of Moratuwa (2015); BSc (Hons) in Computer Science, University of Colombo (2010)', 'Natural Language Processing, Low-Resource Language Processing, Text Mining', 'Can supervise up to 2 projects. Prefers language technology research.', '', '', '', '', 2, 1, '2026-12-03 17:17:30', '2026-12-03 17:22:41'),
(1, 3, 'PhD in Computer Science, Nanyang Technological University (2008)', 'Internet of Things, Embedded Systems, Wireless Sensor Networks', 'Can supervise up to 5 projects. Prefers hardware and software integrated research.', NULL, NULL, NULL, NULL, 5, 1, '2026-12-03 17:17:30', '2026-12-03 17:22:41'),
(1, 4, 'PhD in Information Systems, University of Melbourne (2017); MSc in Information Technology, University of Colombo (2012)', 'Human-Computer Interaction, Educational Data Mining, User Experience', 'Can supervise up to 5 projects. Prefers user-centred research and evaluation.', NULL, NULL, NULL, NULL, 5, 1, '2026-12-03 17:17:30', '2026-12-03 17:22:41'),
(1, 544, NULL, 'Artificial Intelligence, Machine Learning, Natural Language Processing', 'Can supervise up to 4 projects. Prefers AI research with measurable outcomes.', NULL, NULL, NULL, NULL, 4, 1, '2026-12-03 17:17:30', '2026-12-03 17:22:41'),
(1, 545, NULL, 'Software Engineering, Web Applications, Mobile Computing', 'Can supervise up to 5 projects. Requires fortnightly progress updates.', NULL, NULL, NULL, NULL, 5, 1, '2026-12-03 17:17:30', '2026-12-03 17:22:41'),
(1, 546, NULL, 'Data Science, Predictive Modelling, Business Intelligence', 'Can supervise up to 4 projects. Prefers data-oriented research.', NULL, NULL, NULL, NULL, 4, 1, '2026-12-03 17:17:30', '2026-12-03 17:22:41'),
(1, 547, NULL, 'Cybersecurity, Network Security, Information Assurance', 'Can supervise up to 5 projects. Requires a defined security methodology.', NULL, NULL, NULL, NULL, 5, 1, '2026-12-03 17:17:30', '2026-12-03 17:22:41'),
(1, 548, NULL, 'Cloud Computing, Distributed Systems, Internet of Things', 'Can supervise up to 4 projects. Prefers practical implementations.', NULL, NULL, NULL, NULL, 4, 1, '2026-12-03 17:17:30', '2026-12-03 17:22:41'),
(5, 544, NULL, 'Artificial Intelligence, Responsible AI, Machine Learning', 'Can supervise up to 5 projects. Prefers research with practical evaluation.', NULL, NULL, NULL, NULL, 5, 1, '2026-12-03 17:17:30', '2026-12-03 17:22:41'),
(5, 545, NULL, 'Software Engineering, DevOps, Software Quality Assurance', 'Can supervise up to 5 projects. Requires regular progress meetings.', NULL, NULL, NULL, NULL, 5, 1, '2026-12-03 17:17:30', '2026-12-03 17:22:41'),
(5, 546, NULL, 'Data Engineering, Big Data Analytics, Predictive Modelling', 'Can supervise up to 5 projects. Prefers data-driven research.', NULL, NULL, NULL, NULL, 5, 1, '2026-12-03 17:17:30', '2026-12-03 17:22:41'),
(5, 547, NULL, 'Cybersecurity, Digital Forensics, Privacy and Data Protection', 'Can supervise up to 5 projects. Requires a clear security methodology.', NULL, NULL, NULL, NULL, 5, 1, '2026-12-03 17:17:30', '2026-12-03 17:22:41'),
(5, 548, NULL, 'Cloud Architecture, Edge Computing, Distributed Systems', 'Can supervise up to 5 projects. Prefers practical implementations.', NULL, NULL, NULL, NULL, 5, 1, '2026-12-03 17:17:30', '2026-12-03 17:22:41'),
(6, 544, NULL, 'Artificial Intelligence, Machine Learning, Natural Language Processing', 'Can supervise up to 5 undergraduate research projects. Prefers AI-related research.', NULL, NULL, NULL, NULL, 5, 1, '2026-12-03 17:17:30', '2026-12-03 17:22:41'),
(6, 545, NULL, 'Software Engineering, Web Development, Mobile Application Development', 'Can supervise up to 5 projects. Requires regular progress meetings.', NULL, NULL, NULL, NULL, 5, 1, '2026-12-03 17:17:30', '2026-12-03 17:22:41'),
(6, 546, NULL, 'Data Science, Big Data Analytics, Business Intelligence', 'Can supervise up to 5 projects. Prefers data-driven research.', NULL, NULL, NULL, NULL, 5, 1, '2026-12-03 17:17:30', '2026-12-03 17:22:41'),
(6, 547, NULL, 'Cybersecurity, Network Security, Digital Forensics', 'Can supervise up to 5 projects. Requires clear research objectives.', NULL, NULL, NULL, NULL, 5, 1, '2026-12-03 17:17:30', '2026-12-03 17:22:41'),
(6, 548, NULL, 'Cloud Computing, Distributed Systems, Internet of Things', 'Can supervise up to 5 projects. Prefers practical implementations.', NULL, NULL, NULL, NULL, 5, 1, '2026-12-03 17:17:30', '2026-12-03 17:22:41'),
(7, 544, NULL, 'Machine Learning, Computer Vision, Deep Learning', 'Can supervise up to 5 projects. Prefers projects with practical evaluation.', NULL, NULL, NULL, NULL, 5, 1, '2026-12-03 17:17:30', '2026-12-03 17:22:41'),
(7, 545, NULL, 'Software Architecture, Agile Development, Software Testing', 'Can supervise up to 5 projects. Requires regular progress meetings.', NULL, NULL, NULL, NULL, 5, 1, '2026-12-03 17:17:30', '2026-12-03 17:22:41'),
(7, 546, NULL, 'Data Mining, Predictive Analytics, Database Systems', 'Can supervise up to 5 projects. Prefers research supported by datasets.', NULL, NULL, NULL, NULL, 5, 1, '2026-12-03 17:17:30', '2026-12-03 17:22:41'),
(7, 547, NULL, 'Information Security, Ethical Hacking, Digital Forensics', 'Can supervise up to 5 projects. Requires clear security research scope.', NULL, NULL, NULL, NULL, 5, 1, '2026-12-03 17:17:30', '2026-12-03 17:22:41'),
(7, 548, NULL, 'Cloud Infrastructure, Virtualization, Distributed Computing', 'Can supervise up to 5 projects. Prefers practical implementations.', NULL, NULL, NULL, NULL, 5, 1, '2026-12-03 17:17:30', '2026-12-03 17:22:41'),
(8, 544, NULL, 'Natural Language Processing, Generative AI, Machine Learning', 'Can supervise up to 5 projects. Prefers AI-based research.', NULL, NULL, NULL, NULL, 5, 1, '2026-12-03 17:17:30', '2026-12-03 17:22:41'),
(8, 545, NULL, 'Web Technologies, Mobile Computing, Human-Computer Interaction', 'Can supervise up to 5 projects. Requires regular progress meetings.', NULL, NULL, NULL, NULL, 5, 1, '2026-12-03 17:17:30', '2026-12-03 17:22:41'),
(8, 546, NULL, 'Big Data, Data Visualization, Business Analytics', 'Can supervise up to 5 projects. Prefers evidence-based research.', NULL, NULL, NULL, NULL, 5, 1, '2026-12-03 17:17:30', '2026-12-03 17:22:41'),
(8, 547, NULL, 'Cybersecurity, Cloud Security, Privacy Engineering', 'Can supervise up to 5 projects. Requires a clear security methodology.', NULL, NULL, NULL, NULL, 5, 1, '2026-12-03 17:17:30', '2026-12-03 17:22:41'),
(8, 548, NULL, 'Internet of Things, Edge Computing, Smart Systems', 'Can supervise up to 5 projects. Prefers prototype-based research.', NULL, NULL, NULL, NULL, 5, 1, '2026-12-03 17:17:30', '2026-12-03 17:22:41');

-- --------------------------------------------------------

--
-- Table structure for table `supervisor_profiles`
--

CREATE TABLE `supervisor_profiles` (
  `user_id` int(10) UNSIGNED NOT NULL,
  `education` text DEFAULT NULL,
  `research_interests` varchar(500) DEFAULT NULL,
  `supervision_conditions` text DEFAULT NULL,
  `google_scholar` varchar(255) DEFAULT NULL,
  `research_gate` varchar(255) DEFAULT NULL,
  `orcid` varchar(255) DEFAULT NULL,
  `linkedin` varchar(255) DEFAULT NULL,
  `max_slots` int(10) UNSIGNED NOT NULL DEFAULT 5
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `supervisor_profiles`
--

INSERT INTO `supervisor_profiles` (`user_id`, `education`, `research_interests`, `supervision_conditions`, `google_scholar`, `research_gate`, `orcid`, `linkedin`, `max_slots`) VALUES
(2, 'PhD in Computer Science, University of Moratuwa (2015); BSc (Hons) in Computer Science, University of Colombo (2010)', 'Natural Language Processing, Low-Resource Languages, Machine Learning, Computer Vision.', 'Student must be registered for the current research period.\r\nStudent must have completed all prerequisite modules.\r\nStudent must have above 3.5GPA.', '', '', '', '', 2),
(3, 'PhD in Computer Science, Nanyang Technological University (2008)', 'Internet of Things (IoT), Embedded Systems, Wireless Sensor Networks.', 'Student must have a strong background in C/C++.', NULL, NULL, NULL, NULL, 5),
(4, 'PhD in Information Systems, University of Melbourne (2017); MSc in Information Technology, University of Colombo (2012)', 'Human-Computer Interaction, Educational Data Mining, E-Learning Systems.', 'Student must be registered for the current research period.', NULL, NULL, NULL, NULL, 5),
(544, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5),
(545, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5),
(546, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5),
(547, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5),
(548, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(10) UNSIGNED NOT NULL,
  `full_name` varchar(120) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('STUDENT','SUPERVISOR','COORDINATOR') NOT NULL,
  `registration_no` varchar(20) NOT NULL,
  `department` varchar(120) NOT NULL,
  `is_eligible` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `full_name`, `email`, `password_hash`, `role`, `registration_no`, `department`, `is_eligible`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Dr. Malini Senaratne', 'coordinator@rpms.local', '$2y$10$vqwtJqNl9kmLKm/gXwHsGu8z8KT7PKBaijjKbCU0mvm9Jf./P8qFa', 'COORDINATOR', 'STF-001', 'Computer Science', 0, 1, '2026-10-29 16:04:28', '2026-11-18 16:56:35'),
(2, 'Dr. Ruwan Jayasinghe', 'r.jayasinghe@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'SUPERVISOR', 'STF-014', 'Computer Science', 0, 1, '2026-10-29 16:04:28', '2026-10-29 16:04:28'),
(3, 'Prof. Anura Gunasekara', 'a.gunasekara@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'SUPERVISOR', 'STF-007', 'Information Systems', 0, 1, '2026-10-29 16:04:28', '2026-10-29 16:04:28'),
(4, 'Dr. Dilani Wickramasinghe', 'd.wickramasinghe@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'SUPERVISOR', 'STF-021', 'Computer Science', 0, 1, '2026-10-29 16:04:28', '2026-10-29 16:04:28'),
(5, 'Nimali Perera', 'nimali.perera@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2023CS041', 'Computer Science', 1, 1, '2026-10-29 16:04:28', '2026-10-29 16:04:28'),
(6, 'Kasun Bandara', 'kasun.bandara@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2023CS017', 'Computer Science', 1, 1, '2026-10-29 16:04:28', '2026-11-17 13:03:22'),
(7, 'Tharushi Fernando', 'tharushi.fernando@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2023IS009', 'Information Systems', 1, 1, '2026-10-29 16:04:28', '2026-10-29 16:04:28'),
(8, 'Sahan Wijesekara', 'sahan.w@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2023CS052', 'Computer Science', 0, 1, '2026-10-29 16:04:28', '2026-10-29 16:04:28'),
(9, 'Amal Perera', 'amal.perera@rpms.local', '$2y$10$.f1uY1Wrk6Mjg50Ox1nM3O7O.nwbxoxnGOmIkPShf2sFXy1q8hCSC', 'STUDENT', '2023CS999', 'Computer Science', 1, 1, '2026-11-17 12:41:06', '2026-11-17 12:41:06'),
(417, 'Anushka Silva', 'student.2026.20@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2026IS120', 'Information Systems', 0, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(418, 'Gayan Wijeratne', 'student.2026.19@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2026CS119', 'Computer Science', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(419, 'Rashmi Dias', 'student.2026.18@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2026IS118', 'Information Systems', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(420, 'Chathura Peris', 'student.2026.17@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2026CS117', 'Computer Science', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(421, 'Piumi Senaratne', 'student.2026.16@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2026IS116', 'Information Systems', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(422, 'Malith Bandara', 'student.2026.15@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2026CS115', 'Computer Science', 0, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(423, 'Ishara Jayawardena', 'student.2026.14@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2026IS114', 'Information Systems', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(424, 'Sahan Fernando', 'student.2026.13@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2026CS113', 'Computer Science', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(425, 'Hiruni Wijesinghe', 'student.2026.12@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2026IS112', 'Information Systems', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(426, 'Thilina Madushanka', 'student.2026.11@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2026CS111', 'Computer Science', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(427, 'Dinithi Silva', 'student.2026.10@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2026IS110', 'Information Systems', 0, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(428, 'Pasindu Perera', 'student.2026.09@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2026CS109', 'Computer Science', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(429, 'Nethmi Gunasekara', 'student.2026.08@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2026IS108', 'Information Systems', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(430, 'Ravindu Jayasinghe', 'student.2026.07@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2026CS107', 'Computer Science', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(431, 'Amashi Senanayake', 'student.2026.06@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2026IS106', 'Information Systems', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(432, 'Kavindu Wijeratne', 'student.2026.05@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2026CS105', 'Computer Science', 0, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(433, 'Sachini Bandara', 'student.2026.04@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2026IS104', 'Information Systems', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(434, 'Naveen Fernando', 'student.2026.03@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2026CS103', 'Computer Science', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(435, 'Tharushi Perera', 'student.2026.02@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2026IS102', 'Information Systems', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(436, 'Dinethka Silva', 'student.2026.01@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2026CS101', 'Computer Science', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(437, 'Tharuka Fernando', 'student.2027.20@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2027IS120', 'Information Systems', 0, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(438, 'Imesha Bandara', 'student.2027.19@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2027CS119', 'Computer Science', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(439, 'Vihanga Jayawardena', 'student.2027.18@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2027IS118', 'Information Systems', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(440, 'Sithumi Perera', 'student.2027.17@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2027CS117', 'Computer Science', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(441, 'Praveen Dias', 'student.2027.16@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2027IS116', 'Information Systems', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(442, 'Mihiri Silva', 'student.2027.15@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2027CS115', 'Computer Science', 0, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(443, 'Akila Wijeratne', 'student.2027.14@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2027IS114', 'Information Systems', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(444, 'Yasara Fernando', 'student.2027.13@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2027CS113', 'Computer Science', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(445, 'Kusal Perera', 'student.2027.12@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2027IS112', 'Information Systems', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(446, 'Madhavi Bandara', 'student.2027.11@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2027CS111', 'Computer Science', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(447, 'Nipun Jayasinghe', 'student.2027.10@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2027IS110', 'Information Systems', 0, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(448, 'Sewwandi Silva', 'student.2027.09@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2027CS109', 'Computer Science', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(449, 'Chamara Fernando', 'student.2027.08@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2027IS108', 'Information Systems', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(450, 'Bhagya Perera', 'student.2027.07@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2027CS107', 'Computer Science', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(451, 'Ashen Wijesinghe', 'student.2027.06@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2027IS106', 'Information Systems', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(452, 'Nadeesha Jayawardena', 'student.2027.05@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2027CS105', 'Computer Science', 0, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(453, 'Ruwan Bandara', 'student.2027.04@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2027IS104', 'Information Systems', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(454, 'Maneesha Silva', 'student.2027.03@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2027CS103', 'Computer Science', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(455, 'Dulshan Fernando', 'student.2027.02@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2027IS102', 'Information Systems', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(456, 'Kavisha Perera', 'student.2027.01@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2027CS101', 'Computer Science', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(457, 'Gayan Maduranga', 'student.2023.20@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2023IS120', 'Information Systems', 0, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(458, 'Anushka Peris', 'student.2023.19@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2023CS119', 'Computer Science', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(459, 'Chathura Bandara', 'student.2023.18@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2023IS118', 'Information Systems', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(460, 'Rashmi Wijeratne', 'student.2023.17@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2023CS117', 'Computer Science', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(461, 'Sewwandi Herath', 'student.2023.16@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2023IS116', 'Information Systems', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(462, 'Dulshan Silva', 'student.2023.15@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2023CS115', 'Computer Science', 0, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(463, 'Thilini Fernando', 'student.2023.14@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2023IS114', 'Information Systems', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(464, 'Malith Perera', 'student.2023.13@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2023CS113', 'Computer Science', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(465, 'Ishara Kumari', 'student.2023.12@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2023IS112', 'Information Systems', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(466, 'Kavindu Dias', 'student.2023.11@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2023CS111', 'Computer Science', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(467, 'Piumi Rathnayake', 'student.2023.10@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2023IS110', 'Information Systems', 0, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(468, 'Dilan Madushanka', 'student.2023.09@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2023CS109', 'Computer Science', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(469, 'Sachini Gunawardena', 'student.2023.08@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2023IS108', 'Information Systems', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(470, 'Ravindu Senanayake', 'student.2023.07@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2023CS107', 'Computer Science', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(471, 'Hiruni Bandara', 'student.2023.06@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2023IS106', 'Information Systems', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(472, 'Kasun Wijesinghe', 'student.2023.05@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2023CS105', 'Computer Science', 0, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(473, 'Dinithi Jayawardena', 'student.2023.04@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2023IS104', 'Information Systems', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(474, 'Tharindu Fernando', 'student.2023.03@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2023CS103', 'Computer Science', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(475, 'Nethmi Perera', 'student.2023.02@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2023IS102', 'Information Systems', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(476, 'Amara Silva', 'student.2023.01@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2023CS101', 'Computer Science', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(477, 'Ravindu Peris', 'student.2024.20@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2024IS120', 'Information Systems', 0, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(478, 'Maneesha Fernando', 'student.2024.19@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2024CS119', 'Computer Science', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(479, 'Sahan Jayawardena', 'student.2024.18@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2024IS118', 'Information Systems', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(480, 'Nadeesha Silva', 'student.2024.17@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2024CS117', 'Computer Science', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(481, 'Chamika Dias', 'student.2024.16@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2024IS116', 'Information Systems', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(482, 'Hasini Wijesinghe', 'student.2024.15@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2024CS115', 'Computer Science', 0, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(483, 'Dilshan Perera', 'student.2024.14@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2024IS114', 'Information Systems', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(484, 'Imesha Rathnayake', 'student.2024.13@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2024CS113', 'Computer Science', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(485, 'Nuwan Bandara', 'student.2024.12@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2024IS112', 'Information Systems', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(486, 'Oshadi Wickramasinghe', 'student.2024.11@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2024CS111', 'Computer Science', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(487, 'Pasindu Silva', 'student.2024.10@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2024IS110', 'Information Systems', 0, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(488, 'Kavisha Gunasekara', 'student.2024.09@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2024CS109', 'Computer Science', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(489, 'Dinuka Fernando', 'student.2024.08@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2024IS108', 'Information Systems', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(490, 'Shalini Perera', 'student.2024.07@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2024CS107', 'Computer Science', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(491, 'Ruwan Jayasuriya', 'student.2024.06@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2024IS106', 'Information Systems', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(492, 'Madhavi Senanayake', 'student.2024.05@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2024CS105', 'Computer Science', 0, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(493, 'Ashen Maduranga', 'student.2024.04@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2024IS104', 'Information Systems', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(494, 'Sanduni Karunaratne', 'student.2024.03@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2024CS103', 'Computer Science', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(495, 'Isuru Wijeratne', 'student.2024.02@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2024IS102', 'Information Systems', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(496, 'Tharushi Abeysekara', 'student.2024.01@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2024CS101', 'Computer Science', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(497, 'Kusal Jayawardena', 'student.2025.20@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2025IS120', 'Information Systems', 0, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(498, 'Ashini Perera', 'student.2025.19@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2025CS119', 'Computer Science', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(499, 'Nipun Fernando', 'student.2025.18@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2025IS118', 'Information Systems', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(500, 'Sewmini Rathnayake', 'student.2025.17@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2025CS117', 'Computer Science', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(501, 'Gihan Maduranga', 'student.2025.16@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2025IS116', 'Information Systems', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(502, 'Yasara Wijesinghe', 'student.2025.15@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2025CS115', 'Computer Science', 0, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(503, 'Praveen Senaratne', 'student.2025.14@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2025IS114', 'Information Systems', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(504, 'Nimesha Gunawardena', 'student.2025.13@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2025CS113', 'Computer Science', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(505, 'Tharuka Perera', 'student.2025.12@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2025IS112', 'Information Systems', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(506, 'Chamara Dias', 'student.2025.11@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2025CS111', 'Computer Science', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(507, 'Sithumi Jayasinghe', 'student.2025.10@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2025IS110', 'Information Systems', 0, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(508, 'Vihanga Bandara', 'student.2025.09@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2025CS109', 'Computer Science', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(509, 'Mihiri Fernando', 'student.2025.08@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2025IS108', 'Information Systems', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(510, 'Rashan Silva', 'student.2025.07@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2025CS107', 'Computer Science', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(511, 'Kavindi Wijeratne', 'student.2025.06@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2025IS106', 'Information Systems', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(512, 'Thilak Perera', 'student.2025.05@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2025CS105', 'Computer Science', 0, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(513, 'Sashini Herath', 'student.2025.04@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2025IS104', 'Information Systems', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(514, 'Dineth Abeywickrama', 'student.2025.03@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2025CS103', 'Computer Science', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(515, 'Bhagya Madushani', 'student.2025.02@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2025IS102', 'Information Systems', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(516, 'Akila Samarasinghe', 'student.2025.01@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'STUDENT', '2025CS101', 'Computer Science', 1, 1, '2026-12-03 16:35:03', '2026-12-03 16:35:03'),
(544, 'Dr. Kavindi Abeysekara', 'supervisor.06@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'SUPERVISOR', 'STF-036', 'Computer Science', 0, 1, '2026-12-03 16:37:34', '2026-12-03 16:37:34'),
(545, 'Dr. Nimal Jayawardena', 'supervisor.07@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'SUPERVISOR', 'STF-037', 'Information Systems', 0, 1, '2026-12-03 16:37:34', '2026-12-03 16:37:34'),
(546, 'Prof. Saman Wijesinghe', 'supervisor.08@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'SUPERVISOR', 'STF-038', 'Computer Science', 0, 1, '2026-12-03 16:37:34', '2026-12-03 16:37:34'),
(547, 'Dr. Thilini Samarasinghe', 'supervisor.09@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'SUPERVISOR', 'STF-039', 'Information Systems', 0, 1, '2026-12-03 16:37:34', '2026-12-03 16:37:34'),
(548, 'Dr. Ramesh Gunawardena', 'supervisor.10@rpms.local', '$2y$10$tV7AbLeYRtPmetKqqJQdmuIskR5i46KHLPx2TFhXYgnBe5Sd22pNO', 'SUPERVISOR', 'STF-040', 'Computer Science', 0, 1, '2026-12-03 16:37:34', '2026-12-03 16:37:34'),
(551, 'Dr. Harsha Wijeratne', 'coordinator.02@rpms.local', '$2y$10$vqwtJqNl9kmLKm/gXwHsGu8z8KT7PKBaijjKbCU0mvm9Jf./P8qFa', 'COORDINATOR', 'STF-046', 'Computer Science', 0, 1, '2026-12-03 16:38:02', '2026-12-03 16:38:02'),
(552, 'Dr. Nadeesha Perera', 'coordinator.03@rpms.local', '$2y$10$vqwtJqNl9kmLKm/gXwHsGu8z8KT7PKBaijjKbCU0mvm9Jf./P8qFa', 'COORDINATOR', 'STF-047', 'Information Systems', 0, 1, '2026-12-03 16:38:02', '2026-12-03 16:38:02');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `deadlines`
--
ALTER TABLE `deadlines`
  ADD PRIMARY KEY (`deadline_id`),
  ADD KEY `fk_deadlines_period` (`period_id`),
  ADD KEY `fk_deadlines_creator` (`created_by`);

--
-- Indexes for table `extensions`
--
ALTER TABLE `extensions`
  ADD PRIMARY KEY (`extension_id`),
  ADD UNIQUE KEY `uq_extension_once` (`deadline_id`,`student_id`),
  ADD KEY `fk_ext_student` (`student_id`),
  ADD KEY `fk_ext_granter` (`granted_by`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`feedback_id`),
  ADD KEY `fk_fb_reviewer` (`reviewer_id`),
  ADD KEY `fk_fb_version` (`version_id`),
  ADD KEY `fk_fb_report` (`report_id`);

--
-- Indexes for table `guidelines`
--
ALTER TABLE `guidelines`
  ADD PRIMARY KEY (`guideline_id`),
  ADD KEY `fk_guidelines_period` (`period_id`),
  ADD KEY `fk_guidelines_creator` (`created_by`);

--
-- Indexes for table `milestones`
--
ALTER TABLE `milestones`
  ADD PRIMARY KEY (`milestone_id`),
  ADD KEY `fk_ms_period` (`period_id`),
  ADD KEY `fk_ms_creator` (`created_by`);

--
-- Indexes for table `progress_reports`
--
ALTER TABLE `progress_reports`
  ADD PRIMARY KEY (`report_id`),
  ADD KEY `fk_pr_project` (`project_id`),
  ADD KEY `fk_pr_milestone` (`milestone_id`),
  ADD KEY `fk_pr_deadline` (`deadline_id`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`project_id`),
  ADD UNIQUE KEY `uq_one_active_project` (`period_id`,`active_student`),
  ADD KEY `fk_projects_student` (`student_id`),
  ADD KEY `fk_projects_supervisor` (`supervisor_id`),
  ADD KEY `fk_projects_deleter` (`deleted_by`);

--
-- Indexes for table `project_milestones`
--
ALTER TABLE `project_milestones`
  ADD PRIMARY KEY (`project_id`,`milestone_id`),
  ADD KEY `fk_pm_milestone` (`milestone_id`),
  ADD KEY `fk_pm_updater` (`updated_by`);

--
-- Indexes for table `project_results`
--
ALTER TABLE `project_results`
  ADD PRIMARY KEY (`project_id`),
  ADD KEY `fk_result_recorder` (`recorded_by`);

--
-- Indexes for table `project_status_history`
--
ALTER TABLE `project_status_history`
  ADD PRIMARY KEY (`history_id`),
  ADD KEY `fk_hist_project` (`project_id`),
  ADD KEY `fk_hist_user` (`changed_by`);

--
-- Indexes for table `research_periods`
--
ALTER TABLE `research_periods`
  ADD PRIMARY KEY (`period_id`),
  ADD UNIQUE KEY `uq_periods_name` (`name`),
  ADD UNIQUE KEY `uq_periods_one_active` (`active_key`);

--
-- Indexes for table `research_period_users`
--
ALTER TABLE `research_period_users`
  ADD PRIMARY KEY (`period_id`,`user_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `standard_deadlines`
--
ALTER TABLE `standard_deadlines`
  ADD PRIMARY KEY (`standard_deadline_id`),
  ADD UNIQUE KEY `uq_standard_title` (`title`);

--
-- Indexes for table `standard_milestones`
--
ALTER TABLE `standard_milestones`
  ADD PRIMARY KEY (`standard_milestone_id`),
  ADD UNIQUE KEY `title` (`title`);

--
-- Indexes for table `submissions`
--
ALTER TABLE `submissions`
  ADD PRIMARY KEY (`submission_id`),
  ADD KEY `fk_sub_project` (`project_id`),
  ADD KEY `fk_sub_deadline` (`deadline_id`);

--
-- Indexes for table `submission_versions`
--
ALTER TABLE `submission_versions`
  ADD PRIMARY KEY (`version_id`),
  ADD UNIQUE KEY `uq_version_no` (`submission_id`,`version_no`);

--
-- Indexes for table `supervisor_invitations`
--
ALTER TABLE `supervisor_invitations`
  ADD PRIMARY KEY (`invitation_id`),
  ADD UNIQUE KEY `uq_one_pending_invitation` (`pending_project`),
  ADD KEY `fk_inv_project` (`project_id`),
  ADD KEY `fk_inv_supervisor` (`supervisor_id`);

--
-- Indexes for table `supervisor_period_profiles`
--
ALTER TABLE `supervisor_period_profiles`
  ADD PRIMARY KEY (`period_id`,`user_id`);

--
-- Indexes for table `supervisor_profiles`
--
ALTER TABLE `supervisor_profiles`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `uq_users_email` (`email`),
  ADD UNIQUE KEY `uq_users_registration` (`registration_no`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `deadlines`
--
ALTER TABLE `deadlines`
  MODIFY `deadline_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=159;

--
-- AUTO_INCREMENT for table `extensions`
--
ALTER TABLE `extensions`
  MODIFY `extension_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `feedback_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `guidelines`
--
ALTER TABLE `guidelines`
  MODIFY `guideline_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `milestones`
--
ALTER TABLE `milestones`
  MODIFY `milestone_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=76;

--
-- AUTO_INCREMENT for table `progress_reports`
--
ALTER TABLE `progress_reports`
  MODIFY `report_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=883;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `project_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `project_status_history`
--
ALTER TABLE `project_status_history`
  MODIFY `history_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1240;

--
-- AUTO_INCREMENT for table `research_periods`
--
ALTER TABLE `research_periods`
  MODIFY `period_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `standard_deadlines`
--
ALTER TABLE `standard_deadlines`
  MODIFY `standard_deadline_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `standard_milestones`
--
ALTER TABLE `standard_milestones`
  MODIFY `standard_milestone_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `submissions`
--
ALTER TABLE `submissions`
  MODIFY `submission_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=854;

--
-- AUTO_INCREMENT for table `submission_versions`
--
ALTER TABLE `submission_versions`
  MODIFY `version_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `supervisor_invitations`
--
ALTER TABLE `supervisor_invitations`
  MODIFY `invitation_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `deadlines`
--
ALTER TABLE `deadlines`
  ADD CONSTRAINT `fk_deadlines_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `fk_deadlines_period` FOREIGN KEY (`period_id`) REFERENCES `research_periods` (`period_id`);

--
-- Constraints for table `extensions`
--
ALTER TABLE `extensions`
  ADD CONSTRAINT `fk_ext_deadline` FOREIGN KEY (`deadline_id`) REFERENCES `deadlines` (`deadline_id`),
  ADD CONSTRAINT `fk_ext_granter` FOREIGN KEY (`granted_by`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `fk_ext_student` FOREIGN KEY (`student_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `fk_fb_report` FOREIGN KEY (`report_id`) REFERENCES `progress_reports` (`report_id`),
  ADD CONSTRAINT `fk_fb_reviewer` FOREIGN KEY (`reviewer_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `fk_fb_version` FOREIGN KEY (`version_id`) REFERENCES `submission_versions` (`version_id`);

--
-- Constraints for table `guidelines`
--
ALTER TABLE `guidelines`
  ADD CONSTRAINT `fk_guidelines_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `fk_guidelines_period` FOREIGN KEY (`period_id`) REFERENCES `research_periods` (`period_id`);

--
-- Constraints for table `milestones`
--
ALTER TABLE `milestones`
  ADD CONSTRAINT `fk_ms_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `fk_ms_period` FOREIGN KEY (`period_id`) REFERENCES `research_periods` (`period_id`);

--
-- Constraints for table `progress_reports`
--
ALTER TABLE `progress_reports`
  ADD CONSTRAINT `fk_pr_deadline` FOREIGN KEY (`deadline_id`) REFERENCES `deadlines` (`deadline_id`),
  ADD CONSTRAINT `fk_pr_milestone` FOREIGN KEY (`milestone_id`) REFERENCES `milestones` (`milestone_id`),
  ADD CONSTRAINT `fk_pr_project` FOREIGN KEY (`project_id`) REFERENCES `projects` (`project_id`);

--
-- Constraints for table `projects`
--
ALTER TABLE `projects`
  ADD CONSTRAINT `fk_projects_deleter` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `fk_projects_period` FOREIGN KEY (`period_id`) REFERENCES `research_periods` (`period_id`),
  ADD CONSTRAINT `fk_projects_student` FOREIGN KEY (`student_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `fk_projects_supervisor` FOREIGN KEY (`supervisor_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `project_milestones`
--
ALTER TABLE `project_milestones`
  ADD CONSTRAINT `fk_pm_milestone` FOREIGN KEY (`milestone_id`) REFERENCES `milestones` (`milestone_id`),
  ADD CONSTRAINT `fk_pm_project` FOREIGN KEY (`project_id`) REFERENCES `projects` (`project_id`),
  ADD CONSTRAINT `fk_pm_updater` FOREIGN KEY (`updated_by`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `project_results`
--
ALTER TABLE `project_results`
  ADD CONSTRAINT `fk_result_project` FOREIGN KEY (`project_id`) REFERENCES `projects` (`project_id`),
  ADD CONSTRAINT `fk_result_recorder` FOREIGN KEY (`recorded_by`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `project_status_history`
--
ALTER TABLE `project_status_history`
  ADD CONSTRAINT `fk_hist_project` FOREIGN KEY (`project_id`) REFERENCES `projects` (`project_id`),
  ADD CONSTRAINT `fk_hist_user` FOREIGN KEY (`changed_by`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `research_period_users`
--
ALTER TABLE `research_period_users`
  ADD CONSTRAINT `research_period_users_ibfk_1` FOREIGN KEY (`period_id`) REFERENCES `research_periods` (`period_id`),
  ADD CONSTRAINT `research_period_users_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `submissions`
--
ALTER TABLE `submissions`
  ADD CONSTRAINT `fk_sub_deadline` FOREIGN KEY (`deadline_id`) REFERENCES `deadlines` (`deadline_id`),
  ADD CONSTRAINT `fk_sub_project` FOREIGN KEY (`project_id`) REFERENCES `projects` (`project_id`);

--
-- Constraints for table `submission_versions`
--
ALTER TABLE `submission_versions`
  ADD CONSTRAINT `fk_ver_submission` FOREIGN KEY (`submission_id`) REFERENCES `submissions` (`submission_id`);

--
-- Constraints for table `supervisor_invitations`
--
ALTER TABLE `supervisor_invitations`
  ADD CONSTRAINT `fk_inv_project` FOREIGN KEY (`project_id`) REFERENCES `projects` (`project_id`),
  ADD CONSTRAINT `fk_inv_supervisor` FOREIGN KEY (`supervisor_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `supervisor_period_profiles`
--
ALTER TABLE `supervisor_period_profiles`
  ADD CONSTRAINT `fk_spp_period_user` FOREIGN KEY (`period_id`,`user_id`) REFERENCES `research_period_users` (`period_id`, `user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `supervisor_profiles`
--
ALTER TABLE `supervisor_profiles`
  ADD CONSTRAINT `fk_profile_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
