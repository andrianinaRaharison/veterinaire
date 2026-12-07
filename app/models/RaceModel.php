<?php

namespace app\models;

class RaceModel extends AbstractEntityModel
{
    protected const TABLE = 'race';
    protected const PRIMARY_KEY = 'id_race';
    protected const FIELDS = ['nom', 'poids_moyen'];
    protected const REQUIRED_FIELDS = ['nom'];
}
