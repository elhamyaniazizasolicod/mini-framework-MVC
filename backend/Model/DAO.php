<?php
declare(strict_types=1);

final class DAO
{
    private const TABLES = [
        'cours' => ['table' => 'Cours', 'id' => 'id_cours'],
        'matieres' => ['table' => 'Matiere', 'id' => 'id_matiere'],
    ];

    public function __construct(private readonly PDO $connection)
    {
    }

    /** @return list<array<string, mixed>> */
    public function findAll(string $resource): array
    {
        $table = $this->tableName($resource);
        $idColumn = $this->idColumn($resource);
        return $this->connection
            ->query("SELECT * FROM `{$table}` ORDER BY `{$idColumn}` DESC")
            ->fetchAll();
    }

    /** @return array<string, mixed>|null */
    public function findById(string $resource, int $id): ?array
    {
        $table = $this->tableName($resource);
        $idColumn = $this->idColumn($resource);
        $statement = $this->connection->prepare(
            "SELECT * FROM `{$table}` WHERE `{$idColumn}` = :id"
        );
        $statement->execute(['id' => $id]);
        $row = $statement->fetch();

        return $row === false ? null : $row;
    }

    /** @param array<string, mixed> $values
     *  @return array<string, mixed>
     */
    public function create(string $resource, array $values): array
    {
        $table = $this->tableName($resource);
        $columns = array_keys($values);
        $columnList = implode(', ', $columns);
        $parameterList = implode(', ', array_map(
            static fn (string $column): string => ':' . $column,
            $columns
        ));
        $quotedColumns = implode(', ', array_map(
            static fn (string $column): string => "`{$column}`",
            $columns
        ));
        $statement = $this->connection->prepare(
            "INSERT INTO `{$table}` ({$quotedColumns}) VALUES ({$parameterList})"
        );
        $statement->execute($values);

        return $this->findById($resource, (int) $this->connection->lastInsertId())
            ?? throw new RuntimeException('The newly created record could not be loaded.');
    }

    /** @param array<string, mixed> $values
     *  @return array<string, mixed>|null
     */
    public function update(string $resource, int $id, array $values): ?array
    {
        $table = $this->tableName($resource);
        if ($values !== []) {
            $assignments = implode(', ', array_map(
                static fn (string $column): string => "`{$column}` = :{$column}",
                array_keys($values)
            ));
            $idColumn = $this->idColumn($resource);
            $statement = $this->connection->prepare(
                "UPDATE `{$table}` SET {$assignments} WHERE `{$idColumn}` = :record_id"
            );
            $statement->execute($values + ['record_id' => $id]);
        }

        return $this->findById($resource, $id);
    }

    public function delete(string $resource, int $id): bool
    {
        $table = $this->tableName($resource);
        $idColumn = $this->idColumn($resource);
        $statement = $this->connection->prepare(
            "DELETE FROM `{$table}` WHERE `{$idColumn}` = :id"
        );
        $statement->execute(['id' => $id]);

        return $statement->rowCount() > 0;
    }

    private function tableName(string $resource): string
    {
        return self::TABLES[$resource]['table']
            ?? throw new InvalidArgumentException('Unsupported data resource.');
    }

    private function idColumn(string $resource): string
    {
        return self::TABLES[$resource]['id']
            ?? throw new InvalidArgumentException('Unsupported data resource.');
    }
}
