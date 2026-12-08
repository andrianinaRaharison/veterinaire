<?php
declare(strict_types=1);

namespace app\middlewares;

use flight\Engine;
use InvalidArgumentException;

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
			$this->app->halt(401, 'Unauthorized');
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

		$this->app->halt(403, 'Forbidden');
	}
}
