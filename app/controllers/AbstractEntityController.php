<?php

namespace app\controllers;

use app\models\AbstractEntityModel;
use app\utils\AuthSession;
use flight\Engine;
use InvalidArgumentException;
use JsonException;
use Throwable;

abstract class AbstractEntityController
{
    protected Engine $app;
    protected AbstractEntityModel $model;

    public function __construct(Engine $app, AbstractEntityModel $model)
    {
        $this->app = $app;
        $this->model = $model;
    }

    public function index(): void
    {
        $this->respond(function (): array {
            return $this->model->getAll();
        });
    }

    public function show(string $id): void
    {
        $this->respond(function () use ($id): array {
            $entity = $this->model->getById((int) $id);
            if ($entity === null) {
                throw new EntityNotFoundException('Enregistrement introuvable.');
            }

            return $entity;
        });
    }

    public function store(): void
    {
        $this->respond(function (): array {
            return $this->model->create($this->requestData());
        }, 201);
    }

    public function update(string $id): void
    {
        $this->respond(function () use ($id): array {
            $entity = $this->model->update((int) $id, $this->requestData());
            if ($entity === null) {
                throw new EntityNotFoundException('Enregistrement introuvable.');
            }

            return $entity;
        });
    }

    public function destroy(string $id): void
    {
        if (!AuthSession::hasValidCsrfToken($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null)) {
            $this->app->json(['error' => 'Requête invalide.'], 403);
            return;
        }

        $this->respond(function () use ($id): array {
            if (!$this->model->delete((int) $id)) {
                throw new EntityNotFoundException('Enregistrement introuvable.');
            }

            return ['success' => true];
        });
    }

    /** @param callable(): array $action */
    protected function respond(callable $action, int $successStatus = 200): void
    {
        try {
            $this->app->json($action(), $successStatus, true, 'utf-8', JSON_PRETTY_PRINT);
        } catch (EntityNotFoundException $e) {
            $this->app->json(['error' => $e->getMessage()], 404);
        } catch (InvalidArgumentException $e) {
            $this->app->json(['error' => $e->getMessage()], 422);
        } catch (Throwable $e) {
            error_log(static::class . ' error: ' . $e->getMessage());
            $this->app->json(['error' => 'Erreur serveur.'], 500);
        }
    }

    /** @return array<string, mixed> */
    protected function requestData(): array
    {
        $body = $this->app->request()->getBody();
        if ($body === '' || $body === null) {
            return $_POST;
        }

        try {
            $data = json_decode($body, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $e) {
            throw new InvalidArgumentException('Le corps de la requête JSON est invalide.');
        }

        if (!is_array($data)) {
            throw new InvalidArgumentException('Le corps de la requête doit être un objet JSON.');
        }

        return $data;
    }
}

class EntityNotFoundException extends \RuntimeException
{
}
