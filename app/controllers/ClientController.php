<?php
declare(strict_types=1);

namespace app\controllers;

use app\models\PersonneModel;
use app\models\RendezvousModel;
use app\utils\AuthSession;
use DateTimeImmutable;
use flight\Engine;
use InvalidArgumentException;
use RuntimeException;
use Throwable;

class ClientController
{
    protected Engine $app;
    protected RendezvousModel $rendezvousModel;
    protected PersonneModel $personneModel;

    public function __construct(Engine $app)
    {
        $this->app = $app;
        $this->rendezvousModel = new RendezvousModel($app->db());
        $this->personneModel = new PersonneModel($app->db());
    }

    public function index(): void
    {
        try {
            $user = $this->app->get('auth.user');
            $idPersonne = is_array($user)
                ? filter_var($user['id_personne'] ?? null, FILTER_VALIDATE_INT)
                : false;

            if ($idPersonne === false || $idPersonne < 1) {
                $this->app->halt(401, 'Authentification requise pour accéder à cet espace.');
                return;
            }

            $upcomingRendezvous = [];
            $pastRendezvous = [];
            $now = new DateTimeImmutable();
            foreach ($this->rendezvousModel->getRendezvousByClient($idPersonne) as $appointment) {
                if (new DateTimeImmutable((string) $appointment['date_heure']) >= $now) {
                    $upcomingRendezvous[] = $appointment;
                } else {
                    $pastRendezvous[] = $appointment;
                }
            }

            $this->app->render('client/index', [
                'title' => 'Mes rendez-vous',
                'upcomingRendezvous' => $upcomingRendezvous,
                'pastRendezvous' => $pastRendezvous,
                'authenticatedUser' => $user,
                'csrfToken' => AuthSession::csrfToken(),
            ]);
        } catch (Throwable $e) {
            error_log('ClientController index error: ' . $e->getMessage());
            $this->app->halt(500, 'Impossible de charger votre espace client.');
        }
    }

    public function settings(): void
    {
        try {
            $user = $this->currentUser();
            $profile = $this->personneModel->getClientProfile((int) $user['id_personne']);
            if ($profile === null) {
                $this->app->halt(404, 'Compte client introuvable.');
                return;
            }

            $flash = $_SESSION['client.settings.flash'] ?? null;
            unset($_SESSION['client.settings.flash']);

            $this->app->render('client/settings', [
                'title' => 'Paramètres du compte',
                'profile' => $profile,
                'authenticatedUser' => $user,
                'csrfToken' => AuthSession::csrfToken(),
                'flash' => is_array($flash) ? $flash : null,
            ]);
        } catch (Throwable $e) {
            error_log('ClientController settings error: ' . $e->getMessage());
            $this->app->halt(500, 'Impossible de charger les paramètres du compte.');
        }
    }

    public function updateProfile(): void
    {
        $this->handleSettingsMutation(function (array $user): string {
            $profile = $this->personneModel->updateClientProfile(
                (int) $user['id_personne'],
                $this->postedString('nom'),
                $this->postedString('email'),
                $this->postedString('telephone'),
                $this->postedString('current_password')
            );
            $this->refreshSession($profile, $user);

            return 'Les informations du compte ont été mises à jour.';
        });
    }

    public function changePassword(): void
    {
        $this->handleSettingsMutation(function (array $user): string {
            $profile = $this->personneModel->changeClientPassword(
                (int) $user['id_personne'],
                $this->postedString('current_password'),
                $this->postedString('new_password'),
                $this->postedString('password_confirmation')
            );
            $this->refreshSession($profile, $user);

            return 'Le mot de passe a été changé.';
        });
    }

    /** @param callable(array<string, mixed>): string $action */
    private function handleSettingsMutation(callable $action): void
    {
        if (!AuthSession::hasValidCsrfToken($_POST['csrf_token'] ?? null)) {
            $this->app->halt(403, 'Requête invalide.');
            return;
        }

        try {
            $message = $action($this->currentUser());
            $this->redirectWithFlash($message, 'success');
        } catch (InvalidArgumentException $e) {
            $this->redirectWithFlash($e->getMessage(), 'error');
        } catch (Throwable $e) {
            error_log('ClientController settings mutation error: ' . $e->getMessage());
            $this->app->halt(500, 'Impossible de mettre à jour les paramètres du compte.');
        }
    }

    /** @param array<string, mixed> $profile
     *  @param array<string, mixed> $currentUser
     */
    private function refreshSession(array $profile, array $currentUser): void
    {
        $roles = $currentUser['roles'] ?? null;
        if (!is_array($roles)) {
            throw new RuntimeException('Le rôle du compte authentifié est invalide.');
        }

        $profile['roles'] = $roles;
        AuthSession::authenticate($profile);
    }

    /** @return array<string, mixed> */
    private function currentUser(): array
    {
        $user = $this->app->get('auth.user');
        $idPersonne = is_array($user)
            ? filter_var($user['id_personne'] ?? null, FILTER_VALIDATE_INT)
            : false;
        if (!is_array($user) || $idPersonne === false || $idPersonne < 1) {
            throw new RuntimeException('Authentification requise pour accéder à cet espace.');
        }

        $user['id_personne'] = $idPersonne;

        return $user;
    }

    private function postedString(string $field): string
    {
        $value = $_POST[$field] ?? null;
        if (!is_string($value)) {
            throw new InvalidArgumentException('Les informations saisies sont invalides.');
        }

        return $value;
    }

    private function redirectWithFlash(string $message, string $type): void
    {
        $_SESSION['client.settings.flash'] = [
            'message' => $message,
            'type' => $type,
        ];
        $this->app->redirect('/espace-client/parametres');
    }
}
