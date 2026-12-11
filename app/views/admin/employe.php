<?php require __DIR__ . '/partials/header.php'; ?>
<section class="appointment-card" aria-labelledby="add-employee-title">
    <h2 id="add-employee-title"><?= htmlspecialchars(app_translate('admin.employee_add'), ENT_QUOTES, 'UTF-8') ?></h2>
    <form class="admin-employee-form" method="post" action="/admin/employes/add">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars((string) $csrfToken, ENT_QUOTES, 'UTF-8') ?>">
        <label>
            <?= htmlspecialchars(app_translate('common.name'), ENT_QUOTES, 'UTF-8') ?>
            <input name="nom" maxlength="100" required>
        </label>
        <label>
            <?= htmlspecialchars(app_translate('common.role'), ENT_QUOTES, 'UTF-8') ?>
            <select name="role" required>
                <option value="Receptionniste"><?= htmlspecialchars(app_translate_role('Receptionniste'), ENT_QUOTES, 'UTF-8') ?></option>
                <option value="Veterinaire"><?= htmlspecialchars(app_translate_role('Veterinaire'), ENT_QUOTES, 'UTF-8') ?></option>
            </select>
        </label>
        <label>
            <?= htmlspecialchars(app_translate('common.email'), ENT_QUOTES, 'UTF-8') ?>
            <input type="email" name="email" maxlength="254" autocomplete="email" required>
        </label>
        <label>
            <?= htmlspecialchars(app_translate('login.password'), ENT_QUOTES, 'UTF-8') ?>
            <input type="password" name="mot_de_passe" autocomplete="new-password" required>
        </label>
        <button type="submit"><?= htmlspecialchars(app_translate('admin.employee_add_button'), ENT_QUOTES, 'UTF-8') ?></button>
    </form>
</section>

<section class="appointments-section" id="employes" aria-labelledby="employees-title">
    <h2 id="employees-title"><?= htmlspecialchars(app_translate('nav.employees'), ENT_QUOTES, 'UTF-8') ?></h2>
    <?php if (empty($employes)): ?>
        <div class="empty-state">
            <h3><?= htmlspecialchars(app_translate('admin.employee_none'), ENT_QUOTES, 'UTF-8') ?></h3>
            <p><?= htmlspecialchars(app_translate('admin.employee_empty'), ENT_QUOTES, 'UTF-8') ?></p>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="appointments-table">
                <thead>
                    <tr>
                        <th><?= htmlspecialchars(app_translate('common.name'), ENT_QUOTES, 'UTF-8') ?></th>
                        <th><?= htmlspecialchars(app_translate('common.role'), ENT_QUOTES, 'UTF-8') ?></th>
                        <th><?= htmlspecialchars(app_translate('common.email'), ENT_QUOTES, 'UTF-8') ?></th>
                        <th><?= htmlspecialchars(app_translate('common.actions'), ENT_QUOTES, 'UTF-8') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($employes as $employe): ?>
                        <tr>
                            <td><?= htmlspecialchars((string) $employe['nom'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars(app_translate_role((string) $employe['role']), ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string) $employe['email'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="admin-employee-actions">
                                <details>
                                    <summary><?= htmlspecialchars(app_translate('common.edit'), ENT_QUOTES, 'UTF-8') ?></summary>
                                    <form class="admin-employee-form admin-update-form" method="post" action="/admin/employes/update">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars((string) $csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                        <input type="hidden" name="id_personne" value="<?= (int) $employe['id_personne'] ?>">
                                        <label>
                                            <?= htmlspecialchars(app_translate('common.name'), ENT_QUOTES, 'UTF-8') ?>
                                            <input name="nom" value="<?= htmlspecialchars((string) $employe['nom'], ENT_QUOTES, 'UTF-8') ?>" maxlength="100" required>
                                        </label>
                                        <label>
                                            <?= htmlspecialchars(app_translate('common.role'), ENT_QUOTES, 'UTF-8') ?>
                                            <select name="role" required>
                                                <option value="Receptionniste" <?= $employe['role'] === 'Receptionniste' ? 'selected' : '' ?>><?= htmlspecialchars(app_translate_role('Receptionniste'), ENT_QUOTES, 'UTF-8') ?></option>
                                                <option value="Veterinaire" <?= $employe['role'] === 'Veterinaire' ? 'selected' : '' ?>><?= htmlspecialchars(app_translate_role('Veterinaire'), ENT_QUOTES, 'UTF-8') ?></option>
                                            </select>
                                        </label>
                                        <label>
                                            <?= htmlspecialchars(app_translate('common.email'), ENT_QUOTES, 'UTF-8') ?>
                                            <input type="email" name="email" value="<?= htmlspecialchars((string) $employe['email'], ENT_QUOTES, 'UTF-8') ?>" maxlength="254" required>
                                        </label>
                                        <label>
                                            <?= htmlspecialchars(app_translate('admin.employee_password_optional'), ENT_QUOTES, 'UTF-8') ?>
                                            <input type="password" name="mot_de_passe" autocomplete="new-password">
                                        </label>
                                        <button type="submit"><?= htmlspecialchars(app_translate('common.save'), ENT_QUOTES, 'UTF-8') ?></button>
                                    </form>
                                </details>
                                <form
                                    method="post"
                                    action="/admin/employes/delete"
                                    data-confirm="Confirmer la suppression de cet employé ?"
                                >
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars((string) $csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                    <input type="hidden" name="id_personne" value="<?= (int) $employe['id_personne'] ?>">
                                    <button class="danger-button" type="submit"><?= htmlspecialchars(app_translate('common.delete'), ENT_QUOTES, 'UTF-8') ?></button>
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
