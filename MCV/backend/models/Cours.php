<?php

require_once __DIR__ . '/CoursDAO.php';

class Cours
{
    private CoursDAO $dao;

    public function __construct(?PDO $db = null)
    {
        $this->dao = new CoursDAO($db);
    }

    public function tous(): array
    {
        return $this->dao->tous();
    }

    public function trouver(int $id): ?array
    {
        return $this->dao->trouver($id);
    }

    public function creer(
        string $titre,
        string $description,
        int $duree,
        int $idFormateur,
        int $idMatiere
    ): void {
        $this->dao->creer($titre, $description, $duree, $idFormateur, $idMatiere);
    }
}
