<?php

namespace app\models;

use InvalidArgumentException;
use RuntimeException;
use UnexpectedValueException;

class PersonneModel extends AbstractEntityModel
{
    protected const TABLE = 'personne';
    protected const PRIMARY_KEY = 'id_personne';
    protected const FIELDS = ['nom', 'email', 'mot_de_passe', 'telephone'];
    protected const REQUIRED_FIELDS = ['nom', 'email', 'mot_de_passe'];
    protected const HIDDEN_FIELDS = ['mot_de_passe'];

    /** @return array<string, mixed>|null */
    public function authenticate(string $email, string $password, ?string $ipAddress = null): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT p.id_personne, p.nom, p.email, p.mot_de_passe, r.libelle AS role
             FROM personne p
             LEFT JOIN role r ON r.id_role = p.id_role
             WHERE p.email = :email COLLATE NOCASE
               AND p.deleted_at IS NULL
             LIMIT 1'
        );
        $statement->execute([':email' => $email]);
        $user = $statement->fetch(\PDO::FETCH_ASSOC);

        if ($user === false || !password_verify($password, (string) $user['mot_de_passe'])) {
            $this->recordFailedLogin(
                $user === false ? null : (int) $user['id_personne'],
                $ipAddress
            );

            return null;
        }

        if (!is_string($user['role']) || $user['role'] === '') {
            throw new UnexpectedValueException('Le compte authentifié ne possède pas de rôle valide.');
        }

        return [
            'id_personne' => (int) $user['id_personne'],
            'nom' => (string) $user['nom'],
            'email' => (string) $user['email'],
            'roles' => [$user['role']],
        ];
    }

    private function recordFailedLogin(?int $idPersonne, ?string $ipAddress): void
    {
        if ($ipAddress !== null && filter_var($ipAddress, FILTER_VALIDATE_IP) === false) {
            $ipAddress = null;
        }

        $statement = $this->pdo->prepare(
            "INSERT INTO audit_log (action, id_utilisateur, entite_cible, id_cible, adresse_ip)
             VALUES ('login_failed', :id_utilisateur, 'personne', :id_cible, :adresse_ip)"
        );
        $statement->execute([
            ':id_utilisateur' => $idPersonne,
            ':id_cible' => $idPersonne,
            ':adresse_ip' => $ipAddress,
        ]);
    }

    /** @return array{id_personne: int, nom: string, email: string, telephone: ?string}|null */
    public function getClientProfile(int $idPersonne): ?array
    {
        $this->validateId($idPersonne);

        $statement = $this->pdo->prepare(
            "SELECT p.id_personne, p.nom, p.email, p.telephone
             FROM personne p
             JOIN role r ON r.id_role = p.id_role
             WHERE p.id_personne = :id_personne
               AND p.deleted_at IS NULL
               AND r.libelle = 'Visiteur'"
        );
        $statement->execute([':id_personne' => $idPersonne]);
        $profile = $statement->fetch(\PDO::FETCH_ASSOC);
        if ($profile === false) {
            return null;
        }

        return [
            'id_personne' => (int) $profile['id_personne'],
            'nom' => (string) $profile['nom'],
            'email' => (string) $profile['email'],
            'telephone' => $profile['telephone'] === null ? null : (string) $profile['telephone'],
        ];
    }

    /**
     * @return array{id_personne: int, nom: string, email: string, telephone: ?string}
     */
    public function updateClientProfile(
        int $idPersonne,
        string $nom,
        string $email,
        string $telephone,
        string $currentPassword
    ): array {
        $nom = trim($nom);
        $email = trim($email);
        $telephone = trim($telephone);

        if ($nom === '') {
            throw new InvalidArgumentException('Le nom est obligatoire.');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Adresse e-mail invalide.');
        }
        if (strlen($nom) > 100 || strlen($email) > 100 || strlen($telephone) > 16) {
            throw new InvalidArgumentException('Un ou plusieurs champs dépassent la longueur autorisée.');
        }

        $account = $this->getClientAccount($idPersonne);
        $this->verifyCurrentPassword($account, $currentPassword);

        $emailStatement = $this->pdo->prepare(
            'SELECT 1
             FROM personne
             WHERE email = :email COLLATE NOCASE
               AND id_personne != :id_personne
             LIMIT 1'
        );
        $emailStatement->execute([
            ':email' => $email,
            ':id_personne' => $idPersonne,
        ]);
        if ($emailStatement->fetchColumn() !== false) {
            throw new InvalidArgumentException('Cette adresse e-mail est déjà utilisée.');
        }

        $statement = $this->pdo->prepare(
            'UPDATE personne
             SET nom = :nom, email = :email, telephone = :telephone
             WHERE id_personne = :id_personne
               AND deleted_at IS NULL'
        );
        $statement->execute([
            ':nom' => $nom,
            ':email' => $email,
            ':telephone' => $telephone === '' ? null : $telephone,
            ':id_personne' => $idPersonne,
        ]);

        $profile = $this->getClientProfile($idPersonne);
        if ($profile === null) {
            throw new RuntimeException('Le compte client est introuvable après sa mise à jour.');
        }

        return $profile;
    }

    /**
     * @return array{id_personne: int, nom: string, email: string, telephone: ?string}
     */
    public function changeClientPassword(
        int $idPersonne,
        string $currentPassword,
        string $newPassword,
        string $passwordConfirmation
    ): array {
        if ($newPassword === '') {
            throw new InvalidArgumentException('Le nouveau mot de passe est obligatoire.');
        }
        $passwordLength = preg_match_all('/./us', $newPassword);
        if ($passwordLength === false || $passwordLength < 8) {
            throw new InvalidArgumentException('Le nouveau mot de passe doit contenir au moins 8 caractères.');
        }
        if ($newPassword !== $passwordConfirmation) {
            throw new InvalidArgumentException('La confirmation du mot de passe ne correspond pas.');
        }

        $account = $this->getClientAccount($idPersonne);
        $this->verifyCurrentPassword($account, $currentPassword);

        $passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);
        if ($passwordHash === false) {
            throw new RuntimeException('Impossible de sécuriser le nouveau mot de passe.');
        }

        $statement = $this->pdo->prepare(
            'UPDATE personne
             SET mot_de_passe = :mot_de_passe
             WHERE id_personne = :id_personne
               AND deleted_at IS NULL'
        );
        $statement->execute([
            ':mot_de_passe' => $passwordHash,
            ':id_personne' => $idPersonne,
        ]);

        $profile = $this->getClientProfile($idPersonne);
        if ($profile === null) {
            throw new RuntimeException('Le compte client est introuvable après la mise à jour du mot de passe.');
        }

        return $profile;
    }

    /** @return array{id_personne: int, mot_de_passe: string} */
    private function getClientAccount(int $idPersonne): array
    {
        $this->validateId($idPersonne);
        $statement = $this->pdo->prepare(
            "SELECT p.id_personne, p.mot_de_passe
             FROM personne p
             JOIN role r ON r.id_role = p.id_role
             WHERE p.id_personne = :id_personne
               AND p.deleted_at IS NULL
               AND r.libelle = 'Visiteur'"
        );
        $statement->execute([':id_personne' => $idPersonne]);
        $account = $statement->fetch(\PDO::FETCH_ASSOC);
        if ($account === false) {
            throw new InvalidArgumentException('Compte client introuvable.');
        }

        return [
            'id_personne' => (int) $account['id_personne'],
            'mot_de_passe' => (string) $account['mot_de_passe'],
        ];
    }

    /** @param array{id_personne: int, mot_de_passe: string} $account */
    private function verifyCurrentPassword(array $account, string $currentPassword): void
    {
        if (!password_verify($currentPassword, $account['mot_de_passe'])) {
            throw new InvalidArgumentException('Le mot de passe actuel est incorrect.');
        }
    }

    protected function normalizeData(array $values, bool $isUpdate): array
    {
        if (array_key_exists(':email', $values) && !filter_var($values[':email'], FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Adresse e-mail invalide.');
        }

        if (array_key_exists(':mot_de_passe', $values)) {
            if ($values[':mot_de_passe'] === null || $values[':mot_de_passe'] === '') {
                if (!$isUpdate) {
                    throw new InvalidArgumentException('Le mot de passe est obligatoire.');
                }
                unset($values[':mot_de_passe']);
            } else {
                $values[':mot_de_passe'] = password_hash((string) $values[':mot_de_passe'], PASSWORD_DEFAULT);
            }
        }

        if (!$isUpdate) {
            $roleStatement = $this->pdo->prepare(
                'SELECT id_role FROM role WHERE libelle = :libelle'
            );
            $roleStatement->execute([':libelle' => 'Visiteur']);
            $roleId = $roleStatement->fetchColumn();
            if ($roleId === false) {
                throw new RuntimeException('Le rôle Visiteur est absent de la base de données.');
            }

            $values[':id_role'] = (int) $roleId;
        }

        if ($values === []) {
            throw new InvalidArgumentException('Aucun champ modifiable fourni.');
        }

        return $values;
    }
}
