<?php
declare(strict_types=1);

require_once __DIR__ . '/BaseDao.php';

class CoursDao extends BaseDao
{
    public function addCours(
        string $titre,
        string $description,
        int $duree,
        int $id_formateur,
        int $id_matiere
    ): int {
        $statement = $this->pdo->prepare(
            'INSERT INTO cours (titre, description, duree, id_formateur, id_matiere)
            VALUES (:titre, :description, :duree, :id_formateur, :id_matiere)'
        );
        $statement->execute([
            'titre' => $titre,
            'description' => $description,
            'duree' => $duree,
            'id_formateur' => $id_formateur,
            'id_matiere' => $id_matiere,
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    /**
     * @return array{
     *     formateurs: array<int, array{id_formateur: int, nom: string, prenom: string}>,
     *     matieres: array<int, array{id_matiere: int, nom_matiere: string}>
     * }
     */
    public function getFormOptions(): array
    {
        $formateurs = $this->pdo->query(
            'SELECT id_formateur, nom, prenom FROM formateur ORDER BY nom, prenom'
        )->fetchAll();
        $matieres = $this->pdo->query(
            'SELECT id_matiere, nom_matiere FROM matiere ORDER BY nom_matiere'
        )->fetchAll();

        return [
            'formateurs' => array_map(
                static fn(array $formateur): array => [
                    'id_formateur' => (int) $formateur['id_formateur'],
                    'nom' => (string) $formateur['nom'],
                    'prenom' => (string) $formateur['prenom'],
                ],
                $formateurs
            ),
            'matieres' => array_map(
                static fn(array $matiere): array => [
                    'id_matiere' => (int) $matiere['id_matiere'],
                    'nom_matiere' => (string) $matiere['nom_matiere'],
                ],
                $matieres
            ),
        ];
    }

    public function formateurExists(int $id_formateur): bool
    {
        $statement = $this->pdo->prepare(
            'SELECT 1 FROM formateur WHERE id_formateur = :id_formateur'
        );
        $statement->execute(['id_formateur' => $id_formateur]);

        return $statement->fetchColumn() !== false;
    }

    public function matiereExists(int $id_matiere): bool
    {
        $statement = $this->pdo->prepare(
            'SELECT 1 FROM matiere WHERE id_matiere = :id_matiere'
        );
        $statement->execute(['id_matiere' => $id_matiere]);

        return $statement->fetchColumn() !== false;
    }

    /**
     * @return array<int, array{id_cours: int, titre: string, description: string}>
     */
    public function getAllCours(): array
    {
        $statement = $this->pdo->query('SELECT id_cours, titre, description FROM cours ORDER BY id_cours ASC');

        return array_map(
            static fn(array $cours): array => [
                'id_cours' => (int) $cours['id_cours'],
                'titre' => (string) $cours['titre'],
                'description' => (string) $cours['description'],
            ],
            $statement->fetchAll()
        );
    }
}