<?php
require_once __DIR__ . '/../../../config/database.php';
require_once __DIR__ . '/../../controllers/hotel.php';
require __DIR__ . '/../layout/header.php';

$hotelController = new HotelController($pdo);
$hotels = $hotelController->getAllHotels();

?>

<main class="page-hotels">

    <!-- SECTION 1 : RECHERCHE -->
    <section class="hotels_intro">
        <h1 id="hotels_title">Trouver un hôtel</h1>
        <p id="hotels_subtitle">Découvrez des hébergements adaptés à votre séjour.</p>

        <form class="hotels_search_form">
            <input type="hidden" name="page" value="hotels">

            <div class="field">
                <label for="destination">Destination</label>
                <input type="search" id="destination" name="destination" placeholder="Ex. Paris">
            </div>

            <div class="field">
                <label for="date_arrivee">Date d'arrivée</label>
                <input type="date" id="date_arrivee" name="date_arrivee">
            </div>

            <div class="field">
                <label for="date_depart">Date de départ</label>
                <input type="date" id="date_depart" name="date_depart">
            </div>

            <div class="field">
                <label for="voyageurs">Voyageurs</label>
                <input type="number" id="voyageurs" name="voyageurs" min="1" value="2">
            </div>

            <div class="field">
                <label for="nombre_chambres">Chambres</label>
                <input type="number" id="nombre_chambres" name="nombre_chambres" min="1" value="1">
            </div>

            <button type="submit" class="btn-search">Rechercher</button>
        </form>
    </section>

    <!-- SECTION 2 : LISTE -->
    <section class="hotels_list">
        <div class="hotels_heading">
            <h2>Hôtels recommandés</h2>
            <?php if (!empty($hotels)) : ?>
                <span class="hotels_count"><?= count($hotels) ?>hôtel<?= count($hotels) > 1 ? 's' : '' ?></span>
            <?php endif; ?>
        </div>

        <?php if (empty($hotels)) : ?>
            <p class="empty_state">Aucun hôtel disponible.</p>
        <?php else : ?>
            <div class="hotels_grid">
                <?php foreach ($hotels as $hotel) : ?>
                    <article class="hotel_card">
                        <?php if (!empty($hotel['image'])) : ?>
                            <div class="hotel_image_wrap">
                                <img src="<?= htmlspecialchars( $hotel['image'], ENT_QUOTES, 'UTF-8') ?>"
                                     alt="Illustration de <?= htmlspecialchars($hotel['nom'], ENT_QUOTES, 'UTF-8') ?>"
                                     loading="lazy">
                            </div>
                        <?php else : ?>
                            <div class="hotel_image_wrap placeholder">
                                <i class="bi bi-building"></i>
                            </div>
                        <?php endif; ?>

                        <div class="hotel_body">
                            <?php if ($hotel['etoiles'] !== null) : ?>
                                <div class="hotel_stars">
                                    <?php for ($i = 0; $i < (int) $hotel['etoiles']; $i++) : ?>
                                        <i class="bi bi-star-fill"></i>
                                    <?php endfor; ?>
                                </div>
                            <?php endif; ?>

                            <h3><?= htmlspecialchars($hotel['nom']) ?></h3>
                            <p class="hotel_address"><i class="bi bi-geo-alt"></i> <?= htmlspecialchars($hotel['adresse'] ?? '') ?></p>
                            <p class="hotel_desc"><?= htmlspecialchars($hotel['description'] ?? '') ?></p>

                            <?php if (!empty($hotel['equipements'])) : ?>
                                <p class="hotel_equip"><i class="bi bi-check2-circle"></i> <?= htmlspecialchars($hotel['equipements']) ?></p>
                            <?php endif; ?>

                            <button type="button" class="btn-hotel-card">Voir les disponibilités</button>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

</main>

<?php require __DIR__ . '/../layout/footer.php'; ?>