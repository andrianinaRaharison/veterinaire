<?php

namespace app\controllers;

use app\models\AbstractEntityModel;
use app\utils\AuthSession;
use flight\Engine;
use InvalidArgumentException;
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
        } catch (InvalidJsonBodyException $e) {
            \Reponse::erreur('Corps JSON invalide', 400);
        } catch (EntityValidationException $e) {
            $this->app->json(['errors' => $e->errors()], 400);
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

        $data = json_decode($body, true);
        if (!is_array($data)) {
            throw new InvalidJsonBodyException();
        }

        return $data;
    }
}

class EntityNotFoundException extends \RuntimeException
{
}

class InvalidJsonBodyException extends \RuntimeException
{
}

class EntityValidationException extends \RuntimeException
{
    /** @var array<string, string> */
    private array $validationErrors;

    /** @param array<string, string> $validationErrors */
    public function __construct(array $validationErrors)
    {
        $this->validationErrors = $validationErrors;
        parent::__construct('Les données envoyées sont invalides.');
    }

    /** @return array<string, string> */
    public function errors(): array
    {
        return $this->validationErrors;
    }
}
