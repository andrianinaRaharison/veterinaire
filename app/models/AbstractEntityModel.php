<?php

namespace app\models;

use InvalidArgumentException;
use PDO;
use Throwable;

abstract class AbstractEntityModel
{
    protected const TABLE = '';
    protected const PRIMARY_KEY = '';
    protected const FIELDS = [];
    protected const REQUIRED_FIELDS = [];
    protected const HIDDEN_FIELDS = [];

    protected PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /** @return array<int, array<string, mixed>> */
    public function getAll(): array
    {
        $sql = sprintf(
            'SELECT %s FROM %s WHERE deleted_at IS NULL ORDER BY %s DESC',
            $this->selectFields(),
            static::TABLE,
            static::PRIMARY_KEY
        );

        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    /** @return array<string, mixed>|null */
    public function getById(int $id): ?array
    {
        $this->validateId($id);
        $sql = sprintf(
            'SELECT %s FROM %s WHERE %s = :id AND deleted_at IS NULL',
            $this->selectFields(),
            static::TABLE,
            static::PRIMARY_KEY
        );
        $statement = $this->pdo->prepare($sql);
        $statement->execute([':id' => $id]);
        $result = $statement->fetch(PDO::FETCH_ASSOC);

        return $result === false ? null : $result;
    }

    /** @param array<string, mixed> $data
     *  @return array<string, mixed>
     */
    public function create(array $data): array
    {
        $values = $this->prepareData($data, false);

        $columns = array_map(static function (string $placeholder): string {
            return substr($placeholder, 1);
        }, array_keys($values));
        $placeholders = array_keys($values);

        $sql = sprintf(
            'INSERT INTO %s (%s) VALUES (%s)',
            static::TABLE,
            implode(', ', $columns),
            implode(', ', $placeholders)
        );
        $statement = $this->pdo->prepare($sql);
        $statement->execute($values);
        $id = (int) $this->pdo->lastInsertId();

        return $this->getById($id);
    }

    /** @param array<string, mixed> $data
     *  @return array<string, mixed>|null
     */
    public function update(int $id, array $data): ?array
    {
        $this->validateId($id);
        if ($this->getById($id) === null) {
            return null;
        }

        $values = $this->prepareData($data, true);
        $assignments = [];
        foreach (array_keys($values) as $placeholder) {
            $column = substr($placeholder, 1);
            $assignments[] = $column . ' = ' . $placeholder;
        }
        $values[':id'] = $id;

        $sql = sprintf(
            'UPDATE %s SET %s WHERE %s = :id AND deleted_at IS NULL',
            static::TABLE,
            implode(', ', $assignments),
            static::PRIMARY_KEY
        );
        $statement = $this->pdo->prepare($sql);
        $statement->execute($values);

        return $this->getById($id);
    }

    public function delete(int $id, ?int $actorId = null): bool
    {
        $this->validateId($id);
        if ($actorId !== null) {
            $this->validateId($actorId);
        }

        return $this->withinOptionalTransaction(function () use ($id, $actorId): bool {
            $sql = sprintf(
                'UPDATE %s SET deleted_at = CURRENT_TIMESTAMP WHERE %s = :id AND deleted_at IS NULL',
                static::TABLE,
                static::PRIMARY_KEY
            );
            $statement = $this->pdo->prepare($sql);
            $statement->execute([':id' => $id]);
            if ($statement->rowCount() === 0) {
                return false;
            }

            (new AuditLogModel($this->pdo))->recordDeletion(static::TABLE, $id, $actorId);

            return true;
        });
    }

    /** @template T
     *  @param callable(): T $callback
     *  @return T
     */
    protected function withinOptionalTransaction(callable $callback)
    {
        $ownsTransaction = !$this->pdo->inTransaction();
        if ($ownsTransaction) {
            $this->pdo->beginTransaction();
        }

        try {
            $result = $callback();
            if ($ownsTransaction) {
                $this->pdo->commit();
            }

            return $result;
        } catch (Throwable $e) {
            if ($ownsTransaction && $this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }

    /** @param array<string, mixed> $data
     *  @return array<string, mixed>
     */
    protected function prepareData(array $data, bool $isUpdate): array
    {
        $values = [];
        foreach (static::FIELDS as $field) {
            if (array_key_exists($field, $data)) {
                $values[':' . $field] = $data[$field] === '' ? null : $data[$field];
            }
        }

        if ($values === []) {
            throw new InvalidArgumentException('Aucun champ modifiable fourni.');
        }

        $values = $this->normalizeData($values, $isUpdate);
        foreach (static::REQUIRED_FIELDS as $field) {
            $key = ':' . $field;
            if ((!$isUpdate || array_key_exists($key, $values)) && (!array_key_exists($key, $values) || $values[$key] === null)) {
                throw new InvalidArgumentException("Le champ {$field} est obligatoire.");
            }
        }

        return $values;
    }

    /** @param array<string, mixed> $values
     *  @return array<string, mixed>
     */
    protected function normalizeData(array $values, bool $isUpdate): array
    {
        return $values;
    }

    protected function selectFields(): string
    {
        $fields = array_merge([static::PRIMARY_KEY], static::FIELDS);
        $fields = array_diff($fields, static::HIDDEN_FIELDS);

        return implode(', ', $fields);
    }

    protected function validateId(int $id): void
    {
        if ($id <= 0) {
            throw new InvalidArgumentException('Identifiant invalide.');
        }
    }
}
