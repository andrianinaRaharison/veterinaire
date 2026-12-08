<?php
declare(strict_types=1);

namespace app\middlewares;

use app\utils\AuthSession;
use flight\Engine;

class AuthenticationMiddleware
{
	protected Engine $app;

	public function __construct(Engine $app)
	{
		$this->app = $app;
	}

	public function before(array $params): void
	{
		$this->app->set('auth.user', null);

		$user = AuthSession::currentUser();
		if ($user === null) {
			$this->app->halt(401, 'Unauthorized');
		}

		$this->app->set('auth.user', $user);
	}
}
