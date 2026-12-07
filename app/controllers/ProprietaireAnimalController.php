<?php

namespace app\controllers;

use app\models\ProprietaireAnimalModel;
use flight\Engine;

class ProprietaireAnimalController extends AbstractEntityController
{
    public function __construct(Engine $app)
    {
        parent::__construct($app, new ProprietaireAnimalModel($app->db()));
    }
}
