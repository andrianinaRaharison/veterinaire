<?php
declare(strict_types=1);

namespace app\models;

use InvalidArgumentException;
use PDO;
use RuntimeException;
use Throwable;

class AdminModel extends AbstractEntityModel
{
    /** @return array{
     *     totalAppointments: int,
     *     todayAppointments: int,
     *     upcomingAppointments: int,
     *     lateAppointments: int,
     *     totalClients: int,
     *     clientsWithAnimals: int,
     *     appointmentsByStatus: array<int, array{statut: string, total: int}>
     * }
     */
    public function getDashboardStats(): array
    {
        $appointmentCounts = $this->pdo->query(
            "SELECT COUNT(*) AS total,
                    COALESCE(SUM(CASE WHEN date(rv.date_heure) = date('now') THEN 1 ELSE 0 END), 0) AS today,
                    COALESCE(SUM(CASE WHEN datetime(rv.date_heure) >= datetime('now') THEN 1 ELSE 0 END), 0) AS upcoming,
                    COALESCE(SUM(
                        CASE
                            WHEN datetime(rv.date_heure) <= datetime('now', '-30 minutes')
                             AND s.nom_statut != 'En cours' THEN 1
                            ELSE 0
                        END
                    ), 0) AS late
             FROM rendezvous rv
             JOIN animal a ON a.id_animal = rv.id_animal AND a.deleted_at IS NULL
             JOIN veterinaire v ON v.id_veterinaire = rv.id_veterinaire AND v.deleted_at IS NULL
             JOIN personne p ON p.id_personne = v.id_personne AND p.deleted_at IS NULL
             JOIN statut s ON s.id_statut = rv.id_statut
             WHERE rv.deleted_at IS NULL"
        )->fetch(PDO::FETCH_ASSOC);

        $clientCounts = $this->pdo->query(
            'SELECT COUNT(DISTINCT pr.id_personne) AS total,
                    COUNT(DISTINCT CASE WHEN a.id_animal IS NOT NULL THEN pr.id_personne END) AS with_animals
             FROM proprietaire pr
             JOIN personne client ON client.id_personne = pr.id_personne AND client.deleted_at IS NULL
             LEFT JOIN proprietaire_animal pa ON pa.id_proprietaire = pr.id_proprietaire
                 AND pa.deleted_at IS NULL
             LEFT JOIN animal a ON a.id_animal = pa.id_animal AND a.deleted_at IS NULL
             WHERE pr.deleted_at IS NULL
               AND client.deleted_at IS NULL'
        )->fetch(PDO::FETCH_ASSOC);

        $appointmentsByStatus = $this->pdo->query(
            'SELECT s.nom_statut AS statut, COUNT(rv.id_rendezvous) AS total
             FROM statut s
             LEFT JOIN rendezvous rv ON rv.id_statut = s.id_statut
                AND rv.deleted_at IS NULL
                AND EXISTS (
                    SELECT 1
                    FROM animal a
                    JOIN veterinaire v ON v.id_veterinaire = rv.id_veterinaire
                    JOIN personne p ON p.id_personne = v.id_personne
                    WHERE a.id_animal = rv.id_animal
                      AND a.deleted_at IS NULL
                      AND v.deleted_at IS NULL
                      AND p.deleted_at IS NULL
                )
             GROUP BY s.id_statut, s.nom_statut
             ORDER BY total DESC, s.nom_statut'
        )->fetchAll(PDO::FETCH_ASSOC);

        return [
            'totalAppointments' => (int) $appointmentCounts['total'],
            'todayAppointments' => (int) $appointmentCounts['today'],
            'upcomingAppointments' => (int) $appointmentCounts['upcoming'],
            'lateAppointments' => (int) $appointmentCounts['late'],
            'totalClients' => (int) $clientCounts['total'],
            'clientsWithAnimals' => (int) $clientCounts['with_animals'],
            'appointmentsByStatus' => array_map(
                static fn (array $status): array => [
                    'statut' => (string) $status['statut'],
                    'total' => (int) $status['total'],
                ],
                $appointmentsByStatus
            ),
        ];
    }

