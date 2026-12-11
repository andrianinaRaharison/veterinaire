<?php

declare(strict_types=1);

$pageTitle = isset($title) && is_string($title) ? $title : 'Accès refusé';
$errorMessage = isset($message) && is_string($message) && $message !== ''
    ? $message
    : 'Vous n’avez pas les droits nécessaires pour accéder à cette page.';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 — <?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="/assets/animals.css">
</head>
<body>
    <main class="page">
        <header class="page-header">
            <p class="eyebrow">Clinique vétérinaire</p>
            <h1>403 — <?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></h1>
            <p class="subtitle"><?= htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8') ?></p>
        </header>

        <section class="empty-state">
            <h2>Autorisation insuffisante</h2>
            <p>Votre rôle actuel ne permet pas d’effectuer cette action.</p>
            <p>
                <a href="/animaux">Retour à la liste des animaux</a>
                · <a href="/connexion">Changer de compte</a>
            </p>
        </section>
    </main>
</body>
</html>