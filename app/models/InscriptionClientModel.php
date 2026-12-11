<?php

namespace app\models;

use InvalidArgumentException;
use PDO;
use RuntimeException;
use Throwable;

class InscriptionClientModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /** @param array<string, mixed> $data */
    public function inscrire(array $data): void
    {
        $nomClient = $this->requiredString($data, 'client_nom', 'Le nom du client est obligatoire.');
        $email = $this->requiredString($data, 'client_email', 'L’adresse e-mail du client est obligatoire.');
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('L’adresse e-mail du client est invalide.');
        }

        $nomAnimal = $this->requiredString($data, 'animal_nom', 'Le nom de l’animal est obligatoire.');
        $espece = $this->requiredString($data, 'animal_espece', 'L’espèce de l’animal est obligatoire.');
        $telephone = $this->optionalString($data, 'client_telephone');
        $adresse = $this->optionalString($data, 'client_adresse');
        $race = $this->optionalString($data, 'animal_race');
        $poids = $this->optionalWeight($data, 'animal_poids');

        $this->pdo->beginTransaction();
        try {
            $roleStatement = $this->pdo->prepare(
                'SELECT id_role FROM role WHERE libelle = :libelle'
            );
            $roleStatement->execute([':libelle' => 'Visiteur']);
            $roleId = $roleStatement->fetchColumn();
            if ($roleId === false) {
                throw new RuntimeException('Le rôle Visiteur est absent de la base de données.');
            }

            $emailStatement = $this->pdo->prepare(
                'SELECT 1 FROM personne WHERE email = :email COLLATE NOCASE LIMIT 1'
            );
            $emailStatement->execute([':email' => $email]);
            if ($emailStatement->fetchColumn() !== false) {
                throw new InvalidArgumentException('Cette adresse e-mail est déjà inscrite.');
            }

            $personStatement = $this->pdo->prepare(
                'INSERT INTO personne (nom, email, mot_de_passe, telephone, id_role)
                 VALUES (:nom, :email, :mot_de_passe, :telephone, :id_role)'
            );
            $personStatement->execute([
                ':nom' => $nomClient,
                ':email' => $email,
                ':mot_de_passe' => password_hash(bin2hex(random_bytes(32)), PASSWORD_DEFAULT),
                ':telephone' => $telephone,
                ':id_role' => (int) $roleId,
            ]);
            $personId = (int) $this->pdo->lastInsertId();

            $ownerStatement = $this->pdo->prepare(
                'INSERT INTO proprietaire (id_personne, adresse) VALUES (:id_personne, :adresse)'
            );
            $ownerStatement->execute([
                ':id_personne' => $personId,
                ':adresse' => $adresse,
            ]);
            $ownerId = (int) $this->pdo->lastInsertId();

            $raceId = null;
            if ($race !== null) {
                $raceStatement = $this->pdo->prepare(
                    'SELECT id_race, deleted_at
                     FROM race
                     WHERE nom = :nom COLLATE NOCASE
                     LIMIT 1'
                );
                $raceStatement->execute([':nom' => $race]);
                $existingRace = $raceStatement->fetch(PDO::FETCH_ASSOC);

                if ($existingRace === false) {
                    $insertRaceStatement = $this->pdo->prepare(
                        'INSERT INTO race (nom) VALUES (:nom)'
                    );
                    $insertRaceStatement->execute([':nom' => $race]);
                    $raceId = (int) $this->pdo->lastInsertId();
                } else {
                    $raceId = (int) $existingRace['id_race'];
                    if ($existingRace['deleted_at'] !== null) {
                        $restoreRaceStatement = $this->pdo->prepare(
                            'UPDATE race SET deleted_at = NULL WHERE id_race = :id_race'
                        );
                        $restoreRaceStatement->execute([':id_race' => $raceId]);
                    }
                }
            }

            $animalStatement = $this->pdo->prepare(
                'INSERT INTO animal (nom, espece, poids, id_race)
                 VALUES (:nom, :espece, :poids, :id_race)'
            );
            $animalStatement->execute([
                ':nom' => $nomAnimal,
                ':espece' => $espece,
                ':poids' => $poids,
                ':id_race' => $raceId,
            ]);
            $animalId = (int) $this->pdo->lastInsertId();

            $associationStatement = $this->pdo->prepare(
                'INSERT INTO proprietaire_animal (id_proprietaire, id_animal)
                 VALUES (:id_proprietaire, :id_animal)'
            );
            $associationStatement->execute([
                ':id_proprietaire' => $ownerId,
                ':id_animal' => $animalId,
            ]);

            $this->pdo->commit();
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }

    /** @param array<string, mixed> $data */
    private function requiredString(array $data, string $key, string $message): string
    {
        $value = $data[$key] ?? null;
        if (!is_string($value) || trim($value) === '') {
            throw new InvalidArgumentException($message);
        }

        return trim($value);
    }

    /** @param array<string, mixed> $data */
    private function optionalString(array $data, string $key): ?string
    {
        $value = $data[$key] ?? '';
        if (!is_string($value)) {
            throw new InvalidArgumentException('Les informations saisies sont invalides.');
        }

        $value = trim($value);
        return $value === '' ? null : $value;
    }

    /** @param array<string, mixed> $data */
    private function optionalWeight(array $data, string $key): ?float
    {
        $value = $this->optionalString($data, $key);
        if ($value === null) {
            return null;
        }

        if (!is_numeric($value) || !is_finite((float) $value) || (float) $value <= 0) {
            throw new InvalidArgumentException('Le poids de l’animal doit être un nombre supérieur à 0.');
        }

        return (float) $value;
    }
}
