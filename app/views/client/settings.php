<?php
$authenticatedUser = is_array($authenticatedUser ?? null) ? $authenticatedUser : [];
$authenticatedRole = $authenticatedUser['roles'][0] ?? 'Visiteur';
$authenticatedRole = is_string($authenticatedRole) ? $authenticatedRole : 'Visiteur';
$profile = is_array($profile ?? null) ? $profile : [];
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars(app_locale(), ENT_QUOTES, 'UTF-8') ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars(app_translate('nav.account_settings'), ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="/assets/animals.css">
    <link rel="stylesheet" href="/assets/client.css">
</head>
<body>
    <div class="app-shell">
        <?php
        $activeNav = 'client-settings';
        require __DIR__ . '/../partials/sidebar.php';
        ?>

        <main class="page client-page">
            <header class="page-header">
                <div class="page-header-topline">
                    <p class="eyebrow"><?= htmlspecialchars(app_translate('client.area'), ENT_QUOTES, 'UTF-8') ?></p>
                    <div class="page-header-actions">
                        <span class="role-badge"><?= htmlspecialchars(app_translate('common.role'), ENT_QUOTES, 'UTF-8') ?> : <?= htmlspecialchars(app_translate_role($authenticatedRole), ENT_QUOTES, 'UTF-8') ?></span>
                        <form method="post" action="/deconnexion">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars((string) $csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                            <button class="logout-button" type="submit"><?= htmlspecialchars(app_translate('common.logout'), ENT_QUOTES, 'UTF-8') ?></button>
                        </form>
                    </div>
                </div>
                <h1><?= htmlspecialchars(app_translate('nav.account_settings'), ENT_QUOTES, 'UTF-8') ?></h1>
                <p class="subtitle"><?= htmlspecialchars(app_translate('client.settings_subtitle'), ENT_QUOTES, 'UTF-8') ?></p>
            </header>

            <?php if (is_array($flash) && is_string($flash['message'] ?? null)): ?>
                <p class="appointment-notice <?= ($flash['type'] ?? '') === 'error' ? 'is-error' : 'is-success' ?>" role="status">
                    <?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?>
                </p>
            <?php endif; ?>

            <div class="client-settings-grid">
                <section class="client-settings-card" aria-labelledby="profile-title">
                    <h2 id="profile-title"><?= htmlspecialchars(app_translate('client.profile_title'), ENT_QUOTES, 'UTF-8') ?></h2>
                    <p class="client-settings-description"><?= htmlspecialchars(app_translate('client.profile_description'), ENT_QUOTES, 'UTF-8') ?></p>
                    <form class="client-settings-form" method="post" action="/espace-client/parametres/profil">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars((string) $csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                        <label>
                            <?= htmlspecialchars(app_translate('common.name'), ENT_QUOTES, 'UTF-8') ?>
                            <input
                                type="text"
                                name="nom"
                                value="<?= htmlspecialchars((string) ($profile['nom'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                                maxlength="100"
                                autocomplete="name"
                                required
                            >
                        </label>
                        <label>
                            <?= htmlspecialchars(app_translate('common.email'), ENT_QUOTES, 'UTF-8') ?>
                            <input
                                type="email"
                                name="email"
                                value="<?= htmlspecialchars((string) ($profile['email'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                                maxlength="100"
                                autocomplete="email"
                                required
                            >
                        </label>
                        <label>
                            <?= htmlspecialchars(app_translate('common.phone'), ENT_QUOTES, 'UTF-8') ?>
                            <input
                                type="tel"
                                name="telephone"
                                value="<?= htmlspecialchars((string) ($profile['telephone'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                                maxlength="16"
                                autocomplete="tel"
                            >
                        </label>
                        <label>
                            <?= htmlspecialchars(app_translate('client.current_password'), ENT_QUOTES, 'UTF-8') ?>
                            <input
                                type="password"
                                name="current_password"
                                autocomplete="current-password"
                                required
                            >
                        </label>
                        <button type="submit"><?= htmlspecialchars(app_translate('client.save_profile'), ENT_QUOTES, 'UTF-8') ?></button>
                    </form>
                </section>

                <section class="client-settings-card" aria-labelledby="password-title">
                    <h2 id="password-title"><?= htmlspecialchars(app_translate('client.password_title'), ENT_QUOTES, 'UTF-8') ?></h2>
                    <p class="client-settings-description"><?= htmlspecialchars(app_translate('client.password_description'), ENT_QUOTES, 'UTF-8') ?></p>
                    <form class="client-settings-form" method="post" action="/espace-client/parametres/mot-de-passe">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars((string) $csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                        <label>
                            <?= htmlspecialchars(app_translate('client.current_password'), ENT_QUOTES, 'UTF-8') ?>
                            <input
                                type="password"
                                name="current_password"
                                autocomplete="current-password"
                                required
                            >
                        </label>
                        <label>
                            <?= htmlspecialchars(app_translate('client.new_password'), ENT_QUOTES, 'UTF-8') ?>
                            <input
                                type="password"
                                name="new_password"
                                autocomplete="new-password"
                                minlength="8"
                                required
                            >
                        </label>
                        <label>
                            <?= htmlspecialchars(app_translate('client.confirm_password'), ENT_QUOTES, 'UTF-8') ?>
                            <input
                                type="password"
                                name="password_confirmation"
                                autocomplete="new-password"
                                minlength="8"
                                required
                            >
                        </label>
                        <button type="submit"><?= htmlspecialchars(app_translate('client.change_password'), ENT_QUOTES, 'UTF-8') ?></button>
                    </form>
                </section>
            </div>
        </main>
    </div>
</body>
</html>
