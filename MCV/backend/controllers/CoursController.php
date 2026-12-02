<?php

require_once dirname(__DIR__) . '/services/CoursService.php';

class CoursController
{
    private CoursService $service;

    public function __construct(?CoursService $service = null)
    {
        $this->service = $service ?? new CoursService();
    }

    public function index(): void
    {
        $cours = $this->service->lister();
        $matieres = $this->service->matieresDisponibles();
        require dirname(__DIR__) . '/views/cours/index.php';
    }

    public function afficher(string $id): void
    {
        $cours = $this->service->obtenir((int) $id);
        if ($cours === null) {
            http_response_code(404);
            $message = 'Cours introuvable.';
            require dirname(__DIR__) . '/views/error.php';
            return;
        }

        require dirname(__DIR__) . '/views/cours/show.php';
    }

    public function creer(): void
    {
        try {
            $this->service->creer($_POST);
            header('Location: /cours', true, 303);
        } catch (InvalidArgumentException $exception) {
            http_response_code(422);
            $message = $exception->getMessage();
            $cours = $this->service->lister();
            $matieres = $this->service->matieresDisponibles();
            require dirname(__DIR__) . '/views/cours/index.php';
        }
    }

    public function handleRequest(): void
    {
        header('Content-Type: application/json; charset=utf-8');
        header('Access-Control-Allow-Origin: *');

        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

        if ($method === 'GET') {
            echo json_encode([
                'cours' => $this->service->lister(),
                'matieres' => $this->service->matieresDisponibles(),
            ], JSON_UNESCAPED_UNICODE);
            return;
        }

        if ($method === 'POST') {
            $input = json_decode(file_get_contents('php://input'), true);
            if (!is_array($input)) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Les données JSON sont invalides.'], JSON_UNESCAPED_UNICODE);
                return;
            }

            try {
                $this->service->creer($input);
                http_response_code(201);
                echo json_encode(['success' => true, 'message' => 'Cours enregistré avec succès.'], JSON_UNESCAPED_UNICODE);
            } catch (InvalidArgumentException $exception) {
                http_response_code(422);
                echo json_encode(['success' => false, 'message' => $exception->getMessage()], JSON_UNESCAPED_UNICODE);
            }
            return;
        }

        http_response_code(405);
        echo json_encode(['success' => false, 'message' => 'Méthode non autorisée.'], JSON_UNESCAPED_UNICODE);
    }
}
