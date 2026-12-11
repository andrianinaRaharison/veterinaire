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

        $this->validateActiveReference(
            'SELECT 1 FROM proprietaire WHERE id_proprietaire = :id AND deleted_at IS NULL',
            $idProprietaire,
            'Propriétaire'
        );
        $this->validateActiveReference(
            'SELECT 1 FROM animal WHERE id_animal = :id AND deleted_at IS NULL',
            $idAnimal,
            'Animal'
        );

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

    private function validateActiveReference(string $sql, int $id, string $label): void
    {
        $this->validateId($id);
        $statement = $this->pdo->prepare($sql);
        $statement->execute([':id' => $id]);
        if ($statement->fetchColumn() === false) {
            throw new InvalidArgumentException($label . ' introuvable.');
        }
    }

    protected function normalizeData(array $values, bool $isUpdate): array
    {
        foreach ([':id_proprietaire', ':id_animal'] as $field) {
            if (!array_key_exists($field, $values)) {
                continue;
            }

            $id = filter_var($values[$field], FILTER_VALIDATE_INT);
            if ($id === false || $id < 1) {
                throw new InvalidArgumentException('Identifiant de propriétaire ou d’animal invalide.');
            }
            $values[$field] = $id;
        }

        return $values;
    }
}
