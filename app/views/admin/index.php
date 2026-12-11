<?php require __DIR__ . '/partials/header.php'; ?>
<section class="appointments-section" id="statuts" aria-labelledby="appointments-title">
    <h2 id="appointments-title">Rendez-vous à venir</h2>
    <?php if (empty($rendezvous)): ?>
        <div class="empty-state">
            <h3>Aucun rendez-vous à venir</h3>
            <p>Les prochains rendez-vous apparaîtront ici.</p>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="appointments-table">
                <thead>
                    <tr>
                        <th>Animal</th>
                        <th>Race</th>
                        <th>Poids</th>
                        <th>Propriétaire</th>
                        <th>Date et heure</th>
                        <th>Vétérinaire</th>
                        <th>Statut / Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rendezvous as $appointment): ?>
                        <tr>
                            <td><?= htmlspecialchars((string) $appointment['nom_animal'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string) ($appointment['nom_race'] ?? 'Non renseignée'), ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= $appointment['poids'] !== null ? htmlspecialchars((string) $appointment['poids'], ENT_QUOTES, 'UTF-8') . ' kg' : '—' ?></td>
                            <td><?= htmlspecialchars((string) $appointment['nom_proprietaire'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((new DateTimeImmutable((string) $appointment['date_heure']))->format('d/m/Y à H:i'), ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string) $appointment['nom_veterinaire'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="admin-rendezvous-controls">
                                <form class="admin-status-form" method="post" action="/admin/rendezvous/update_statut">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars((string) $csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                    <input type="hidden" name="id_rendezvous" value="<?= (int) $appointment['id_rendezvous'] ?>">
                                    <input type="hidden" name="return_to" value="/admin/rendezvous">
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
                                <form
                                    class="admin-delete-form"
                                    method="post"
                                    action="/admin/rendezvous/delete"
                                    data-confirm="Confirmer la suppression de ce rendez-vous ?"
                                >
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars((string) $csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                    <input type="hidden" name="id_rendezvous" value="<?= (int) $appointment['id_rendezvous'] ?>">
                                    <button class="danger-button" type="submit">Supprimer</button>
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
