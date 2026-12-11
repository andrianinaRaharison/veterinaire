<?php
$activeAdminPage = isset($activeAdminPage) && is_string($activeAdminPage) ? $activeAdminPage : '';
?>
<aside class="sidebar admin-sidebar">
    <a class="brand" href="/admin/dashboard" aria-label="<?= htmlspecialchars(app_translate('brand.admin') . ' - ' . app_translate('brand.name'), ENT_QUOTES, 'UTF-8') ?>">
        <span class="brand-mark" aria-hidden="true">V</span>
        <span class="brand-copy">
            <strong><?= htmlspecialchars(app_translate('brand.admin'), ENT_QUOTES, 'UTF-8') ?></strong>
            <small><?= htmlspecialchars(app_translate('brand.management'), ENT_QUOTES, 'UTF-8') ?></small>
        </span>
    </a>

    <p class="sidebar-label"><?= htmlspecialchars(app_translate('nav.label'), ENT_QUOTES, 'UTF-8') ?></p>
    <nav aria-label="<?= htmlspecialchars(app_translate('nav.label'), ENT_QUOTES, 'UTF-8') ?>">
        <a
            class="nav-link<?= $activeAdminPage === 'dashboard' ? ' active' : '' ?>"
            href="/admin/dashboard"
            <?= $activeAdminPage === 'dashboard' ? 'aria-current="page"' : '' ?>
        >
            <?= htmlspecialchars(app_translate('nav.dashboard'), ENT_QUOTES, 'UTF-8') ?>
        </a>
        <a
            class="nav-link<?= $activeAdminPage === 'rendezvous' ? ' active' : '' ?>"
            href="/admin/rendezvous"
            <?= $activeAdminPage === 'rendezvous' ? 'aria-current="page"' : '' ?>
        >
            <?= htmlspecialchars(app_translate('nav.appointments'), ENT_QUOTES, 'UTF-8') ?>
        </a>
        <a
            class="nav-link<?= $activeAdminPage === 'employes' ? ' active' : '' ?>"
            href="/admin/employes#employes"
            <?= $activeAdminPage === 'employes' ? 'aria-current="page"' : '' ?>
        >
            <?= htmlspecialchars(app_translate('nav.employees'), ENT_QUOTES, 'UTF-8') ?>
        </a>
        <a
            class="nav-link<?= $activeAdminPage === 'statuts' ? ' active' : '' ?>"
            href="/admin/statut"
            <?= $activeAdminPage === 'statuts' ? 'aria-current="page"' : '' ?>
        >
            <?= htmlspecialchars(app_translate('nav.statuses'), ENT_QUOTES, 'UTF-8') ?>
        </a>
        <a
            class="nav-link<?= $activeAdminPage === 'preferences' ? ' active' : '' ?>"
            href="/preferences"
            <?= $activeAdminPage === 'preferences' ? 'aria-current="page"' : '' ?>
        >
            <?= htmlspecialchars(app_translate('nav.preferences'), ENT_QUOTES, 'UTF-8') ?>
        </a>
        <a
            class="nav-link<?= $activeAdminPage === 'corbeille' ? ' active' : '' ?>"
            href="/admin/corbeille"
            <?= $activeAdminPage === 'corbeille' ? 'aria-current="page"' : '' ?>
        >
            <?= htmlspecialchars(app_translate('nav.trash'), ENT_QUOTES, 'UTF-8') ?>
        </a>
    </nav>

    <div class="sidebar-footer">
        <span class="status-dot" aria-hidden="true"></span>
        <span><?= htmlspecialchars(app_translate('brand.name'), ENT_QUOTES, 'UTF-8') ?></span>
    </div>
</aside>
