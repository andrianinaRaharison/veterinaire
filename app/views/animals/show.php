<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title ?? 'Détails de l’animal', ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="/assets/animals.css">
</head>
<body>
    <div class="app-shell">
        <?php
        $currentPage = 'animals';
        require __DIR__ . '/../partials/sidebar.php';
        ?>

        <main class="page">
            <a class="back-link" href="/animaux">
                <span aria-hidden="true">&larr;</span>
                Retour à la liste
            </a>

            <header class="detail-header">
                <p class="eyebrow">Fiche animal · #<?= (int) $animal['id_animal'] ?></p>
                <h1><?= htmlspecialchars((string) $animal['nom'], ENT_QUOTES, 'UTF-8') ?></h1>
                <p class="subtitle"><?= htmlspecialchars((string) $animal['espece'], ENT_QUOTES, 'UTF-8') ?></p>
            </header>

            <section class="details-card" aria-labelledby="animal-details-title">
                <div class="details-card-header">
                    <div>
                        <p class="eyebrow">Informations</p>
                        <h2 id="animal-details-title">Détails de l’animal</h2>
                    </div>
                    <span class="species-badge"><?= htmlspecialchars((string) $animal['espece'], ENT_QUOTES, 'UTF-8') ?></span>
                </div>

                <dl class="details-grid">
                    <div class="detail-item">
                        <dt>Nom</dt>
                        <dd><?= htmlspecialchars((string) $animal['nom'], ENT_QUOTES, 'UTF-8') ?></dd>
                    </div>
                    <div class="detail-item">
                        <dt>Espèce</dt>
                        <dd><?= htmlspecialchars((string) $animal['espece'], ENT_QUOTES, 'UTF-8') ?></dd>
                    </div>
                    <div class="detail-item">
                        <dt>Race</dt>
                        <dd><?= htmlspecialchars((string) ($animal['race'] ?? 'Non renseignée'), ENT_QUOTES, 'UTF-8') ?></dd>
                    </div>
                    <div class="detail-item">
                        <dt>Poids actuel</dt>
                        <dd><?= $animal['poids'] !== null ? htmlspecialchars((string) $animal['poids'], ENT_QUOTES, 'UTF-8') . ' kg' : 'Non renseigné' ?></dd>
                    </div>
                    <div class="detail-item">
                        <dt>Poids moyen de la race</dt>
                        <dd><?= $animal['poids_moyen'] !== null ? htmlspecialchars((string) $animal['poids_moyen'], ENT_QUOTES, 'UTF-8') . ' kg' : 'Non renseigné' ?></dd>
                    </div>
                    <div class="detail-item">
                        <dt>Propriétaire(s)</dt>
                        <dd><?= htmlspecialchars((string) ($animal['proprietaires'] ?? 'Non renseigné'), ENT_QUOTES, 'UTF-8') ?></dd>
                    </div>
                    <div class="detail-item">
                        <dt>Contact(s) d’urgence</dt>
                        <dd><?= htmlspecialchars((string) ($animal['contacts_urgence'] ?? 'Non renseigné'), ENT_QUOTES, 'UTF-8') ?></dd>
                    </div>
                </dl>
            </section>
        </main>
    </div>
</body>
</html>
