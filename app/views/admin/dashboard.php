<?php
$number = static fn (int $value): string => number_format($value, 0, ',', ' ');
?>
<?php require __DIR__ . '/partials/header.php'; ?>
<section class="admin-dashboard" aria-label="Statistiques de la clinique">
    <div class="dashboard-stat-cards">
        <article class="dashboard-stat-card">
            <p class="dashboard-stat-label"><?= htmlspecialchars(app_translate('admin.total_appointments'), ENT_QUOTES, 'UTF-8') ?></p>
            <p class="dashboard-stat-value"><?= $number($dashboardStats['totalAppointments']) ?></p>
            <p class="dashboard-stat-caption"><?= htmlspecialchars(app_translate('admin.all_dates'), ENT_QUOTES, 'UTF-8') ?></p>
        </article>
        <article class="dashboard-stat-card">
            <p class="dashboard-stat-label"><?= htmlspecialchars(app_translate('admin.today'), ENT_QUOTES, 'UTF-8') ?></p>
            <p class="dashboard-stat-value"><?= $number($dashboardStats['todayAppointments']) ?></p>
            <p class="dashboard-stat-caption"><?= htmlspecialchars(app_translate('admin.today_caption'), ENT_QUOTES, 'UTF-8') ?></p>
        </article>
        <article class="dashboard-stat-card">
            <p class="dashboard-stat-label"><?= htmlspecialchars(app_translate('admin.upcoming'), ENT_QUOTES, 'UTF-8') ?></p>
            <p class="dashboard-stat-value"><?= $number($dashboardStats['upcomingAppointments']) ?></p>
            <p class="dashboard-stat-caption"><?= htmlspecialchars(app_translate('admin.upcoming_caption'), ENT_QUOTES, 'UTF-8') ?></p>
        </article>
        <article class="dashboard-stat-card">
            <p class="dashboard-stat-label"><?= htmlspecialchars(app_translate('admin.clients'), ENT_QUOTES, 'UTF-8') ?></p>
            <p class="dashboard-stat-value"><?= $number($dashboardStats['totalClients']) ?></p>
            <p class="dashboard-stat-caption"><?= htmlspecialchars(app_translate('admin.clients_caption'), ENT_QUOTES, 'UTF-8') ?></p>
        </article>
    </div>

    <section class="dashboard-alerts" aria-label="Alertes des rendez-vous">
        <?php if ($dashboardStats['lateAppointments'] > 0): ?>
            <div class="dashboard-alert" role="status">
                <span class="dashboard-alert-icon" aria-hidden="true">!</span>
                <div>
                    <h2><?= htmlspecialchars(app_translate('admin.late_title'), ENT_QUOTES, 'UTF-8') ?></h2>
                    <p><?= $number($dashboardStats['lateAppointments']) ?> rendez-vous en retard.</p>
                    <p><?= htmlspecialchars(app_translate('admin.late_description'), ENT_QUOTES, 'UTF-8') ?></p>
                    <a href="/admin/rendezvous/retard"><?= htmlspecialchars(app_translate('admin.late_link'), ENT_QUOTES, 'UTF-8') ?></a>
                </div>
            </div>
        <?php else: ?>
            <p class="dashboard-empty" role="status"><?= htmlspecialchars(app_translate('admin.late_empty'), ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
    </section>

    <div class="dashboard-detail-grid">
        <section class="dashboard-panel" aria-labelledby="dashboard-status-title">
            <h2 id="dashboard-status-title"><?= htmlspecialchars(app_translate('admin.status_by_appointment'), ENT_QUOTES, 'UTF-8') ?></h2>
            <?php if ($dashboardStats['appointmentsByStatus'] === []): ?>
                <p class="dashboard-empty"><?= htmlspecialchars(app_translate('admin.no_status'), ENT_QUOTES, 'UTF-8') ?></p>
            <?php else: ?>
                <ul class="dashboard-status-list">
                    <?php foreach ($dashboardStats['appointmentsByStatus'] as $status): ?>
                        <li>
                            <div class="dashboard-status-heading">
                                <span><?= htmlspecialchars(app_translate_status($status['statut']), ENT_QUOTES, 'UTF-8') ?></span>
                                <strong><?= $number($status['total']) ?></strong>
                            </div>
                            <progress
                                class="dashboard-status-progress"
                                value="<?= (int) $status['total'] ?>"
                                max="<?= max($dashboardStats['totalAppointments'], 1) ?>"
                                aria-label="<?= htmlspecialchars(app_translate_status($status['statut']), ENT_QUOTES, 'UTF-8') ?>"
                            ></progress>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>

        <section class="dashboard-panel dashboard-clients-panel" aria-labelledby="dashboard-clients-title">
            <h2 id="dashboard-clients-title"><?= htmlspecialchars(app_translate('admin.clients'), ENT_QUOTES, 'UTF-8') ?></h2>
            <p class="dashboard-client-count"><?= $number($dashboardStats['totalClients']) ?></p>
            <p class="dashboard-stat-caption"><?= htmlspecialchars(app_translate('admin.clients_total'), ENT_QUOTES, 'UTF-8') ?></p>
            <div class="dashboard-client-detail">
                <span><?= htmlspecialchars(app_translate('admin.with_animals'), ENT_QUOTES, 'UTF-8') ?></span>
                <strong><?= $number($dashboardStats['clientsWithAnimals']) ?></strong>
            </div>
        </section>
    </div>
</section>
<?php require __DIR__ . '/partials/footer.php'; ?>
