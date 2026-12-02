<?php
declare(strict_types=1);

final class Cours
{
    public function __construct(
        public readonly ?int $idCours,
        public readonly string $titre,
        public readonly string $description,
        public readonly int $duree,
        public readonly int $idFormateur,
        public readonly int $idMatiere
    ) {
    }

    /** @param array<string, mixed> $row */
    public static function fromRow(array $row): self
    {
        return new self(
            (int) $row['id_cours'],
            (string) $row['titre'],
            (string) ($row['description'] ?? ''),
            (int) $row['duree'],
            (int) $row['id_formateur'],
            (int) $row['id_matiere']
        );
    }

    /** @return array{id_cours: ?int, titre: string, description: string, duree: int, id_formateur: int, id_matiere: int} */
    public function toArray(): array
    {
        return [
            'id_cours' => $this->idCours,
            'titre' => $this->titre,
            'description' => $this->description,
            'duree' => $this->duree,
            'id_formateur' => $this->idFormateur,
            'id_matiere' => $this->idMatiere,
        ];
    }
}
