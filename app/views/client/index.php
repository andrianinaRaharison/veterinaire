<?php
$authenticatedUser = is_array($authenticatedUser ?? null) ? $authenticatedUser : [];
$authenticatedRole = $authenticatedUser['roles'][0] ?? 'Visiteur';
$authenticatedRole = is_string($authenticatedRole) ? $authenticatedRole : 'Visiteur';
$upcomingRendezvous = is_array($upcomingRendezvous ?? null) ? $upcomingRendezvous : [];
$pastRendezvous = is_array($pastRendezvous ?? null) ? $pastRendezvous : [];
$appointmentGroups = [
    [
        'id' => 'upcoming-appointments',
        'title' => app_translate('client.upcoming'),
        'appointments' => $upcomingRendezvous,
        'empty' => app_translate('client.no_upcoming'),
    ],
    [
        'id' => 'past-appointments',
        'title' => app_translate('client.history'),
        'appointments' => $pastRendezvous,
        'empty' => app_translate('client.no_history'),
    ],
];
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars(app_locale(), ENT_QUOTES, 'UTF-8') ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars(app_translate('client.appointments_title'), ENT_QUOTES, 'UTF-8') ?></title>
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
                    <p class="eyebrow"><?= htmlspecialchars(app_translate('client.area'), ENT_QUOTES, 'UTF-8') ?></p>
                    <div class="page-header-actions">
                        <span class="role-badge"><?= htmlspecialchars(app_translate('common.role'), ENT_QUOTES, 'UTF-8') ?> : <?= htmlspecialchars(app_translate_role($authenticatedRole), ENT_QUOTES, 'UTF-8') ?></span>
                        <form method="post" action="/deconnexion">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars((string) $csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                            <button class="logout-button" type="submit"><?= htmlspecialchars(app_translate('common.logout'), ENT_QUOTES, 'UTF-8') ?></button>
                        </form>
                    </div>
                </div>
                <h1><?= htmlspecialchars(app_translate('client.appointments_title'), ENT_QUOTES, 'UTF-8') ?></h1>
                <p class="subtitle"><?= htmlspecialchars(app_translate('client.subtitle'), ENT_QUOTES, 'UTF-8') ?></p>
            </header>

            <section class="client-summary" aria-label="<?= htmlspecialchars(app_translate('client.appointments_title'), ENT_QUOTES, 'UTF-8') ?>">
                <article class="client-summary-card">
                    <p class="client-summary-label"><?= htmlspecialchars(app_translate('client.upcoming'), ENT_QUOTES, 'UTF-8') ?></p>
                    <p class="client-summary-value"><?= count($upcomingRendezvous) ?></p>
                    <p class="client-summary-caption"><?= htmlspecialchars(app_translate('client.scheduled'), ENT_QUOTES, 'UTF-8') ?></p>
                </article>
                <article class="client-summary-card">
                    <p class="client-summary-label"><?= htmlspecialchars(app_translate('client.history'), ENT_QUOTES, 'UTF-8') ?></p>
                    <p class="client-summary-value"><?= count($pastRendezvous) ?></p>
                    <p class="client-summary-caption"><?= htmlspecialchars(app_translate('client.past'), ENT_QUOTES, 'UTF-8') ?></p>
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
                                        <th><?= htmlspecialchars(app_translate('common.date_time'), ENT_QUOTES, 'UTF-8') ?></th>
                                        <th><?= htmlspecialchars(app_translate('common.animal'), ENT_QUOTES, 'UTF-8') ?></th>
                                        <th><?= htmlspecialchars(app_translate('common.veterinarian'), ENT_QUOTES, 'UTF-8') ?></th>
                                        <th><?= htmlspecialchars(app_translate('common.status'), ENT_QUOTES, 'UTF-8') ?></th>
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
                                            <td><span class="client-appointment-status"><?= htmlspecialchars(app_translate_status((string) $appointment['statut']), ENT_QUOTES, 'UTF-8') ?></span></td>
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
