<?php
declare(strict_types=1);

namespace app\controllers;

use app\models\UserPreferenceModel;
use app\utils\AuthSession;
use flight\Engine;
use InvalidArgumentException;
use Throwable;

class UserPreferencesController
{
    private Engine $app;
    private UserPreferenceModel $preferencesModel;

    public function __construct(Engine $app)
    {
        $this->app = $app;
        $this->preferencesModel = new UserPreferenceModel($app->db());
    }

    public function index(): void
    {
        try {
            $user = $this->currentUser();
            $preferences = $this->preferencesModel->getForUser((int) $user['id_personne']);
            app_set_locale($preferences['langue']);

            $flash = $_SESSION['user.preferences.flash'] ?? null;
            unset($_SESSION['user.preferences.flash']);

            $isAdmin = in_array('admin', $user['roles'], true);
            $this->app->render(
                $isAdmin ? 'admin/preferences' : 'preferences/index',
                [
                    'title' => app_translate('preferences.title'),
                    'authenticatedUser' => $user,
                    'preferences' => $preferences,
                    'csrfToken' => AuthSession::csrfToken(),
                    'cspNonce' => $this->app->get('csp_nonce'),
                    'flash' => is_array($flash) ? $flash : null,
                    'activeAdminPage' => $isAdmin ? 'preferences' : null,
                ]
            );
        } catch (Throwable $e) {
            error_log('UserPreferencesController index error: ' . $e->getMessage());
            $this->app->halt(500, 'Impossible de charger les préférences.');
        }
    }

    public function update(): void
    {
        if (!AuthSession::hasValidCsrfToken($_POST['csrf_token'] ?? null)) {
            $this->app->halt(403, 'Requête invalide.');
            return;
        }

        try {
            $user = $this->currentUser();
            $notificationValue = $_POST['notifications_enabled'] ?? null;
            if ($notificationValue !== null && $notificationValue !== '1') {
                throw new InvalidArgumentException('Le choix des notifications est invalide.');
            }

            $preferences = $this->preferencesModel->saveForUser(
                (int) $user['id_personne'],
                $this->postedString('langue'),
                $notificationValue === '1'
            );
            app_set_locale($preferences['langue']);
            $this->redirectWithFlash(app_translate('preferences.saved'), 'success');
        } catch (InvalidArgumentException $e) {
            $this->redirectWithFlash($e->getMessage(), 'error');
        } catch (Throwable $e) {
            error_log('UserPreferencesController update error: ' . $e->getMessage());
            $this->app->halt(500, 'Impossible d’enregistrer les préférences.');
        }
    }

    /** @return array<string, mixed> */
    private function currentUser(): array
    {
        $user = $this->app->get('auth.user');
        $idPersonne = is_array($user)
            ? filter_var($user['id_personne'] ?? null, FILTER_VALIDATE_INT)
            : false;
        if (
            !is_array($user)
            || $idPersonne === false
            || $idPersonne < 1
            || !is_array($user['roles'] ?? null)
        ) {
            throw new InvalidArgumentException('Utilisateur authentifié introuvable.');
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
        $_SESSION['user.preferences.flash'] = [
            'message' => $message,
            'type' => $type,
        ];
        $this->app->redirect('/preferences');
    }
}
