<?php
declare(strict_types=1);

namespace app\models;

use InvalidArgumentException;
use PDO;
use RuntimeException;
use Throwable;

class TrashModel
{
    private const RETENTION_DAYS = 30;

    private const ENTITIES = [
        'personne' => [
            'table' => 'personne',
            'primary_key' => 'id_personne',
            'label' => 'Personne',
            'label_sql' => 't.nom',
            'dependencies' => [
                ['type' => 'proprietaire', 'foreign_key' => 'id_personne'],
                ['type' => 'contact_urgence', 'foreign_key' => 'id_personne'],
                ['type' => 'veterinaire', 'foreign_key' => 'id_personne'],
            ],
        ],
        'race' => [
            'table' => 'race',
            'primary_key' => 'id_race',
            'label' => 'Race',
            'label_sql' => 't.nom',
            'dependencies' => [
                ['type' => 'animal', 'foreign_key' => 'id_race'],
            ],
        ],
        'animal' => [
            'table' => 'animal',
            'primary_key' => 'id_animal',
            'label' => 'Animal',
            'label_sql' => 't.nom',
            'dependencies' => [
                ['type' => 'proprietaire_animal', 'foreign_key' => 'id_animal'],
                ['type' => 'contact_urgence', 'foreign_key' => 'id_animal'],
                ['type' => 'rendezvous', 'foreign_key' => 'id_animal'],
            ],
        ],
        'proprietaire' => [
            'table' => 'proprietaire',
            'primary_key' => 'id_proprietaire',
            'label' => 'Propriétaire',
            'label_sql' => "COALESCE((SELECT p.nom FROM personne p WHERE p.id_personne = t.id_personne), 'Propriétaire #' || t.id_proprietaire)",
            'dependencies' => [
                ['type' => 'proprietaire_animal', 'foreign_key' => 'id_proprietaire'],
            ],
        ],
        'proprietaire_animal' => [
            'table' => 'proprietaire_animal',
            'primary_key' => 'id_proprietaire_animal',
            'label' => 'Association propriétaire-animal',
            'label_sql' => "'Propriétaire #' || t.id_proprietaire || ' - animal #' || t.id_animal",
            'dependencies' => [],
        ],
        'contact_urgence' => [
            'table' => 'contact_urgence',
            'primary_key' => 'id_contact_urgence',
            'label' => 'Contact d’urgence',
            'label_sql' => "COALESCE((SELECT p.nom FROM personne p WHERE p.id_personne = t.id_personne), 'Contact') || ' - animal #' || t.id_animal",
            'dependencies' => [],
        ],
        'veterinaire' => [
            'table' => 'veterinaire',
            'primary_key' => 'id_veterinaire',
            'label' => 'Vétérinaire',
            'label_sql' => "COALESCE((SELECT p.nom FROM personne p WHERE p.id_personne = t.id_personne), 'Vétérinaire #' || t.id_veterinaire)",
            'dependencies' => [
                ['type' => 'rendezvous', 'foreign_key' => 'id_veterinaire'],
            ],
        ],
        'rendezvous' => [
            'table' => 'rendezvous',
            'primary_key' => 'id_rendezvous',
            'label' => 'Rendez-vous',
            'label_sql' => "'Rendez-vous du ' || t.date_heure || ' - animal #' || t.id_animal",
            'dependencies' => [],
        ],
    ];

    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    /** @return array<string, string> */
    public function getEntityTypes(): array
    {
        $types = [];
        foreach (self::ENTITIES as $type => $entity) {
            $types[$type] = $entity['label'];
        }

        return $types;
    }

    /** @return array<int, array{entity_type: string, entity_label: string, record_id: int, record_label: string, deleted_at: string}> */
    public function getDeletedItems(?string $filterType = null): array
    {
        if ($filterType !== null) {
            $this->entity($filterType);
        }

        $items = [];
        foreach (self::ENTITIES as $entityType => $entity) {
            if ($filterType !== null && $entityType !== $filterType) {
                continue;
            }
            $sql = sprintf(
                'SELECT :entity_type AS entity_type, :entity_label AS entity_label,
                        t.%s AS record_id, %s AS record_label, t.deleted_at
                 FROM %s t
                 WHERE t.deleted_at IS NOT NULL',
                $entity['primary_key'],
                $entity['label_sql'],
                $entity['table']
            );
            $statement = $this->pdo->prepare($sql);
            $statement->execute([
                ':entity_type' => $entityType,
                ':entity_label' => $entity['label'],
            ]);
            $items = array_merge($items, $statement->fetchAll(PDO::FETCH_ASSOC));
        }

        usort($items, static function (array $left, array $right): int {
            return strcmp((string) $right['deleted_at'], (string) $left['deleted_at']);
        });

        return $items;
    }

