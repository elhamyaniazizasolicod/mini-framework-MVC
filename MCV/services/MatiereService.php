<?php

require_once dirname(__DIR__) . '/models/Matiere.php';

class MatiereService
{
    private Matiere $matiere;

    public function __construct(?Matiere $matiere = null)
    {
        $this->matiere = $matiere ?? new Matiere();
    }

    public function lister(): array
    {
        return $this->matiere->toutes();
    }

    public function creer(array $input): void
    {
        $nom = trim($input['nom_matiere'] ?? '');
        $description = trim($input['description'] ?? '');

        if ($nom === '' || $description === '') {
            throw new InvalidArgumentException('Le nom et la description sont obligatoires.');
        }

        if (mb_strlen($nom) < 2) {
            throw new InvalidArgumentException('Le nom de la matière doit contenir au moins 2 caractères.');
        }

        $this->matiere->creer($nom, $description);
    }
}
