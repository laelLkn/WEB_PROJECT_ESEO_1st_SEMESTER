<?php require __DIR__ . '/layout/header.php'; ?>
<?php require __DIR__ . '/../../config/database.php' ?>
<?php require __DIR__ . '/../controllers/vol.php'?>
<?php require __DIR__ . '/../controllers/Pays.php'?>
<?php $paysController = new PaysController($pdo);
      $pays = $paysController->getAllPays();

      $volController = new VolController($pdo);
      $Destinations = $volController->getDestinations();
?>
<main>
    <!-- Section 1 : titre principal de la page -->
    <section class="home_intro">
        <h1 class="home_intro_title" id="titre-principal">Planifiez votre prochain voyage.</h1>

        <p class="home_intro_text">
           <strong> Trouvez des vols, des hôtels et des expériences uniques dans le monde entier. </strong>
        </p>
    </section>


    <!-- Section 2 : mise en avant d'un voyage -->
    <section>
        <article>
            <div class="container_image_acceuil">
                <img class="image_acceuil" src="/public/img/acceuil_img/Image1_acceuil.png">
            </div>
        </article>
    </section>


    <!-- Section 3 : formulaire de recherche de voyage -->
    <section class="home_search">
        <form class="home_search_form" method="get">
            <fieldset>

                <div class="type_trajet_options">
                    <button type="button" aria-pressed="false">Aller-retour</button>
                    <button type="button" aria-pressed="false">Aller simple</button>
                    <button type="button" aria-pressed="false">Multi-destinations</button>
                </div>
            </fieldset>
            <!-- Rangée responsive des champs de recherche -->
            <div class="row g-3 align-items-end">

                <div class="col-12 col-md-4">
                    <label class="home_search_label" for="destination">Destination</label>
                    <input
                        class="form-control home_search_input"
                        type="search"
                        id="destination"
                        name="destination"
                        placeholder="Rechercher une ville ou un pays">
                </div>

                <div class="col-6 col-md-2">
                    <label class="home_search_label" for="date_aller">Aller</label>
                    <input
                        class="form-control home_search_input"
                        type="date"
                        id="date_aller"
                        name="date_aller">
                </div>

                <div class="col-6 col-md-2">
                    <label class="home_search_label" for="date_retour">Retour</label>
                    <input
                        class="form-control home_search_input"
                        type="date"
                        id="date_retour"
                        name="date_retour">
                </div>

                <div class="col-6 col-md-2">
                    <label class="home_search_label" for="nombre_voyageurs">Voyageurs</label>
                    <input
                        class="form-control home_search_input"
                        type="number"
                        id="nombre_voyageurs"
                        name="nombre_voyageurs"
                        min="1"
                        value="2">
                </div>

                <div class="col-12 col-md-2">
                    <button class="home_search_submit" type="submit">
                        Rechercher
                    </button>
                </div>
            </div>
        </form>
    </section>

    <section class="home_services">
        <div class="row g-3">

            <div class="col-12 col-md-4">
                <a href="<?= $projectPath ?>index.php?page=vols" class="service_link">
                <article class="card h-100 home_service_card">
                    <div class="card-body">
                        <i class="bi bi-airplane" aria-hidden="true"></i>
                        <h2 class="card-title">Vols</h2>
                        <p class="card-text">
                            Trouvez les meilleurs tarifs pour vos prochaines vacances.
                        </p>
                    </div>
                </article>
                </a>
            </div>
            <div class="col-12 col-md-4">
                <a href="<?= $projectPath ?>index.php?page=hotels" class="service_link">
                <article class="card h-100 home_service_card">
                    <div class="card-body">
                        <i class="bi bi-house-door" aria-hidden="true"></i>
                        <h2 class="card-title">Hôtels</h2>
                        <p class="card-text">
                            Séjournez dans des hébergements de qualité partout dans le monde.
                        </p>
                    </div>
                </article>
                </a>
            </div>

            <div class="col-12 col-md-4">
                <a href="<?= $projectPath ?>index.php?page=vols" class="service_link">
                <article class="card h-100 home_service_card">
                    <div class="card-body">
                        <i class="bi bi-globe" aria-hidden="true"></i>
                        <h2 class="card-title">Expériences</h2>
                        <p class="card-text">
                            Découvrez des activités et des visites guidées inoubliables.
                        </p>
                    </div>
                </article>
                </a>
            </div>

        </div>
    </section>

    <!-- Section 5 : destinations populaires -->
    <section class="home_destinations">
        <div class="home_destinations_heading">
            <div>
                <h2 id="titre-destinations">Destinations populaires</h2>
                <p id="sous_titre_destinations">Les lieux les plus appréciés par nos voyageurs ce mois-ci.</p>
            </div>
            <a class="home_destinations_all" href="/app/views/vols/index.php">Voir toutes les destinations
                <i class="bi bi-chevron-right icone_chevron"></i>
            </a>
        </div>
        <div class="destinations-scroll">
            <?php if(empty($Destinations)) :?>
                  <p>Aucun hôtel disponible.</p>
            <?php else: ?>
            <?php foreach($Destinations as $Destination): ?>
            <div class="col">
                <article class="card h-100 destination_card">
                    <div class="destination_image_wrap">
                        <img
                            src="<?= htmlspecialchars( $Destination['image'], ENT_QUOTES, 'UTF-8') ?>"
                            alt=" illustration de <?= htmlspecialchars($Destination['nom_ville'], ENT_QUOTES, 'UTF-8') ?>"
                            class="destination_image">
                        <span class="destination_region"><?= htmlspecialchars($Destination['continent'], ENT_QUOTES, 'UTF-8') ?></span>
                    </div>

                    <div class="card-body destination_body">
                        <div class="destination_title_row">
                            <h3><?= htmlspecialchars($Destination['nom_ville'], ENT_QUOTES, 'UTF-8') ?></h3>
                        </div>
                        <p class="destination_country"><?= htmlspecialchars($Destination['nom_pays'], ENT_QUOTES, 'UTF-8') ?></p>
                        <div class="destination_footer">
                            <p><span>À partir de</span><br><strong><?= htmlspecialchars($Destination['tarif'], ENT_QUOTES, 'UTF-8') ?>€</strong> / vol</p>
                            <i class="bi bi-arrow-right"></i>
                        </div>
                    </div>
                </article>
            </div>
            <?php endforeach ;  ?>
            <?php endif ; ?>
        </div>
    </section>

    <section class="home_countries" aria-labelledby="titre-explorer-pays">
    <h2 id="titre-explorer-pays">Explorer par pays</h2>
    <p id="sous_titre_explorer_pays">Parcourez le monde selon vos envies et préparez votre prochaine aventure.</p>

    <div class="pays_scroll">
        <?php if (empty($pays)) : ?>
            <p>Aucun pays disponible pour le moment.</p>
        <?php else : ?>
            <?php foreach ($pays as $pay) : ?>
                <div class="col">
                    <article class="card h-100 country_card">
                        <?php if (!empty($pay['image'])) : ?>
                            <div class="destination_image_wrap">
                                <img class="destination_image"
                                     src="<?= htmlspecialchars($projectPath . $pay['image'], ENT_QUOTES, 'UTF-8') ?>"
                                     alt="<?= htmlspecialchars($pay['nom'], ENT_QUOTES, 'UTF-8') ?>">
                            </div>
                        <?php endif; ?>
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center gap-2">
                                <h3 class="card-title"><?= htmlspecialchars($pay['nom'], ENT_QUOTES, 'UTF-8') ?></h3>
                                <span><?= htmlspecialchars($pay['continent'] ?? '', ENT_QUOTES, 'UTF-8') ?></span>
                            </div>
                            <p class="card-text"><?= htmlspecialchars($pay['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
                            <button class="country_card_arrow mt-auto" type="button"
                                    aria-label="Explorer la destination <?= htmlspecialchars($pay['nom'], ENT_QUOTES, 'UTF-8') ?>">
                                <i class="bi bi-arrow-right" aria-hidden="true"></i>
                            </button>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

</main>

<?php require __DIR__ . '/layout/footer.php'; ?>
