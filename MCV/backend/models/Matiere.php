<?php

require_once dirname(__DIR__) . '/config/Database.php';

class Matiere
{
    private PDO $db;

    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? Database::getConnection();
    }

    public function toutes(): array
    {
        return $this->db
            ->query('SELECT id_matiere, nom_matiere, description FROM matiere ORDER BY nom_matiere')
            ->fetchAll();
    }

    public function trouver(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id_matiere, nom_matiere, description FROM matiere WHERE id_matiere = :id'
        );
        $stmt->execute(['id' => $id]);
        $matiere = $stmt->fetch();

        return $matiere ?: null;
    }

    public function creer(string $nom, string $description): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO matiere (nom_matiere, description) VALUES (:nom, :description)'
        );
        $stmt->execute([
            'nom' => $nom,
            'description' => $description,
        ]);
    }
}
