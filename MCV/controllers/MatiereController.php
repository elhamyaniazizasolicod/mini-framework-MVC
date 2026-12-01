<?php

require_once dirname(__DIR__) . '/services/MatiereService.php';
require_once dirname(__DIR__) . '/services/CoursService.php';

class MatiereController
{
    private MatiereService $service;

    public function __construct(?MatiereService $service = null)
    {
        $this->service = $service ?? new MatiereService();
    }

    public function index(): void
    {
        $matieres = $this->service->lister();
        require dirname(__DIR__) . '/views/matieres/index.php';
    }

    public function creer(): void
    {
        try {
            $this->service->creer($_POST);
            header('Location: /matieres', true, 303);
        } catch (InvalidArgumentException $exception) {
            http_response_code(422);
            $message = $exception->getMessage();
            $matieres = $this->service->lister();
            require dirname(__DIR__) . '/views/matieres/index.php';
        }
    }

    public function handleRequest(): void
    {
        header('Content-Type: application/json; charset=utf-8');
        header('Access-Control-Allow-Origin: *');

        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

        if ($method === 'OPTIONS') {
            header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
            header('Access-Control-Allow-Headers: Content-Type');
            http_response_code(204);
            return;
        }

        if ($method === 'GET') {
            echo json_encode($this->service->lister(), JSON_UNESCAPED_UNICODE);
            return;
        }

        if ($method === 'POST') {
            $input = json_decode(file_get_contents('php://input'), true);
            if (!is_array($input)) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'Les données JSON sont invalides.',
                ], JSON_UNESCAPED_UNICODE);
                return;
            }

            try {
                $this->service->creer($input);
                http_response_code(201);
                echo json_encode([
                    'success' => true,
                    'message' => 'Domaine enregistré avec succès.',
                ], JSON_UNESCAPED_UNICODE);
            } catch (InvalidArgumentException $exception) {
                http_response_code(422);
                echo json_encode([
                    'success' => false,
                    'message' => $exception->getMessage(),
                ], JSON_UNESCAPED_UNICODE);
            } catch (Throwable $exception) {
                http_response_code(500);
                echo json_encode([
                    'success' => false,
                    'message' => 'Impossible d’enregistrer le domaine.',
                ], JSON_UNESCAPED_UNICODE);
            }
            return;
        }

        http_response_code(405);
        echo json_encode([
            'success' => false,
            'message' => 'Méthode non autorisée.',
        ], JSON_UNESCAPED_UNICODE);
    }
}
