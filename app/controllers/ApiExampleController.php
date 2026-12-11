<?php

namespace app\controllers;

use flight\Engine;
use Throwable;

class ApiExampleController
{
    protected Engine $app;

    public function __construct(Engine $app)
    {
        $this->app = $app;
    }

    public function getUsers(): void
    {
        try {
            $users = $this->app->db()->query(
                'SELECT id_personne, nom, email, telephone
                 FROM personne
                 WHERE deleted_at IS NULL
                 ORDER BY id_personne'
            )->fetchAll(\PDO::FETCH_ASSOC);
            $this->app->json($users, 200, true, 'utf-8', JSON_PRETTY_PRINT);
        } catch (Throwable $e) {
            error_log('ApiExampleController getUsers error: ' . $e->getMessage());
            $this->app->json(['error' => 'Erreur lors du chargement des personnes.'], 500);
        }
    }
}
