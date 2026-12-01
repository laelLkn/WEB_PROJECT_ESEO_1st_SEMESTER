<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription — Aeria Voyages</title>
    <link rel="stylesheet" href="<?= $projectPath ?? '/' ?>public/css/auth.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body class="auth_body">

    <main class="auth_card">
        <a href="<?= $projectPath ?? '/' ?>index.php?page=connexion" class="back_home">
            <i class="bi bi-arrow-left" aria-hidden="true"></i>
        </a>
        <div class="auth_logo">
            <a href="/" class="brand-link">
                <img
                    src="/public/img/aeria_voyages_badge_logo.png"
                    alt="Aéria Voyages"
                    class="site-logo">
            </a>
            <p>Créer votre compte</p>
        </div>

        <form method="post" action="">
            <input type="hidden" name="page" value="inscription">

            <!-- Nom + Prénom sur 2 colonnes -->
            <div class="auth_row">
                <div class="auth_field">
                    <label for="nom">NOM</label>
                    <input type="text" name="nom" id="nom" placeholder="Votre nom" required>
                </div>
                <div class="auth_field">
                    <label for="prenom">PRENOM</label>
                    <input type="text" name="prenom" id="prenom" placeholder="Votre prénom" required>
                </div>
            </div>

            <div class="auth_field">
                <label for="email">ADRESSE E-MAIL</label>
                <input type="email" name="email" id="email" placeholder="vous@exemple.fr" required>
            </div>

            <div class="auth_field">
                <label for="telephone">TELEPHONE</label>
                <input type="tel" name="telephone" id="telephone" placeholder="Votre numéro de téléphone" required>
            </div>

            <div class="auth_field">
                <label for="mdp">MOT DE PASSE</label>
                <input type="password" name="mdp" id="mdp" placeholder="Saisissez votre mot de passe" required>
            </div>

            <button type="submit" class="auth_submit">Créer mon compte</button>
        </form>

        <p class="auth_links">
            Vous avez déjà un compte ?
            <a href="<?= $projectPath ?? '/' ?>index.php?page=connexion">Se connecter</a>
        </p>
    </main>

</body>

</html>