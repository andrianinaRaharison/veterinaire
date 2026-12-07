<?php

namespace app\controllers;

use app\models\VeterinaireModel;
use flight\Engine;

class VeterinaireController extends AbstractEntityController
{
    public function __construct(Engine $app)
    {
        parent::__construct($app, new VeterinaireModel($app->db()));
    }
}
