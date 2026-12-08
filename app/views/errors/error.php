<?php

declare(strict_types=1);

$statusCode = isset($code) ? (int) $code : 500;
$pageTitle = isset($title) && is_string($title) ? $title : "Erreur {$statusCode}";
$errorMessage = isset($message) && is_string($message) && $message !== ''
    ? $message
    : 'Une erreur interne est survenue.';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="/assets/animals.css">
</head>
<body>
    <main class="page">
        <header class="page-header">
            <p class="eyebrow">Clinique vétérinaire</p>
            <h1><?= htmlspecialchars((string) $statusCode, ENT_QUOTES, 'UTF-8') ?> — <?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></h1>
            <p class="subtitle"><?= htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8') ?></p>
        </header>

        <section class="empty-state">
            <p>Si le problème persiste, contactez l’administrateur de l’application.</p>
            <p><a href="/animaux">Retour à la liste des animaux</a></p>
        </section>
    </main>
</body>
</html>