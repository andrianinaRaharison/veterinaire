<?php

namespace app\models;

class ProprietaireModel extends AbstractEntityModel
{
    protected const TABLE = 'proprietaire';
    protected const PRIMARY_KEY = 'id_proprietaire';
    protected const FIELDS = ['id_personne', 'adresse'];
    protected const REQUIRED_FIELDS = ['id_personne'];

    /** @return array<int, array<string, mixed>> */
    public function getAll(): array
    {
        return $this->pdo->query(
            'SELECT pr.id_proprietaire, pr.id_personne, pr.adresse
             FROM proprietaire pr
             JOIN personne p ON p.id_personne = pr.id_personne
             WHERE pr.deleted_at IS NULL AND p.deleted_at IS NULL
             ORDER BY pr.id_proprietaire DESC'
        )->fetchAll(\PDO::FETCH_ASSOC);
    }

    /** @return array<string, mixed>|null */
    public function getById(int $id): ?array
    {
        $this->validateId($id);
        $statement = $this->pdo->prepare(
            'SELECT pr.id_proprietaire, pr.id_personne, pr.adresse
             FROM proprietaire pr
             JOIN personne p ON p.id_personne = pr.id_personne
             WHERE pr.id_proprietaire = :id
               AND pr.deleted_at IS NULL
               AND p.deleted_at IS NULL'
        );
        $statement->execute([':id' => $id]);
        $result = $statement->fetch(\PDO::FETCH_ASSOC);

        return $result === false ? null : $result;
    }

    protected function normalizeData(array $values, bool $isUpdate): array
    {
        if (array_key_exists(':id_personne', $values)) {
            $idPersonne = filter_var($values[':id_personne'], FILTER_VALIDATE_INT);
            if ($idPersonne === false || $idPersonne < 1) {
                throw new \InvalidArgumentException('Identifiant de personne invalide.');
            }
            $statement = $this->pdo->prepare(
                'SELECT 1 FROM personne WHERE id_personne = :id AND deleted_at IS NULL'
            );
            $statement->execute([':id' => $idPersonne]);
            if ($statement->fetchColumn() === false) {
                throw new \InvalidArgumentException('Personne introuvable.');
            }
            $values[':id_personne'] = $idPersonne;
        }

        return $values;
    }
}
