<!DOCTYPE html>
<html lang="<?= htmlspecialchars(app_locale(), ENT_QUOTES, 'UTF-8') ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars(app_translate('animals.list_title'), ENT_QUOTES, 'UTF-8') ?></title>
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
                    <p class="eyebrow"><?= htmlspecialchars(app_translate('brand.name'), ENT_QUOTES, 'UTF-8') ?></p>
                    <?php if ($authenticatedRole !== null): ?>
                        <div class="page-header-actions">
                            <span class="role-badge"><?= htmlspecialchars(app_translate('common.role'), ENT_QUOTES, 'UTF-8') ?> : <?= htmlspecialchars(app_translate_role($authenticatedRole), ENT_QUOTES, 'UTF-8') ?></span>
                            <form method="post" action="/deconnexion">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars((string) $csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                <button class="logout-button" type="submit"><?= htmlspecialchars(app_translate('common.logout'), ENT_QUOTES, 'UTF-8') ?></button>
                            </form>
                        </div>
                    <?php else: ?>
                        <a class="login-link" href="/connexion"><?= htmlspecialchars(app_translate('common.login'), ENT_QUOTES, 'UTF-8') ?></a>
                    <?php endif; ?>
                </div>
                <h1><?= htmlspecialchars(app_translate('animals.list_title'), ENT_QUOTES, 'UTF-8') ?></h1>
                <p class="subtitle"><?= htmlspecialchars(app_translate('animals.subtitle'), ENT_QUOTES, 'UTF-8') ?></p>
            </header>

            <form class="filter-bar" method="get">
                <label for="animal-search"><?= htmlspecialchars(app_translate('common.search'), ENT_QUOTES, 'UTF-8') ?></label>
                <div class="filter-controls">
                    <input
                        id="animal-search"
                        type="search"
                        name="q"
                        value="<?= htmlspecialchars($searchTerm, ENT_QUOTES, 'UTF-8') ?>"
                        placeholder="<?= htmlspecialchars(app_translate('animals.search_placeholder'), ENT_QUOTES, 'UTF-8') ?>"
                    >
                    <input type="hidden" name="sort" value="<?= htmlspecialchars($sort, ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="dir" value="<?= htmlspecialchars($direction, ENT_QUOTES, 'UTF-8') ?>">
                    <button type="submit"><?= htmlspecialchars(app_translate('common.search'), ENT_QUOTES, 'UTF-8') ?></button>
                    <?php if ($searchTerm !== ''): ?>
                        <a class="clear-filter" href="?<?= htmlspecialchars(http_build_query(['sort' => $sort, 'dir' => $direction]), ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars(app_translate('common.clear'), ENT_QUOTES, 'UTF-8') ?></a>
                    <?php endif; ?>
                </div>
            </form>

            <?php if (empty($animals)): ?>
                <section class="empty-state">
                    <h2><?= htmlspecialchars(app_translate($searchTerm !== '' ? 'animals.no_results' : 'animals.no_animals'), ENT_QUOTES, 'UTF-8') ?></h2>
                    <p><?= htmlspecialchars(app_translate($searchTerm !== '' ? 'animals.no_match' : 'animals.empty_hint'), ENT_QUOTES, 'UTF-8') ?></p>
                </section>
            <?php else: ?>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th><a class="sort-link" href="<?= htmlspecialchars($sortUrl('nom'), ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars(app_translate('common.animal'), ENT_QUOTES, 'UTF-8') ?><?= $sort === 'nom' ? ($direction === 'asc' ? ' ↑' : ' ↓') : '' ?></a></th>
                                <th><a class="sort-link" href="<?= htmlspecialchars($sortUrl('espece'), ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars(app_translate('common.species'), ENT_QUOTES, 'UTF-8') ?><?= $sort === 'espece' ? ($direction === 'asc' ? ' ↑' : ' ↓') : '' ?></a></th>
                                <th><a class="sort-link" href="<?= htmlspecialchars($sortUrl('race'), ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars(app_translate('common.breed'), ENT_QUOTES, 'UTF-8') ?><?= $sort === 'race' ? ($direction === 'asc' ? ' ↑' : ' ↓') : '' ?></a></th>
                                <th><a class="sort-link" href="<?= htmlspecialchars($sortUrl('poids'), ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars(app_translate('common.weight'), ENT_QUOTES, 'UTF-8') ?><?= $sort === 'poids' ? ($direction === 'asc' ? ' ↑' : ' ↓') : '' ?></a></th>
                                <th><a class="sort-link" href="<?= htmlspecialchars($sortUrl('poids_moyen'), ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars(app_translate('common.mean_breed_weight'), ENT_QUOTES, 'UTF-8') ?><?= $sort === 'poids_moyen' ? ($direction === 'asc' ? ' ↑' : ' ↓') : '' ?></a></th>
                                <th><a class="sort-link" href="<?= htmlspecialchars($sortUrl('proprietaires'), ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars(app_translate('common.owners'), ENT_QUOTES, 'UTF-8') ?><?= $sort === 'proprietaires' ? ($direction === 'asc' ? ' ↑' : ' ↓') : '' ?></a></th>
                                <th><a class="sort-link" href="<?= htmlspecialchars($sortUrl('contacts_urgence'), ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars(app_translate('common.emergency_contacts'), ENT_QUOTES, 'UTF-8') ?><?= $sort === 'contacts_urgence' ? ($direction === 'asc' ? ' ↑' : ' ↓') : '' ?></a></th>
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
                <p class="result-count"><?= $totalItems ?> <?= htmlspecialchars(app_translate($totalItems === 1 ? 'animals.results_one' : 'animals.results_many'), ENT_QUOTES, 'UTF-8') ?></p>
                <?php if ($totalPages > 1): ?>
                    <nav class="pagination" aria-label="<?= htmlspecialchars(app_translate('animals.pagination'), ENT_QUOTES, 'UTF-8') ?>">
                        <?php if ($currentPage > 1): ?>
                            <a href="<?= htmlspecialchars($pageUrl((int)$currentPage - 1), ENT_QUOTES, 'UTF-8') ?>" rel="prev"><?= htmlspecialchars(app_translate('animals.previous'), ENT_QUOTES, 'UTF-8') ?></a>
                        <?php else: ?>
                            <span class="pagination-disabled" aria-disabled="true"><?= htmlspecialchars(app_translate('animals.previous'), ENT_QUOTES, 'UTF-8') ?></span>
                        <?php endif; ?>
                        <span class="pagination-status"><?= htmlspecialchars(sprintf(app_translate('animals.page_of'), $currentPage, $totalPages), ENT_QUOTES, 'UTF-8') ?></span>
                        <?php if ($currentPage < $totalPages): ?>
                            <a href="<?= htmlspecialchars($pageUrl((int)$currentPage + 1), ENT_QUOTES, 'UTF-8') ?>" rel="next"><?= htmlspecialchars(app_translate('animals.next'), ENT_QUOTES, 'UTF-8') ?></a>
                        <?php else: ?>
                            <span class="pagination-disabled" aria-disabled="true"><?= htmlspecialchars(app_translate('animals.next'), ENT_QUOTES, 'UTF-8') ?></span>
                        <?php endif; ?>
                    </nav>
                <?php endif; ?>
                <p class="pagination-summary">
                    <?= htmlspecialchars(sprintf(
                        app_translate('animals.showing'),
                        (($currentPage - 1) * $perPage) + 1,
                        (($currentPage - 1) * $perPage) + count($animals),
                        $totalItems
                    ), ENT_QUOTES, 'UTF-8') ?>
                </p>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>
