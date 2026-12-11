<?php
declare(strict_types=1);

namespace app\controllers;

use app\models\AdminModel;
use app\models\TrashModel;
use app\utils\AuthSession;
use flight\Engine;
use InvalidArgumentException;
use RuntimeException;
use Throwable;

class AdminController
{
    protected Engine $app;
    protected AdminModel $adminModel;
    protected TrashModel $trashModel;

    public function __construct(Engine $app)
    {
        $this->app = $app;
        $this->adminModel = new AdminModel($app->db());
        $this->trashModel = new TrashModel($app->db());
    }

    public function rendezvous(): void
    {
        $this->renderPage('index', 'rendezvous');
    }

    public function dashboard(): void
    {
        $this->renderPage('dashboard', 'dashboard');
    }

    public function employes(): void
    {
        $this->renderPage('employe', 'employes');
    }

    public function statuts(): void
    {
        $this->renderPage('Status', 'statuts');
    }

    public function rendezvousEnRetard(): void
    {
        $this->renderPage('Status', 'statuts', true);
    }

    public function corbeille(): void
    {
        $this->renderPage('corbeille', 'corbeille');
    }

    public function restoreTrashItem(): void
    {
        [$actorId, $actorName] = $this->trashActor();
        $this->handleMutation('/admin/corbeille', function () use ($actorId, $actorName): string {
            $this->trashModel->restore(
                $this->postedString('entity_type'),
                $this->postedPositiveInteger('record_id'),
                $actorId,
                $actorName
            );

            return 'L’élément a été restauré.';
        });
    }

    public function permanentlyDeleteTrashItem(): void
    {
        [$actorId, $actorName] = $this->trashActor();
        $this->handleMutation('/admin/corbeille', function () use ($actorId, $actorName): string {
            if (!$this->trashModel->permanentlyDelete(
                $this->postedString('entity_type'),
                $this->postedPositiveInteger('record_id'),
                $actorId,
                $actorName
            )) {
                throw new InvalidArgumentException('Élément introuvable.');
            }

            return 'L’élément a été supprimé définitivement.';
        });
    }

    public function updateStatut(): void
    {
        $returnTo = $_POST['return_to'] ?? null;
        $redirectPage = in_array($returnTo, ['/admin/statut', '/admin/rendezvous/retard'], true)
            ? $returnTo
            : '/admin/rendezvous';
        $this->handleMutation($redirectPage . '#statuts', function (): string {
            if (!$this->adminModel->updateRendezvousStatut(
                $this->postedPositiveInteger('id_rendezvous'),
                $this->postedPositiveInteger('id_statut_admin')
            )) {
                throw new InvalidArgumentException('Rendez-vous introuvable.');
            }

            return 'Le statut du rendez-vous a été mis à jour.';
        });
    }

    public function deleteRendezvous(): void
    {
        $this->handleMutation('/admin/rendezvous', function (): string {
            if (!$this->adminModel->deleteRendezvous(
                $this->postedPositiveInteger('id_rendezvous'),
                $this->authenticatedPersonId()
            )) {
                throw new InvalidArgumentException('Rendez-vous introuvable.');
            }

            return 'Le rendez-vous a été supprimé.';
        });
    }

    public function addEmploye(): void
    {
        $this->handleMutation('/admin/employes#employes', function (): string {
            $this->adminModel->addEmploye(
                $this->postedString('nom'),
                $this->postedString('role'),
                $this->postedString('email'),
                $this->postedString('mot_de_passe')
            );

            return 'L’employé a été ajouté.';
        });
    }

    public function updateEmploye(): void
    {
        $this->handleMutation('/admin/employes#employes', function (): string {
            if (!$this->adminModel->updateEmploye(
                $this->postedPositiveInteger('id_personne'),
                $this->postedString('nom'),
                $this->postedString('role'),
                $this->postedString('email'),
                $this->postedString('mot_de_passe'),
                $this->authenticatedPersonId()
            )) {
                throw new InvalidArgumentException('Employé introuvable.');
            }

            return 'L’employé a été mis à jour.';
        });
    }

    public function deleteEmploye(): void
    {
        $this->handleMutation('/admin/employes#employes', function (): string {
            if (!$this->adminModel->deleteEmploye(
                $this->postedPositiveInteger('id_personne'),
                $this->authenticatedPersonId()
            )) {
                throw new InvalidArgumentException('Employé introuvable.');
            }

            return 'L’employé a été supprimé.';
        });
    }

