<?php
declare(strict_types=1);

namespace app\utils;

use RuntimeException;

class AuthSession
{
	public static function start(): void
	{
		if (session_status() === PHP_SESSION_NONE && session_start([
			'use_strict_mode' => 1,
			'cookie_httponly' => 1,
			'cookie_samesite' => 'Lax',
			'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
		]) !== true) {
			throw new RuntimeException('Impossible de démarrer la session.');
		}
	}

	/** @return array<string, mixed>|null */
	public static function currentUser(): ?array
	{
		self::start();

		$auth = $_SESSION['auth'] ?? null;
		$user = is_array($auth) ? ($auth['user'] ?? null) : null;
		if (!is_array($user)) {
			return null;
		}

		$personId = filter_var($user['id_personne'] ?? null, FILTER_VALIDATE_INT);
		$roles = $user['roles'] ?? null;
		if ($personId === false || $personId < 1 || !is_array($roles)) {
			return null;
		}

		$validRoles = [];
		foreach ($roles as $role) {
			if (is_string($role) && trim($role) !== '') {
				$validRoles[] = $role;
			}
		}
		if ($validRoles === []) {
			return null;
		}

		$user['id_personne'] = $personId;
		$user['roles'] = $validRoles;

		return $user;
	}

	/** @param array<string, mixed> $user */
	public static function authenticate(array $user): void
	{
		self::start();

		$personId = filter_var($user['id_personne'] ?? null, FILTER_VALIDATE_INT);
		$roles = $user['roles'] ?? null;
		if ($personId === false || $personId < 1 || !is_array($roles) || $roles === []) {
			throw new RuntimeException('Les informations du compte authentifié sont invalides.');
		}

		if (session_regenerate_id(true) !== true) {
			throw new RuntimeException('Impossible de renouveler la session.');
		}

		$user['id_personne'] = $personId;
		$_SESSION['auth']['user'] = $user;
	}

	public static function logout(): void
	{
		self::start();
		$_SESSION = [];

		if (ini_get('session.use_cookies')) {
			$cookie = session_get_cookie_params();
			if (!setcookie(
				session_name(),
				'',
				time() - 42000,
				$cookie['path'],
				$cookie['domain'],
				$cookie['secure'],
				$cookie['httponly']
			)) {
				throw new RuntimeException('Impossible de supprimer le cookie de session.');
			}
		}

		if (!session_destroy()) {
			throw new RuntimeException('Impossible de détruire la session.');
		}
	}

	public static function csrfToken(): string
	{
		self::start();

		if (!isset($_SESSION['auth']['csrf_token']) || !is_string($_SESSION['auth']['csrf_token'])) {
			$_SESSION['auth']['csrf_token'] = bin2hex(random_bytes(32));
		}

		return $_SESSION['auth']['csrf_token'];
	}

	public static function hasValidCsrfToken($token): bool
	{
		self::start();

		$expected = $_SESSION['auth']['csrf_token'] ?? null;

		return is_string($token)
			&& is_string($expected)
			&& hash_equals($expected, $token);
	}
}
