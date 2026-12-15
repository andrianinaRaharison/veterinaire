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

    public function store(): void
    {
        $this->respond(function (): array {
            $rendezvous = $this->model->create($this->requestData());
            $id = (int) $rendezvous['id_rendezvous'];
            \Flight::response()->header('Location', "/api/v1/rendezvous/$id");

            return $rendezvous;
        }, 201);
    }
}
