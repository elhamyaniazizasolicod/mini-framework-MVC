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
}
