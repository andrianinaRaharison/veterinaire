<?php
$authenticatedUser = is_array($authenticatedUser ?? null) ? $authenticatedUser : [];
$roles = is_array($authenticatedUser['roles'] ?? null) ? $authenticatedUser['roles'] : [];
$roleName = isset($roles[0]) && is_string($roles[0]) ? $roles[0] : 'admin';
$subtitle = ($activeAdminPage ?? '') === 'dashboard'
    ? 'Suivez en un coup d’œil les rendez-vous et les clients de la clinique.'
    : (($activeAdminPage ?? '') === 'corbeille'
        ? 'Consultez les éléments supprimés, restaurez-les ou supprimez-les définitivement.'
        : 'Gérez le planning et les employés de la clinique.');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title ?? 'Administration', ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="/assets/animals.css">
    <link rel="stylesheet" href="/assets/admin.css">
</head>
<body>
    <div class="app-shell">
        <?php require __DIR__ . '/../../partials/admin_sidebar.php'; ?>

        <main class="page admin-page">
            <header class="page-header">
                <div class="page-header-topline">
                    <p class="eyebrow">Espace d’administration</p>
                    <div class="page-header-actions">
                        <span class="role-badge">Rôle : <?= htmlspecialchars($roleName, ENT_QUOTES, 'UTF-8') ?></span>
                        <form method="post" action="/deconnexion">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars((string) $csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                            <button class="logout-button" type="submit">Se déconnecter</button>
                        </form>
                    </div>
                </div>
                <h1><?= htmlspecialchars($title ?? 'Administration', ENT_QUOTES, 'UTF-8') ?></h1>
                <p class="subtitle"><?= htmlspecialchars($subtitle, ENT_QUOTES, 'UTF-8') ?></p>
            </header>

            <?php if (is_array($flash) && is_string($flash['message'] ?? null)): ?>
                <p class="appointment-notice <?= ($flash['type'] ?? '') === 'error' ? 'is-error' : 'is-success' ?>" role="status">
                    <?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?>
                </p>
            <?php endif; ?>
