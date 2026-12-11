<!DOCTYPE html>
<html lang="<?= htmlspecialchars(app_locale(), ENT_QUOTES, 'UTF-8') ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars(app_translate('animal.detail_title'), ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="/assets/animals.css">
</head>
<body>
    <div class="app-shell">
        <?php
        $activeNav = '';
        require __DIR__ . '/../partials/sidebar.php';
        ?>

        <main class="page">
            <a class="back-link" href="/animaux">
                <span aria-hidden="true">&larr;</span>
                <?= htmlspecialchars(app_translate('animal.back'), ENT_QUOTES, 'UTF-8') ?>
            </a>

            <header class="detail-header">
                <p class="eyebrow"><?= htmlspecialchars(app_translate('common.animal'), ENT_QUOTES, 'UTF-8') ?> · #<?= (int) $animal['id_animal'] ?></p>
                <h1><?= htmlspecialchars((string) $animal['nom'], ENT_QUOTES, 'UTF-8') ?></h1>
                <p class="subtitle"><?= htmlspecialchars((string) $animal['espece'], ENT_QUOTES, 'UTF-8') ?></p>
            </header>

            <section class="details-card" aria-labelledby="animal-details-title">
                <div class="details-card-header">
                    <div>
                        <p class="eyebrow"><?= htmlspecialchars(app_translate('animal.information'), ENT_QUOTES, 'UTF-8') ?></p>
                        <h2 id="animal-details-title"><?= htmlspecialchars(app_translate('animal.detail_title'), ENT_QUOTES, 'UTF-8') ?></h2>
                    </div>
                    <span class="species-badge"><?= htmlspecialchars((string) $animal['espece'], ENT_QUOTES, 'UTF-8') ?></span>
                </div>

                <dl class="details-grid">
                    <div class="detail-item">
                        <dt><?= htmlspecialchars(app_translate('common.name'), ENT_QUOTES, 'UTF-8') ?></dt>
                        <dd><?= htmlspecialchars((string) $animal['nom'], ENT_QUOTES, 'UTF-8') ?></dd>
                    </div>
                    <div class="detail-item">
                        <dt><?= htmlspecialchars(app_translate('common.species'), ENT_QUOTES, 'UTF-8') ?></dt>
                        <dd><?= htmlspecialchars((string) $animal['espece'], ENT_QUOTES, 'UTF-8') ?></dd>
                    </div>
                    <div class="detail-item">
                        <dt><?= htmlspecialchars(app_translate('common.breed'), ENT_QUOTES, 'UTF-8') ?></dt>
                        <dd><?= htmlspecialchars((string) ($animal['race'] ?? app_translate('common.not_specified')), ENT_QUOTES, 'UTF-8') ?></dd>
                    </div>
                    <div class="detail-item">
                        <dt><?= htmlspecialchars(app_translate('animal.current_weight'), ENT_QUOTES, 'UTF-8') ?></dt>
                        <dd><?= $animal['poids'] !== null ? htmlspecialchars((string) $animal['poids'], ENT_QUOTES, 'UTF-8') . ' kg' : htmlspecialchars(app_translate('common.not_specified'), ENT_QUOTES, 'UTF-8') ?></dd>
                    </div>
                    <div class="detail-item">
                        <dt><?= htmlspecialchars(app_translate('common.mean_breed_weight'), ENT_QUOTES, 'UTF-8') ?></dt>
                        <dd><?= $animal['poids_moyen'] !== null ? htmlspecialchars((string) $animal['poids_moyen'], ENT_QUOTES, 'UTF-8') . ' kg' : htmlspecialchars(app_translate('common.not_specified'), ENT_QUOTES, 'UTF-8') ?></dd>
                    </div>
                    <div class="detail-item">
                        <dt><?= htmlspecialchars(app_translate('common.owners'), ENT_QUOTES, 'UTF-8') ?></dt>
                        <dd><?= htmlspecialchars((string) ($animal['proprietaires'] ?? app_translate('common.not_specified')), ENT_QUOTES, 'UTF-8') ?></dd>
                    </div>
                    <div class="detail-item">
                        <dt><?= htmlspecialchars(app_translate('common.emergency_contacts'), ENT_QUOTES, 'UTF-8') ?></dt>
                        <dd><?= htmlspecialchars((string) ($animal['contacts_urgence'] ?? app_translate('common.not_specified')), ENT_QUOTES, 'UTF-8') ?></dd>
                    </div>
                </dl>
            </section>
        </main>
    </div>
</body>
</html>
