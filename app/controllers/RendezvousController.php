<?php

namespace app\controllers;

use app\models\AnimalModel;
use app\models\RendezvousModel;
use app\models\VeterinaireModel;
use app\utils\AuthSession;
use flight\Engine;
use InvalidArgumentException;
use RuntimeException;
use Throwable;

class RendezvousController
{
	protected Engine $app;
	protected RendezvousModel $rendezvousModel;
	protected AnimalModel $animalModel;
	protected VeterinaireModel $veterinaireModel;

	public function __construct(Engine $app)
	{
		$this->app = $app;
		$this->rendezvousModel = new RendezvousModel($app->db());
		$this->animalModel = new AnimalModel($app->db());
		$this->veterinaireModel = new VeterinaireModel($app->db());
	}

	public function index(): void
	{
		try {
			if (
				($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST'
				&& !AuthSession::hasValidCsrfToken($_POST['csrf_token'] ?? null)
			) {
				$this->app->halt(403, 'Requête invalide.');
				return;
			}

			$idVeterinaire = $this->getCurrentVeterinaireId();
			if ($idVeterinaire === null) {
				return;
			}

			$flash = $_SESSION['rendezvous.flash'] ?? null;
			unset($_SESSION['rendezvous.flash']);

			$this->app->render('veterinaire/index', [
				'title' => 'Mes rendez-vous',
				'rendezvous' => $this->rendezvousModel->getRendezvousByVeterinaire($idVeterinaire),
				'animals' => $this->animalModel->getAll(),
				'statuts' => $this->rendezvousModel->getAllStatuts(),
				'veterinaires' => $this->veterinaireModel->getAllForSelect(),
				'currentVeterinaireId' => $idVeterinaire,
				'authenticatedUser' => $this->app->get('auth.user'),
				'csrfToken' => AuthSession::csrfToken(),
				'flash' => is_array($flash) ? $flash : null,
			]);
		} catch (Throwable $e) {
			error_log('RendezvousController index error: ' . $e->getMessage());
			$this->app->halt(500, 'Impossible de charger les rendez-vous.');
		}
	}

	public function add(): void
	{
		$this->handleMutation(function (int $idVeterinaire): string {
			$this->rendezvousModel->addRendezvous(
				$idVeterinaire,
				$this->postedPositiveInteger('id_animal'),
				$this->postedString('date_heure'),
				$this->postedPositiveInteger('id_statut')
			);

			return 'Le rendez-vous a été ajouté.';
		});
	}

	public function update(): void
	{
		$this->handleMutation(function (int $idVeterinaire): string {
			$idRendezvous = $this->postedPositiveInteger('id_rendezvous');
			if (!$this->rendezvousModel->updateRendezvous(
				$idRendezvous,
				$this->postedString('date_heure'),
				$this->postedPositiveInteger('id_statut'),
				$idVeterinaire
			)) {
				throw new InvalidArgumentException('Rendez-vous introuvable ou non assigné à votre compte.');
			}

			return 'Le rendez-vous a été mis à jour.';
		});
	}

	public function delete(): void
	{
		$this->handleMutation(function (int $idVeterinaire): string {
			$idRendezvous = $this->postedPositiveInteger('id_rendezvous');
			if (!$this->rendezvousModel->deleteRendezvous(
				$idRendezvous,
				$idVeterinaire,
				$this->authenticatedPersonId()
			)) {
				throw new InvalidArgumentException('Rendez-vous introuvable ou non assigné à votre compte.');
			}

			return 'Le rendez-vous a été supprimé.';
		});
	}

	public function migrer(): void
	{
		$this->handleMutation(function (int $idVeterinaire): string {
			$idRendezvous = $this->postedPositiveInteger('id_rendezvous');
			$this->ensureAppointmentBelongsToVeterinarian($idRendezvous, $idVeterinaire);
			if (!$this->rendezvousModel->migrerRendezvous(
				$idRendezvous,
				$this->postedPositiveInteger('nouveau_id_veterinaire'),
				$idVeterinaire
			)) {
				throw new InvalidArgumentException('Rendez-vous introuvable ou non assigné à votre compte.');
			}

			return 'Le rendez-vous a été attribué à un autre vétérinaire.';
		});
	}

	/** @param callable(int): string $action */
	private function handleMutation(callable $action): void
	{
		try {
			if (!AuthSession::hasValidCsrfToken($_POST['csrf_token'] ?? null)) {
				$this->redirectWithFlash('Le formulaire a expiré. Réessayez.', 'error');
				return;
			}

			$idVeterinaire = $this->getCurrentVeterinaireId();
			if ($idVeterinaire === null) {
				return;
			}

			$this->redirectWithFlash($action($idVeterinaire), 'success');
		} catch (InvalidArgumentException $e) {
			$this->redirectWithFlash($e->getMessage(), 'error');
		} catch (Throwable $e) {
			error_log('RendezvousController mutation error: ' . $e->getMessage());
			$this->app->halt(500, 'Impossible de traiter le rendez-vous.');
		}
	}

	private function getCurrentVeterinaireId(): ?int
	{
		$user = $this->app->get('auth.user');
		$idPersonne = is_array($user)
			? filter_var($user['id_personne'] ?? null, FILTER_VALIDATE_INT)
			: false;

		if ($idPersonne === false || $idPersonne < 1) {
			$this->app->error(new RuntimeException('Authentification requise pour accéder à cette ressource.', 401));
			return null;
		}

		$idVeterinaire = $this->veterinaireModel->getIdByPersonne($idPersonne);
		if ($idVeterinaire === null) {
			$this->app->error(new RuntimeException('Aucun profil vétérinaire n’est associé à ce compte.', 403));
			return null;
		}

		return $idVeterinaire;
	}

	private function authenticatedPersonId(): int
	{
		$user = $this->app->get('auth.user');
		$idPersonne = filter_var(
			is_array($user) ? ($user['id_personne'] ?? null) : null,
			FILTER_VALIDATE_INT
		);
		if ($idPersonne === false || $idPersonne < 1) {
			throw new RuntimeException('Authentification requise pour accéder à cette ressource.', 401);
		}

		return (int) $idPersonne;
	}

	private function postedPositiveInteger(string $field): int
	{
		$value = filter_var($_POST[$field] ?? null, FILTER_VALIDATE_INT);
		if ($value === false || $value < 1) {
			throw new InvalidArgumentException('Les informations du rendez-vous sont invalides.');
		}

		return $value;
	}

	private function postedString(string $field): string
	{
		$value = $_POST[$field] ?? null;
		if (!is_string($value)) {
			throw new InvalidArgumentException('Les informations du rendez-vous sont invalides.');
		}

		return $value;
	}

	private function redirectWithFlash(string $message, string $type): void
	{
		$_SESSION['rendezvous.flash'] = [
			'message' => $message,
			'type' => $type,
		];
		$this->app->redirect('/veterinaire/rendezvous');
	}
}
