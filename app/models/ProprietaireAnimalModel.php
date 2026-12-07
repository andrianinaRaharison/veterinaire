<?php

namespace app\models;

class ProprietaireAnimalModel extends AbstractEntityModel
{
    protected const TABLE = 'proprietaire_animal';
    protected const PRIMARY_KEY = 'id_proprietaire_animal';
    protected const FIELDS = ['id_proprietaire', 'id_animal'];
    protected const REQUIRED_FIELDS = ['id_proprietaire', 'id_animal'];
}
