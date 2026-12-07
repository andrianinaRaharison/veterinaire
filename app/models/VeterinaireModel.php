<?php

namespace app\models;

class VeterinaireModel extends AbstractEntityModel
{
    protected const TABLE = 'veterinaire';
    protected const PRIMARY_KEY = 'id_veterinaire';
    protected const FIELDS = ['id_personne', 'specialite'];
    protected const REQUIRED_FIELDS = ['id_personne'];
}
