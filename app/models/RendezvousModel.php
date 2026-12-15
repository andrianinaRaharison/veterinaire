<?php

namespace app\models;

use DateTimeImmutable;
use InvalidArgumentException;
use PDO;

class RendezvousModel extends AbstractEntityModel
{
    protected const TABLE = 'rendezvous';
    protected const PRIMARY_KEY = 'id_rendezvous';
    protected const FIELDS = ['id_veterinaire', 'id_animal', 'date_heure', 'id_statut'];
    protected const REQUIRED_FIELDS = ['id_veterinaire', 'id_animal', 'date_heure', 'id_statut'];

    /** @param array<string, mixed> $data
     *  @return array<string, string>
     */
    public static function valider(array $data): array
    {
        $errors = [];
        foreach ([
            'id_veterinaire' => 'identifiant de vétérinaire positif attendu',
            'id_animal' => 'identifiant d’animal positif attendu',
            'id_statut' => 'statut invalide',
        ] as $field => $message) {
            $id = filter_var($data[$field] ?? null, FILTER_VALIDATE_INT);
            if ($id === false || $id < 1) {
                $errors[$field] = $message;
            }
        }

        $dateTime = $data['date_heure'] ?? null;
        if (!is_string($dateTime)) {
            $errors['date_heure'] = 'date et heure invalides';
        } else {
            try {
                self::normalizeDateTime($dateTime);
            } catch (InvalidArgumentException $e) {
                $errors['date_heure'] = 'date et heure invalides';
            }
        }

        return $errors;
    }

    /** @param array<string, mixed> $data
     *  @return array<string, string>
     */
    public function validerReferences(array $data): array
    {
        $references = [
            'id_veterinaire' => [
                'SELECT 1
                 FROM veterinaire v
                 JOIN personne p ON p.id_personne = v.id_personne
                 WHERE v.id_veterinaire = :id
                   AND v.deleted_at IS NULL
                   AND p.deleted_at IS NULL',
                'Vétérinaire introuvable.',
            ],
            'id_animal' => [
                'SELECT 1 FROM animal WHERE id_animal = :id AND deleted_at IS NULL',
                'Animal introuvable.',
            ],
            'id_statut' => [
                'SELECT 1 FROM statut WHERE id_statut = :id',
                'Statut introuvable.',
            ],
        ];
        $errors = [];

        foreach ($references as $field => [$sql, $message]) {
            $id = filter_var($data[$field] ?? null, FILTER_VALIDATE_INT);
            if ($id === false || $id < 1) {
                continue;
            }

            $statement = $this->pdo->prepare($sql);
            $statement->execute([':id' => $id]);
            if ($statement->fetchColumn() === false) {
                $errors[$field] = $message;
            }
        }

        return $errors;
    }

