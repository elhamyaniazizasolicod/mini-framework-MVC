<?php

require_once dirname(__DIR__) . '/app/core/Router.php';
require_once dirname(__DIR__) . '/controllers/MatiereController.php';
require_once dirname(__DIR__) . '/controllers/CoursController.php';

$router = new Router();
require_once dirname(__DIR__) . '/routes/web.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'OPTIONS') {
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    http_response_code(204);
    exit;
}

$requestUri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/backend/api/api.php');

if ($requestUri === $scriptName) {
    $requestUri = '/api/matieres';
} elseif (str_starts_with($requestUri, $scriptName . '/')) {
    $requestUri = substr($requestUri, strlen($scriptName));
}

$requestMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$router->dispatch($requestUri, $requestMethod);

