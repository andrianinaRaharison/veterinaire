<?php

namespace app\controllers;

use app\models\PersonneModel;
use app\models\UserPreferenceModel;
use app\utils\AuthSession;
use flight\Engine;
use Throwable;

class AuthenticationController
{
	protected Engine $app;
	protected PersonneModel $personneModel;
	protected UserPreferenceModel $userPreferenceModel;

	public function __construct(Engine $app)
	{
		$this->app = $app;
		$this->personneModel = new PersonneModel($app->db());
		$this->userPreferenceModel = new UserPreferenceModel($app->db());
	}

	public function pageLogin(): void
	{
		try {
			$user = AuthSession::currentUser();
			if ($user !== null) {
				$this->redirectAuthenticatedUser($user);
				return;
			}

			$this->renderLogin();
		} catch (Throwable $e) {
			error_log('AuthenticationController pageLogin error: ' . $e->getMessage());
			$this->app->halt(500, 'Impossible de charger la page de connexion.');
		}
	}

	public function login(): void
	{
		$email = $_POST['email'] ?? '';
		$password = $_POST['password'] ?? '';

		if (!is_string($email) || !is_string($password)) {
			$this->renderLogin(app_translate('login.invalid_fields'), '', 422);
			return;
		}

		$email = trim($email);
		if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
			$this->renderLogin(app_translate('login.invalid_fields'), $email, 422);
			return;
		}

		try {
			$user = $this->personneModel->authenticate($email, $password);
			if ($user === null) {
				$this->renderLogin(app_translate('login.invalid_credentials'), $email, 401);
				return;
			}

			AuthSession::authenticate($user);
			$preferences = $this->userPreferenceModel->getForUser((int) $user['id_personne']);
			app_set_locale($preferences['langue']);
			$this->redirectAuthenticatedUser($user);
		} catch (Throwable $e) {
			error_log('AuthenticationController login error: ' . $e->getMessage());
			$this->app->halt(500, 'Impossible de traiter la connexion.');
		}
	}

	protected function redirectAuthenticatedUser(array $user): void
	{
		$roles = is_array($user['roles'] ?? null) ? $user['roles'] : [];
		$path = match (true) {
			in_array('admin', $roles, true) => '/admin/dashboard',
			in_array('Visiteur', $roles, true) => '/espace-client',
			default => '/animaux',
		};
		$this->app->redirect($path);
	}

	public function logout(): void
	{
		try {
			if (!AuthSession::hasValidCsrfToken($_POST['csrf_token'] ?? null)) {
				$this->app->halt(403, 'Requête de déconnexion invalide.');
				return;
			}

			AuthSession::logout();
			$this->app->redirect('/animaux');
		} catch (Throwable $e) {
			error_log('AuthenticationController logout error: ' . $e->getMessage());
			$this->app->halt(500, 'Impossible de terminer la session.');
		}
	}

	protected function renderLogin(string $error = '', string $email = '', int $status = 200): void
	{
		$this->app->response()->status($status);
		$this->app->render('auth/login', [
			'error' => $error,
			'email' => $email,
		]);
	}
}
