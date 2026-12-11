<?php
declare(strict_types=1);

namespace app\models;

use InvalidArgumentException;
use PDO;
use RuntimeException;

class AdminModel extends AbstractEntityModel
{
    /** @return array{
     *     totalAppointments: int,
     *     todayAppointments: int,
     *     upcomingAppointments: int,
     *     totalClients: int,
     *     clientsWithAnimals: int,
     *     appointmentsByStatus: array<int, array{statut: string, total: int}>
     * }
     */
    public function getDashboardStats(): array
    {
        $appointmentCounts = $this->pdo->query(
            "SELECT COUNT(*) AS total,
                    COALESCE(SUM(CASE WHEN date(date_heure) = date('now') THEN 1 ELSE 0 END), 0) AS today,
                    COALESCE(SUM(CASE WHEN datetime(date_heure) >= datetime('now') THEN 1 ELSE 0 END), 0) AS upcoming
             FROM rendezvous"
        )->fetch(PDO::FETCH_ASSOC);

        $clientCounts = $this->pdo->query(
            'SELECT COUNT(DISTINCT pr.id_personne) AS total,
                    COUNT(DISTINCT CASE WHEN pa.id_animal IS NOT NULL THEN pr.id_personne END) AS with_animals
             FROM proprietaire pr
             LEFT JOIN proprietaire_animal pa ON pa.id_proprietaire = pr.id_proprietaire'
        )->fetch(PDO::FETCH_ASSOC);

        $appointmentsByStatus = $this->pdo->query(
            'SELECT s.nom_statut AS statut, COUNT(rv.id_rendezvous) AS total
             FROM statut s
             LEFT JOIN rendezvous rv ON rv.id_statut = s.id_statut
             GROUP BY s.id_statut, s.nom_statut
             ORDER BY total DESC, s.nom_statut'
        )->fetchAll(PDO::FETCH_ASSOC);

        return [
            'totalAppointments' => (int) $appointmentCounts['total'],
            'todayAppointments' => (int) $appointmentCounts['today'],
            'upcomingAppointments' => (int) $appointmentCounts['upcoming'],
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
    public function getRendezvous(): array
    {
        return $this->pdo->query(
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
                            ORDER BY proprietaire.nom
                        )
                    ), 'Non renseigné') AS nom_proprietaire
             FROM rendezvous rv
             JOIN animal a ON a.id_animal = rv.id_animal
             LEFT JOIN race ON race.id_race = a.id_race
             JOIN veterinaire v ON v.id_veterinaire = rv.id_veterinaire
             JOIN personne veterinaire ON veterinaire.id_personne = v.id_personne
             JOIN statut s ON s.id_statut = rv.id_statut
             LEFT JOIN statut_admin sa ON sa.libelle = s.nom_statut
             WHERE datetime(rv.date_heure) >= datetime('now')
             ORDER BY datetime(rv.date_heure), rv.id_rendezvous"
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    public function addEmploye(
        string $nom,
        string $prenom,
        string $role,
        string $email,
        string $mot_de_passe
    ): int {
        [$nom, $prenom, $role, $email] = $this->validateEmploye($nom, $prenom, $role, $email);
        $this->ensureEmailAvailable($email);

        $statement = $this->pdo->prepare(
            'INSERT INTO employes (nom, prenom, role, email, mot_de_passe)
             VALUES (:nom, :prenom, :role, :email, :mot_de_passe)'
        );
        $statement->execute([
            ':nom' => $nom,
            ':prenom' => $prenom,
            ':role' => $role,
            ':email' => $email,
            ':mot_de_passe' => $this->hashPassword($mot_de_passe),
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function updateEmploye(
        int $id_employe,
        string $nom,
        string $prenom,
        string $role,
        string $email,
        string $mot_de_passe
    ): bool {
        $this->validateId($id_employe);
        [$nom, $prenom, $role, $email] = $this->validateEmploye($nom, $prenom, $role, $email);
        $this->ensureEmailAvailable($email, $id_employe);

        $params = [
            ':nom' => $nom,
            ':prenom' => $prenom,
            ':role' => $role,
            ':email' => $email,
            ':id_employe' => $id_employe,
        ];
        $sql = 'UPDATE employes
                SET nom = :nom, prenom = :prenom, role = :role, email = :email';
        if (trim($mot_de_passe) !== '') {
            $sql .= ', mot_de_passe = :mot_de_passe';
            $params[':mot_de_passe'] = $this->hashPassword($mot_de_passe);
        }
        $sql .= ' WHERE id_employe = :id_employe';

        $statement = $this->pdo->prepare($sql);
        $statement->execute($params);

        return $statement->rowCount() > 0;
    }

    public function deleteEmploye(int $id_employe): bool
    {
        $this->validateId($id_employe);
        $statement = $this->pdo->prepare('DELETE FROM employes WHERE id_employe = :id_employe');
        $statement->execute([':id_employe' => $id_employe]);

        return $statement->rowCount() > 0;
    }

    /** @return array<int, array<string, mixed>> */
    public function getEmployes(): array
    {
        return $this->pdo->query(
            'SELECT id_employe, nom, prenom, role, email
             FROM employes
             ORDER BY nom, prenom, id_employe'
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
             WHERE id_rendezvous = :id_rendezvous'
        );
        $statement->execute([
            ':id_statut' => (int) $idRendezvousStatut,
            ':id_rendezvous' => $id_rendezvous,
        ]);

        return $statement->rowCount() > 0;
    }

    public function deleteRendezvous(int $id_rendezvous): bool
    {
        $this->validateId($id_rendezvous);
        $statement = $this->pdo->prepare(
            'DELETE FROM rendezvous WHERE id_rendezvous = :id_rendezvous'
        );
        $statement->execute([':id_rendezvous' => $id_rendezvous]);

        return $statement->rowCount() > 0;
    }

    /** @return array{string, string, string, string} */
    private function validateEmploye(string $nom, string $prenom, string $role, string $email): array
    {
        $nom = trim($nom);
        $prenom = trim($prenom);
        $role = trim($role);
        $email = trim($email);

        if ($nom === '' || $prenom === '') {
            throw new InvalidArgumentException('Le nom et le prénom sont obligatoires.');
        }
        if (!in_array($role, ['Receptionniste', 'Veterinaire'], true)) {
            throw new InvalidArgumentException('Le rôle doit être Receptionniste ou Veterinaire.');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Adresse e-mail invalide.');
        }

        return [$nom, $prenom, $role, $email];
    }

    private function ensureEmailAvailable(string $email, ?int $excludedId = null): void
    {
        $sql = 'SELECT 1 FROM employes WHERE email = :email COLLATE NOCASE';
        $params = [':email' => $email];
        if ($excludedId !== null) {
            $sql .= ' AND id_employe != :id_employe';
            $params[':id_employe'] = $excludedId;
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
            throw new RuntimeException('Impossible de sécuriser le mot de passe de l’employé.');
        }

        return $hash;
    }
}
