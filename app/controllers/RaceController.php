<?php

namespace app\controllers;

use app\models\RaceModel;
use flight\Engine;

class RaceController extends AbstractEntityController
{
    public function __construct(Engine $app)
    {
        parent::__construct($app, new RaceModel($app->db()));
    }
}
