<?php

namespace app\models;

class ProprietaireModel extends AbstractEntityModel
{
    protected const TABLE = 'proprietaire';
    protected const PRIMARY_KEY = 'id_proprietaire';
    protected const FIELDS = ['id_personne', 'adresse'];
    protected const REQUIRED_FIELDS = ['id_personne'];
}
