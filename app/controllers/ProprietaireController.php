<?php

namespace app\controllers;

use app\models\ProprietaireModel;
use flight\Engine;

class ProprietaireController extends AbstractEntityController
{
    public function __construct(Engine $app)
    {
        parent::__construct($app, new ProprietaireModel($app->db()));
    }
}
