<?php
$number = static fn (int $value): string => number_format($value, 0, ',', ' ');
?>
<?php require __DIR__ . '/partials/header.php'; ?>
<section class="admin-dashboard" aria-label="Statistiques de la clinique">
    <div class="dashboard-stat-cards">
        <article class="dashboard-stat-card">
            <p class="dashboard-stat-label">Rendez-vous au total</p>
            <p class="dashboard-stat-value"><?= $number($dashboardStats['totalAppointments']) ?></p>
            <p class="dashboard-stat-caption">Toutes les dates</p>
        </article>
        <article class="dashboard-stat-card">
            <p class="dashboard-stat-label">Aujourd’hui</p>
            <p class="dashboard-stat-value"><?= $number($dashboardStats['todayAppointments']) ?></p>
            <p class="dashboard-stat-caption">Rendez-vous prévus ce jour</p>
        </article>
        <article class="dashboard-stat-card">
            <p class="dashboard-stat-label">À venir</p>
            <p class="dashboard-stat-value"><?= $number($dashboardStats['upcomingAppointments']) ?></p>
            <p class="dashboard-stat-caption">Maintenant ou dans le futur</p>
        </article>
        <article class="dashboard-stat-card">
            <p class="dashboard-stat-label">Clients</p>
            <p class="dashboard-stat-value"><?= $number($dashboardStats['totalClients']) ?></p>
            <p class="dashboard-stat-caption">Clients inscrits</p>
        </article>
    </div>

    <section class="dashboard-alerts" aria-label="Alertes des rendez-vous">
        <?php if ($dashboardStats['lateAppointments'] > 0): ?>
            <div class="dashboard-alert" role="status">
                <span class="dashboard-alert-icon" aria-hidden="true">!</span>
                <div>
                    <h2>Rendez-vous en retard</h2>
                    <p><?= $number($dashboardStats['lateAppointments']) ?> rendez-vous en retard.</p>
                    <p>Un rendez-vous apparaît ici 30 minutes après son heure prévue s’il n’est pas au statut « En cours ».</p>
                    <a href="/admin/rendezvous/retard">Consulter les rendez-vous en retard</a>
                </div>
            </div>
        <?php else: ?>
            <p class="dashboard-empty" role="status">Aucun rendez-vous en retard.</p>
        <?php endif; ?>
    </section>

    <div class="dashboard-detail-grid">
        <section class="dashboard-panel" aria-labelledby="dashboard-status-title">
            <h2 id="dashboard-status-title">Rendez-vous par statut</h2>
            <?php if ($dashboardStats['appointmentsByStatus'] === []): ?>
                <p class="dashboard-empty">Aucun statut de rendez-vous n’est configuré.</p>
            <?php else: ?>
                <ul class="dashboard-status-list">
                    <?php foreach ($dashboardStats['appointmentsByStatus'] as $status): ?>
                        <li>
                            <div class="dashboard-status-heading">
                                <span><?= htmlspecialchars($status['statut'], ENT_QUOTES, 'UTF-8') ?></span>
                                <strong><?= $number($status['total']) ?></strong>
                            </div>
                            <progress
                                class="dashboard-status-progress"
                                value="<?= (int) $status['total'] ?>"
                                max="<?= max($dashboardStats['totalAppointments'], 1) ?>"
                                aria-label="<?= htmlspecialchars($status['statut'], ENT_QUOTES, 'UTF-8') ?>"
                            ></progress>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>

        <section class="dashboard-panel dashboard-clients-panel" aria-labelledby="dashboard-clients-title">
            <h2 id="dashboard-clients-title">Clients</h2>
            <p class="dashboard-client-count"><?= $number($dashboardStats['totalClients']) ?></p>
            <p class="dashboard-stat-caption">clients inscrits au total</p>
            <div class="dashboard-client-detail">
                <span>Avec au moins un animal enregistré</span>
                <strong><?= $number($dashboardStats['clientsWithAnimals']) ?></strong>
            </div>
        </section>
    </div>
</section>
<?php require __DIR__ . '/partials/footer.php'; ?>
