<?php
$authenticatedUser = is_array($authenticatedUser ?? null) ? $authenticatedUser : [];
$authenticatedRole = $authenticatedUser['roles'][0] ?? 'Visiteur';
$authenticatedRole = is_string($authenticatedRole) ? $authenticatedRole : 'Visiteur';
$upcomingRendezvous = is_array($upcomingRendezvous ?? null) ? $upcomingRendezvous : [];
$pastRendezvous = is_array($pastRendezvous ?? null) ? $pastRendezvous : [];
$appointmentGroups = [
    [
        'id' => 'upcoming-appointments',
        'title' => 'Prochains rendez-vous',
        'appointments' => $upcomingRendezvous,
        'empty' => 'Vous n’avez pas de rendez-vous à venir.',
    ],
    [
        'id' => 'past-appointments',
        'title' => 'Historique',
        'appointments' => $pastRendezvous,
        'empty' => 'Vos rendez-vous passés apparaîtront ici.',
    ],
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title ?? 'Mes rendez-vous', ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="/assets/animals.css">
    <link rel="stylesheet" href="/assets/client.css">
</head>
<body>
    <div class="app-shell">
        <?php
        $activeNav = 'client-appointments';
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
                <h1><?= htmlspecialchars($title ?? 'Mes rendez-vous', ENT_QUOTES, 'UTF-8') ?></h1>
                <p class="subtitle">Consultez les rendez-vous de vos animaux et leur statut.</p>
            </header>

            <section class="client-summary" aria-label="Résumé des rendez-vous">
                <article class="client-summary-card">
                    <p class="client-summary-label">À venir</p>
                    <p class="client-summary-value"><?= count($upcomingRendezvous) ?></p>
                    <p class="client-summary-caption">rendez-vous programmés</p>
                </article>
                <article class="client-summary-card">
                    <p class="client-summary-label">Historique</p>
                    <p class="client-summary-value"><?= count($pastRendezvous) ?></p>
                    <p class="client-summary-caption">rendez-vous passés</p>
                </article>
            </section>

            <?php foreach ($appointmentGroups as $group): ?>
                <section class="appointments-section client-appointments-section" aria-labelledby="<?= $group['id'] ?>">
                    <h2 id="<?= $group['id'] ?>"><?= htmlspecialchars($group['title'], ENT_QUOTES, 'UTF-8') ?></h2>
                    <?php if ($group['appointments'] === []): ?>
                        <div class="empty-state">
                            <p><?= htmlspecialchars($group['empty'], ENT_QUOTES, 'UTF-8') ?></p>
                        </div>
                    <?php else: ?>
                        <div class="table-wrap">
                            <table class="client-appointments-table">
                                <thead>
                                    <tr>
                                        <th>Date et heure</th>
                                        <th>Animal</th>
                                        <th>Vétérinaire</th>
                                        <th>Statut</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($group['appointments'] as $appointment): ?>
                                        <tr>
                                            <td><?= htmlspecialchars((new DateTimeImmutable((string) $appointment['date_heure']))->format('d/m/Y à H:i'), ENT_QUOTES, 'UTF-8') ?></td>
                                            <td>
                                                <strong><?= htmlspecialchars((string) $appointment['nom_animal'], ENT_QUOTES, 'UTF-8') ?></strong>
                                                <span class="client-animal-species"><?= htmlspecialchars((string) $appointment['espece'], ENT_QUOTES, 'UTF-8') ?></span>
                                            </td>
                                            <td><?= htmlspecialchars((string) $appointment['nom_veterinaire'], ENT_QUOTES, 'UTF-8') ?></td>
                                            <td><span class="client-appointment-status"><?= htmlspecialchars((string) $appointment['statut'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </section>
            <?php endforeach; ?>
        </main>
    </div>
</body>
</html>
