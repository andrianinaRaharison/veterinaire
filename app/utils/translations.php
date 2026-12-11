<?php

function app_locale(): string
{
    $preferences = $_SESSION['user_preferences'] ?? null;
    $locale = is_array($preferences) ? ($preferences['langue'] ?? 'fr') : 'fr';

    return is_string($locale) && in_array($locale, ['fr', 'mg'], true) ? $locale : 'fr';
}

function app_set_locale(string $locale): void
{
    if (!in_array($locale, ['fr', 'mg'], true)) {
        throw new \InvalidArgumentException('La langue sélectionnée n’est pas prise en charge.');
    }

    \app\utils\AuthSession::start();
    $preferences = is_array($_SESSION['user_preferences'] ?? null)
        ? $_SESSION['user_preferences']
        : [];
    $preferences['langue'] = $locale;
    $_SESSION['user_preferences'] = $preferences;
}

function app_translate(string $key): string
{
    static $catalogues = null;
    if ($catalogues === null) {
        $catalogues = [
            'fr' => require __DIR__ . '/../lang/fr.php',
            'mg' => require __DIR__ . '/../lang/mg.php',
        ];
    }

    $locale = app_locale();
    $translation = $catalogues[$locale][$key] ?? null;
    if (!is_string($translation)) {
        throw new \RuntimeException('Traduction manquante : ' . $key . ' (' . $locale . ').');
    }

    return $translation;
}

function app_translate_status(string $status): string
{
    $keys = [
        'Planifié' => 'status.planned',
        'Confirmé' => 'status.confirmed',
        'En cours' => 'status.in_progress',
    ];

    return isset($keys[$status]) ? app_translate($keys[$status]) : $status;
}

function app_translate_role(string $role): string
{
    $keys = [
        'admin' => 'role.admin',
        'Visiteur' => 'role.client',
        'Veterinaire' => 'role.veterinarian',
        'Receptionniste' => 'role.receptionist',
    ];

    return isset($keys[$role]) ? app_translate($keys[$role]) : $role;
}
