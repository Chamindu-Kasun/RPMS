<?php

// Define the base path
define('BASE_URL', '/RPMS/public');

// Start the session
require_once __DIR__ . '/../app/Core/Session.php';
\App\Core\Session::start();

// Autoloader: Automatically loads classes based on their namespace
spl_autoload_register(function ($class) {

    $path = str_replace('\\', '/', $class);

    $path = str_replace('App/', 'app/', $path);

    $file = __DIR__ . '/../' . $path . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});

// Parse the URL path to determine the route
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Strip the subfolder path for local development environments
$basePath = '/RPMS/public';
if (strpos($uri, $basePath) === 0) {
    $uri = substr($uri, strlen($basePath));
}

// Default to the login page if the root URL is accessed
if ($uri === '' || $uri === '/') {
    $uri = '/login';
}

// Route the request to the appropriate controller and method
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
    $controller = new \App\Controllers\DashboardController();
    $controller->student();
} elseif ($uri === '/student/project') {
    $controller = new \App\Controllers\StudentController();
    $controller->project();
} elseif ($uri === '/student/deadlines') {
    $controller = new \App\Controllers\StudentController();
    $controller->deadlines();
} elseif ($uri === '/student/supervisor') {
    $controller = new \App\Controllers\StudentController();
    $controller->inviteForm();
} elseif ($uri === '/student/supervisors-directory') {
    $controller = new \App\Controllers\StudentController();
    $controller->supervisorDirectory();  // 
} elseif (preg_match('/^\/student\/reports\/([a-z-]+)$/', $uri, $matches)) {
    $controller = new \App\Controllers\StudentController();
    $controller->reports($matches[1]);
} elseif (preg_match('/^\/student\/defences\/([a-z-]+)$/', $uri, $matches)) {
    $controller = new \App\Controllers\StudentController();
    $controller->defence($matches[1]);
} elseif ($uri === '/student/meetings') {
    $controller = new \App\Controllers\StudentController();
    $controller->meetings();
} elseif ($uri === '/supervisor/dashboard') {
    $controller = new \App\Controllers\DashboardController();
    $controller->supervisor();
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
} elseif ($uri === '/coordinator/dashboard') {
    $controller = new \App\Controllers\DashboardController();
    $controller->coordinator();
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
} elseif ($uri === '/coordinator/deadlines') {
    $controller = new \App\Controllers\CoordinatorController();
    $controller->deadlines();
} elseif ($uri === '/coordinator/guidelines') {
    $controller = new \App\Controllers\CoordinatorController();
    $controller->guidelines();
} elseif ($uri === '/coordinator/milestones') {
    $controller = new \App\Controllers\CoordinatorController();
    $controller->milestones();
} elseif ($uri === '/coordinator/extensions') {
    $controller = new \App\Controllers\CoordinatorController();
    $controller->extensions();
} else {
    // Return a 404 response for unrecognized routes
    http_response_code(404);
    echo "<h1>404 - Page Not Found</h1>";
    echo "<p>You tried to visit: " . htmlspecialchars($uri) . "</p>";
}