    /** @return array<int, array<string, mixed>> */
    public function getRendezvousByVeterinaire(int $id_veterinaire): array
    {
        $this->validateId($id_veterinaire);

        $statement = $this->pdo->prepare(
            "SELECT rv.id_rendezvous, rv.id_veterinaire, rv.id_animal, rv.date_heure, rv.id_statut,
                    statut.nom_statut AS statut,
                    a.nom AS nom_animal, a.poids,
                    race.nom AS nom_race,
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
                    ) AS nom_proprietaire
             FROM rendezvous rv
             JOIN animal a ON a.id_animal = rv.id_animal
             JOIN statut ON statut.id_statut = rv.id_statut
             LEFT JOIN race ON race.id_race = a.id_race AND race.deleted_at IS NULL
             JOIN veterinaire v ON v.id_veterinaire = rv.id_veterinaire
             JOIN personne vp ON vp.id_personne = v.id_personne
             WHERE rv.id_veterinaire = :id_veterinaire
               AND rv.deleted_at IS NULL
               AND a.deleted_at IS NULL
               AND v.deleted_at IS NULL
               AND vp.deleted_at IS NULL
             ORDER BY rv.date_heure, rv.id_rendezvous"
        );
        $statement->execute([':id_veterinaire' => $id_veterinaire]);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    /** @return array<int, array<string, mixed>> */
    public function getRendezvousByClient(int $id_personne): array
    {
        $this->validateId($id_personne);

        $statement = $this->pdo->prepare(
            "SELECT rv.id_rendezvous, rv.date_heure, a.nom AS nom_animal, a.espece,
                    statut.nom_statut AS statut,
                    veterinaire.nom AS nom_veterinaire
             FROM rendezvous rv
             JOIN animal a ON a.id_animal = rv.id_animal
             JOIN statut ON statut.id_statut = rv.id_statut
             JOIN veterinaire v ON v.id_veterinaire = rv.id_veterinaire
             JOIN personne veterinaire ON veterinaire.id_personne = v.id_personne
             WHERE rv.deleted_at IS NULL
               AND a.deleted_at IS NULL
               AND v.deleted_at IS NULL
               AND veterinaire.deleted_at IS NULL
               AND EXISTS (
                 SELECT 1
                 FROM proprietaire_animal pa
                 JOIN proprietaire pr ON pr.id_proprietaire = pa.id_proprietaire
                 JOIN personne proprietaire ON proprietaire.id_personne = pr.id_personne
                 WHERE pa.id_animal = rv.id_animal
                   AND pr.id_personne = :id_personne
                   AND pa.deleted_at IS NULL
                   AND pr.deleted_at IS NULL
                   AND proprietaire.deleted_at IS NULL
               )
             ORDER BY
                CASE WHEN datetime(rv.date_heure) >= datetime('now') THEN 0 ELSE 1 END,
                CASE WHEN datetime(rv.date_heure) >= datetime('now') THEN datetime(rv.date_heure) END ASC,
                CASE WHEN datetime(rv.date_heure) < datetime('now') THEN datetime(rv.date_heure) END DESC,
                rv.id_rendezvous DESC"
        );
        $statement->execute([':id_personne' => $id_personne]);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    /** @return array<int, array<string, mixed>> */
    public function getAllStatuts(): array
    {
        return $this->pdo->query(
            'SELECT id_statut, nom_statut FROM statut ORDER BY nom_statut'
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    public function addRendezvous(
        int $id_veterinaire,
        int $id_animal,
        string $date_heure,
        int $id_statut
    ): int {
        $this->validateReference(
            'SELECT 1
             FROM veterinaire v
             JOIN personne p ON p.id_personne = v.id_personne
             WHERE v.id_veterinaire = :id
               AND v.deleted_at IS NULL
               AND p.deleted_at IS NULL',
            $id_veterinaire,
            'Vétérinaire'
        );
        $this->validateReference('SELECT 1 FROM animal WHERE id_animal = :id AND deleted_at IS NULL', $id_animal, 'Animal');
        $this->validateReference('SELECT 1 FROM statut WHERE id_statut = :id', $id_statut, 'Statut');
        $date_heure = self::normalizeDateTime($date_heure);

        $statement = $this->pdo->prepare(
            'INSERT INTO rendezvous (id_veterinaire, id_animal, date_heure, id_statut)
             VALUES (:id_veterinaire, :id_animal, :date_heure, :id_statut)'
        );
        $statement->execute([
            ':id_veterinaire' => $id_veterinaire,
            ':id_animal' => $id_animal,
            ':date_heure' => $date_heure,
            ':id_statut' => $id_statut,
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function updateRendezvous(
        int $id_rendezvous,
        string $date_heure,
        int $id_statut,
        ?int $id_veterinaire = null
    ): bool
    {
        $this->validateId($id_rendezvous);
        if ($id_veterinaire !== null) {
            $this->validateId($id_veterinaire);
        }
        $this->validateReference('SELECT 1 FROM statut WHERE id_statut = :id', $id_statut, 'Statut');
        $date_heure = self::normalizeDateTime($date_heure);

        $sql = 'UPDATE rendezvous
                SET date_heure = :date_heure, id_statut = :id_statut
                WHERE id_rendezvous = :id_rendezvous
                  AND deleted_at IS NULL';
        $params = [
            ':date_heure' => $date_heure,
            ':id_statut' => $id_statut,
            ':id_rendezvous' => $id_rendezvous,
        ];
        if ($id_veterinaire !== null) {
            $sql .= ' AND id_veterinaire = :id_veterinaire';
            $params[':id_veterinaire'] = $id_veterinaire;
        }

        $statement = $this->pdo->prepare($sql);
        $statement->execute($params);

        return $statement->rowCount() > 0;
    }

    public function deleteRendezvous(int $id_rendezvous, ?int $id_veterinaire = null): bool
    {
        $this->validateId($id_rendezvous);
        if ($id_veterinaire !== null) {
            $this->validateId($id_veterinaire);
        }

        $sql = 'UPDATE rendezvous
                SET deleted_at = CURRENT_TIMESTAMP
                WHERE id_rendezvous = :id_rendezvous
                  AND deleted_at IS NULL';
        $params = [':id_rendezvous' => $id_rendezvous];
        if ($id_veterinaire !== null) {
            $sql .= ' AND id_veterinaire = :id_veterinaire';
            $params[':id_veterinaire'] = $id_veterinaire;
        }

        $statement = $this->pdo->prepare($sql);
        $statement->execute($params);

        return $statement->rowCount() > 0;
    }

    public function migrerRendezvous(
        int $id_rendezvous,
        int $nouveau_id_veterinaire,
        ?int $id_veterinaire_actuel = null
    ): bool
    {
        $this->validateId($id_rendezvous);
        if ($id_veterinaire_actuel !== null) {
            $this->validateId($id_veterinaire_actuel);
        }
        $this->validateReference(
            'SELECT 1
             FROM veterinaire v
             JOIN personne p ON p.id_personne = v.id_personne
             WHERE v.id_veterinaire = :id
               AND v.deleted_at IS NULL
               AND p.deleted_at IS NULL',
            $nouveau_id_veterinaire,
            'Vétérinaire'
        );

        $sql = 'UPDATE rendezvous
                SET id_veterinaire = :nouveau_id_veterinaire
                WHERE id_rendezvous = :id_rendezvous
                  AND deleted_at IS NULL';
        $params = [
            ':nouveau_id_veterinaire' => $nouveau_id_veterinaire,
            ':id_rendezvous' => $id_rendezvous,
        ];
        if ($id_veterinaire_actuel !== null) {
            $sql .= ' AND id_veterinaire = :id_veterinaire_actuel';
            $params[':id_veterinaire_actuel'] = $id_veterinaire_actuel;
        }

        $statement = $this->pdo->prepare($sql);
        $statement->execute($params);

        return $statement->rowCount() > 0;
    }

    private function validateReference(string $sql, int $id, string $label): void
    {
        $this->validateId($id);
        $statement = $this->pdo->prepare($sql);
        $statement->execute([':id' => $id]);
        if ($statement->fetchColumn() === false) {
            throw new InvalidArgumentException($label . ' introuvable.');
        }
    }

    private static function normalizeDateTime(string $value): string
    {
        foreach ([
            ['!Y-m-d\TH:i', 'Y-m-d\TH:i'],
            ['!Y-m-d H:i:s', 'Y-m-d H:i:s'],
        ] as [$parseFormat, $displayFormat]) {
            $dateTime = DateTimeImmutable::createFromFormat($parseFormat, $value);
            $errors = DateTimeImmutable::getLastErrors();
            if (
                $dateTime !== false
                && ($errors === false || ($errors['warning_count'] === 0 && $errors['error_count'] === 0))
                && $dateTime->format($displayFormat) === $value
            ) {
                return $dateTime->format('Y-m-d H:i:s');
            }
        }

        throw new InvalidArgumentException('Date et heure de rendez-vous invalides.');
    }

   

}
