<?php

namespace app\controllers;

use app\models\ContactUrgenceModel;
use flight\Engine;

class ContactUrgenceController extends AbstractEntityController
{
    public function __construct(Engine $app)
    {
        parent::__construct($app, new ContactUrgenceModel($app->db()));
    }
}
