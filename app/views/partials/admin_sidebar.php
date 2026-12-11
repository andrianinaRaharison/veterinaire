<?php
$activeAdminPage = isset($activeAdminPage) && is_string($activeAdminPage) ? $activeAdminPage : '';
?>
<aside class="sidebar admin-sidebar">
    <a class="brand" href="/admin/dashboard" aria-label="Administration de la clinique vétérinaire">
        <span class="brand-mark" aria-hidden="true">V</span>
        <span class="brand-copy">
            <strong>Administration</strong>
            <small>Gestion clinique</small>
        </span>
    </a>

    <p class="sidebar-label">Espace admin</p>
    <nav aria-label="Navigation d’administration">
        <a
            class="nav-link<?= $activeAdminPage === 'dashboard' ? ' active' : '' ?>"
            href="/admin/dashboard"
            <?= $activeAdminPage === 'dashboard' ? 'aria-current="page"' : '' ?>
        >
            Tableau de bord
        </a>
        <a
            class="nav-link<?= $activeAdminPage === 'rendezvous' ? ' active' : '' ?>"
            href="/admin/rendezvous"
            <?= $activeAdminPage === 'rendezvous' ? 'aria-current="page"' : '' ?>
        >
            Rendez-vous
        </a>
        <a
            class="nav-link<?= $activeAdminPage === 'employes' ? ' active' : '' ?>"
            href="/admin/employes#employes"
            <?= $activeAdminPage === 'employes' ? 'aria-current="page"' : '' ?>
        >
            Employés
        </a>
        <a
            class="nav-link<?= $activeAdminPage === 'statuts' ? ' active' : '' ?>"
            href="/admin/statut"
            <?= $activeAdminPage === 'statuts' ? 'aria-current="page"' : '' ?>
        >
            Statuts
        </a>
        <a
            class="nav-link<?= $activeAdminPage === 'corbeille' ? ' active' : '' ?>"
            href="/admin/corbeille"
            <?= $activeAdminPage === 'corbeille' ? 'aria-current="page"' : '' ?>
        >
            Corbeille
        </a>
    </nav>

    <div class="sidebar-footer">
        <span class="status-dot" aria-hidden="true"></span>
        <span>Clinique vétérinaire</span>
    </div>
</aside>
