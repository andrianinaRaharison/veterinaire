<!DOCTYPE html>
<html lang="<?= htmlspecialchars(app_locale(), ENT_QUOTES, 'UTF-8') ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars(app_translate('reception.title'), ENT_QUOTES, 'UTF-8') ?></title>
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
                    <p class="eyebrow"><?= htmlspecialchars(app_translate('reception.area'), ENT_QUOTES, 'UTF-8') ?></p>
                    <div class="page-header-actions">
                        <span class="role-badge"><?= htmlspecialchars(app_translate('common.role'), ENT_QUOTES, 'UTF-8') ?> : <?= htmlspecialchars(app_translate_role('Receptionniste'), ENT_QUOTES, 'UTF-8') ?></span>
                        <form method="post" action="/deconnexion">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                            <button class="logout-button" type="submit"><?= htmlspecialchars(app_translate('common.logout'), ENT_QUOTES, 'UTF-8') ?></button>
                        </form>
                    </div>
                </div>
                <h1><?= htmlspecialchars(app_translate('reception.title'), ENT_QUOTES, 'UTF-8') ?></h1>
                <p class="subtitle"><?= htmlspecialchars(app_translate('reception.subtitle'), ENT_QUOTES, 'UTF-8') ?></p>
            </header>

            <?php if (is_string($flash)): ?>
                <p class="appointment-notice" role="status"><?= htmlspecialchars($flash, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
            <?php if (is_string($error) && $error !== ''): ?>
                <p class="appointment-notice is-error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <section class="registration-card" aria-labelledby="registration-title">
                <h2 id="registration-title"><?= htmlspecialchars(app_translate('reception.new_client_animal'), ENT_QUOTES, 'UTF-8') ?></h2>
                <form class="appointment-form registration-form" method="post" action="/receptionniste/inscription">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

                    <h3><?= htmlspecialchars(app_translate('reception.client_details'), ENT_QUOTES, 'UTF-8') ?></h3>
                    <label>
                        <?= htmlspecialchars(app_translate('reception.full_name'), ENT_QUOTES, 'UTF-8') ?>
                        <input type="text" name="client_nom" autocomplete="name" maxlength="100" required
                            value="<?= htmlspecialchars(is_string($values['client_nom'] ?? null) ? $values['client_nom'] : '', ENT_QUOTES, 'UTF-8') ?>">
                    </label>
                    <label>
                        <?= htmlspecialchars(app_translate('common.email'), ENT_QUOTES, 'UTF-8') ?>
                        <input type="email" name="client_email" autocomplete="email" maxlength="100" required
                            value="<?= htmlspecialchars(is_string($values['client_email'] ?? null) ? $values['client_email'] : '', ENT_QUOTES, 'UTF-8') ?>">
                    </label>
                    <label>
                        <?= htmlspecialchars(app_translate('common.phone'), ENT_QUOTES, 'UTF-8') ?>
                        <input type="tel" name="client_telephone" autocomplete="tel" maxlength="16"
                            value="<?= htmlspecialchars(is_string($values['client_telephone'] ?? null) ? $values['client_telephone'] : '', ENT_QUOTES, 'UTF-8') ?>">
                    </label>
                    <label>
                        <?= htmlspecialchars(app_translate('reception.address'), ENT_QUOTES, 'UTF-8') ?>
                        <input type="text" name="client_adresse" autocomplete="street-address" maxlength="50"
                            value="<?= htmlspecialchars(is_string($values['client_adresse'] ?? null) ? $values['client_adresse'] : '', ENT_QUOTES, 'UTF-8') ?>">
                    </label>

                    <h3><?= htmlspecialchars(app_translate('reception.animal_details'), ENT_QUOTES, 'UTF-8') ?></h3>
                    <label>
                        <?= htmlspecialchars(app_translate('reception.animal_name'), ENT_QUOTES, 'UTF-8') ?>
                        <input type="text" name="animal_nom" maxlength="100" required
                            value="<?= htmlspecialchars(is_string($values['animal_nom'] ?? null) ? $values['animal_nom'] : '', ENT_QUOTES, 'UTF-8') ?>">
                    </label>
                    <label>
                        <?= htmlspecialchars(app_translate('common.species'), ENT_QUOTES, 'UTF-8') ?>
                        <input type="text" name="animal_espece" maxlength="50" placeholder="<?= htmlspecialchars(app_translate('reception.example_species'), ENT_QUOTES, 'UTF-8') ?>" required
                            value="<?= htmlspecialchars(is_string($values['animal_espece'] ?? null) ? $values['animal_espece'] : '', ENT_QUOTES, 'UTF-8') ?>">
                    </label>
                    <label>
                        <?= htmlspecialchars(app_translate('common.breed'), ENT_QUOTES, 'UTF-8') ?>
                        <input type="text" name="animal_race" maxlength="100"
                            value="<?= htmlspecialchars(is_string($values['animal_race'] ?? null) ? $values['animal_race'] : '', ENT_QUOTES, 'UTF-8') ?>">
                    </label>
                    <label>
                        <?= htmlspecialchars(app_translate('common.weight'), ENT_QUOTES, 'UTF-8') ?> (kg)
                        <input type="number" name="animal_poids" min="0.1" step="0.1"
                            value="<?= htmlspecialchars(is_string($values['animal_poids'] ?? null) ? $values['animal_poids'] : '', ENT_QUOTES, 'UTF-8') ?>">
                    </label>

                    <button type="submit"><?= htmlspecialchars(app_translate('reception.submit'), ENT_QUOTES, 'UTF-8') ?></button>
                </form>
            </section>
        </main>
    </div>
</body>
</html>
