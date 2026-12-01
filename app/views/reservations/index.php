<?php require __DIR__ . '/../layout/header.php'; ?>

<main class="page-reservations">

    <!-- VOL + RÉCAP côte à côte -->
    <div class="top-row">

        <section class="flight_section">
            <h2 id="flight_section_titre">Vol choisi</h2>

            <div class="card flight-card">
                <div class="card-body">

                    <div class="flight-company">
                        <h3 class="card-title">Air France</h3>
                        <p>Vol AF 1234</p>
                    </div>

                    <div class="flight-leg">
                        <p class="city">Paris</p>
                        <p class="airport">Aéroport Paris-Charles-de-Gaulle (CDG)</p>
                        <p class="date">14 décembre 2026 à 10 h 00</p>
                    </div>

                    <div class="flight-duration">
                        <p>Durée : 8 h 15</p>
                    </div>

                    <div class="flight-leg">
                        <p class="city">New York</p>
                        <p class="airport">Aéroport John F. Kennedy (JFK)</p>
                        <p class="date">14 décembre 2026 à 12 h 15</p>
                    </div>

                    <div class="flight-details">
                        <p>Classe : économique</p>
                        <p>Passagers : 2 adultes</p>
                        <p class="price">Prix total : 900 €</p>
                    </div>

                </div>
            </div>
        </section>

        <section class="recap_section">
            <div class="recap-card">
                <div class="recap-head">
                    <h2>Récapitulatif</h2>
                </div>

                <div class="recap-row">
                    <div>
                        <p>Vol Paris → New York</p>
                        <small>Air France AF 1234 · 2 adultes</small>
                    </div>
                    <span class="recap-amount">900 €</span>
                </div>

                <div class="recap-row">
                    <div>
                        <p>The Plaza Hotel</p>
                        <small>3 nuits · Chambre Deluxe</small>
                    </div>
                    <span class="recap-amount">1 200 €</span>
                </div>

                <div class="recap-row">
                    <div><p>Taxes et frais</p></div>
                    <span class="recap-amount">135 €</span>
                </div>

                <div class="recap-row total">
                    <div>
                        <strong>Total</strong>
                        <small>Toutes taxes comprises</small>
                    </div>
                    <span class="recap-total">2 235 €</span>
                </div>

                <button type="button" class="btn-confirm">Confirmer ma réservation</button>
            </div>
        </section>

    </div>

    <!-- SECTION 2 : HÔTEL -->
    <section class="hotel_section">
        <h2>Ajouter un hôtel à votre séjour</h2>

        <div class="hotel-buttons">
            <button type="button" class="btn-hotel primary">Ajouter un hôtel</button>
            <button type="button" class="btn-hotel secondary">Continuer sans hôtel</button>
        </div>

        <form class="hotel-form">
            <input type="hidden" name="page" value="reservations">

            <div class="field">
                <label for="hotel">Hôtel</label>
                <select id="hotel" name="hotel" required>
                    <option value="" selected disabled>Choisir un hôtel</option>
                    <option value="hotel-exemple-1">La Plaza</option>
                    <option value="hotel-exemple-2">Le Phoenix</option>
                </select>
            </div>

            <div class="field">
                <label for="type_chambre">Type de chambre</label>
                <select id="type_chambre" name="type_chambre" required>
                    <option value="" selected disabled>Choisir une chambre</option>
                    <option value="chambre-exemple-1">Chambre Deluxe</option>
                    <option value="chambre-exemple-2">Chambre VIP</option>
                </select>
            </div>

            <div class="form-row">
                <div class="field">
                    <label for="date_arrivee">Date d'arrivée</label>
                    <input type="date" id="date_arrivee" name="date_arrivee" required>
                </div>
                <div class="field">
                    <label for="date_depart">Date de départ</label>
                    <input type="date" id="date_depart" name="date_depart" required>
                </div>
            </div>

            <div class="field">
                <label for="nombre_chambres">Nombre de chambres</label>
                <input type="number" id="nombre_chambres" name="nombre_chambres" min="1" value="1" required>
            </div>

            <p class="price-estimate">Prix estimé : <strong>à calculer</strong></p>
            <button type="button" class="btn-hotel primary">Réserver</button>
        </form>
    </section>

</main>

<?php require __DIR__ . '/../layout/footer.php'; ?>