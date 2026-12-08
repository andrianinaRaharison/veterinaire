<?php
declare(strict_types=1);

namespace app\middlewares;

use flight\Engine;
use InvalidArgumentException;
use RuntimeException;

class RoleMiddleware
{
	protected Engine $app;
	protected array $allowedRoles;

	public function __construct(Engine $app, array $allowedRoles)
	{
		if ($allowedRoles === []) {
			throw new InvalidArgumentException('Au moins un rôle autorisé est requis.');
		}

		foreach ($allowedRoles as $role) {
			if (!is_string($role) || trim($role) === '') {
				throw new InvalidArgumentException('Les rôles autorisés doivent être des libellés non vides.');
			}
		}

		$this->app = $app;
		$this->allowedRoles = $allowedRoles;
	}

	public function before(array $params): void
	{
		$user = $this->app->get('auth.user');

		if (!is_array($user) || empty($user['id_personne'])) {
			$this->haltWithError(401, 'Authentification requise pour accéder à cette ressource.');
			return;
		}

		$userRoles = $user['roles'] ?? [];
		if (!is_array($userRoles)) {
			$userRoles = [];
		}

		foreach ($userRoles as $role) {
			if (is_string($role) && in_array($role, $this->allowedRoles, true)) {
				return;
			}
		}

		$this->haltWithError(403, 'Vous n’avez pas les droits nécessaires pour accéder à cette page.');
	}

	private function haltWithError(int $status, string $message): void
	{
		$this->app->error(new RuntimeException($message, $status));
		$this->app->halt($status, $this->app->response()->getBody());
	}
}
