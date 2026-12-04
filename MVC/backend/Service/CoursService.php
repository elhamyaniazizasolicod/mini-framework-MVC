<?php

declare(strict_types=1);

require_once __DIR__ . '/BaseService.php';
require_once __DIR__ . '/../Model/classes/Cours.php';

class CoursService extends BaseService
{
    private ?Cours $cours;

    public function __construct(?Cours $cours = null)
    {
        $this->cours = $cours;
    }

    /**
     * @return array{id_cours: int, titre: string, description: string}
     */
    public function addCours(
        string $titre,
        string $description,
        int $duree,
        int $id_formateur,
        int $id_matiere
    ): array
    {
        $titre = $this->validateRequiredText($titre, 'titre');
        $description = $this->validateRequiredText($description, 'description');

        if (preg_match_all('/./us', $titre) < 4 || preg_match_all('/./us', $titre) > 100) {
            throw new InvalidArgumentException('Le titre doit contenir entre 4 et 100 caractères.');
        }
        if (preg_match_all('/./us', $description) > 500) {
            throw new InvalidArgumentException('La description ne peut pas dépasser 500 caractères.');
        }
        if ($duree < 1) {
            throw new InvalidArgumentException('La durée doit être supérieure à zéro.');
        }

        $cours = $this->getCours();
        if (!$cours->formateurExists($id_formateur)) {
            throw new InvalidArgumentException('Veuillez sélectionner un formateur valide.');
        }
        if (!$cours->matiereExists($id_matiere)) {
            throw new InvalidArgumentException('Veuillez sélectionner une matière valide.');
        }

        $cours->setTitre($titre);
        $cours->setDescription($description);
        $id_cours = $cours->addCours(
            $cours->getTitre(),
            $cours->getDescription(),
            $duree,
            $id_formateur,
            $id_matiere
        );

        return ['id_cours' => $id_cours, 'titre' => $cours->getTitre(), 'description' => $cours->getDescription()];
    }

    /**
     * @return array{
     *     formateurs: array<int, array{id_formateur: int, nom: string, prenom: string}>,
     *     matieres: array<int, array{id_matiere: int, nom_matiere: string}>
     * }
     */
    public function getFormOptions(): array
    {
        return $this->getCours()->getFormOptions();
    }

    /**
     * @return array<int, array{id_cours: int, titre: string, description: string}>
     */
    public function getAllCours(): array
    {
        return $this->getCours()->getAllCours();
    }

    private function getCours(): Cours
    {
        if ($this->cours === null) {
            $this->cours = new Cours();
        }

        return $this->cours;
    }
}