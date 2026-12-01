<?php require __DIR__ . '/../layout/header.php'; ?>

<main class="page-vols">

    <!-- SECTION 1 : RECHERCHE -->
    <section class="vols_intro" aria-labelledby="titre-recherche-vols">
        <h1 id="titre-recherche-vols">Résultats des vols</h1>
        <p>Comparez les tarifs et choisissez votre vol idéal.</p>

        <form method="get" class="vols_search_form">
            <input type="hidden" name="page" value="vols">

            <div class="field">
                <label for="ville_depart">Ville de départ</label>
                <input type="search" id="ville_depart" name="ville_depart" placeholder="Ex. Paris">
            </div>

            <div class="field">
                <label for="ville_arrivee">Ville d'arrivée</label>
                <input type="search" id="ville_arrivee" name="ville_arrivee" placeholder="Ex. Marrakech">
            </div>

            <div class="field">
                <label for="date_vol">Date du vol</label>
                <input type="date" id="date_vol" name="date_vol">
            </div>

            <div class="field">
                <label for="passagers">Passagers</label>
                <input type="number" id="passagers" name="passagers" min="1" value="2">
            </div>

            <button type="submit" class="btn-search">Rechercher</button>
        </form>
    </section>

    <!-- SECTION 2 : FILTRES + RÉSULTATS -->
    <div class="vols_layout">

        <!-- FILTRES -->
        <aside class="vols_filters" aria-labelledby="titre-filtres">
            <h2 id="titre-filtres"><i class="bi bi-funnel"></i> Filtres</h2>

            <form method="get">
                <input type="hidden" name="page" value="vols">

                <fieldset>
                    <legend>Classe</legend>

                    <div class="filter_check">
                        <input type="checkbox" id="classe_economique" name="classe[]" value="economique">
                        <label for="classe_economique">Économique</label>
                    </div>
                    <div class="filter_check">
                        <input type="checkbox" id="classe_premium" name="classe[]" value="premium">
                        <label for="classe_premium">Premium</label>
                    </div>
                    <div class="filter_check">
                        <input type="checkbox" id="classe_affaires" name="classe[]" value="affaires">
                        <label for="classe_affaires">Affaires</label>
                    </div>
                </fieldset>

                <fieldset>
                    <legend>Prix par passager</legend>

                    <div class="field">
                        <label for="prix_min">Prix minimum</label>
                        <input type="number" id="prix_min" name="prix_min" min="0" placeholder="0 €">
                    </div>
                    <div class="field">
                        <label for="prix_max">Prix maximum</label>
                        <input type="number" id="prix_max" name="prix_max" min="0" placeholder="1 500 €">
                    </div>
                </fieldset>

                <button type="submit" class="btn-filter">Appliquer les filtres</button>
            </form>
        </aside>

        <!-- RÉSULTATS -->
        <section class="vols_results" aria-labelledby="titre-liste-vols">
            <div class="vols_results_head">
                <div>
                    <h2 id="titre-liste-vols">Vols disponibles</h2>
                    <p class="vols_count">24 vols disponibles</p>
                </div>
                <div class="vols_sort">
                    <label for="tri_prix">Trier :</label>
                    <select id="tri_prix" name="tri_prix">
                        <option value="prix_croissant">Prix le plus bas</option>
                        <option value="prix_decroissant">Prix le plus élevé</option>
                        <option value="heure_depart">Heure de départ</option>
                        <option value="duree">Durée du vol</option>
                    </select>
                </div>
            </div>

            <!-- Carte vol — modèle répété -->
            <article class="vol_card">
                <div class="vol_card_head">
                    <div>
                        <h3>Air France</h3>
                        <p>Vol AF 1234 — Airbus A320</p>
                    </div>
                    <span class="vol_seats"><i class="bi bi-person"></i> 2 places</span>
                </div>

                <div class="vol_route">
                    <div class="vol_end">
                        <p class="vol_city">Paris (CDG)</p>
                        <p class="vol_time">08 h 30</p>
                    </div>
                    <div class="vol_path">
                        <span>3 h 20</span>
                        <div class="vol_line"></div>
                        <span class="direct">Direct</span>
                    </div>
                    <div class="vol_end right">
                        <p class="vol_city">Marrakech (RAK)</p>
                        <p class="vol_time">11 h 50</p>
                    </div>
                </div>

                <div class="vol_tarifs">
                    <h4>Tarifs disponibles</h4>
                    <form>
                        <fieldset>
                            <legend class="sr-only">Choisissez un tarif</legend>

                            <label class="tarif_option" for="tarif_af_economique">
                                <input type="radio" id="tarif_af_economique" name="id_tarif" value="tarif-demo-1" checked>
                                <span class="tarif_info">
                                    <strong>Économique</strong>
                                    <small>1 place restante</small>
                                </span>
                                <span class="tarif_price">248 € <small>/ passager</small></span>
                            </label>

                            <label class="tarif_option" for="tarif_af_premium">
                                <input type="radio" id="tarif_af_premium" name="id_tarif" value="tarif-demo-2">
                                <span class="tarif_info">
                                    <strong>Premium</strong>
                                    <small>5 places restantes</small>
                                </span>
                                <span class="tarif_price">398 € <small>/ passager</small></span>
                            </label>
                        </fieldset>

                        <button type="button" class="btn-choose">Choisir ce tarif</button>
                    </form>
                </div>
            </article>

            <!-- Répète le même article pour les autres vols... -->

            <button type="button" class="btn-loadmore">Charger plus de vols</button>
        </section>
    </div>

</main>

<?php require __DIR__ . '/../layout/footer.php'; ?>