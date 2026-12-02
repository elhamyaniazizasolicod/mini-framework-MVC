<?php
declare(strict_types=1);

final class Matiere
{
    public function __construct(
        public readonly ?int $idMatiere,
        public readonly string $nomMatiere,
        public readonly string $description
    ) {
    }

    /** @param array<string, mixed> $row */
    public static function fromRow(array $row): self
    {
        return new self(
            (int) $row['id_matiere'],
            (string) $row['nom_matiere'],
            (string) ($row['description'] ?? '')
        );
    }

    /** @return array{id_matiere: ?int, nom_matiere: string, description: string} */
    public function toArray(): array
    {
        return [
            'id_matiere' => $this->idMatiere,
            'nom_matiere' => $this->nomMatiere,
            'description' => $this->description,
        ];
    }
}
