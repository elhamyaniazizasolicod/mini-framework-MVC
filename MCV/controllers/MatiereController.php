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
}
