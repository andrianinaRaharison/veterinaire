<?php

namespace app\controllers;

use app\models\InscriptionClientModel;
use app\utils\AuthSession;
use flight\Engine;
use InvalidArgumentException;
use Throwable;

class ReceptionnisteController
{
    protected Engine $app;
    protected InscriptionClientModel $inscriptionModel;

    public function __construct(Engine $app)
    {
        $this->app = $app;
        $this->inscriptionModel = new InscriptionClientModel($app->db());
    }

    public function index(): void
    {
        $this->renderForm();
    }

    public function store(): void
    {
        $values = $_POST;
        if (!AuthSession::hasValidCsrfToken($values['csrf_token'] ?? null)) {
            $this->app->halt(403, 'Requête invalide.');
            return;
        }

        try {
            $this->inscriptionModel->inscrire($values);
            $_SESSION['receptionniste.flash'] = 'Le client et son chien ont été inscrits.';
            $this->app->redirect('/receptionniste/inscription');
        } catch (InvalidArgumentException $e) {
            $this->renderForm($e->getMessage(), $values, 422);
        } catch (Throwable $e) {
            error_log('ReceptionnisteController store error: ' . $e->getMessage());
            $this->renderForm('Impossible d’enregistrer le client pour le moment.', $values, 500);
        }
    }

    /** @param array<string, mixed> $values */
    private function renderForm(string $error = '', array $values = [], int $status = 200): void
    {
        $flash = $_SESSION['receptionniste.flash'] ?? null;
        unset($_SESSION['receptionniste.flash']);

        $this->app->response()->status($status);
        $this->app->render('receptionniste/inscription', [
            'title' => 'Inscrire un client',
            'authenticatedUser' => $this->app->get('auth.user'),
            'csrfToken' => AuthSession::csrfToken(),
            'error' => $error,
            'flash' => is_string($flash) ? $flash : null,
            'values' => $values,
        ]);
    }
}
