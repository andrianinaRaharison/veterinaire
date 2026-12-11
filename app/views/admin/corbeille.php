<?php require __DIR__ . '/partials/header.php'; ?>
<section class="appointments-section" aria-labelledby="trash-items-title">
    <h2 id="trash-items-title">Éléments supprimés</h2>
    <p>La restauration porte uniquement sur l’élément choisi : restaurez séparément ses éléments liés s’ils doivent redevenir actifs.</p>
    <?php if (is_string($trashFilterError ?? null)): ?>
        <p class="appointment-notice is-error" role="alert"><?= htmlspecialchars($trashFilterError, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
    <form method="get" action="/admin/corbeille">
        <label for="trash-type-filter">Filtrer par type</label>
        <select id="trash-type-filter" name="type">
            <option value="">Tous les types</option>
            <?php foreach ($trashTypes as $type => $label): ?>
                <option value="<?= htmlspecialchars((string) $type, ENT_QUOTES, 'UTF-8') ?>" <?= $trashType === $type ? 'selected' : '' ?>>
                    <?= htmlspecialchars((string) $label, ENT_QUOTES, 'UTF-8') ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Filtrer</button>
        <?php if ($trashType !== ''): ?>
            <a href="/admin/corbeille">Effacer le filtre</a>
        <?php endif; ?>
    </form>
    <p>Les éléments sont purgés automatiquement après 30 jours. Les dépendances déjà dans la corbeille sont supprimées avec leur élément parent ; une dépendance active bloque l’opération.</p>
    <?php if (empty($trashItems)): ?>
        <div class="empty-state">
            <h3>La corbeille est vide</h3>
            <p>Les éléments supprimés apparaîtront ici.</p>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="appointments-table">
                <thead>
                    <tr>
                        <th>Type</th>
                        <th>Élément</th>
                        <th>Supprimé le</th>
                        <th>Purge prévue</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($trashItems as $item): ?>
                        <?php
                        $deletedAt = new DateTimeImmutable((string) $item['deleted_at']);
                        $expiresAt = $deletedAt->modify('+30 days');
                        ?>
                        <tr>
                            <td><?= htmlspecialchars((string) $item['entity_label'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string) $item['record_label'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($deletedAt->format('d/m/Y à H:i'), ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($expiresAt->format('d/m/Y à H:i'), ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="admin-employee-actions">
                                <form method="post" action="/admin/corbeille/restaurer">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars((string) $csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                    <input type="hidden" name="entity_type" value="<?= htmlspecialchars((string) $item['entity_type'], ENT_QUOTES, 'UTF-8') ?>">
                                    <input type="hidden" name="record_id" value="<?= (int) $item['record_id'] ?>">
                                    <button type="submit">Restaurer</button>
                                </form>
                                <form
                                    method="post"
                                    action="/admin/corbeille/supprimer"
                                    data-confirm="Cette suppression est définitive. Les éléments liés déjà dans la corbeille peuvent également être supprimés. Confirmer ?"
                                >
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars((string) $csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                    <input type="hidden" name="entity_type" value="<?= htmlspecialchars((string) $item['entity_type'], ENT_QUOTES, 'UTF-8') ?>">
                                    <input type="hidden" name="record_id" value="<?= (int) $item['record_id'] ?>">
                                    <button class="danger-button" type="submit">Supprimer définitivement</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<section class="appointments-section" aria-labelledby="trash-actions-title">
    <h2 id="trash-actions-title">Journal de la corbeille</h2>
    <?php if (empty($trashActions)): ?>
        <div class="empty-state">
            <h3>Aucune action enregistrée</h3>
            <p>Les restaurations et suppressions définitives seront consignées ici.</p>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="appointments-table">
                <thead>
                    <tr>
                        <th>Action</th>
                        <th>Élément</th>
                        <th>Utilisateur</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($trashActions as $action): ?>
                        <tr>
                            <td><?= htmlspecialchars((string) $action['action'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td>
                                <?= htmlspecialchars((string) $action['entity_label'], ENT_QUOTES, 'UTF-8') ?> :
                                <?= htmlspecialchars((string) $action['record_label'], ENT_QUOTES, 'UTF-8') ?>
                                (#<?= (int) $action['record_id'] ?>)
                            </td>
                            <td><?= htmlspecialchars((string) ($action['actor_name'] ?? 'Système'), ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((new DateTimeImmutable((string) $action['created_at']))->format('d/m/Y à H:i'), ENT_QUOTES, 'UTF-8') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/partials/footer.php'; ?>
