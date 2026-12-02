<?php
declare(strict_types=1);

final class CoursService extends BaseService
{
    /** @return list<array{id_cours: ?int, titre: string, description: string, duree: int, id_formateur: int, id_matiere: int}> */
    public function getAll(): array
    {
        return array_map(
            static fn (array $row): array => Cours::fromRow($row)->toArray(),
            $this->dao->findAll('cours')
        );
    }

    /** @return array{id_cours: ?int, titre: string, description: string, duree: int, id_formateur: int, id_matiere: int} */
    public function get(int $id): array
    {
        return Cours::fromRow($this->requiredRecord($id))->toArray();
    }

    /** @param array<string, mixed> $input
     *  @return array{id_cours: ?int, titre: string, description: string, duree: int, id_formateur: int, id_matiere: int}
     */
    public function create(array $input): array
    {
        $this->rejectUnknownFields(
            $input,
            ['titre', 'description', 'duree', 'id_formateur', 'id_matiere']
        );
        $cours = $this->validatedValues($input, true);

        return Cours::fromRow($this->dao->create('cours', $cours))->toArray();
    }

    /** @param array<string, mixed> $input
     *  @return array{id_cours: ?int, titre: string, description: string, duree: int, id_formateur: int, id_matiere: int}
     */
    public function update(int $id, array $input, bool $partial): array
    {
        $this->rejectUnknownFields(
            $input,
            ['titre', 'description', 'duree', 'id_formateur', 'id_matiere']
        );
        $current = $this->requiredRecord($id);
        $values = $this->validatedValues($input, !$partial);

        return Cours::fromRow(
            $this->dao->update('cours', $id, $values) ?? $current
        )->toArray();
    }

    public function delete(int $id): void
    {
        if (!$this->dao->delete('cours', $id)) {
            throw new OutOfBoundsException('Cours introuvable.');
        }
    }

    /** @param array<string, mixed> $input
     *  @return array<string, mixed>
     */
    private function validatedValues(array $input, bool $requireAll): array
    {
        $fields = ['titre', 'description', 'duree', 'id_formateur', 'id_matiere'];
        if ($requireAll) {
            $missing = array_diff($fields, array_keys($input));
            if ($missing !== []) {
                throw new InvalidArgumentException(
                    'Champs obligatoires manquants: ' . implode(', ', $missing) . '.'
                );
            }
        }

        $values = [];
        if (array_key_exists('titre', $input)) {
            $values['titre'] = $this->requiredText($input['titre'], 'titre', 200);
        }
        if (array_key_exists('description', $input)) {
            $values['description'] = $this->optionalText(
                $input['description'],
                'description',
                100000
            );
        }
        if (array_key_exists('duree', $input)) {
            $values['duree'] = $this->requiredPositiveInteger($input['duree'], 'duree');
        }
        if (array_key_exists('id_formateur', $input)) {
            $values['id_formateur'] = $this->requiredPositiveInteger(
                $input['id_formateur'],
                'id_formateur'
            );
        }
        if (array_key_exists('id_matiere', $input)) {
            $matiereId = $this->requiredPositiveInteger($input['id_matiere'], 'id_matiere');
            if ($this->dao->findById('matieres', $matiereId) === null) {
                throw new InvalidArgumentException('id_matiere ne correspond à aucune matière.');
            }
            $values['id_matiere'] = $matiereId;
        }

        return $values;
    }

    private function requiredPositiveInteger(mixed $value, string $field): int
    {
        $integer = filter_var($value, FILTER_VALIDATE_INT);
        if ($integer === false || $integer < 1) {
            throw new InvalidArgumentException("{$field} doit être un entier positif.");
        }

        return $integer;
    }

    /** @return array<string, mixed> */
    private function requiredRecord(int $id): array
    {
        return $this->dao->findById('cours', $id)
            ?? throw new OutOfBoundsException('Cours introuvable.');
    }
}
