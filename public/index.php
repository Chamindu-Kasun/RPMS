<?php

// Define the base path
define('BASE_URL', '/RPMS/public');

// Start the session
require_once __DIR__ . '/../app/Core/Session.php';
\App\Core\Session::start();

// Autoloader
spl_autoload_register(function ($class) {

    $path = str_replace('\\', '/', $class);
    $path = str_replace('App/', 'app/', $path);

    $file = __DIR__ . '/../' . $path . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});

// Parse URL path
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Strip the subfolder path
$basePath = '/RPMS/public';

if (strpos($uri, $basePath) === 0) {
    $uri = substr($uri, strlen($basePath));
}

// Default route
if ($uri === '' || $uri === '/') {
    $uri = '/login';
}

// Route requests
if ($uri === '/login') {

    $controller = new \App\Controllers\AuthController();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $controller->login();
    } else {
        $controller->showLogin();
    }
} elseif ($uri === '/logout') {

    $controller = new \App\Controllers\AuthController();
    $controller->logout();
} elseif ($uri === '/shared/change-password') {

    $controller = new \App\Controllers\SharedController();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $controller->changePassword();
    } else {
        $controller->showChangePassword();
    }
} elseif ($uri === '/student/dashboard') {

    $controller = new \App\Controllers\StudentController();
    $controller->dashboard();
} elseif ($uri === '/student/project') {

    $controller = new \App\Controllers\StudentController();
    $controller->project();
} elseif ($uri === '/student/deadlines') {

    $controller = new \App\Controllers\StudentController();
    $controller->deadlines();
} elseif ($uri === '/student/guidelines') {

    $controller = new \App\Controllers\StudentController();
    $controller->guidelines();
} elseif ($uri === '/student/supervisor') {

    $controller = new \App\Controllers\StudentController();
    $controller->inviteForm();
} elseif ($uri === '/student/supervisors-directory') {

    $controller = new \App\Controllers\StudentController();
    $controller->supervisorDirectory();

    /*
|--------------------------------------------------------------------------
| Student Submission Downloads
|--------------------------------------------------------------------------
*/
} elseif ($uri === '/student/submissions/download') {

    $controller = new \App\Controllers\StudentController();
    $controller->downloadSubmission();

    /*
|--------------------------------------------------------------------------
| Student Official Final Submissions
|--------------------------------------------------------------------------
*/
} elseif (preg_match('/^\/student\/reports\/final\/([a-z0-9-]+)$/', $uri, $matches)) {

    $controller = new \App\Controllers\StudentController();
    $controller->finalSubmissions($matches[1]);

    /*
|--------------------------------------------------------------------------
| Student Submissions (Drafts)
|--------------------------------------------------------------------------
*/
} elseif (preg_match('/^\/student\/reports\/([a-z0-9-]+)$/', $uri, $matches)) {

    $controller = new \App\Controllers\StudentController();

    $slug = $matches[1];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $controller->submissionSubmit($slug);
    } else {
        $controller->submission($slug);
    }

    /*
|--------------------------------------------------------------------------
| Student Defences
|--------------------------------------------------------------------------
*/
} elseif (preg_match('/^\/student\/defences\/([a-z-]+)$/', $uri, $matches)) {
    $controller = new \App\Controllers\StudentController();
    $controller->defence($matches[1]);
} elseif ($uri === '/student/meetings') {
    $controller = new \App\Controllers\StudentController();
    $controller->meetings();

    /*
|--------------------------------------------------------------------------
| Supervisor
|--------------------------------------------------------------------------
*/
} elseif ($uri === '/supervisor/dashboard') {
    $controller = new \App\Controllers\SupervisorController();
    $controller->dashboard();
} elseif ($uri === '/supervisor/invitations') {
    $controller = new \App\Controllers\SupervisorController();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $controller->handleInvitation();
    } else {
        $controller->index();
    }
} elseif ($uri === '/supervisor/profile') {
    $controller = new \App\Controllers\SupervisorController();
    $controller->profile();
} elseif ($uri === '/supervisor/reviews') {
    $controller = new \App\Controllers\SupervisorController();
    $controller->reviews();
} elseif ($uri === '/supervisor/review-submission') {
    $controller = new \App\Controllers\SupervisorController();
    $controller->reviewSubmission();
} elseif ($uri === '/supervisor/review-progress') {
    $controller = new \App\Controllers\SupervisorController();
    $controller->reviewProgress();
} elseif ($uri === '/supervisor/submissions/download') {
    $controller = new \App\Controllers\SupervisorController();
    $controller->downloadSubmission();
} elseif ($uri === '/supervisor/students') {
    $controller = new \App\Controllers\SupervisorController();
    $controller->students();
} elseif ($uri === '/supervisor/meetings') {
    $controller = new \App\Controllers\SupervisorController();
    $controller->meetings();
} elseif ($uri === '/supervisor/meetings/create') {
    $controller = new \App\Controllers\SupervisorController();
    $controller->scheduleMeeting();
} elseif ($uri === '/supervisor/meetings/view') {
    $controller = new \App\Controllers\SupervisorController();
    $controller->viewMeeting();
} elseif ($uri === '/supervisor/meetings/download-presentation') {
    $controller = new \App\Controllers\SupervisorController();
    $controller->downloadMeetingPresentation();

    /*
|--------------------------------------------------------------------------
| Coordinator
|--------------------------------------------------------------------------
*/
} elseif ($uri === '/coordinator/dashboard') {
    $controller = new \App\Controllers\CoordinatorController();
    $controller->dashboard();
} elseif ($uri === '/coordinator/projects') {
    $controller = new \App\Controllers\CoordinatorController();
    $controller->projects();
} elseif ($uri === '/coordinator/project-detail') {
    $controller = new \App\Controllers\CoordinatorController();
    $controller->projectDetail();
} elseif ($uri === '/coordinator/users') {
    $controller = new \App\Controllers\CoordinatorController();
    $controller->users();
} elseif ($uri === '/coordinator/research-period') {
    $controller = new \App\Controllers\CoordinatorController();
    $controller->researchPeriod();
} elseif ($uri === '/coordinator/schedule') {
    $controller = new \App\Controllers\CoordinatorController();
    $controller->schedule();
} elseif ($uri === '/coordinator/deadlines') {
    $controller = new \App\Controllers\CoordinatorController();
    $controller->deadlines();
} elseif ($uri === '/coordinator/guidelines') {
    $controller = new \App\Controllers\CoordinatorController();
    $controller->guidelines();
} elseif ($uri === '/coordinator/extensions') {
    $controller = new \App\Controllers\CoordinatorController();
    $controller->extensions();
} elseif ($uri === '/coordinator/dashboard-past') {
    $controller = new \App\Controllers\CoordinatorController();
    $controller->dashboardPast();

    /*
|--------------------------------------------------------------------------
| 404 - Page Not Found
|--------------------------------------------------------------------------
*/
} else {

    http_response_code(404);

    echo "<h1>404 - Page Not Found</h1>";
    echo "<p>You tried to visit: "
        . htmlspecialchars($uri)
        . "</p>";
}
