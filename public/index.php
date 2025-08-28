<?php
// public/index.php - RBAC full API entry point
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../src/Database/DB.php';
require_once __DIR__ . '/../src/Middleware/AuthMiddleware.php';
require_once __DIR__ . '/../src/Middleware/RoleMiddleware.php';
require_once __DIR__ . '/../src/Controllers/UserController.php';
require_once __DIR__ . '/../src/Controllers/PostController.php';

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$scriptName = dirname($_SERVER['SCRIPT_NAME']);
$path = '/' . trim(str_replace($scriptName, '', $uri), '/');
$segments = array_values(array_filter(explode('/', $path)));
$method = $_SERVER['REQUEST_METHOD'];

$uc = new UserController();
$pc = new PostController();

try {
    if (count($segments) === 0) {
        http_response_code(404); echo json_encode(['status'=>'error','message'=>'Route not found']); exit;
    }

    if ($segments[0] === 'users') {
        if ($method === 'POST' && isset($segments[1]) && $segments[1] === 'register') {
            $data = json_decode(file_get_contents('php://input'), true) ?? [];
            $uc->register($data); exit;
        }
        if ($method === 'POST' && isset($segments[1]) && $segments[1] === 'login') {
            $data = json_decode(file_get_contents('php://input'), true) ?? [];
            $uc->login($data); exit;
        }
        $user = AuthMiddleware::authenticate();
        if (!$user) exit;
        if ($method === 'GET' && count($segments) === 1) {
            if (!RoleMiddleware::ensureRole($user,['admin'])) exit;
            $uc->all($user); exit;
        }
        if ($method === 'DELETE' && count($segments) === 2 && ctype_digit($segments[1])) {
            if (!RoleMiddleware::ensureRole($user,['admin'])) exit;
            $uc->deleteUser((int)$segments[1], $user); exit;
        }
    }

    if ($segments[0] === 'admin') {
        if ($method === 'GET' && isset($segments[1]) && $segments[1] === 'dashboard') {
            $user = AuthMiddleware::authenticate(); if (!$user) exit;
            if (!RoleMiddleware::ensureRole($user,['admin'])) exit;
            $uc->adminDashboard($user); exit;
        }
    }

    if ($segments[0] === 'posts') {
        if ($method === 'GET' && count($segments) === 1) {
            $pc->publicIndex(); exit;
        }
        $user = AuthMiddleware::authenticate();
        if (!$user) exit;

        if ($method === 'POST' && count($segments) === 1) {
            if (!RoleMiddleware::ensureRole($user,['admin','editor'])) exit;
            $data = json_decode(file_get_contents('php://input'), true) ?? [];
            $pc->store($data,$user); exit;
        }

        if (($method === 'PUT' || ($method === 'POST' && isset($_POST['_method']) && strtoupper($_POST['_method']) === 'PUT'))
            && count($segments) === 2 && ctype_digit($segments[1])) {
            if (!RoleMiddleware::ensureRole($user,['admin','editor'])) exit;
            $data = json_decode(file_get_contents('php://input'), true) ?? [];
            $pc->update((int)$segments[1], $data, $user); exit;
        }

        if ($method === 'DELETE' && count($segments) === 2 && ctype_digit($segments[1])) {
            if (!RoleMiddleware::ensureRole($user,['admin','editor'])) exit;
            $pc->destroy((int)$segments[1], $user); exit;
        }
    }

    http_response_code(404); echo json_encode(['status'=>'error','message'=>'Route not found']);
} catch (Throwable $e) {
    http_response_code(500); echo json_encode(['status'=>'error','message'=>APP_DEBUG ? $e->getMessage() : 'Server error']);
}
