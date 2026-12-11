<?php require __DIR__ . '/partials/header.php'; ?>
<section class="appointments-section" id="statuts" aria-labelledby="statuses-title">
    <h2 id="statuses-title"><?= htmlspecialchars(app_translate($lateAppointmentsOnly ? 'admin.late_page_heading' : 'admin.status_page_heading'), ENT_QUOTES, 'UTF-8') ?></h2>
    <?php if (empty($rendezvous)): ?>
        <div class="empty-state">
            <?php if ($lateAppointmentsOnly): ?>
                <h3><?= htmlspecialchars(app_translate('admin.late_empty'), ENT_QUOTES, 'UTF-8') ?></h3>
                <p><?= htmlspecialchars(app_translate('admin.no_late_hint'), ENT_QUOTES, 'UTF-8') ?></p>
                <a href="/admin/statut"><?= htmlspecialchars(app_translate('admin.all_statuses'), ENT_QUOTES, 'UTF-8') ?></a>
            <?php else: ?>
                <h3><?= htmlspecialchars(app_translate('admin.no_upcoming'), ENT_QUOTES, 'UTF-8') ?></h3>
                <p><?= htmlspecialchars(app_translate('admin.upcoming_hint'), ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="appointments-table">
                <thead>
                    <tr>
                        <th><?= htmlspecialchars(app_translate('common.animal'), ENT_QUOTES, 'UTF-8') ?></th>
                        <th><?= htmlspecialchars(app_translate('common.date_time'), ENT_QUOTES, 'UTF-8') ?></th>
                        <th><?= htmlspecialchars(app_translate('common.veterinarian'), ENT_QUOTES, 'UTF-8') ?></th>
                        <th><?= htmlspecialchars(app_translate('common.status'), ENT_QUOTES, 'UTF-8') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rendezvous as $appointment): ?>
                        <tr>
                            <td><?= htmlspecialchars((string) $appointment['nom_animal'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((new DateTimeImmutable((string) $appointment['date_heure']))->format('d/m/Y à H:i'), ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string) $appointment['nom_veterinaire'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td>
                                <form class="admin-status-form" method="post" action="/admin/rendezvous/update_statut">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars((string) $csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                    <input type="hidden" name="id_rendezvous" value="<?= (int) $appointment['id_rendezvous'] ?>">
                                    <input type="hidden" name="return_to" value="<?= $lateAppointmentsOnly ? '/admin/rendezvous/retard' : '/admin/statut' ?>">
                                    <label class="visually-hidden" for="status-<?= (int) $appointment['id_rendezvous'] ?>">Statut du rendez-vous</label>
                                    <select id="status-<?= (int) $appointment['id_rendezvous'] ?>" name="id_statut_admin" required>
                                        <?php foreach ($statuts as $statut): ?>
                                            <option
                                                value="<?= (int) $statut['id_statut_admin'] ?>"
                                                <?= (string) $statut['libelle'] === (string) $appointment['statut'] ? 'selected' : '' ?>
                                            >
                                                <?= htmlspecialchars(app_translate_status((string) $statut['libelle']), ENT_QUOTES, 'UTF-8') ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit"><?= htmlspecialchars(app_translate('common.save'), ENT_QUOTES, 'UTF-8') ?></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/partials/footer.php'; ?>
