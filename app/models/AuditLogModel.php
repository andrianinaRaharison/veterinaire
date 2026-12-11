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
}
