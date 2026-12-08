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
    public function authenticate(string $email, string $password): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT p.id_personne, p.nom, p.email, p.mot_de_passe, r.libelle AS role
             FROM personne p
             LEFT JOIN role r ON r.id_role = p.id_role
             WHERE p.email = :email COLLATE NOCASE
             LIMIT 1'
        );
        $statement->execute([':email' => $email]);
        $user = $statement->fetch(\PDO::FETCH_ASSOC);

        if ($user === false || !password_verify($password, (string) $user['mot_de_passe'])) {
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
