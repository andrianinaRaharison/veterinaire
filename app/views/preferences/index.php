<?php
$authenticatedUser = is_array($authenticatedUser ?? null) ? $authenticatedUser : [];
$roles = is_array($authenticatedUser['roles'] ?? null) ? $authenticatedUser['roles'] : [];
$roleName = isset($roles[0]) && is_string($roles[0]) ? $roles[0] : '';
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars(app_locale(), ENT_QUOTES, 'UTF-8') ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars(app_translate('preferences.title'), ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="/assets/animals.css">
</head>
<body>
    <div class="app-shell">
        <?php
        $activeNav = 'preferences';
        require __DIR__ . '/../partials/sidebar.php';
        ?>

        <main class="page">
            <header class="page-header">
                <div class="page-header-topline">
                    <p class="eyebrow"><?= htmlspecialchars(app_translate('preferences.title'), ENT_QUOTES, 'UTF-8') ?></p>
                    <div class="page-header-actions">
                        <span class="role-badge">
                            <?= htmlspecialchars(app_translate('common.role'), ENT_QUOTES, 'UTF-8') ?>:
                            <?= htmlspecialchars($roleName, ENT_QUOTES, 'UTF-8') ?>
                        </span>
                        <form method="post" action="/deconnexion">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars((string) $csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                            <button class="logout-button" type="submit"><?= htmlspecialchars(app_translate('common.logout'), ENT_QUOTES, 'UTF-8') ?></button>
                        </form>
                    </div>
                </div>
                <h1><?= htmlspecialchars(app_translate('preferences.title'), ENT_QUOTES, 'UTF-8') ?></h1>
                <p class="subtitle"><?= htmlspecialchars(app_translate('preferences.subtitle'), ENT_QUOTES, 'UTF-8') ?></p>
            </header>

            <?php require __DIR__ . '/form.php'; ?>
        </main>
    </div>
</body>
</html>
