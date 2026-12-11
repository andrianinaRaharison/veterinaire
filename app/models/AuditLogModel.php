<?php

namespace app\models;

use InvalidArgumentException;
use PDO;

class AuditLogModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function recordDeletion(
        string $entityType,
        int $entityId,
        ?int $userId,
        bool $permanent = false
    ): void {
        if (trim($entityType) === '' || $entityId <= 0 || ($userId !== null && $userId <= 0)) {
            throw new InvalidArgumentException('Données de journalisation invalides.');
        }

        $statement = $this->pdo->prepare(
            'INSERT INTO audit_log (action, id_utilisateur, entite_cible, id_cible)
             VALUES (:action, :id_utilisateur, :entite_cible, :id_cible)'
        );
        $statement->execute([
            ':action' => $permanent ? 'hard_delete' : 'soft_delete',
            ':id_utilisateur' => $userId,
            ':entite_cible' => $entityType,
            ':id_cible' => $entityId,
        ]);
    }

    public function recordRoleChange(
        int $personId,
        ?int $actorId,
        string $previousRole,
        string $newRole
    ): void {
        if (
            $personId <= 0
            || ($actorId !== null && $actorId <= 0)
            || trim($previousRole) === ''
            || trim($newRole) === ''
            || $previousRole === $newRole
        ) {
            throw new InvalidArgumentException('Données de changement de rôle invalides.');
        }

        $statement = $this->pdo->prepare(
            "INSERT INTO audit_log (
                action,
                id_utilisateur,
                entite_cible,
                id_cible,
                role_precedent,
                role_nouveau
             ) VALUES ('role_changed', :id_utilisateur, 'personne', :id_cible, :role_precedent, :role_nouveau)"
        );
        $statement->execute([
            ':id_utilisateur' => $actorId,
            ':id_cible' => $personId,
            ':role_precedent' => $previousRole,
            ':role_nouveau' => $newRole,
        ]);
    }
}