    /** @return array<int, array<string, mixed>> */
    public function getRendezvous(bool $lateOnly = false): array
    {
        $timeFilter = $lateOnly
            ? "AND datetime(rv.date_heure) <= datetime('now', '-30 minutes')
               AND s.nom_statut != 'En cours'"
            : "AND datetime(rv.date_heure) >= datetime('now')";

        $statement = $this->pdo->query(
            "SELECT rv.id_rendezvous, rv.date_heure, rv.id_statut,
                    sa.id_statut_admin, s.nom_statut AS statut,
                    a.nom AS nom_animal, a.poids,
                    race.nom AS nom_race,
                    veterinaire.nom AS nom_veterinaire,
                    COALESCE((
                        SELECT group_concat(nom, ', ')
                        FROM (
                            SELECT DISTINCT proprietaire.nom AS nom
                            FROM proprietaire_animal pa
                            JOIN proprietaire pr ON pr.id_proprietaire = pa.id_proprietaire
                            JOIN personne proprietaire ON proprietaire.id_personne = pr.id_personne
                            WHERE pa.id_animal = a.id_animal
                              AND pa.deleted_at IS NULL
                              AND pr.deleted_at IS NULL
                              AND proprietaire.deleted_at IS NULL
                            ORDER BY proprietaire.nom
                        )
                    ), 'Non renseigné') AS nom_proprietaire
             FROM rendezvous rv
             JOIN animal a ON a.id_animal = rv.id_animal AND a.deleted_at IS NULL
             LEFT JOIN race ON race.id_race = a.id_race AND race.deleted_at IS NULL
             JOIN veterinaire v ON v.id_veterinaire = rv.id_veterinaire AND v.deleted_at IS NULL
             JOIN personne veterinaire ON veterinaire.id_personne = v.id_personne
                 AND veterinaire.deleted_at IS NULL
             JOIN statut s ON s.id_statut = rv.id_statut
             LEFT JOIN statut_admin sa ON sa.libelle = s.nom_statut
             WHERE rv.deleted_at IS NULL
               {$timeFilter}
             ORDER BY datetime(rv.date_heure), rv.id_rendezvous"
        );

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function addEmploye(
        string $nom,
        string $role,
        string $email,
        string $mot_de_passe
    ): int {
        [$nom, $role, $email] = $this->validateEmploye($nom, $role, $email);
        $roleId = $this->getRoleId($role);
        $this->ensureEmailAvailable($email);

        return $this->withinTransaction(function () use ($nom, $role, $roleId, $email, $mot_de_passe): int {
            $statement = $this->pdo->prepare(
                'INSERT INTO personne (nom, email, mot_de_passe, id_role)
                 VALUES (:nom, :email, :mot_de_passe, :id_role)'
            );
            $statement->execute([
                ':nom' => $nom,
                ':email' => $email,
                ':mot_de_passe' => $this->hashPassword($mot_de_passe),
                ':id_role' => $roleId,
            ]);

            $idPersonne = (int) $this->pdo->lastInsertId();
            if ($role === 'Veterinaire') {
                $this->ensureVeterinarianRecord($idPersonne);
            }

            return $idPersonne;
        });
    }

    public function updateEmploye(
        int $id_personne,
        string $nom,
        string $role,
        string $email,
        string $mot_de_passe,
        ?int $actorId = null
    ): bool {
        $this->validateId($id_personne);
        [$nom, $role, $email] = $this->validateEmploye($nom, $role, $email);
        $roleId = $this->getRoleId($role);
        $this->ensureEmailAvailable($email, $id_personne);

        return $this->withinTransaction(function () use (
            $id_personne,
            $nom,
            $role,
            $roleId,
            $email,
            $mot_de_passe,
            $actorId
        ): bool {
            $currentRole = $this->getEmployeRole($id_personne);
            if ($currentRole === null) {
                return false;
            }

            if ($currentRole === 'Veterinaire' && $role !== 'Veterinaire') {
                $this->removeVeterinarianRecord($id_personne, $actorId);
            }

            $params = [
                ':id_role' => $roleId,
                ':nom' => $nom,
                ':email' => $email,
                ':id_personne' => $id_personne,
            ];
            $sql = 'UPDATE personne SET id_role = :id_role, nom = :nom, email = :email';
            if (trim($mot_de_passe) !== '') {
                $sql .= ', mot_de_passe = :mot_de_passe';
                $params[':mot_de_passe'] = $this->hashPassword($mot_de_passe);
            }
            $sql .= ' WHERE id_personne = :id_personne AND deleted_at IS NULL';

            $statement = $this->pdo->prepare($sql);
            $statement->execute($params);
            if ($role === 'Veterinaire') {
                $this->ensureVeterinarianRecord($id_personne);
            }
            if ($currentRole !== $role) {
                (new AuditLogModel($this->pdo))->recordRoleChange(
                    $id_personne,
                    $actorId,
                    $currentRole,
                    $role
                );
            }

            return true;
        });
    }

    public function deleteEmploye(int $id_personne, ?int $actorId = null): bool
    {
        $this->validateId($id_personne);
        if ($actorId !== null) {
            $this->validateId($actorId);
        }

        return $this->withinTransaction(function () use ($id_personne, $actorId): bool {
            $role = $this->getEmployeRole($id_personne);
            if ($role === null) {
                return false;
            }
            if ($role === 'Veterinaire') {
                $this->removeVeterinarianRecord($id_personne, $actorId);
            }

            $statement = $this->pdo->prepare(
                'UPDATE personne
                 SET deleted_at = CURRENT_TIMESTAMP
                 WHERE id_personne = :id_personne
                   AND deleted_at IS NULL'
            );
            $statement->execute([':id_personne' => $id_personne]);
            if ($statement->rowCount() === 0) {
                return false;
            }

            (new AuditLogModel($this->pdo))->recordDeletion('personne', $id_personne, $actorId);

            return true;
        });
    }

    /** @return array<int, array<string, mixed>> */
    public function getEmployes(): array
    {
        return $this->pdo->query(
            "SELECT p.id_personne, p.nom, r.libelle AS role, p.email
             FROM personne p
             JOIN role r ON r.id_role = p.id_role
             WHERE r.libelle IN ('Receptionniste', 'Veterinaire')
               AND p.deleted_at IS NULL
             ORDER BY p.nom, p.id_personne"
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    /** @return array<int, array<string, mixed>> */
    public function getStatuts(): array
    {
        return $this->pdo->query(
            'SELECT id_statut_admin, libelle FROM statut_admin ORDER BY libelle'
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateRendezvousStatut(int $id_rendezvous, int $id_statut): bool
    {
        $this->validateId($id_rendezvous);
        $this->validateId($id_statut);

        $statement = $this->pdo->prepare(
            'SELECT s.id_statut
             FROM statut_admin sa
             JOIN statut s ON s.nom_statut = sa.libelle
             WHERE sa.id_statut_admin = :id_statut_admin'
        );
        $statement->execute([':id_statut_admin' => $id_statut]);
        $idRendezvousStatut = $statement->fetchColumn();
        if ($idRendezvousStatut === false) {
            throw new InvalidArgumentException('Statut de rendez-vous invalide.');
        }

        $statement = $this->pdo->prepare(
            'UPDATE rendezvous
             SET id_statut = :id_statut
             WHERE id_rendezvous = :id_rendezvous
               AND deleted_at IS NULL'
        );
        $statement->execute([
            ':id_statut' => (int) $idRendezvousStatut,
            ':id_rendezvous' => $id_rendezvous,
        ]);

        return $statement->rowCount() > 0;
    }

    public function deleteRendezvous(int $id_rendezvous, ?int $actorId = null): bool
    {
        $this->validateId($id_rendezvous);
        if ($actorId !== null) {
            $this->validateId($actorId);
        }

        return $this->withinTransaction(function () use ($id_rendezvous, $actorId): bool {
            $statement = $this->pdo->prepare(
                'UPDATE rendezvous
                 SET deleted_at = CURRENT_TIMESTAMP
                 WHERE id_rendezvous = :id_rendezvous AND deleted_at IS NULL'
            );
            $statement->execute([':id_rendezvous' => $id_rendezvous]);
            if ($statement->rowCount() === 0) {
                return false;
            }

            (new AuditLogModel($this->pdo))->recordDeletion('rendezvous', $id_rendezvous, $actorId);

            return true;
        });
    }

    /** @return array{string, string, string} */
    private function validateEmploye(string $nom, string $role, string $email): array
    {
        $nom = trim($nom);
        $role = trim($role);
        $email = trim($email);

        if ($nom === '') {
            throw new InvalidArgumentException('Le nom est obligatoire.');
        }
        if (!in_array($role, ['Receptionniste', 'Veterinaire'], true)) {
            throw new InvalidArgumentException('Le rôle doit être Receptionniste ou Veterinaire.');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Adresse e-mail invalide.');
        }

        return [$nom, $role, $email];
    }

    private function ensureEmailAvailable(string $email, ?int $excludedId = null): void
    {
        $sql = 'SELECT 1 FROM personne WHERE email = :email COLLATE NOCASE';
        $params = [':email' => $email];
        if ($excludedId !== null) {
            $sql .= ' AND id_personne != :id_personne';
            $params[':id_personne'] = $excludedId;
        }
        $sql .= ' LIMIT 1';

        $statement = $this->pdo->prepare($sql);
        $statement->execute($params);
        if ($statement->fetchColumn() !== false) {
            throw new InvalidArgumentException('Cette adresse e-mail est déjà utilisée.');
        }
    }

    private function hashPassword(string $password): string
    {
        if ($password === '') {
            throw new InvalidArgumentException('Le mot de passe est obligatoire.');
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        if ($hash === false) {
            throw new RuntimeException('Impossible de sécuriser le mot de passe du compte.');
        }

        return $hash;
    }

    private function getRoleId(string $role): int
    {
        $statement = $this->pdo->prepare(
            'SELECT id_role FROM role WHERE libelle = :libelle'
        );
        $statement->execute([':libelle' => $role]);
        $roleId = $statement->fetchColumn();
        if ($roleId === false) {
            throw new InvalidArgumentException('Le rôle demandé est absent de la base de données.');
        }

        return (int) $roleId;
    }

    private function getEmployeRole(int $idPersonne): ?string
    {
        $statement = $this->pdo->prepare(
            "SELECT r.libelle
             FROM personne p
             JOIN role r ON r.id_role = p.id_role
             WHERE p.id_personne = :id_personne
               AND p.deleted_at IS NULL
               AND r.libelle IN ('Receptionniste', 'Veterinaire')"
        );
        $statement->execute([':id_personne' => $idPersonne]);
        $role = $statement->fetchColumn();

        return $role === false ? null : (string) $role;
    }

    private function ensureVeterinarianRecord(int $idPersonne): void
    {
        $statement = $this->pdo->prepare(
            'SELECT id_veterinaire, deleted_at
             FROM veterinaire
             WHERE id_personne = :id_personne
             LIMIT 1'
        );
        $statement->execute([':id_personne' => $idPersonne]);
        $veterinarian = $statement->fetch(PDO::FETCH_ASSOC);
        if ($veterinarian !== false && $veterinarian['deleted_at'] === null) {
            return;
        }
        if ($veterinarian !== false) {
            $statement = $this->pdo->prepare(
                'UPDATE veterinaire SET deleted_at = NULL WHERE id_veterinaire = :id_veterinaire'
            );
            $statement->execute([':id_veterinaire' => (int) $veterinarian['id_veterinaire']]);
            return;
        }

        $statement = $this->pdo->prepare(
            'INSERT INTO veterinaire (id_personne) VALUES (:id_personne)'
        );
        $statement->execute([':id_personne' => $idPersonne]);
    }

    private function removeVeterinarianRecord(int $idPersonne, ?int $actorId = null): void
    {
        $statement = $this->pdo->prepare(
            'SELECT id_veterinaire
             FROM veterinaire
             WHERE id_personne = :id_personne AND deleted_at IS NULL'
        );
        $statement->execute([':id_personne' => $idPersonne]);
        $idVeterinaires = $statement->fetchAll(PDO::FETCH_COLUMN);
        if ($idVeterinaires === []) {
            return;
        }

        $appointmentStatement = $this->pdo->prepare(
            'SELECT 1
             FROM rendezvous
             WHERE id_veterinaire = :id_veterinaire
               AND deleted_at IS NULL
             LIMIT 1'
        );
        foreach ($idVeterinaires as $idVeterinaire) {
            $appointmentStatement->execute([':id_veterinaire' => $idVeterinaire]);
            if ($appointmentStatement->fetchColumn() !== false) {
                throw new InvalidArgumentException(
                    'Impossible de retirer ce vétérinaire : des rendez-vous lui sont associés.'
                );
            }

            $deleteStatement = $this->pdo->prepare(
                'UPDATE veterinaire
                 SET deleted_at = CURRENT_TIMESTAMP
                 WHERE id_veterinaire = :id_veterinaire AND deleted_at IS NULL'
            );
            $deleteStatement->execute([':id_veterinaire' => $idVeterinaire]);
            if ($deleteStatement->rowCount() > 0) {
                (new AuditLogModel($this->pdo))->recordDeletion(
                    'veterinaire',
                    (int) $idVeterinaire,
                    $actorId
                );
            }
        }
    }

    /** @template T
     *  @param callable(): T $callback
     *  @return T
     */
    private function withinTransaction(callable $callback)
    {
        $this->pdo->beginTransaction();
        try {
            $result = $callback();
            $this->pdo->commit();

            return $result;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }
}
