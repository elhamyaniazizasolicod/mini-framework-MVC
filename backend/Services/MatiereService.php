<?php
declare(strict_types=1);

final class MatiereService extends BaseService
{
    /** @return list<array{id_matiere: ?int, nom_matiere: string, description: string}> */
    public function getAll(): array
    {
        return array_map(
            static fn (array $row): array => Matiere::fromRow($row)->toArray(),
            $this->dao->findAll('matieres')
        );
    }

    /** @return array{id_matiere: ?int, nom_matiere: string, description: string} */
    public function get(int $id): array
    {
        return Matiere::fromRow($this->requiredRecord($id))->toArray();
    }

    /** @param array<string, mixed> $input
     *  @return array{id_matiere: ?int, nom_matiere: string, description: string}
     */
    public function create(array $input): array
    {
        $this->rejectUnknownFields($input, ['nom_matiere', 'description']);
        $values = [
            'nom_matiere' => $this->requiredText(
                $input['nom_matiere'] ?? null,
                'nom_matiere',
                200
            ),
            'description' => $this->optionalText(
                $input['description'] ?? null,
                'description',
                100000
            ),
        ];

        return Matiere::fromRow($this->dao->create('matieres', $values))->toArray();
    }

    /** @param array<string, mixed> $input
     *  @return array{id_matiere: ?int, nom_matiere: string, description: string}
     */
    public function update(int $id, array $input, bool $partial): array
    {
        $this->rejectUnknownFields($input, ['nom_matiere', 'description']);
        $current = $this->requiredRecord($id);
        if (!$partial && !array_key_exists('nom_matiere', $input)) {
            throw new InvalidArgumentException(
                'nom_matiere est obligatoire pour remplacer une matière.'
            );
        }

        $values = [];
        if (array_key_exists('nom_matiere', $input)) {
            $values['nom_matiere'] = $this->requiredText(
                $input['nom_matiere'],
                'nom_matiere',
                200
            );
        }
        if (array_key_exists('description', $input)) {
            $values['description'] = $this->optionalText(
                $input['description'],
                'description',
                100000
            );
        }

        return Matiere::fromRow(
            $this->dao->update('matieres', $id, $values) ?? $current
        )->toArray();
    }

    public function delete(int $id): void
    {
        if (!$this->dao->delete('matieres', $id)) {
            throw new OutOfBoundsException('Matière introuvable.');
        }
    }

    /** @return array<string, mixed> */
    private function requiredRecord(int $id): array
    {
        return $this->dao->findById('matieres', $id)
            ?? throw new OutOfBoundsException('Matière introuvable.');
    }
}
