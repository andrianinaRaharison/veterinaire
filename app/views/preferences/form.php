<?php if (is_array($flash) && is_string($flash['message'] ?? null)): ?>
    <p class="appointment-notice <?= ($flash['type'] ?? '') === 'error' ? 'is-error' : 'is-success' ?>" role="status">
        <?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?>
    </p>
<?php endif; ?>

<section class="user-preferences-card" aria-labelledby="preferences-heading">
    <h2 id="preferences-heading"><?= htmlspecialchars(app_translate('preferences.title'), ENT_QUOTES, 'UTF-8') ?></h2>
    <p><?= htmlspecialchars(app_translate('preferences.subtitle'), ENT_QUOTES, 'UTF-8') ?></p>
    <form method="post" action="/preferences">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars((string) $csrfToken, ENT_QUOTES, 'UTF-8') ?>">
        <label for="preference-language"><?= htmlspecialchars(app_translate('preferences.language'), ENT_QUOTES, 'UTF-8') ?></label>
        <select id="preference-language" name="langue" required>
            <option value="fr" <?= $preferences['langue'] === 'fr' ? 'selected' : '' ?>>
                <?= htmlspecialchars(app_translate('preferences.french'), ENT_QUOTES, 'UTF-8') ?>
            </option>
            <option value="mg" <?= $preferences['langue'] === 'mg' ? 'selected' : '' ?>>
                <?= htmlspecialchars(app_translate('preferences.malagasy'), ENT_QUOTES, 'UTF-8') ?>
            </option>
        </select>

        <fieldset>
            <legend><?= htmlspecialchars(app_translate('preferences.notifications'), ENT_QUOTES, 'UTF-8') ?></legend>
            <label class="user-preference-checkbox">
                <input
                    type="checkbox"
                    name="notifications_enabled"
                    value="1"
                    <?= $preferences['notifications_enabled'] ? 'checked' : '' ?>
                >
                <?= htmlspecialchars(app_translate('preferences.notifications_toggle'), ENT_QUOTES, 'UTF-8') ?>
            </label>
            <p class="user-preferences-note">
                <?= htmlspecialchars(app_translate('preferences.notifications_note'), ENT_QUOTES, 'UTF-8') ?>
            </p>
        </fieldset>

        <button type="submit"><?= htmlspecialchars(app_translate('preferences.save'), ENT_QUOTES, 'UTF-8') ?></button>
    </form>
</section>
