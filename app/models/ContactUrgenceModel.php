<?php

namespace app\models;

class ContactUrgenceModel extends AbstractEntityModel
{
    protected const TABLE = 'contact_urgence';
    protected const PRIMARY_KEY = 'id_contact_urgence';
    protected const FIELDS = ['id_personne', 'id_animal'];
    protected const REQUIRED_FIELDS = ['id_personne', 'id_animal'];

    /** @return array<int, array<string, mixed>> */
    public function getAll(): array
    {
        return $this->pdo->query(
            'SELECT cu.id_contact_urgence, cu.id_personne, cu.id_animal
             FROM contact_urgence cu
             JOIN personne p ON p.id_personne = cu.id_personne
             JOIN animal a ON a.id_animal = cu.id_animal
             WHERE cu.deleted_at IS NULL
               AND p.deleted_at IS NULL
               AND a.deleted_at IS NULL
             ORDER BY cu.id_contact_urgence DESC'
        )->fetchAll(\PDO::FETCH_ASSOC);
    }

    /** @return array<string, mixed>|null */
    public function getById(int $id): ?array
    {
        $this->validateId($id);
        $statement = $this->pdo->prepare(
            'SELECT cu.id_contact_urgence, cu.id_personne, cu.id_animal
             FROM contact_urgence cu
             JOIN personne p ON p.id_personne = cu.id_personne
             JOIN animal a ON a.id_animal = cu.id_animal
             WHERE cu.id_contact_urgence = :id
               AND cu.deleted_at IS NULL
               AND p.deleted_at IS NULL
               AND a.deleted_at IS NULL'
        );
        $statement->execute([':id' => $id]);
        $result = $statement->fetch(\PDO::FETCH_ASSOC);

        return $result === false ? null : $result;
    }

    protected function normalizeData(array $values, bool $isUpdate): array
    {
        foreach ([':id_personne' => ['personne', 'id_personne'], ':id_animal' => ['animal', 'id_animal']] as $field => $reference) {
            if (!array_key_exists($field, $values)) {
                continue;
            }
            $id = filter_var($values[$field], FILTER_VALIDATE_INT);
            if ($id === false || $id < 1) {
                throw new \InvalidArgumentException('Identifiant de relation invalide.');
            }
            $statement = $this->pdo->prepare(sprintf(
                'SELECT 1 FROM %s WHERE %s = :id AND deleted_at IS NULL',
                $reference[0],
                $reference[1]
            ));
            $statement->execute([':id' => $id]);
            if ($statement->fetchColumn() === false) {
                throw new \InvalidArgumentException('La relation demandée est introuvable.');
            }
            $values[$field] = $id;
        }

        return $values;
    }
}
