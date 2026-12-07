<?php

namespace app\models;

use InvalidArgumentException;

class PersonneModel extends AbstractEntityModel
{
    protected const TABLE = 'personne';
    protected const PRIMARY_KEY = 'id_personne';
    protected const FIELDS = ['nom', 'email', 'mot_de_passe', 'telephone'];
    protected const REQUIRED_FIELDS = ['nom', 'email', 'mot_de_passe'];
    protected const HIDDEN_FIELDS = ['mot_de_passe'];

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

        if ($values === []) {
            throw new InvalidArgumentException('Aucun champ modifiable fourni.');
        }

        return $values;
    }
}
