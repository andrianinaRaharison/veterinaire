<?php

namespace app\models;

use InvalidArgumentException;
use PDO;

class AnimalModel extends AbstractEntityModel
{
    protected const TABLE = 'animal';
    protected const PRIMARY_KEY = 'id_animal';
    protected const FIELDS = ['nom', 'espece', 'poids', 'id_race'];
    protected const REQUIRED_FIELDS = ['nom', 'espece'];

    /** @return array<int, array<string, mixed>> */
    public function getAll(array $filters = []): array
    {
        $sortColumns = [
            'nom' => 'a.nom',
            'espece' => 'a.espece',
            'race' => 'r.nom',
            'poids' => 'a.poids',
            'poids_moyen' => 'r.poids_moyen',
            'proprietaires' => 'proprietaires',
            'contacts_urgence' => 'contacts_urgence',
        ];
        $sortKey = isset($filters['sort']) && is_string($filters['sort']) ? $filters['sort'] : 'nom';
        $orderBy = $sortColumns[$sortKey] ?? $sortColumns['nom'];
        $direction = isset($filters['dir']) && strtolower((string) $filters['dir']) === 'desc' ? 'DESC' : 'ASC';
        $search = isset($filters['q']) && is_string($filters['q']) ? trim($filters['q']) : '';
        $where = '';
        $params = [];

        if ($search !== '') {
            $where = "
                WHERE a.nom LIKE :q_nom COLLATE NOCASE
                   OR a.espece LIKE :q_espece COLLATE NOCASE
                   OR r.nom LIKE :q_race COLLATE NOCASE
                   OR EXISTS (
                       SELECT 1
                       FROM proprietaire_animal pa
                       JOIN proprietaire pr ON pr.id_proprietaire = pa.id_proprietaire
                       JOIN personne p ON p.id_personne = pr.id_personne
                       WHERE pa.id_animal = a.id_animal AND p.nom LIKE :q_proprietaire COLLATE NOCASE
                   )
                   OR EXISTS (
                       SELECT 1
                       FROM contact_urgence cu
                       JOIN personne p ON p.id_personne = cu.id_personne
                       WHERE cu.id_animal = a.id_animal AND p.nom LIKE :q_contact COLLATE NOCASE
                   )
            ";
            $pattern = '%' . $search . '%';
            $params = [
                ':q_nom' => $pattern,
                ':q_espece' => $pattern,
                ':q_race' => $pattern,
                ':q_proprietaire' => $pattern,
                ':q_contact' => $pattern,
            ];
        }

        $sql = "
            SELECT a.id_animal, a.nom, a.espece, a.poids, a.id_race,
                   r.nom AS race, r.poids_moyen,
                   (
                       SELECT group_concat(nom, ', ')
                       FROM (
                           SELECT DISTINCT p.nom AS nom
                           FROM proprietaire_animal pa
                           JOIN proprietaire pr ON pr.id_proprietaire = pa.id_proprietaire
                           JOIN personne p ON p.id_personne = pr.id_personne
                           WHERE pa.id_animal = a.id_animal
                           ORDER BY p.nom
                       )
                   ) AS proprietaires,
                   (
                       SELECT group_concat(nom, ', ')
                       FROM (
                           SELECT DISTINCT p.nom AS nom
                           FROM contact_urgence cu
                           JOIN personne p ON p.id_personne = cu.id_personne
                           WHERE cu.id_animal = a.id_animal
                           ORDER BY p.nom
                       )
                   ) AS contacts_urgence
            FROM animal a
            LEFT JOIN race r ON r.id_race = a.id_race
            $where
            ORDER BY ($orderBy IS NULL) ASC, $orderBy $direction, a.nom ASC, a.id_animal ASC
        ";

        $statement = $this->pdo->prepare($sql);
        $statement->execute($params);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    /** @return array<string, mixed>|null */
    public function getById(int $id): ?array
    {
        $this->validateId($id);
        $statement = $this->pdo->prepare("
            SELECT a.id_animal, a.nom, a.espece, a.poids, a.id_race,
                   r.nom AS race, r.poids_moyen,
                   (
                       SELECT group_concat(nom, ', ')
                       FROM (
                           SELECT DISTINCT p.nom AS nom
                           FROM proprietaire_animal pa
                           JOIN proprietaire pr ON pr.id_proprietaire = pa.id_proprietaire
                           JOIN personne p ON p.id_personne = pr.id_personne
                           WHERE pa.id_animal = a.id_animal
                           ORDER BY p.nom
                       )
                   ) AS proprietaires,
                   (
                       SELECT group_concat(nom, ', ')
                       FROM (
                           SELECT DISTINCT p.nom AS nom
                           FROM contact_urgence cu
                           JOIN personne p ON p.id_personne = cu.id_personne
                           WHERE cu.id_animal = a.id_animal
                           ORDER BY p.nom
                       )
                   ) AS contacts_urgence
            FROM animal a
            LEFT JOIN race r ON r.id_race = a.id_race
            WHERE a.id_animal = :id
        ");
        $statement->execute([':id' => $id]);
        $result = $statement->fetch(PDO::FETCH_ASSOC);

        return $result === false ? null : $result;
    }

    protected function normalizeData(array $values, bool $isUpdate): array
    {
        if (array_key_exists(':poids', $values)) {
            if ($values[':poids'] !== null && (!is_numeric($values[':poids']) || (float) $values[':poids'] <= 0)) {
                throw new InvalidArgumentException('Le poids doit être un nombre supérieur à 0.');
            }
            $values[':poids'] = $values[':poids'] === null ? null : (float) $values[':poids'];
        }

        if (array_key_exists(':id_race', $values)) {
            if ($values[':id_race'] === null) {
                $values[':id_race'] = null;
            } elseif (filter_var($values[':id_race'], FILTER_VALIDATE_INT) === false || (int) $values[':id_race'] <= 0) {
                throw new InvalidArgumentException('Identifiant de race invalide.');
            } else {
                $values[':id_race'] = (int) $values[':id_race'];
            }
        }

        return $values;
    }
}