<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title ?? 'Animaux', ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="/assets/animals.css">
</head>
<body>
    <?php
    $filters = $filters ?? [];
    $authenticatedUser = is_array($authenticatedUser ?? null) ? $authenticatedUser : null;
    $authenticatedRole = $authenticatedUser['roles'][0] ?? null;
    $authenticatedRole = is_string($authenticatedRole) ? $authenticatedRole : null;
    $searchTerm = is_string($filters['q'] ?? null) ? $filters['q'] : '';
    $sortableColumns = ['nom', 'espece', 'race', 'poids', 'poids_moyen', 'proprietaires', 'contacts_urgence'];
    $sort = isset($filters['sort']) && in_array($filters['sort'], $sortableColumns, true) ? $filters['sort'] : 'nom';
    $direction = ($filters['dir'] ?? '') === 'desc' ? 'desc' : 'asc';
    $sortUrl = static function (string $column) use ($searchTerm, $sort, $direction): string {
        $nextDirection = $sort === $column && $direction === 'asc' ? 'desc' : 'asc';

        return '?' . http_build_query([
            'q' => $searchTerm,
            'sort' => $column,
            'dir' => $nextDirection,
        ]);
    };
    $pagination = $pagination ?? ['currentPage' => 1, 'totalPages' => 1, 'totalItems' => count($animals ?? []), 'perPage' => 10];
    $currentPage = (int) $pagination['currentPage'];
    $totalPages = (int) $pagination['totalPages'];
    $totalItems = (int) $pagination['totalItems'];
    $perPage = (int) $pagination['perPage'];
    $pageUrl = static function (int $page) use ($searchTerm, $sort, $direction): string {
        return '?' . http_build_query([
            'q' => $searchTerm,
            'sort' => $sort,
            'dir' => $direction,
            'page' => $page,
        ]);
    };
    ?>
    <div class="app-shell">
        <?php
        $activeNav = 'animals';
        require __DIR__ . '/../partials/sidebar.php';
        ?>

        <main class="page">
            <header class="page-header">
                <div class="page-header-topline">
                    <p class="eyebrow">Clinique vétérinaire</p>
                    <?php if ($authenticatedRole !== null): ?>
                        <div class="page-header-actions">
                            <span class="role-badge">Rôle : <?= htmlspecialchars($authenticatedRole, ENT_QUOTES, 'UTF-8') ?></span>
                            <form method="post" action="/deconnexion">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars((string) $csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                <button class="logout-button" type="submit">Se déconnecter</button>
                            </form>
                        </div>
                    <?php else: ?>
                        <a class="login-link" href="/connexion">Se connecter</a>
                    <?php endif; ?>
                </div>
                <h1><?= htmlspecialchars($title ?? 'Liste des animaux', ENT_QUOTES, 'UTF-8') ?></h1>
                <p class="subtitle">Retrouvez les informations et les contacts associés à chaque animal.</p>
            </header>

            <form class="filter-bar" method="get">
                <label for="animal-search">Rechercher</label>
                <div class="filter-controls">
                    <input
                        id="animal-search"
                        type="search"
                        name="q"
                        value="<?= htmlspecialchars($searchTerm, ENT_QUOTES, 'UTF-8') ?>"
                        placeholder="Nom, espèce, race ou contact"
                    >
                    <input type="hidden" name="sort" value="<?= htmlspecialchars($sort, ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="dir" value="<?= htmlspecialchars($direction, ENT_QUOTES, 'UTF-8') ?>">
                    <button type="submit">Rechercher</button>
                    <?php if ($searchTerm !== ''): ?>
                        <a class="clear-filter" href="?<?= htmlspecialchars(http_build_query(['sort' => $sort, 'dir' => $direction]), ENT_QUOTES, 'UTF-8') ?>">Effacer</a>
                    <?php endif; ?>
                </div>
            </form>

            <?php if (empty($animals)): ?>
                <section class="empty-state">
                    <h2><?= $searchTerm !== '' ? 'Aucun résultat' : 'Aucun animal enregistré' ?></h2>
                    <p><?= $searchTerm !== '' ? 'Aucun animal ne correspond à cette recherche.' : 'Les animaux ajoutés apparaîtront ici avec leurs informations.' ?></p>
                </section>
            <?php else: ?>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th><a class="sort-link" href="<?= htmlspecialchars($sortUrl('nom'), ENT_QUOTES, 'UTF-8') ?>">Animal<?= $sort === 'nom' ? ($direction === 'asc' ? ' ↑' : ' ↓') : '' ?></a></th>
                                <th><a class="sort-link" href="<?= htmlspecialchars($sortUrl('espece'), ENT_QUOTES, 'UTF-8') ?>">Espèce<?= $sort === 'espece' ? ($direction === 'asc' ? ' ↑' : ' ↓') : '' ?></a></th>
                                <th><a class="sort-link" href="<?= htmlspecialchars($sortUrl('race'), ENT_QUOTES, 'UTF-8') ?>">Race<?= $sort === 'race' ? ($direction === 'asc' ? ' ↑' : ' ↓') : '' ?></a></th>
                                <th><a class="sort-link" href="<?= htmlspecialchars($sortUrl('poids'), ENT_QUOTES, 'UTF-8') ?>">Poids<?= $sort === 'poids' ? ($direction === 'asc' ? ' ↑' : ' ↓') : '' ?></a></th>
                                <th><a class="sort-link" href="<?= htmlspecialchars($sortUrl('poids_moyen'), ENT_QUOTES, 'UTF-8') ?>">Poids moyen de la race<?= $sort === 'poids_moyen' ? ($direction === 'asc' ? ' ↑' : ' ↓') : '' ?></a></th>
                                <th><a class="sort-link" href="<?= htmlspecialchars($sortUrl('proprietaires'), ENT_QUOTES, 'UTF-8') ?>">Propriétaire(s)<?= $sort === 'proprietaires' ? ($direction === 'asc' ? ' ↑' : ' ↓') : '' ?></a></th>
                                <th><a class="sort-link" href="<?= htmlspecialchars($sortUrl('contacts_urgence'), ENT_QUOTES, 'UTF-8') ?>">Contact(s) d’urgence<?= $sort === 'contacts_urgence' ? ($direction === 'asc' ? ' ↑' : ' ↓') : '' ?></a></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($animals as $animal): ?>
                                <tr>
                                    <td class="animal-name">
                                        <a class="detail-link" href="/animaux/<?= (int) $animal['id_animal'] ?>">
                                            <?= htmlspecialchars((string) $animal['nom'], ENT_QUOTES, 'UTF-8') ?>
                                        </a>
                                    </td>
                                    <td><?= htmlspecialchars((string) $animal['espece'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars((string) ($animal['race'] ?? 'Non renseignée'), ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= $animal['poids'] !== null ? htmlspecialchars((string) $animal['poids'], ENT_QUOTES, 'UTF-8') . ' kg' : '—' ?></td>
                                    <td><?= $animal['poids_moyen'] !== null ? htmlspecialchars((string) $animal['poids_moyen'], ENT_QUOTES, 'UTF-8') . ' kg' : '—' ?></td>
                                    <td><?= htmlspecialchars((string) ($animal['proprietaires'] ?? 'Non renseigné'), ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars((string) ($animal['contacts_urgence'] ?? 'Non renseigné'), ENT_QUOTES, 'UTF-8') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <p class="result-count"><?= $totalItems ?> anim<?= $totalItems > 1 ? 'aux' : 'al' ?> enregistré<?= $totalItems > 1 ? 's' : '' ?></p>
                <?php if ($totalPages > 1): ?>
                    <nav class="pagination" aria-label="Pagination des animaux">
                        <?php if ($currentPage > 1): ?>
                            <a href="<?= htmlspecialchars($pageUrl((int)$currentPage - 1), ENT_QUOTES, 'UTF-8') ?>" rel="prev">Précédent</a>
                        <?php else: ?>
                            <span class="pagination-disabled" aria-disabled="true">Précédent</span>
                        <?php endif; ?>
                        <span class="pagination-status">Page <?= $currentPage ?> sur <?= $totalPages ?></span>
                        <?php if ($currentPage < $totalPages): ?>
                            <a href="<?= htmlspecialchars($pageUrl((int)$currentPage + 1), ENT_QUOTES, 'UTF-8') ?>" rel="next">Suivant</a>
                        <?php else: ?>
                            <span class="pagination-disabled" aria-disabled="true">Suivant</span>
                        <?php endif; ?>
                    </nav>
                <?php endif; ?>
                <p class="pagination-summary">
                    Affichage de <?= (($currentPage - 1) * $perPage) + 1 ?> à <?= (($currentPage - 1) * $perPage) + count($animals) ?>
                    sur <?= $totalItems ?> animal<?= $totalItems > 1 ? 'aux' : '' ?>.
                </p>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>
