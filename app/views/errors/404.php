<?php

declare(strict_types=1);

$pageTitle = isset($title) && is_string($title) ? $title : 'Page introuvable';
$errorMessage = isset($message) && is_string($message) && $message !== ''
    ? $message
    : 'La page ou la ressource demandée est introuvable.';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>404 — <?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="/assets/animals.css">
</head>
<body>
    <main class="page">
        <header class="page-header">
            <p class="eyebrow">Clinique vétérinaire</p>
            <h1>404 — <?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></h1>
            <p class="subtitle"><?= htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8') ?></p>
        </header>

        <section class="empty-state">
            <h2>Adresse introuvable</h2>
            <p>Vérifiez l’URL saisie ou revenez à une page active.</p>
            <p><a href="/animaux">Retour à la liste des animaux</a></p>
        </section>
    </main>
</body>
</html>