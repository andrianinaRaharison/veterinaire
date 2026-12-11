<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion | Clinique vétérinaire</title>
    <link rel="stylesheet" href="/assets/auth.css">
</head>
<body>
    <main class="auth-shell">
        <a class="auth-brand" href="/animaux">
            <span class="brand-mark" aria-hidden="true">V</span>
            <span>
                <strong>Vétérinaire</strong>
                <small>Gestion clinique</small>
            </span>
        </a>

        <section class="auth-card" aria-labelledby="login-title">
            <p class="eyebrow">Clinique vétérinaire</p>
            <h1 id="login-title">Connexion</h1>
            <p class="subtitle">Connectez-vous avec votre adresse e-mail et votre mot de passe.</p>

            <?php if (is_string($error ?? null) && $error !== ''): ?>
                <p class="form-error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <form method="post" action="/connexion">
                <label for="email">Adresse e-mail</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="<?= htmlspecialchars(is_string($email ?? null) ? $email : '', ENT_QUOTES, 'UTF-8') ?>"
                    autocomplete="username"
                    maxlength="100"
                    required
                >

                <label for="password">Mot de passe</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    autocomplete="current-password"
                    required
                >

                <button type="submit">Se connecter</button>
            </form>

            <a class="back-link" href="/animaux">Retour à la liste des animaux</a>
        </section>
    </main>
</body>
</html>
