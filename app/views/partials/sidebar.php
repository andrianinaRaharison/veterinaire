<?php
$activeNav = isset($activeNav) && is_string($activeNav) ? $activeNav : '';
$sidebarRoles = is_array($authenticatedUser['roles'] ?? null) ? $authenticatedUser['roles'] : [];
$isVeterinarian = in_array('Veterinaire', $sidebarRoles, true);
$isReceptionist = in_array('Receptionniste', $sidebarRoles, true);
$isClient = in_array('Visiteur', $sidebarRoles, true);
?>
<aside class="sidebar">
    <a class="brand" href="/animaux" aria-label="<?= htmlspecialchars(app_translate('brand.name') . ', ' . app_translate('nav.animals'), ENT_QUOTES, 'UTF-8') ?>">
        <span class="brand-mark" aria-hidden="true">V</span>
        <span class="brand-copy">
            <strong><?= htmlspecialchars(app_translate('brand.name'), ENT_QUOTES, 'UTF-8') ?></strong>
            <small><?= htmlspecialchars(app_translate('brand.management'), ENT_QUOTES, 'UTF-8') ?></small>
        </span>
    </a>

    <p class="sidebar-label"><?= htmlspecialchars(app_translate('nav.label'), ENT_QUOTES, 'UTF-8') ?></p>
    <nav aria-label="<?= htmlspecialchars(app_translate('nav.label'), ENT_QUOTES, 'UTF-8') ?>">
        <a
            class="nav-link<?= $activeNav === 'animals' ? ' active' : '' ?>"
            href="/animaux"
            <?= $activeNav === 'animals' ? 'aria-current="page"' : '' ?>
        >
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M12 3.5c-1.6 0-2.7 2-3.1 3.5-2-.6-4.1.3-4.7 2.4-.5 1.7.4 3.1 1.6 4.1C4.5 15 5 17 6.7 18c1.6.9 3.4.4 5.3-.9 1.9 1.3 3.7 1.8 5.3.9 1.7-1 2.2-3 0.9-4.5 1.2-1 2.1-2.4 1.6-4.1-.6-2.1-2.7-3-4.7-2.4C14.7 5.5 13.6 3.5 12 3.5Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                <circle cx="4.6" cy="5.6" r="1.25" fill="currentColor"/>
                <circle cx="19.4" cy="5.6" r="1.25" fill="currentColor"/>
            </svg>
            <span><?= htmlspecialchars(app_translate('nav.animals'), ENT_QUOTES, 'UTF-8') ?></span>
        </a>
        <?php if ($isClient): ?>
            <a
                class="nav-link<?= $activeNav === 'client-appointments' ? ' active' : '' ?>"
                href="/espace-client"
                <?= $activeNav === 'client-appointments' ? 'aria-current="page"' : '' ?>
            >
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <rect x="3.5" y="5" width="17" height="15.5" rx="2" stroke="currentColor" stroke-width="1.7"/>
                    <path d="M7.5 3.5v3M16.5 3.5v3M3.5 9.5h17M8 13h2M14 13h2M8 16h2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                </svg>
                <span><?= htmlspecialchars(app_translate('nav.my_appointments'), ENT_QUOTES, 'UTF-8') ?></span>
            </a>
            <a
                class="nav-link<?= $activeNav === 'client-settings' ? ' active' : '' ?>"
                href="/espace-client/parametres"
                <?= $activeNav === 'client-settings' ? 'aria-current="page"' : '' ?>
            >
                <span><?= htmlspecialchars(app_translate('nav.account_settings'), ENT_QUOTES, 'UTF-8') ?></span>
            </a>
        <?php endif; ?>
        <?php if ($sidebarRoles !== []): ?>
            <a
                class="nav-link<?= $activeNav === 'preferences' ? ' active' : '' ?>"
                href="/preferences"
                <?= $activeNav === 'preferences' ? 'aria-current="page"' : '' ?>
            >
                <span><?= htmlspecialchars(app_translate('nav.preferences'), ENT_QUOTES, 'UTF-8') ?></span>
            </a>
        <?php endif; ?>
        <?php if ($isVeterinarian): ?>
            <a
                class="nav-link<?= $activeNav === 'appointments' ? ' active' : '' ?>"
                href="/veterinaire/rendezvous"
                <?= $activeNav === 'appointments' ? 'aria-current="page"' : '' ?>
            >
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <rect x="3.5" y="5" width="17" height="15.5" rx="2" stroke="currentColor" stroke-width="1.7"/>
                    <path d="M7.5 3.5v3M16.5 3.5v3M3.5 9.5h17M8 13h2M14 13h2M8 16h2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                </svg>
                <span><?= htmlspecialchars(app_translate('nav.appointments'), ENT_QUOTES, 'UTF-8') ?></span>
            </a>
        <?php endif; ?>
        <?php if ($isReceptionist): ?>
            <a
                class="nav-link<?= $activeNav === 'registration' ? ' active' : '' ?>"
                href="/receptionniste/inscription"
                <?= $activeNav === 'registration' ? 'aria-current="page"' : '' ?>
            >
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <circle cx="9" cy="8" r="3.5" stroke="currentColor" stroke-width="1.7"/>
                    <path d="M2.8 20v-1.6a5.2 5.2 0 0 1 5.2-5.2h2a5.2 5.2 0 0 1 5.2 5.2V20M18 7v7M14.5 10.5h7" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                </svg>
                <span><?= htmlspecialchars(app_translate('nav.registration'), ENT_QUOTES, 'UTF-8') ?></span>
            </a>
        <?php endif; ?>
    </nav>

    <div class="sidebar-footer">
        <span class="status-dot" aria-hidden="true"></span>
        <span><?= htmlspecialchars(app_translate('brand.name'), ENT_QUOTES, 'UTF-8') ?></span>
    </div>
</aside>
