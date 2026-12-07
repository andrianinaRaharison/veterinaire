<?php
$currentPage = isset($currentPage) && is_string($currentPage) ? $currentPage : '';
?>
<aside class="sidebar">
    <a class="brand" href="/animaux" aria-label="Clinique vétérinaire, liste des animaux">
        <span class="brand-mark" aria-hidden="true">V</span>
        <span class="brand-copy">
            <strong>Vétérinaire</strong>
            <small>Gestion clinique</small>
        </span>
    </a>

    <p class="sidebar-label">Navigation</p>
    <nav aria-label="Navigation principale">
        <a
            class="nav-link<?= $currentPage === 'animals' ? ' active' : '' ?>"
            href="/animaux"
            <?= $currentPage === 'animals' ? 'aria-current="page"' : '' ?>
        >
            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M12 3.5c-1.6 0-2.7 2-3.1 3.5-2-.6-4.1.3-4.7 2.4-.5 1.7.4 3.1 1.6 4.1C4.5 15 5 17 6.7 18c1.6.9 3.4.4 5.3-.9 1.9 1.3 3.7 1.8 5.3.9 1.7-1 2.2-3 0.9-4.5 1.2-1 2.1-2.4 1.6-4.1-.6-2.1-2.7-3-4.7-2.4C14.7 5.5 13.6 3.5 12 3.5Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                <circle cx="4.6" cy="5.6" r="1.25" fill="currentColor"/>
                <circle cx="19.4" cy="5.6" r="1.25" fill="currentColor"/>
            </svg>
            <span>Animaux</span>
        </a>
    </nav>

    <div class="sidebar-footer">
        <span class="status-dot" aria-hidden="true"></span>
        <span>Clinique vétérinaire</span>
    </div>
</aside>
