<?php
    // session_start();


    if(!isset($_SESSION['affichage']) && !isset($_SESSION ['id_a_afficher'])){
        $_SESSION['affichage'] = false;
        $_SESSION['id_a_afficher'] = null;
    }

    if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['affichage'])) {
        $_SESSION['affichage'] = !$_SESSION['affichage'];
        $_SESSION['id_a_afficher'] = (int) $_POST['affichage'];
    }

    $affichage = $_SESSION['affichage'];
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars(app_locale(), ENT_QUOTES, 'UTF-8') ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title ?? 'Mes rendez-vous', ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="/assets/animals.css">
</head>

<body>
    
    <div class="app-shell">
        <?php
        $activeNav = 'appointments';
        require __DIR__ . '/../partials/sidebar.php';
        ?>

        <main class="page">
            <header class="page-header">
                <div class="page-header-topline">
                    <p class="eyebrow"><?= htmlspecialchars(app_translate('vet.area'), ENT_QUOTES, 'UTF-8') ?></p>
                    <?php
                    $roles = is_array($authenticatedUser['roles'] ?? null) ? $authenticatedUser['roles'] : [];
                    $roleName = isset($roles[0]) && is_string($roles[0]) ? $roles[0] : 'Veterinaire';
                    ?>
                    <div class="page-header-actions">
                        <span class="role-badge"><?= htmlspecialchars(app_translate('common.role'), ENT_QUOTES, 'UTF-8') ?> : <?= htmlspecialchars(app_translate_role($roleName), ENT_QUOTES, 'UTF-8') ?></span>
                        <form method="post" action="/deconnexion">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                            <button class="logout-button" type="submit"><?= htmlspecialchars(app_translate('common.logout'), ENT_QUOTES, 'UTF-8') ?></button>
                        </form>
                    </div>
                </div>
                <h1><?= htmlspecialchars(app_translate('vet.title'), ENT_QUOTES, 'UTF-8') ?></h1>
                <p class="subtitle"><?= htmlspecialchars(app_translate('vet.subtitle'), ENT_QUOTES, 'UTF-8') ?></p>
            </header>

            <?php if (is_array($flash) && is_string($flash['message'] ?? null)): ?>
                <p class="appointment-notice <?= ($flash['type'] ?? '') === 'error' ? 'is-error' : 'is-success' ?>" role="status">
                    <?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?>
                </p>
            <?php endif; ?>

            <section class="appointment-card" aria-labelledby="add-appointment-title">
                <h2 id="add-appointment-title"><?= htmlspecialchars(app_translate('vet.add_appointment'), ENT_QUOTES, 'UTF-8') ?></h2>
                <?php if (empty($animals)): ?>
                    <p><?= htmlspecialchars(app_translate('vet.no_animals'), ENT_QUOTES, 'UTF-8') ?></p>
                <?php else: ?>
                    <form class="appointment-form appointment-add-form" method="post" action="/veterinaire/rendezvous/add">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                        <label>
                            <?= htmlspecialchars(app_translate('common.animal'), ENT_QUOTES, 'UTF-8') ?>
                            <select name="id_animal" required>
                                <?php foreach ($animals as $animal): ?>
                                    <option value="<?= (int) $animal['id_animal'] ?>">
                                        <?= htmlspecialchars((string) $animal['nom'], ENT_QUOTES, 'UTF-8') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                        <label>
                            <?= htmlspecialchars(app_translate('common.date_time'), ENT_QUOTES, 'UTF-8') ?>
                            <input type="datetime-local" name="date_heure" required>
                        </label>
                        <label>
                            <?= htmlspecialchars(app_translate('common.status'), ENT_QUOTES, 'UTF-8') ?>
                            <select name="id_statut" required>
                                <?php foreach ($statuts as $statut): ?>
                                    <option
                                        value="<?= (int) $statut['id_statut'] ?>"
                                        <?= $statut['nom_statut'] === 'Planifié' ? 'selected' : '' ?>
                                    >
                                        <?= htmlspecialchars(app_translate_status((string) $statut['nom_statut']), ENT_QUOTES, 'UTF-8') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                        <button type="submit"><?= htmlspecialchars(app_translate('common.add'), ENT_QUOTES, 'UTF-8') ?></button>
                    </form>
                <?php endif; ?>
            </section>

            <section class="appointments-section" aria-labelledby="appointments-title">
                <h2 id="appointments-title"><?= htmlspecialchars(app_translate('vet.assigned'), ENT_QUOTES, 'UTF-8') ?></h2>
                <?php if (empty($rendezvous)): ?>
                    <div class="empty-state">
                        <h3><?= htmlspecialchars(app_translate('vet.no_appointments'), ENT_QUOTES, 'UTF-8') ?></h3>
                        <p><?= htmlspecialchars(app_translate('vet.empty_hint'), ENT_QUOTES, 'UTF-8') ?></p>
                    </div>
                <?php else: ?>
                    <div class="table-wrap">
                        <table class="appointments-table">
                            <thead>
                                <tr>
                                    <th><?= htmlspecialchars(app_translate('common.animal'), ENT_QUOTES, 'UTF-8') ?></th>
                                    <th><?= htmlspecialchars(app_translate('common.breed'), ENT_QUOTES, 'UTF-8') ?></th>
                                    <th><?= htmlspecialchars(app_translate('common.weight'), ENT_QUOTES, 'UTF-8') ?></th>
                                    <th><?= htmlspecialchars(app_translate('common.owners'), ENT_QUOTES, 'UTF-8') ?></th>
                                    <th><?= htmlspecialchars(app_translate('common.date_time'), ENT_QUOTES, 'UTF-8') ?></th>
                                    <th><?= htmlspecialchars(app_translate('common.status'), ENT_QUOTES, 'UTF-8') ?></th>
                                    <th><?= htmlspecialchars(app_translate('common.actions'), ENT_QUOTES, 'UTF-8') ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($rendezvous as $appointment): ?>
                                    <?php $localDateTime = (new DateTimeImmutable($appointment['date_heure']))->format('Y-m-d\TH:i'); ?>
                                    <tr>
                                        <td><?= htmlspecialchars((string) $appointment['nom_animal'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars((string) ($appointment['nom_race'] ?? 'Non renseignée'), ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= $appointment['poids'] !== null ? htmlspecialchars((string) $appointment['poids'], ENT_QUOTES, 'UTF-8') . ' kg' : '—' ?></td>
                                        <td><?= htmlspecialchars((string) ($appointment['nom_proprietaire'] ?? 'Non renseigné'), ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars((new DateTimeImmutable($appointment['date_heure']))->format('d/m/Y à H:i'), ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars(app_translate_status((string) $appointment['statut']), ENT_QUOTES, 'UTF-8') ?></td>
                                        <td class="appointment-actions">

                                                <form method="post" action="/veterinaire/rendezvous">
                                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                                    <button class="toggle-forms-button" type="submit" aria-expanded="false" name="affichage" value="<?= (int) $appointment['id_rendezvous'] ?>">
                                                        <?= htmlspecialchars(app_translate('vet.show'), ENT_QUOTES, 'UTF-8') ?>
                                                    </button>
                                                </form>

                                            <?php if ($affichage){
                                                if(isset($_SESSION['id_a_afficher']) && (int) $_SESSION['id_a_afficher'] === (int) $appointment['id_rendezvous']){ ?>

                                                <form class="appointment-form appointment-update-form" method="post" action="/veterinaire/rendezvous/update">
                                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                                    <input type="hidden" name="id_rendezvous" value="<?= (int) $appointment['id_rendezvous'] ?>">
                                                    <label>
                                                        <?= htmlspecialchars(app_translate('vet.modify_datetime'), ENT_QUOTES, 'UTF-8') ?>
                                                        <input type="datetime-local" name="date_heure" value="<?= htmlspecialchars($localDateTime, ENT_QUOTES, 'UTF-8') ?>" required>
                                                    </label>
                                                    <label>
                                                        <?= htmlspecialchars(app_translate('vet.modify_status'), ENT_QUOTES, 'UTF-8') ?>
                                                        <select name="id_statut" required>
                                                            <?php foreach ($statuts as $statut): ?>
                                                                <option
                                                                    value="<?= (int) $statut['id_statut'] ?>"
                                                                    <?= (int) $statut['id_statut'] === (int) $appointment['id_statut'] ? 'selected' : '' ?>
                                                                >
                                                                    <?= htmlspecialchars(app_translate_status((string) $statut['nom_statut']), ENT_QUOTES, 'UTF-8') ?>
                                                                </option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </label>
                                                    <button type="submit"><?= htmlspecialchars(app_translate('common.save'), ENT_QUOTES, 'UTF-8') ?></button>
                                                </form>

                                                <form class="appointment-form appointment-transfer-form" method="post" action="/veterinaire/rendezvous/migrer">
                                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                                    <input type="hidden" name="id_rendezvous" value="<?= (int) $appointment['id_rendezvous'] ?>">
                                                    <label>
                                                        <?= htmlspecialchars(app_translate('vet.reassign_to'), ENT_QUOTES, 'UTF-8') ?>
                                                        <select name="nouveau_id_veterinaire" required>
                                                            <?php foreach ($veterinaires as $veterinaire): ?>
                                                                <option
                                                                    value="<?= (int) $veterinaire['id_veterinaire'] ?>"
                                                                    <?= (int) $veterinaire['id_veterinaire'] === (int) $currentVeterinaireId ? 'selected' : '' ?>
                                                                >
                                                                    <?= htmlspecialchars((string) $veterinaire['nom'], ENT_QUOTES, 'UTF-8') ?>
                                                                </option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </label>
                                                    <button type="submit"><?= htmlspecialchars(app_translate('vet.reassign'), ENT_QUOTES, 'UTF-8') ?></button>
                                                </form>

                                                <form class="appointment-form appointment-delete-form" method="post" action="/veterinaire/rendezvous/delete">
                                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                                    <input type="hidden" name="id_rendezvous" value="<?= (int) $appointment['id_rendezvous'] ?>">
                                                    <button class="danger-button" type="submit"><?= htmlspecialchars(app_translate('common.delete'), ENT_QUOTES, 'UTF-8') ?></button>
                                                </form>
                                            <?php }}?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </section>
        </main>
    </div>
</body>
</html>
