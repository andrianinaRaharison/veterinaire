<?php

namespace app\models;

use InvalidArgumentException;
use PDO;
use RuntimeException;

class ProprietaireAnimalModel extends AbstractEntityModel
{
    protected const TABLE = 'proprietaire_animal';
    protected const PRIMARY_KEY = 'id_proprietaire_animal';
    protected const FIELDS = ['id_proprietaire', 'id_animal'];
    protected const REQUIRED_FIELDS = ['id_proprietaire', 'id_animal'];

    /** @param array<string, mixed> $data
     *  @return array<string, mixed>
     */
    public function create(array $data): array
    {
        $values = $this->prepareData($data, false);
        $idProprietaire = (int) $values[':id_proprietaire'];
        $idAnimal = (int) $values[':id_animal'];

        $statement = $this->pdo->prepare(
            'SELECT id_proprietaire_animal, deleted_at
             FROM proprietaire_animal
             WHERE id_proprietaire = :id_proprietaire
               AND id_animal = :id_animal'
        );
        $statement->execute([
            ':id_proprietaire' => $idProprietaire,
            ':id_animal' => $idAnimal,
        ]);
        $existing = $statement->fetch(PDO::FETCH_ASSOC);

        if ($existing !== false) {
            if ($existing['deleted_at'] === null) {
                throw new InvalidArgumentException('Cette association propriétaire-animal existe déjà.');
            }

            $statement = $this->pdo->prepare(
                'UPDATE proprietaire_animal
                 SET deleted_at = NULL
                 WHERE id_proprietaire_animal = :id AND deleted_at IS NOT NULL'
            );
            $statement->execute([':id' => (int) $existing['id_proprietaire_animal']]);
            $association = $this->getById((int) $existing['id_proprietaire_animal']);
            if ($association === null) {
                throw new RuntimeException('Impossible de réactiver l’association propriétaire-animal.');
            }

            return $association;
        }

        return parent::create([
            'id_proprietaire' => $idProprietaire,
            'id_animal' => $idAnimal,
        ]);
    }

    /** @return array<int, array<string, mixed>> */
    public function getAll(): array
    {
        return $this->pdo->query(
            'SELECT pa.id_proprietaire_animal, pa.id_proprietaire, pa.id_animal
             FROM proprietaire_animal pa
             JOIN proprietaire pr ON pr.id_proprietaire = pa.id_proprietaire
             JOIN personne p ON p.id_personne = pr.id_personne
             JOIN animal a ON a.id_animal = pa.id_animal
             WHERE pa.deleted_at IS NULL
               AND pr.deleted_at IS NULL
               AND p.deleted_at IS NULL
               AND a.deleted_at IS NULL
             ORDER BY pa.id_proprietaire_animal DESC'
        )->fetchAll(\PDO::FETCH_ASSOC);
    }

    /** @return array<string, mixed>|null */
    public function getById(int $id): ?array
    {
        $this->validateId($id);
        $statement = $this->pdo->prepare(
            'SELECT pa.id_proprietaire_animal, pa.id_proprietaire, pa.id_animal
             FROM proprietaire_animal pa
             JOIN proprietaire pr ON pr.id_proprietaire = pa.id_proprietaire
             JOIN personne p ON p.id_personne = pr.id_personne
             JOIN animal a ON a.id_animal = pa.id_animal
             WHERE pa.id_proprietaire_animal = :id
               AND pa.deleted_at IS NULL
               AND pr.deleted_at IS NULL
               AND p.deleted_at IS NULL
               AND a.deleted_at IS NULL'
        );
        $statement->execute([':id' => $id]);
        $result = $statement->fetch(\PDO::FETCH_ASSOC);

        return $result === false ? null : $result;
    }

    protected function normalizeData(array $values, bool $isUpdate): array
    {
        foreach ([':id_proprietaire' => 'proprietaire', ':id_animal' => 'animal'] as $field => $table) {
            if (!array_key_exists($field, $values)) {
                continue;
            }

            $id = filter_var($values[$field], FILTER_VALIDATE_INT);
            if ($id === false || $id < 1) {
                throw new InvalidArgumentException('Identifiant de relation invalide.');
            }
            $primaryKey = $table === 'proprietaire' ? 'id_proprietaire' : 'id_animal';
            $statement = $this->pdo->prepare(sprintf(
                'SELECT 1 FROM %s WHERE %s = :id AND deleted_at IS NULL',
                $table,
                $primaryKey
            ));
            $statement->execute([':id' => $id]);
            if ($statement->fetchColumn() === false) {
                throw new InvalidArgumentException('La relation demandée est introuvable.');
            }
            $values[$field] = $id;
        }

        return $values;
    }
}
