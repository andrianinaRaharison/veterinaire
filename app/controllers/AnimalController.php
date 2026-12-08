<?php

namespace app\controllers;

use app\models\AnimalModel;
use app\utils\AuthSession;
use flight\Engine;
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

            $this->app->render('animals/index', [
                'title' => 'Liste des animaux',
                'animals' => $this->model->getAll($filters),
                'filters' => $filters,
                'authenticatedUser' => $authenticatedUser,
                'csrfToken' => $authenticatedUser !== null ? AuthSession::csrfToken() : null,
            ]);
        } catch (Throwable $e) {
            error_log('AnimalController pageIndex error: ' . $e->getMessage());
            $this->app->halt(500, 'Impossible de charger la liste des animaux.');
        }
    }

    public function pageShow(string $id): void
    {
        $id = (int) $id;
        if ($id <= 0) {
            $this->app->halt(404, 'Animal introuvable.');
            return;
        }

        try {
            $animal = $this->model->getById($id);
        } catch (Throwable $e) {
            error_log('AnimalController pageShow error: ' . $e->getMessage());
            $this->app->halt(500, 'Impossible de charger les détails de l’animal.');
            return;
        }

        if ($animal === null) {
            $this->app->halt(404, 'Animal introuvable.');
            return;
        }

        $this->app->render('animals/show', [
            'title' => 'Détails de ' . $animal['nom'],
            'animal' => $animal,
        ]);
    }
}