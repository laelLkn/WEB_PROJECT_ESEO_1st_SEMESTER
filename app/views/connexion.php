<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion — Aeria Voyages</title>
    <link rel="stylesheet" href="<?= $projectPath ?? '/' ?>public/css/auth.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body class="auth_body">

    <main class="auth_card">
        <a href="<?= $projectPath ?? '/' ?>" class="back_home">
            <i class="bi bi-arrow-left" aria-hidden="true"></i>
        </a>
        <div class="auth_logo">
            <a href="/" class="brand-link">
                <img
                    src="/public/img/aeria_voyages_badge_logo.png"
                    alt="Aéria Voyages"
                    class="site-logo">
            </a>
            <p>Connexion</p>
        </div>

        <form method="post" action="">
            <input type="hidden" name="page" value="connexion">

            <div class="auth_field">
                <label for="email">ADRESSE E-MAIL</label>
                <input
                    type="email"
                    name="email"
                    id="email"
                    placeholder="Votre adresse email"
                    required>
            </div>

            <div class="auth_field">
                <label for="mdp">MOT DE PASSE</label>
                <input
                    type="password"
                    name="mdp"
                    id="mdp"
                    placeholder="Saisissez votre mot de passe"
                    required>
            </div>

            <button type="submit" class="auth_submit">Se connecter</button>
        </form>

        <p class="auth_links">
            Pas encore de compte ?
            <a href="<?= $projectPath ?? '/' ?>index.php?page=inscription">Créer un compte</a>
        </p>
    </main>

</body>

</html>