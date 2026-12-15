<?php

namespace app\api\v1;

use app\controllers\AbstractEntityController;
use app\models\RendezvousModel;
use flight\Engine;

class RendezvousController extends AbstractEntityController
{
    public function __construct(Engine $app)
    {
        parent::__construct($app, new RendezvousModel($app->db()));
    }
}
