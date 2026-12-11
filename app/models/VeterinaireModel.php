<?php

namespace app\models;

class VeterinaireModel extends AbstractEntityModel
{
    protected const TABLE = 'veterinaire';
    protected const PRIMARY_KEY = 'id_veterinaire';
    protected const FIELDS = ['id_personne', 'specialite'];
    protected const REQUIRED_FIELDS = ['id_personne'];

    public function getIdByPersonne(int $idPersonne): ?int
    {
        if ($idPersonne <= 0) {
            return null;
        }

        $statement = $this->pdo->prepare(
            'SELECT v.id_veterinaire
             FROM veterinaire v
             JOIN personne p ON p.id_personne = v.id_personne
             WHERE v.id_personne = :id_personne
               AND v.deleted_at IS NULL
               AND p.deleted_at IS NULL'
        );
        $statement->execute([':id_personne' => $idPersonne]);
        $id = $statement->fetchColumn();

        return $id === false ? null : (int) $id;
    }

    /** @return array<int, array{id_veterinaire: int, nom: string, email: string}> */
    public function getAllForSelect(): array
    {
        $statement = $this->pdo->query(
            'SELECT v.id_veterinaire, p.nom, p.email
             FROM veterinaire v
             JOIN personne p ON p.id_personne = v.id_personne
             WHERE v.deleted_at IS NULL
               AND p.deleted_at IS NULL
             ORDER BY p.nom, v.id_veterinaire'
        );

        return $statement->fetchAll(\PDO::FETCH_ASSOC);
    }
}
