<?php
declare(strict_types=1);

namespace app\models;

use InvalidArgumentException;
use PDO;

class UserPreferenceModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /** @return array{langue: string, notifications_enabled: bool} */
    public function getForUser(int $idPersonne): array
    {
        $this->validateUserId($idPersonne);

        $statement = $this->pdo->prepare(
            'SELECT langue, notifications_enabled
             FROM user_preference
             WHERE id_personne = :id_personne'
        );
        $statement->execute([':id_personne' => $idPersonne]);
        $preferences = $statement->fetch(PDO::FETCH_ASSOC);
        if ($preferences === false) {
            return [
                'langue' => 'fr',
                'notifications_enabled' => false,
            ];
        }

        return [
            'langue' => (string) $preferences['langue'],
            'notifications_enabled' => (bool) $preferences['notifications_enabled'],
        ];
    }

    /** @return array{langue: string, notifications_enabled: bool} */
    public function saveForUser(int $idPersonne, string $langue, bool $notificationsEnabled): array
    {
        $this->validateUserId($idPersonne);
        if (!in_array($langue, ['fr', 'mg'], true)) {
            throw new InvalidArgumentException('La langue sélectionnée n’est pas prise en charge.');
        }

        $userStatement = $this->pdo->prepare(
            'SELECT 1
             FROM personne
             WHERE id_personne = :id_personne
               AND deleted_at IS NULL'
        );
        $userStatement->execute([':id_personne' => $idPersonne]);
        if ($userStatement->fetchColumn() === false) {
            throw new InvalidArgumentException('Compte utilisateur introuvable.');
        }

        $statement = $this->pdo->prepare(
            'INSERT INTO user_preference (id_personne, langue, notifications_enabled)
             VALUES (:id_personne, :langue, :notifications_enabled)
             ON CONFLICT (id_personne) DO UPDATE SET
                 langue = excluded.langue,
                 notifications_enabled = excluded.notifications_enabled'
        );
        $statement->execute([
            ':id_personne' => $idPersonne,
            ':langue' => $langue,
            ':notifications_enabled' => $notificationsEnabled ? 1 : 0,
        ]);

        return $this->getForUser($idPersonne);
    }

    private function validateUserId(int $idPersonne): void
    {
        if ($idPersonne < 1) {
            throw new InvalidArgumentException('Identifiant utilisateur invalide.');
        }
    }
}
