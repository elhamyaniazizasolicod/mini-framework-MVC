<?php

require_once dirname(__DIR__) . '/models/Cours.php';
require_once dirname(__DIR__) . '/models/Matiere.php';

class CoursService
{
    private Cours $cours;
    private Matiere $matieres;

    public function __construct(?Cours $cours = null, ?Matiere $matieres = null)
    {
        $this->cours = $cours ?? new Cours();
        $this->matieres = $matieres ?? new Matiere();
    }

    public function lister(): array
    {
        return $this->cours->tous();
    }

    public function obtenir(int $id): ?array
    {
        return $this->cours->trouver($id);
    }

    public function matieresDisponibles(): array
    {
        return $this->matieres->toutes();
    }

    public function creer(array $input): void
    {
        $titre = trim($input['titre'] ?? '');
        $description = trim($input['description'] ?? '');
        $duree = filter_var($input['duree'] ?? null, FILTER_VALIDATE_INT);
        $idFormateur = filter_var($input['id_formateur'] ?? null, FILTER_VALIDATE_INT);
        $idMatiere = filter_var($input['id_matiere'] ?? null, FILTER_VALIDATE_INT);

        if (
            $titre === ''
            || $description === ''
            || $duree === false
            || $duree === null
            || $duree < 1
            || $idFormateur === false
            || $idFormateur === null
            || $idFormateur < 1
            || $idMatiere === false
            || $idMatiere === null
            || $idMatiere < 1
        ) {
            throw new InvalidArgumentException(
                'Le titre, la description et une durée, un formateur et une matière valides sont obligatoires.'
            );
        }

        if ($this->matieres->trouver($idMatiere) === null) {
            throw new InvalidArgumentException('La matière sélectionnée n’existe pas.');
        }

        $this->cours->creer($titre, $description, $duree, $idFormateur, $idMatiere);
    }
}
