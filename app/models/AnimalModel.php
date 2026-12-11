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
        return $this->fetchAnimals($filters);
    }

    /** @return array<int, array<string, mixed>> */
    public function getPaginated(array $filters, int $limit, int $offset): array
    {
        if ($limit <= 0 || $offset < 0) {
            throw new InvalidArgumentException('Paramètres de pagination invalides.');
        }

        return $this->fetchAnimals($filters, $limit, $offset);
    }

    public function countAll(array $filters = []): int
    {
        [$where, $params] = $this->buildFilter($filters);
        $statement = $this->pdo->prepare("
            SELECT COUNT(*)
            FROM animal a
            LEFT JOIN race r ON r.id_race = a.id_race AND r.deleted_at IS NULL
            $where
        ");
        $statement->execute($params);

        return (int) $statement->fetchColumn();
    }

    /** @return array<int, array<string, mixed>> */
    private function fetchAnimals(array $filters, ?int $limit = null, int $offset = 0): array
    {
        $sortColumns = [
            'nom' => 'a.nom COLLATE NOCASE',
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
        [$where, $params] = $this->buildFilter($filters);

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
                             AND pa.deleted_at IS NULL
                             AND pr.deleted_at IS NULL
                             AND p.deleted_at IS NULL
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
                             AND cu.deleted_at IS NULL
                             AND p.deleted_at IS NULL
                           ORDER BY p.nom
                       )
                   ) AS contacts_urgence
            FROM animal a
            LEFT JOIN race r ON r.id_race = a.id_race AND r.deleted_at IS NULL
            $where
            ORDER BY ($orderBy IS NULL) ASC, $orderBy $direction, a.nom COLLATE NOCASE ASC, a.id_animal ASC
        ";

        if ($limit !== null) {
            $sql .= ' LIMIT :limit OFFSET :offset';
            $params[':limit'] = $limit;
            $params[':offset'] = $offset;
        }

        $statement = $this->pdo->prepare($sql);
        if ($limit !== null) {
            foreach ($params as $placeholder => $value) {
                $statement->bindValue($placeholder, $value, PDO::PARAM_STR);
            }
            $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
            $statement->bindValue(':offset', $offset, PDO::PARAM_INT);
            $statement->execute();
        } else {
            $statement->execute($params);
        }

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    /** @return array{0: string, 1: array<string, string>} */
    private function buildFilter(array $filters): array
    {
        $search = isset($filters['q']) && is_string($filters['q']) ? trim($filters['q']) : '';
        if ($search === '') {
            return ['WHERE a.deleted_at IS NULL', []];
        }

        $where = "
            WHERE a.deleted_at IS NULL
              AND (
                   a.nom LIKE :q_nom COLLATE NOCASE
                OR a.espece LIKE :q_espece COLLATE NOCASE
                OR r.nom LIKE :q_race COLLATE NOCASE
                OR EXISTS (
                   SELECT 1
                   FROM proprietaire_animal pa
                   JOIN proprietaire pr ON pr.id_proprietaire = pa.id_proprietaire
                   JOIN personne p ON p.id_personne = pr.id_personne
                   WHERE pa.id_animal = a.id_animal
                     AND pa.deleted_at IS NULL
                     AND pr.deleted_at IS NULL
                     AND p.deleted_at IS NULL
                     AND p.nom LIKE :q_proprietaire COLLATE NOCASE
               )
               OR EXISTS (
                   SELECT 1
                   FROM contact_urgence cu
                   JOIN personne p ON p.id_personne = cu.id_personne
                   WHERE cu.id_animal = a.id_animal
                     AND cu.deleted_at IS NULL
                     AND p.deleted_at IS NULL
                     AND p.nom LIKE :q_contact COLLATE NOCASE
               )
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

        return [$where, $params];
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
                             AND pa.deleted_at IS NULL
                             AND pr.deleted_at IS NULL
                             AND p.deleted_at IS NULL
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
                             AND cu.deleted_at IS NULL
                             AND p.deleted_at IS NULL
                           ORDER BY p.nom
                       )
                   ) AS contacts_urgence
            FROM animal a
            LEFT JOIN race r ON r.id_race = a.id_race AND r.deleted_at IS NULL
            WHERE a.id_animal = :id
              AND a.deleted_at IS NULL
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
                $raceId = (int) $values[':id_race'];
                $statement = $this->pdo->prepare(
                    'SELECT 1 FROM race WHERE id_race = :id_race AND deleted_at IS NULL'
                );
                $statement->execute([':id_race' => $raceId]);
                if ($statement->fetchColumn() === false) {
                    throw new InvalidArgumentException('Race introuvable.');
                }
                $values[':id_race'] = $raceId;
            }
        }

        return $values;
    }
}