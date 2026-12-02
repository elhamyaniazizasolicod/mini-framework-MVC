<?php
declare(strict_types=1);

require_once __DIR__ . '/../Config/Database.php';
require_once __DIR__ . '/../Model/Cours.php';
require_once __DIR__ . '/../Model/Matiere.php';
require_once __DIR__ . '/../Model/DAO.php';
require_once __DIR__ . '/../Services/BaseService.php';
require_once __DIR__ . '/../Services/CoursService.php';
require_once __DIR__ . '/../Services/MatiereService.php';
require_once __DIR__ . '/../Controllers/CoursController.php';
require_once __DIR__ . '/../Controllers/MatiereController.php';
require_once __DIR__ . '/../Router/Router.php';

try {
    $dao = new DAO(Database::connect());
    $router = new Router(
        new CoursController(new CoursService($dao)),
        new MatiereController(new MatiereService($dao))
    );
    $router->dispatch(
        $_SERVER['REQUEST_METHOD'] ?? 'GET',
        $_GET,
        file_get_contents('php://input') ?: ''
    );
} catch (Throwable $exception) {
    error_log((string) $exception);
    header('Content-Type: application/json; charset=utf-8');
    http_response_code(500);
    echo json_encode(
        ['error' => ['message' => 'Database connection failed. Check the database configuration.']],
        JSON_UNESCAPED_UNICODE
    );
}
