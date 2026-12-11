<?php
$authenticatedUser = is_array($authenticatedUser ?? null) ? $authenticatedUser : [];
$roles = is_array($authenticatedUser['roles'] ?? null) ? $authenticatedUser['roles'] : [];
$roleName = isset($roles[0]) && is_string($roles[0]) ? $roles[0] : 'admin';
$titleKey = match ($activeAdminPage ?? '') {
    'dashboard' => 'admin.dashboard_title',
    'employes' => 'admin.employees_title',
    'statuts' => ($lateAppointmentsOnly ?? false) ? 'admin.late_page_heading' : 'admin.statuses_title',
    'corbeille' => 'admin.trash_title',
    'preferences' => 'preferences.title',
    default => 'admin.appointments_title',
};
$subtitleKey = match ($activeAdminPage ?? '') {
    'dashboard' => 'admin.dashboard_subtitle',
    'corbeille' => 'admin.trash_subtitle',
    'preferences' => 'preferences.subtitle',
    default => 'admin.default_subtitle',
};
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars(app_locale(), ENT_QUOTES, 'UTF-8') ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars(app_translate($titleKey), ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="/assets/animals.css">
    <link rel="stylesheet" href="/assets/admin.css">
</head>
<body>
    <div class="app-shell">
        <?php require __DIR__ . '/../../partials/admin_sidebar.php'; ?>

        <main class="page admin-page">
            <header class="page-header">
                <div class="page-header-topline">
                    <p class="eyebrow"><?= htmlspecialchars(app_translate('admin.eyebrow'), ENT_QUOTES, 'UTF-8') ?></p>
                    <div class="page-header-actions">
                        <span class="role-badge"><?= htmlspecialchars(app_translate('common.role'), ENT_QUOTES, 'UTF-8') ?> : <?= htmlspecialchars(app_translate_role($roleName), ENT_QUOTES, 'UTF-8') ?></span>
                        <form method="post" action="/deconnexion">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars((string) $csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                            <button class="logout-button" type="submit"><?= htmlspecialchars(app_translate('common.logout'), ENT_QUOTES, 'UTF-8') ?></button>
                        </form>
                    </div>
                </div>
                <h1><?= htmlspecialchars(app_translate($titleKey), ENT_QUOTES, 'UTF-8') ?></h1>
                <p class="subtitle"><?= htmlspecialchars(app_translate($subtitleKey), ENT_QUOTES, 'UTF-8') ?></p>
            </header>

            <?php if (is_array($flash) && is_string($flash['message'] ?? null)): ?>
                <p class="appointment-notice <?= ($flash['type'] ?? '') === 'error' ? 'is-error' : 'is-success' ?>" role="status">
                    <?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?>
                </p>
            <?php endif; ?>
