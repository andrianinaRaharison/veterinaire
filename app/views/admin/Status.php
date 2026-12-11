<?php require __DIR__ . '/partials/header.php'; ?>
<section class="appointments-section" id="statuts" aria-labelledby="statuses-title">
    <h2 id="statuses-title"><?= $lateAppointmentsOnly ? 'Rendez-vous en retard' : 'Gestion des statuts des rendez-vous' ?></h2>
    <?php if (empty($rendezvous)): ?>
        <div class="empty-state">
            <?php if ($lateAppointmentsOnly): ?>
                <h3>Aucun rendez-vous en retard</h3>
                <p>Les rendez-vous non passés au statut « En cours » plus de 30 minutes après l’heure prévue apparaîtront ici.</p>
                <a href="/admin/statut">Voir tous les statuts</a>
            <?php else: ?>
                <h3>Aucun rendez-vous à venir</h3>
                <p>Les prochains rendez-vous apparaîtront ici pour permettre la mise à jour de leur statut.</p>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="appointments-table">
                <thead>
                    <tr>
                        <th>Animal</th>
                        <th>Date et heure</th>
                        <th>Vétérinaire</th>
                        <th>Statut</th>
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
                                                <?= htmlspecialchars((string) $statut['libelle'], ENT_QUOTES, 'UTF-8') ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit">Enregistrer</button>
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
