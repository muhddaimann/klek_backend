<?php

require_once __DIR__ . '/../controllers/userController.php';
require_once __DIR__ . '/../controllers/authController.php';

$rawUri  = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method  = $_SERVER['REQUEST_METHOD'];

$scriptName = $_SERVER['SCRIPT_NAME'];
$basePath   = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');

$uri = $rawUri;
if ($basePath !== '' && $basePath !== '/') {
    if (strpos($uri, $basePath) === 0) {
        $uri = substr($uri, strlen($basePath));
    }
}

if (strpos($uri, '/index.php') === 0) {
    $uri = substr($uri, strlen('/index.php'));
}

if ($uri === '') {
    $uri = '/';
}

header('Content-Type: application/json');

if ($uri === '/api/users' && $method === 'GET') {
    UserController::index();
    exit;
}

if ($uri === '/api/users' && $method === 'POST') {
    UserController::register();
    exit;
}

if ($uri === '/api/auth/login' && $method === 'POST') {
    AuthController::login();
    exit;
}

if ($uri === '/api/auth/logout' && $method === 'POST') {
    AuthController::logout();
    exit;
}

if ($uri === '/api/auth/tokens' && $method === 'GET') {
    AuthController::tokens();
    exit;
}

if ($uri === '/api/user/nickname' && $method === 'PUT') {
    UserController::updateNickname();
    exit;
}

http_response_code(404);
echo json_encode(['error' => 'Not found']);
