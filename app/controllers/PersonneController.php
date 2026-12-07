<?php

namespace app\controllers;

use app\models\PersonneModel;
use flight\Engine;

class PersonneController extends AbstractEntityController
{
    public function __construct(Engine $app)
    {
        parent::__construct($app, new PersonneModel($app->db()));
    }
}
