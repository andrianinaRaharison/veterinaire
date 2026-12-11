<?php
declare(strict_types=1);

namespace app\middlewares;

use app\utils\AuthSession;
use flight\Engine;
use RuntimeException;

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
			$this->app->error(new RuntimeException('Authentification requise pour accéder à cette ressource.', 401));
			$this->app->halt(401, $this->app->response()->getBody());
			return;
		}

		$statement = $this->app->db()->prepare(
			'SELECT 1 FROM personne WHERE id_personne = :id AND deleted_at IS NULL'
		);
		$statement->execute([':id' => $user['id_personne']]);
		if ($statement->fetchColumn() === false) {
			AuthSession::logout();
			$this->app->error(new RuntimeException('Le compte n’est plus actif.', 401));
			$this->app->halt(401, $this->app->response()->getBody());
			return;
		}

		$this->app->set('auth.user', $user);
	}
}
