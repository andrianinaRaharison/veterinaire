<?php
$authenticatedUser = is_array($authenticatedUser ?? null) ? $authenticatedUser : [];
$authenticatedRole = $authenticatedUser['roles'][0] ?? 'Visiteur';
$authenticatedRole = is_string($authenticatedRole) ? $authenticatedRole : 'Visiteur';
$profile = is_array($profile ?? null) ? $profile : [];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title ?? 'Paramètres du compte', ENT_QUOTES, 'UTF-8') ?></title>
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
                    <p class="eyebrow">Espace client</p>
                    <div class="page-header-actions">
                        <span class="role-badge">Rôle : <?= htmlspecialchars($authenticatedRole, ENT_QUOTES, 'UTF-8') ?></span>
                        <form method="post" action="/deconnexion">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars((string) $csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                            <button class="logout-button" type="submit">Se déconnecter</button>
                        </form>
                    </div>
                </div>
                <h1><?= htmlspecialchars($title ?? 'Paramètres du compte', ENT_QUOTES, 'UTF-8') ?></h1>
                <p class="subtitle">Modifiez vos informations et vos identifiants de connexion.</p>
            </header>

            <?php if (is_array($flash) && is_string($flash['message'] ?? null)): ?>
                <p class="appointment-notice <?= ($flash['type'] ?? '') === 'error' ? 'is-error' : 'is-success' ?>" role="status">
                    <?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?>
                </p>
            <?php endif; ?>

            <div class="client-settings-grid">
                <section class="client-settings-card" aria-labelledby="profile-title">
                    <h2 id="profile-title">Informations du compte</h2>
                    <p class="client-settings-description">L’adresse e-mail est utilisée pour vous connecter.</p>
                    <form class="client-settings-form" method="post" action="/espace-client/parametres/profil">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars((string) $csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                        <label>
                            Nom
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
                            Adresse e-mail / identifiant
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
                            Téléphone
                            <input
                                type="tel"
                                name="telephone"
                                value="<?= htmlspecialchars((string) ($profile['telephone'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                                maxlength="16"
                                autocomplete="tel"
                            >
                        </label>
                        <label>
                            Mot de passe actuel
                            <input
                                type="password"
                                name="current_password"
                                autocomplete="current-password"
                                required
                            >
                        </label>
                        <button type="submit">Enregistrer les informations</button>
                    </form>
                </section>

                <section class="client-settings-card" aria-labelledby="password-title">
                    <h2 id="password-title">Changer le mot de passe</h2>
                    <p class="client-settings-description">Choisissez un mot de passe d’au moins 8 caractères.</p>
                    <form class="client-settings-form" method="post" action="/espace-client/parametres/mot-de-passe">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars((string) $csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                        <label>
                            Mot de passe actuel
                            <input
                                type="password"
                                name="current_password"
                                autocomplete="current-password"
                                required
                            >
                        </label>
                        <label>
                            Nouveau mot de passe
                            <input
                                type="password"
                                name="new_password"
                                autocomplete="new-password"
                                minlength="8"
                                required
                            >
                        </label>
                        <label>
                            Confirmer le nouveau mot de passe
                            <input
                                type="password"
                                name="password_confirmation"
                                autocomplete="new-password"
                                minlength="8"
                                required
                            >
                        </label>
                        <button type="submit">Changer le mot de passe</button>
                    </form>
                </section>
            </div>
        </main>
    </div>
</body>
</html>
