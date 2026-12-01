<?php

require_once dirname(__DIR__) . '/config/Database.php';

class CoursDAO
{
    private PDO $db;

    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? Database::getConnection();
    }

    public function tous(): array
    {
        $sql = 'SELECT c.id_cours, c.titre, c.description, c.duree, c.id_formateur, '
            . 'm.id_matiere, m.nom_matiere '
            . 'FROM cours c INNER JOIN matiere m ON m.id_matiere = c.id_matiere '
            . 'ORDER BY c.id_cours DESC';

        return $this->db->query($sql)->fetchAll();
    }

    public function trouver(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT c.id_cours, c.titre, c.description, c.duree, c.id_formateur, '
            . 'm.id_matiere, m.nom_matiere '
            . 'FROM cours c INNER JOIN matiere m ON m.id_matiere = c.id_matiere '
            . 'WHERE c.id_cours = :id'
        );
        $stmt->execute(['id' => $id]);
        $cours = $stmt->fetch();

        return $cours ?: null;
    }

    public function creer(
        string $titre,
        string $description,
        int $duree,
        int $idFormateur,
        int $idMatiere
    ): void {
        $stmt = $this->db->prepare(
            'INSERT INTO cours (titre, description, duree, id_formateur, id_matiere) '
            . 'VALUES (:titre, :description, :duree, :id_formateur, :id_matiere)'
        );
        $stmt->execute([
            'titre' => $titre,
            'description' => $description,
            'duree' => $duree,
            'id_formateur' => $idFormateur,
            'id_matiere' => $idMatiere,
        ]);
    }
}