    /** @return array<int, array<string, mixed>> */
    public function getRecentActions(int $limit = 100): array
    {
        if ($limit < 1 || $limit > 500) {
            throw new InvalidArgumentException('Limite de consultation invalide.');
        }

        $statement = $this->pdo->prepare(
            'SELECT action, entity_label, record_id, record_label, actor_name, created_at
             FROM corbeille_action
             ORDER BY id_corbeille_action DESC
             LIMIT :limit'
        );
        $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function restore(string $type, int $id, int $actorId, string $actorName): bool
    {
        $this->validateId($id);
        $this->validateActor($actorId);
        $entity = $this->entity($type);
        $this->pdo->beginTransaction();

        try {
            $statement = $this->pdo->prepare(sprintf(
                'SELECT %s AS record_label, deleted_at
                 FROM %s t
                 WHERE %s = :id',
                $entity['label_sql'],
                $entity['table'],
                $entity['primary_key']
            ));
            $statement->execute([':id' => $id]);
            $record = $statement->fetch(PDO::FETCH_ASSOC);
            if ($record === false || $record['deleted_at'] === null) {
                throw new InvalidArgumentException('Élément supprimé introuvable.');
            }
            if ($this->isExpired((string) $record['deleted_at'])) {
                throw new InvalidArgumentException('Le délai de restauration de 30 jours est écoulé.');
            }

            $statement = $this->pdo->prepare(sprintf(
                'UPDATE %s SET deleted_at = NULL WHERE %s = :id AND deleted_at IS NOT NULL',
                $entity['table'],
                $entity['primary_key']
            ));
            $statement->execute([':id' => $id]);
            if ($statement->rowCount() !== 1) {
                throw new InvalidArgumentException('Élément supprimé introuvable.');
            }

            $this->writeAction('Restauration', $entity['label'], $id, (string) $record['record_label'], $actorId, $actorName);
            $this->pdo->commit();

            return true;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }

    public function permanentlyDelete(string $type, int $id, int $actorId, string $actorName): bool
    {
        $this->validateId($id);
        $this->validateActor($actorId);
        $this->entity($type);
        $this->pdo->beginTransaction();

        try {
            $deleted = $this->deleteDeletedEntity($type, $id, 'Suppression définitive', $actorId, $actorName);
            $this->pdo->commit();

            return $deleted;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }

    /**
     * @return array{deleted: int, blocked: array<int, array{entity_type: string, record_id: int, reason: string}>}
     */
    public function purgeExpired(): array
    {
        $expiredItems = $this->getExpiredItems();
        $deleted = 0;
        $blocked = [];

        foreach ($expiredItems as $item) {
            $type = (string) $item['entity_type'];
            $id = (int) $item['record_id'];
            $this->pdo->beginTransaction();

            try {
                if ($this->deleteDeletedEntity($type, $id, 'Purge automatique', null, 'Système')) {
                    $deleted++;
                }
                $this->pdo->commit();
            } catch (InvalidArgumentException $e) {
                if ($this->pdo->inTransaction()) {
                    $this->pdo->rollBack();
                }
                $blocked[] = [
                    'entity_type' => $type,
                    'record_id' => $id,
                    'reason' => $e->getMessage(),
                ];
            } catch (Throwable $e) {
                if ($this->pdo->inTransaction()) {
                    $this->pdo->rollBack();
                }
                throw $e;
            }
        }

        return ['deleted' => $deleted, 'blocked' => $blocked];
    }

    private function deleteDeletedEntity(
        string $type,
        int $id,
        string $action,
        ?int $actorId,
        string $actorName
    ): bool {
        $entity = $this->entity($type);
        $statement = $this->pdo->prepare(sprintf(
            'SELECT %s AS record_label, deleted_at
             FROM %s t
             WHERE %s = :id',
            $entity['label_sql'],
            $entity['table'],
            $entity['primary_key']
        ));
        $statement->execute([':id' => $id]);
        $record = $statement->fetch(PDO::FETCH_ASSOC);
        if ($record === false) {
            return false;
        }
        if ($record['deleted_at'] === null) {
            throw new InvalidArgumentException(
                $entity['label'] . ' #' . $id . ' n’est plus dans la corbeille et ne peut pas être supprimé.'
            );
        }

        foreach ($entity['dependencies'] as $dependency) {
            $child = $this->entity($dependency['type']);
            $statement = $this->pdo->prepare(sprintf(
                'SELECT %s AS record_id, deleted_at
                 FROM %s
                 WHERE %s = :id',
                $child['primary_key'],
                $child['table'],
                $dependency['foreign_key']
            ));
            $statement->execute([':id' => $id]);

            foreach ($statement->fetchAll(PDO::FETCH_ASSOC) as $dependentRecord) {
                $dependentId = (int) $dependentRecord['record_id'];
                if ($dependentRecord['deleted_at'] === null) {
                    throw new InvalidArgumentException(
                        'Suppression bloquée : ' . $child['label'] . ' #' . $dependentId
                        . ' est encore actif. Placez-le d’abord dans la corbeille.'
                    );
                }
                if ($action === 'Purge automatique' && !$this->isExpired((string) $dependentRecord['deleted_at'])) {
                    throw new InvalidArgumentException(
                        'Purge différée : ' . $child['label'] . ' #' . $dependentId
                        . ' n’a pas encore atteint le délai de conservation de 30 jours.'
                    );
                }
                $this->deleteDeletedEntity(
                    $dependency['type'],
                    $dependentId,
                    $action,
                    $actorId,
                    $actorName
                );
            }
        }

        $statement = $this->pdo->prepare(sprintf(
            'DELETE FROM %s WHERE %s = :id AND deleted_at IS NOT NULL',
            $entity['table'],
            $entity['primary_key']
        ));
        $statement->execute([':id' => $id]);
        if ($statement->rowCount() !== 1) {
            return false;
        }

        $this->writeAction($action, $entity['label'], $id, (string) $record['record_label'], $actorId, $actorName);

        return true;
    }

    /** @return array<int, array{entity_type: string, record_id: int}> */
    private function getExpiredItems(): array
    {
        $items = [];
        foreach (self::ENTITIES as $type => $entity) {
            $statement = $this->pdo->prepare(sprintf(
                'SELECT :entity_type AS entity_type, %s AS record_id
                 FROM %s
                 WHERE deleted_at IS NOT NULL
                   AND datetime(deleted_at) <= datetime(\'now\', \'-%d days\')',
                $entity['primary_key'],
                $entity['table'],
                self::RETENTION_DAYS
            ));
            $statement->execute([':entity_type' => $type]);
            $items = array_merge($items, $statement->fetchAll(PDO::FETCH_ASSOC));
        }

        return $items;
    }

    private function isExpired(string $deletedAt): bool
    {
        $statement = $this->pdo->prepare(
            'SELECT datetime(:deleted_at) <= datetime(\'now\', :retention)'
        );
        $statement->execute([
            ':deleted_at' => $deletedAt,
            ':retention' => '-' . self::RETENTION_DAYS . ' days',
        ]);

        return (bool) $statement->fetchColumn();
    }

    private function writeAction(
        string $action,
        string $entityLabel,
        int $recordId,
        string $recordLabel,
        ?int $actorId,
        string $actorName
    ): void {
        $statement = $this->pdo->prepare(
            'INSERT INTO corbeille_action
                (action, entity_label, record_id, record_label, actor_id, actor_name)
             VALUES
                (:action, :entity_label, :record_id, :record_label, :actor_id, :actor_name)'
        );
        $statement->execute([
            ':action' => $action,
            ':entity_label' => $entityLabel,
            ':record_id' => $recordId,
            ':record_label' => $recordLabel,
            ':actor_id' => $actorId,
            ':actor_name' => $actorName,
        ]);
    }

    /** @return array{table: string, primary_key: string, label: string, label_sql: string, dependencies: array<int, array{type: string, foreign_key: string}>} */
    private function entity(string $type): array
    {
        if (!isset(self::ENTITIES[$type])) {
            throw new InvalidArgumentException('Type d’élément de corbeille invalide.');
        }

        return self::ENTITIES[$type];
    }

    private function validateId(int $id): void
    {
        if ($id < 1) {
            throw new InvalidArgumentException('Identifiant invalide.');
        }
    }

    private function validateActor(int $actorId): void
    {
        if ($actorId < 1) {
            throw new InvalidArgumentException('Utilisateur administrateur invalide.');
        }
    }
}
