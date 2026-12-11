<!DOCTYPE html>
<html lang="<?= htmlspecialchars(app_locale(), ENT_QUOTES, 'UTF-8') ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars(app_translate('login.title') . ' | ' . app_translate('brand.name'), ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="/assets/auth.css">
</head>
<body>
    <main class="auth-shell">
        <a class="auth-brand" href="/animaux">
            <span class="brand-mark" aria-hidden="true">V</span>
            <span>
                <strong><?= htmlspecialchars(app_translate('brand.name'), ENT_QUOTES, 'UTF-8') ?></strong>
                <small><?= htmlspecialchars(app_translate('brand.management'), ENT_QUOTES, 'UTF-8') ?></small>
            </span>
        </a>

        <section class="auth-card" aria-labelledby="login-title">
            <p class="eyebrow"><?= htmlspecialchars(app_translate('brand.name'), ENT_QUOTES, 'UTF-8') ?></p>
            <h1 id="login-title"><?= htmlspecialchars(app_translate('login.title'), ENT_QUOTES, 'UTF-8') ?></h1>
            <p class="subtitle"><?= htmlspecialchars(app_translate('login.subtitle'), ENT_QUOTES, 'UTF-8') ?></p>

            <?php if (is_string($error ?? null) && $error !== ''): ?>
                <p class="form-error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <form method="post" action="/connexion">
                <label for="email"><?= htmlspecialchars(app_translate('common.email'), ENT_QUOTES, 'UTF-8') ?></label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="<?= htmlspecialchars(is_string($email ?? null) ? $email : '', ENT_QUOTES, 'UTF-8') ?>"
                    autocomplete="username"
                    maxlength="100"
                    required
                >

                <label for="password"><?= htmlspecialchars(app_translate('login.password'), ENT_QUOTES, 'UTF-8') ?></label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    autocomplete="current-password"
                    required
                >

                <button type="submit"><?= htmlspecialchars(app_translate('common.login'), ENT_QUOTES, 'UTF-8') ?></button>
            </form>

            <a class="back-link" href="/animaux"><?= htmlspecialchars(app_translate('login.back'), ENT_QUOTES, 'UTF-8') ?></a>
        </section>
    </main>
</body>
</html>
