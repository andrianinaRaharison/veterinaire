<?php require __DIR__ . '/partials/header.php'; ?>
<section class="appointment-card" aria-labelledby="add-employee-title">
    <h2 id="add-employee-title">Ajouter un employé</h2>
    <form class="admin-employee-form" method="post" action="/admin/employes/add">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars((string) $csrfToken, ENT_QUOTES, 'UTF-8') ?>">
        <label>
            Nom
            <input name="nom" maxlength="100" required>
        </label>
        <label>
            Prénom
            <input name="prenom" maxlength="100" required>
        </label>
        <label>
            Rôle
            <select name="role" required>
                <option value="Receptionniste">Réceptionniste</option>
                <option value="Veterinaire">Vétérinaire</option>
            </select>
        </label>
        <label>
            E-mail
            <input type="email" name="email" maxlength="254" autocomplete="email" required>
        </label>
        <label>
            Mot de passe
            <input type="password" name="mot_de_passe" autocomplete="new-password" required>
        </label>
        <button type="submit">Ajouter l’employé</button>
    </form>
</section>

<section class="appointments-section" id="employes" aria-labelledby="employees-title">
    <h2 id="employees-title">Employés</h2>
    <?php if (empty($employes)): ?>
        <div class="empty-state">
            <h3>Aucun employé enregistré</h3>
            <p>Les employés ajoutés apparaîtront ici.</p>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="appointments-table">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Rôle</th>
                        <th>E-mail</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($employes as $employe): ?>
                        <tr>
                            <td><?= htmlspecialchars((string) $employe['nom'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string) $employe['prenom'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string) $employe['role'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string) $employe['email'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="admin-employee-actions">
                                <details>
                                    <summary>Modifier</summary>
                                    <form class="admin-employee-form admin-update-form" method="post" action="/admin/employes/update">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars((string) $csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                        <input type="hidden" name="id_employe" value="<?= (int) $employe['id_employe'] ?>">
                                        <label>
                                            Nom
                                            <input name="nom" value="<?= htmlspecialchars((string) $employe['nom'], ENT_QUOTES, 'UTF-8') ?>" maxlength="100" required>
                                        </label>
                                        <label>
                                            Prénom
                                            <input name="prenom" value="<?= htmlspecialchars((string) $employe['prenom'], ENT_QUOTES, 'UTF-8') ?>" maxlength="100" required>
                                        </label>
                                        <label>
                                            Rôle
                                            <select name="role" required>
                                                <option value="Receptionniste" <?= $employe['role'] === 'Receptionniste' ? 'selected' : '' ?>>Réceptionniste</option>
                                                <option value="Veterinaire" <?= $employe['role'] === 'Veterinaire' ? 'selected' : '' ?>>Vétérinaire</option>
                                            </select>
                                        </label>
                                        <label>
                                            E-mail
                                            <input type="email" name="email" value="<?= htmlspecialchars((string) $employe['email'], ENT_QUOTES, 'UTF-8') ?>" maxlength="254" required>
                                        </label>
                                        <label>
                                            Nouveau mot de passe (facultatif)
                                            <input type="password" name="mot_de_passe" autocomplete="new-password">
                                        </label>
                                        <button type="submit">Enregistrer</button>
                                    </form>
                                </details>
                                <form
                                    method="post"
                                    action="/admin/employes/delete"
                                    data-confirm="Confirmer la suppression de cet employé ?"
                                >
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars((string) $csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                    <input type="hidden" name="id_employe" value="<?= (int) $employe['id_employe'] ?>">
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
