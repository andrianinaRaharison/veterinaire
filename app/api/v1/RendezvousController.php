<?php

namespace app\api\v1;

use app\controllers\AbstractEntityController;
use app\controllers\EntityNotFoundException;
use app\controllers\EntityValidationException;
use app\models\RendezvousModel;
use flight\Engine;

class RendezvousController extends AbstractEntityController
{
    private RendezvousModel $rendezvousModel;

    public function __construct(Engine $app)
    {
        $this->rendezvousModel = new RendezvousModel($app->db());
        parent::__construct($app, $this->rendezvousModel);
    }

    public function store(): void
    {
        $this->respond(function (): array {
            $data = $this->requestData();
            $errors = $this->validationErrors($data);
            if ($errors !== []) {
                throw new EntityValidationException($errors);
            }

            $rendezvous = $this->model->create($data);
            $id = (int) $rendezvous['id_rendezvous'];
            \Flight::response()->header('Location', "/api/v1/rendezvous/$id");

            return $rendezvous;
        }, 201);
    }

    public function update(string $id): void
    {
        $this->respond(function () use ($id): array {
            $id = (int) $id;
            $existing = $this->model->getById($id);
            if ($existing === null) {
                throw new EntityNotFoundException('Enregistrement introuvable.');
            }

            $data = $this->requestData();
            $errors = $this->validationErrors(array_merge($existing, $data));
            if ($errors !== []) {
                throw new EntityValidationException($errors);
            }

            $rendezvous = $this->model->update($id, $data);
            if ($rendezvous === null) {
                throw new EntityNotFoundException('Enregistrement introuvable.');
            }

            return $rendezvous;
        });
    }

    /** @param array<string, mixed> $data
     *  @return array<string, string>
     */
    private function validationErrors(array $data): array
    {
        $errors = RendezvousModel::valider($data);
        if ($errors !== []) {
            return $errors;
        }

        return $this->rendezvousModel->validerReferences($data);
    }
}
