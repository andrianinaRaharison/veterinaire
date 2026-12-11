<?php require __DIR__ . '/partials/header.php'; ?>
<section class="appointments-section" aria-labelledby="trash-items-title">
    <h2 id="trash-items-title"><?= htmlspecialchars(app_translate('admin.trash_items'), ENT_QUOTES, 'UTF-8') ?></h2>
    <p><?= htmlspecialchars(app_translate('admin.trash_restore_rule'), ENT_QUOTES, 'UTF-8') ?></p>
    <?php if (is_string($trashFilterError ?? null)): ?>
        <p class="appointment-notice is-error" role="alert"><?= htmlspecialchars($trashFilterError, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
    <form method="get" action="/admin/corbeille">
        <label for="trash-type-filter"><?= htmlspecialchars(app_translate('admin.trash_filter_type'), ENT_QUOTES, 'UTF-8') ?></label>
        <select id="trash-type-filter" name="type">
            <option value=""><?= htmlspecialchars(app_translate('admin.trash_all_types'), ENT_QUOTES, 'UTF-8') ?></option>
            <?php foreach ($trashTypes as $type => $label): ?>
                <option value="<?= htmlspecialchars((string) $type, ENT_QUOTES, 'UTF-8') ?>" <?= $trashType === $type ? 'selected' : '' ?>>
                    <?= htmlspecialchars((string) $label, ENT_QUOTES, 'UTF-8') ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit"><?= htmlspecialchars(app_translate('common.filter'), ENT_QUOTES, 'UTF-8') ?></button>
        <?php if ($trashType !== ''): ?>
            <a href="/admin/corbeille"><?= htmlspecialchars(app_translate('common.clear'), ENT_QUOTES, 'UTF-8') ?></a>
        <?php endif; ?>
    </form>
    <p><?= htmlspecialchars(app_translate('admin.trash_purge_rule'), ENT_QUOTES, 'UTF-8') ?></p>
    <?php if (empty($trashItems)): ?>
        <div class="empty-state">
            <h3><?= htmlspecialchars(app_translate('admin.trash_empty'), ENT_QUOTES, 'UTF-8') ?></h3>
            <p><?= htmlspecialchars(app_translate('admin.trash_empty_hint'), ENT_QUOTES, 'UTF-8') ?></p>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="appointments-table">
                <thead>
                    <tr>
                        <th><?= htmlspecialchars(app_translate('admin.trash.column_type'), ENT_QUOTES, 'UTF-8') ?></th>
                        <th><?= htmlspecialchars(app_translate('admin.trash.column_item'), ENT_QUOTES, 'UTF-8') ?></th>
                        <th><?= htmlspecialchars(app_translate('admin.trash.deleted_at'), ENT_QUOTES, 'UTF-8') ?></th>
                        <th><?= htmlspecialchars(app_translate('admin.trash.purge_at'), ENT_QUOTES, 'UTF-8') ?></th>
                        <th><?= htmlspecialchars(app_translate('common.actions'), ENT_QUOTES, 'UTF-8') ?></th>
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
                                    <button type="submit"><?= htmlspecialchars(app_translate('admin.trash.restore'), ENT_QUOTES, 'UTF-8') ?></button>
                                </form>
                                <form
                                    method="post"
                                    action="/admin/corbeille/supprimer"
                                    data-confirm="Cette suppression est définitive. Les éléments liés déjà dans la corbeille peuvent également être supprimés. Confirmer ?"
                                >
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars((string) $csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                    <input type="hidden" name="entity_type" value="<?= htmlspecialchars((string) $item['entity_type'], ENT_QUOTES, 'UTF-8') ?>">
                                    <input type="hidden" name="record_id" value="<?= (int) $item['record_id'] ?>">
                                    <button class="danger-button" type="submit"><?= htmlspecialchars(app_translate('admin.trash.delete_forever'), ENT_QUOTES, 'UTF-8') ?></button>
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
    <h2 id="trash-actions-title"><?= htmlspecialchars(app_translate('admin.trash_journal'), ENT_QUOTES, 'UTF-8') ?></h2>
    <?php if (empty($trashActions)): ?>
        <div class="empty-state">
            <h3><?= htmlspecialchars(app_translate('admin.no_actions'), ENT_QUOTES, 'UTF-8') ?></h3>
            <p><?= htmlspecialchars(app_translate('admin.actions_hint'), ENT_QUOTES, 'UTF-8') ?></p>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="appointments-table">
                <thead>
                    <tr>
                        <th><?= htmlspecialchars(app_translate('admin.trash.action'), ENT_QUOTES, 'UTF-8') ?></th>
                        <th><?= htmlspecialchars(app_translate('admin.trash.column_item'), ENT_QUOTES, 'UTF-8') ?></th>
                        <th><?= htmlspecialchars(app_translate('admin.trash.user'), ENT_QUOTES, 'UTF-8') ?></th>
                        <th><?= htmlspecialchars(app_translate('admin.trash.date'), ENT_QUOTES, 'UTF-8') ?></th>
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