    private function renderPage(string $view, string $activePage, bool $lateAppointmentsOnly = false): void
    {
        try {
            $flash = $_SESSION['admin.flash'] ?? null;
            unset($_SESSION['admin.flash']);

            $viewData = [
                'title' => match ($activePage) {
                    'dashboard' => 'Tableau de bord',
                    'employes' => 'Gestion des employés',
                    'statuts' => $lateAppointmentsOnly ? 'Rendez-vous en retard' : 'Gestion des statuts',
                    'corbeille' => 'Corbeille et restauration',
                    default => 'Rendez-vous à venir',
                },
                'activeAdminPage' => $activePage,
                'authenticatedUser' => $this->app->get('auth.user'),
                'csrfToken' => AuthSession::csrfToken(),
                'cspNonce' => $this->app->get('csp_nonce'),
                'flash' => is_array($flash) ? $flash : null,
            ];

            if ($activePage === 'dashboard') {
                $viewData['dashboardStats'] = $this->adminModel->getDashboardStats();
            } elseif ($activePage === 'rendezvous') {
                $viewData['rendezvous'] = $this->adminModel->getRendezvous();
                $viewData['statuts'] = $this->adminModel->getStatuts();
            } elseif ($activePage === 'statuts') {
                $viewData['rendezvous'] = $this->adminModel->getRendezvous($lateAppointmentsOnly);
                $viewData['statuts'] = $this->adminModel->getStatuts();
                $viewData['lateAppointmentsOnly'] = $lateAppointmentsOnly;
            } elseif ($activePage === 'employes') {
                $viewData['employes'] = $this->adminModel->getEmployes();
            } elseif ($activePage === 'corbeille') {
                $trashTypes = $this->trashModel->getEntityTypes();
                $requestedType = $_GET['type'] ?? '';
                $filterError = null;
                if (
                    !is_string($requestedType)
                    || ($requestedType !== '' && !array_key_exists($requestedType, $trashTypes))
                ) {
                    $filterError = 'Le type de filtre demandé est invalide.';
                    $requestedType = '';
                }
                $viewData['trashTypes'] = $trashTypes;
                $viewData['trashType'] = $requestedType;
                $viewData['trashFilterError'] = $filterError;
                $viewData['trashItems'] = $this->trashModel->getDeletedItems(
                    $requestedType === '' ? null : $requestedType
                );
                $viewData['trashActions'] = $this->trashModel->getRecentActions();
            }

            $this->app->render('admin/' . $view, $viewData);
        } catch (Throwable $e) {
            error_log('AdminController renderPage error: ' . $e->getMessage());
            $this->app->halt(500, 'Impossible de charger l’espace d’administration.');
        }
    }

    /** @param callable(): string $action */
    private function handleMutation(string $redirectPath, callable $action): void
    {
        if (!AuthSession::hasValidCsrfToken($_POST['csrf_token'] ?? null)) {
            $this->app->halt(403, 'Requête invalide.');
            return;
        }

        try {
            $this->redirectWithFlash($action(), 'success', $redirectPath);
        } catch (InvalidArgumentException $e) {
            $this->redirectWithFlash($e->getMessage(), 'error', $redirectPath);
        } catch (Throwable $e) {
            error_log('AdminController mutation error: ' . $e->getMessage());
            $this->app->halt(500, 'Impossible de traiter la demande d’administration.');
        }
    }

    private function postedPositiveInteger(string $field): int
    {
        $value = filter_var($_POST[$field] ?? null, FILTER_VALIDATE_INT);
        if ($value === false || $value < 1) {
            throw new InvalidArgumentException('Les informations envoyées sont invalides.');
        }

        return $value;
    }

    private function authenticatedPersonId(): int
    {
        $user = $this->app->get('auth.user');
        $idPersonne = filter_var(
            is_array($user) ? ($user['id_personne'] ?? null) : null,
            FILTER_VALIDATE_INT
        );
        if ($idPersonne === false || $idPersonne < 1) {
            throw new RuntimeException('Identifiant de l’utilisateur authentifié invalide.');
        }

        return (int) $idPersonne;
    }

    private function postedString(string $field): string
    {
        $value = $_POST[$field] ?? null;
        if (!is_string($value)) {
            throw new InvalidArgumentException('Les informations envoyées sont invalides.');
        }

        return $value;
    }

    /** @return array{int, string} */
    private function trashActor(): array
    {
        $user = $this->app->get('auth.user');
        $actorId = is_array($user)
            ? filter_var($user['id_personne'] ?? null, FILTER_VALIDATE_INT)
            : false;
        if ($actorId === false || $actorId < 1) {
            throw new InvalidArgumentException('Utilisateur administrateur introuvable.');
        }

        $actorName = is_array($user) && is_string($user['nom'] ?? null)
            ? trim($user['nom'])
            : '';

        return [$actorId, $actorName !== '' ? $actorName : 'Administrateur #' . $actorId];
    }

    private function redirectWithFlash(string $message, string $type, string $path): void
    {
        $_SESSION['admin.flash'] = [
            'message' => $message,
            'type' => $type,
        ];
        $this->app->redirect($path);
    }
}
