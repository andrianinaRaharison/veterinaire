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
}
