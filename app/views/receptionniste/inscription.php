<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title ?? 'Inscrire un client', ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="/assets/animals.css">
</head>
<body>
    <div class="app-shell">
        <?php
        $activeNav = 'registration';
        require __DIR__ . '/../partials/sidebar.php';
        ?>

        <main class="page">
            <header class="page-header">
                <div class="page-header-topline">
                    <p class="eyebrow">Espace réceptionniste</p>
                    <div class="page-header-actions">
                        <span class="role-badge">Rôle : Receptionniste</span>
                        <form method="post" action="/deconnexion">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                            <button class="logout-button" type="submit">Se déconnecter</button>
                        </form>
                    </div>
                </div>
                <h1><?= htmlspecialchars($title ?? 'Inscrire un client', ENT_QUOTES, 'UTF-8') ?></h1>
                <p class="subtitle">Enregistrez les coordonnées d’un nouveau client et les informations de son animal.</p>
            </header>

            <?php if (is_string($flash)): ?>
                <p class="appointment-notice" role="status"><?= htmlspecialchars($flash, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
            <?php if (is_string($error) && $error !== ''): ?>
                <p class="appointment-notice is-error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <section class="registration-card" aria-labelledby="registration-title">
                <h2 id="registration-title">Nouveau client et son animal</h2>
                <form class="appointment-form registration-form" method="post" action="/receptionniste/inscription">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

                    <h3>Coordonnées du client</h3>
                    <label>
                        Nom complet
                        <input type="text" name="client_nom" autocomplete="name" maxlength="100" required
                            value="<?= htmlspecialchars(is_string($values['client_nom'] ?? null) ? $values['client_nom'] : '', ENT_QUOTES, 'UTF-8') ?>">
                    </label>
                    <label>
                        Adresse e-mail
                        <input type="email" name="client_email" autocomplete="email" maxlength="100" required
                            value="<?= htmlspecialchars(is_string($values['client_email'] ?? null) ? $values['client_email'] : '', ENT_QUOTES, 'UTF-8') ?>">
                    </label>
                    <label>
                        Téléphone
                        <input type="tel" name="client_telephone" autocomplete="tel" maxlength="16"
                            value="<?= htmlspecialchars(is_string($values['client_telephone'] ?? null) ? $values['client_telephone'] : '', ENT_QUOTES, 'UTF-8') ?>">
                    </label>
                    <label>
                        Adresse
                        <input type="text" name="client_adresse" autocomplete="street-address" maxlength="50"
                            value="<?= htmlspecialchars(is_string($values['client_adresse'] ?? null) ? $values['client_adresse'] : '', ENT_QUOTES, 'UTF-8') ?>">
                    </label>

                    <h3>Informations de l’animal</h3>
                    <label>
                        Nom de l’animal
                        <input type="text" name="animal_nom" maxlength="100" required
                            value="<?= htmlspecialchars(is_string($values['animal_nom'] ?? null) ? $values['animal_nom'] : '', ENT_QUOTES, 'UTF-8') ?>">
                    </label>
                    <label>
                        Espèce
                        <input type="text" name="animal_espece" maxlength="50" placeholder="Ex. chien, chat, lapin" required
                            value="<?= htmlspecialchars(is_string($values['animal_espece'] ?? null) ? $values['animal_espece'] : '', ENT_QUOTES, 'UTF-8') ?>">
                    </label>
                    <label>
                        Race
                        <input type="text" name="animal_race" maxlength="100"
                            value="<?= htmlspecialchars(is_string($values['animal_race'] ?? null) ? $values['animal_race'] : '', ENT_QUOTES, 'UTF-8') ?>">
                    </label>
                    <label>
                        Poids (kg)
                        <input type="number" name="animal_poids" min="0.1" step="0.1"
                            value="<?= htmlspecialchars(is_string($values['animal_poids'] ?? null) ? $values['animal_poids'] : '', ENT_QUOTES, 'UTF-8') ?>">
                    </label>

                    <button type="submit">Inscrire le client et son animal</button>
                </form>
            </section>
        </main>
    </div>
</body>
</html>
