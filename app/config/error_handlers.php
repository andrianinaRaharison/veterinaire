<?php

declare(strict_types=1);

use flight\Engine;

/**
 * Enregistre les gestionnaires d'erreurs HTTP (404, 403, 500, etc.) sur l'instance Flight.
 */
return static function (Engine $app): void {
    $isJsonRequest = static function () use ($app): bool {
        $request = $app->request();
        $path = $request->url ?? '/';
        $accept = $request->getHeader('Accept') ?? '';

        return str_starts_with($path, '/api') || str_contains($accept, 'application/json');
    };

    $defaultMessages = [
        400 => 'La requête envoyée est invalide.',
        401 => 'Authentification requise pour accéder à cette ressource.',
        403 => 'Vous n’avez pas les droits nécessaires pour accéder à cette page.',
        404 => 'La page ou la ressource demandée est introuvable.',
        405 => 'Méthode HTTP non autorisée pour cette route.',
        500 => 'Une erreur interne est survenue sur le serveur.',
    ];

    $renderError = static function (int $code, ?string $customMessage = null) use ($app, $isJsonRequest, $defaultMessages): void {
        $message = $customMessage !== null && $customMessage !== ''
            ? $customMessage
            : ($defaultMessages[$code] ?? 'Une erreur est survenue.');

        if ($isJsonRequest()) {
            $app->response()
                ->status($code)
                ->header('Content-Type', 'application/json; charset=utf-8')
                ->write(json_encode([
                    'error' => true,
                    'status' => $code,
                    'message' => $message,
                ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
            return;
        }

        $view = $app->view();
        $template = $view->exists("errors/{$code}") ? "errors/{$code}" : 'errors/error';

        if ($view->exists($template)) {
            $html = $view->fetch($template, [
                'code' => $code,
                'title' => "Erreur {$code}",
                'message' => $message,
            ]);
            $app->response()->status($code)->write($html);
            return;
        }

        // Secours minimal si aucune vue d'erreur n'existe
        $escapedCode = htmlspecialchars((string) $code, ENT_QUOTES, 'UTF-8');
        $escapedMessage = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');
        $app->response()
            ->status($code)
            ->header('Content-Type', 'text/html; charset=utf-8')
            ->write("<!DOCTYPE html><html lang=\"fr\"><head><meta charset=\"UTF-8\"><title>Erreur {$escapedCode}</title></head><body><h1>Erreur {$escapedCode}</h1><p>{$escapedMessage}</p></body></html>");
    };

    $app->map('notFound', static function () use ($renderError): void {
        $renderError(404);
    });

    $app->map('error', static function (Throwable $e) use ($renderError): void {
        error_log(sprintf(
            'Flight error [%s]: %s in %s:%d',
            $e::class,
            $e->getMessage(),
            $e->getFile(),
            $e->getLine()
        ));

        $rawCode = (int) $e->getCode();
        $code = ($rawCode >= 400 && $rawCode <= 599) ? $rawCode : 500;

        // Ne pas exposer de détails techniques bruts sur une erreur 500
        $publicMessage = $code < 500 ? $e->getMessage() : null;
        $renderError($code, $publicMessage);
    });
};