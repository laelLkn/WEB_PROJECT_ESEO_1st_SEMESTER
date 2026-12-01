<?php

$routes = [
    'accueil' => 'accueil.php',
    'vols' => 'vols/index.php',
    'hotels' => 'hotels/index.php',
    'reservations' => 'reservations/index.php',
    'contact' => 'contacts/index.php',
    'connexion' => 'connexion.php',
    'inscription' => 'enregistrer.php',
];

$page = $_GET['page'] ?? 'accueil';
$projectPath = './';

if (!is_string($page) || !isset($routes[$page])) {
    http_response_code(404);
    require __DIR__ . '/app/views/layout/header.php';
    echo '<main class="container-xl flex-grow-1 py-4"><h1>Page introuvable</h1><a href="./">Retour à l’accueil</a></main>';
    require __DIR__ . '/app/views/layout/footer.php';
    return;
}

require __DIR__ . '/app/views/' . $routes[$page];
