<?php
$projectPath ??= '/';
$navigation = [
    'accueil' => 'Accueil',
    'vols' => 'Destinations',
    'hotels' => 'Hôtels',
    'reservations' => 'Mes réservations',
    'contact' => 'Contact'
];
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aéria Voyages</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= $projectPath ?>public/css/header.css">
    <link rel="stylesheet" href="<?= $projectPath ?>public/css/accueil.css">
    <link rel="stylesheet" href="<?= $projectPath ?>public/css/footer.css">
    <link rel="stylesheet" href="<?= $projectPath ?>public/css/contact.css">
    <link rel="stylesheet" href="<?= $projectPath ?>public/css/reservation.css">
    <link rel="stylesheet" href="<?= $projectPath ?>public/css/hotel.css">
    <link rel="stylesheet" href="<?= $projectPath ?>public/css/vol.css">
</head>

<body class="d-flex flex-column min-vh-100">
    <header class="site-header bg-white border-bottom">
        <div class="container-xl">
            <div class="d-flex align-items-center justify-content-between gap-3 py-3 flex-wrap">
                <a href="/" class="brand-link">
                    <img
                        src="/public/img/aeria_voyages_badge_logo.png"
                        alt="Aéria Voyages"
                        class="site-logo">
                </a>
                <nav class="site-nav" aria-label="Navigation principale">
                    <ul class="nav gap-3">
                        <?php foreach ($navigation as $route => $label): ?>
                            <?php $isActive = ($page ?? null) === $route; ?>
                            <li class="nav-item">
                                <a class="nav-link<?= $isActive ? ' active' : '' ?>"
                                    href="<?= $projectPath . ($route === 'accueil' ? '' : 'index.php?page=' . $route) ?>"
                                    <?= $isActive ? 'aria-current="page"' : '' ?>><?= $label ?></a>
                            </li>
                        <?php endforeach; ?>

                        <!-- ===== BOUTON CONNEXION ===== -->
                        <li class="nav-item">
                            <a class="btn-connexion" href="<?= $projectPath ?>index.php?page=connexion">
                                Connexion
                            </a>
                        </li>
                    </ul>
                </nav>

                <select class="form-select form-select-sm w-auto" aria-label="Choisir la langue">
                    <option>FR</option>
                    <option>EN</option>
                </select>

            </div>
        </div>
    </header>