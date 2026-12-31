
<?php

use App\Controllers\AuthController;
use App\Controllers\StudentController;
use App\Middleware\AuthMiddleware;

$url = trim($_GET['url'] ?? '', '/');
$method = $_SERVER['REQUEST_METHOD'];

// 1. Default page
if ($url === '') {
    header('Location: ?url=login');
    exit;
}

// 2. Public routes

if ($url === 'register' && $method === 'GET') {
    AuthMiddleware::guest();
    (new AuthController())->showRegister();
    exit;
}

if ($url === 'register' && $method === 'POST') {
    AuthMiddleware::guest();
    (new AuthController())->register();
    exit;
}

if ($url === 'login' && $method === 'GET') {
    AuthMiddleware::guest();
    (new AuthController())->showLogin();
    exit;
}

if ($url === 'login' && $method === 'POST') {
    AuthMiddleware::guest();
    (new AuthController())->login();
    exit;
}

// 3. Logout
if ($url === 'logout' && $method === 'POST') {
    AuthMiddleware::auth();
    (new AuthController())->logout();
    exit;
}

// All student routes require login
AuthMiddleware::auth();

$studentController = new StudentController();

switch ($url) {

    // Admin and User can view students
    case 'students':
        if ($method === 'GET') {
            $studentController->index();
        } else {
            http_response_code(405);
            echo '405 - Method Not Allowed';
        }
        break;

    // Admin only
    case 'students/create':
        AuthMiddleware::admin();

        if ($method === 'GET') {
            $studentController->create();
        }
        break;

    case 'students/store':
        AuthMiddleware::admin();

        if ($method === 'POST') {
            $studentController->store();
        }
        break;

    case 'students/edit':
        AuthMiddleware::admin();

        if ($method === 'GET') {
            $studentController->edit();
        }
        break;

    case 'students/update':
        AuthMiddleware::admin();

        if ($method === 'POST') {
            $studentController->update();
        }
        break;

    case 'students/delete':
        AuthMiddleware::admin();

        if ($method === 'POST') {
            $studentController->delete();
        }
        break;

    default:
        http_response_code(404);
        echo '404 - Page Not Found';
        break;
}