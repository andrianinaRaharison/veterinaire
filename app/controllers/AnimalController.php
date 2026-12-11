<?php

namespace app\controllers;

use app\models\AnimalModel;
use app\utils\AuthSession;
use flight\Engine;
use RuntimeException;
use Throwable;

class AnimalController extends AbstractEntityController
{
    public function __construct(Engine $app)
    {
        parent::__construct($app, new AnimalModel($app->db()));
    }

    public function pageIndex(): void
    { 
        try {
            $authenticatedUser = AuthSession::currentUser();
            $filters = [
                'q' => isset($_GET['q']) && is_string($_GET['q']) ? trim($_GET['q']) : '',
                'sort' => isset($_GET['sort']) && is_string($_GET['sort']) ? $_GET['sort'] : 'nom',
                'dir' => isset($_GET['dir']) && is_string($_GET['dir']) ? $_GET['dir'] : 'asc',
            ];
            $requestedPage = isset($_GET['page']) && is_string($_GET['page'])
                ? filter_var($_GET['page'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])
                : false;
            $perPage = 10;
            $totalAnimals = $this->model->countAll($filters);
            $totalPages = max(1, (int) ceil($totalAnimals / $perPage));
            $currentPage = min($requestedPage !== false ?$requestedPage : 1, $totalPages);

            $this->app->render('animals/index', [
                'title' => 'Liste des animaux',
                'animals' => $this->model->getPaginated($filters, $perPage, ($currentPage - 1) * $perPage),
                'filters' => $filters,
                'pagination' => [
                    'currentPage' => $currentPage,
                    'totalPages' => $totalPages,
                    'totalItems' => $totalAnimals,
                    'perPage' => $perPage,
                ],
                'authenticatedUser' => $authenticatedUser,
                'csrfToken' => $authenticatedUser !== null ? AuthSession::csrfToken() : null,
            ]);
        } catch (Throwable $e) {
            $this->app->error($e);
            return;
        }
    }

    public function pageShow(string $id): void
    {
        $id = (int) $id;
        if ($id <= 0) {
            $this->app->error(new RuntimeException('Animal introuvable.', 404));
            return;
        }

        try {
            $animal = $this->model->getById($id);
        } catch (Throwable $e) {
            $this->app->error($e);
            return;
        }

        if ($animal === null) {
            $this->app->error(new RuntimeException('Animal introuvable.', 404));
            return;
        }

        $authenticatedUser = AuthSession::currentUser();
        $this->app->render('animals/show', [
            'title' => 'Détails de ' . $animal['nom'],
            'animal' => $animal,
            'authenticatedUser' => $authenticatedUser,
        ]);
    }
}