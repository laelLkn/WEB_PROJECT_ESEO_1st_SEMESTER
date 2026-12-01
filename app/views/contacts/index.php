<?php require __DIR__ . '/../layout/header.php'; ?>

<main>
    <h1 id="Contact_intro_title">Contactez-nous</h1>
    <p id="Contact_intro_text"><strong> Nous sommes à votre écoute.</strong></p>

    <div class="contact-cards">
        <section class="adresse">
            <i class="bi bi-geo-alt"></i>
            <h2>Adresse</h2>
            <p>Vélizy-Villacoublay</p>
        </section>

        <section class="telephone">
            <i class="bi bi-telephone"></i>
            <h2>Téléphone</h2>
            <p>+ 33 0677777777</p>
        </section>

        <section class="email">
            <i class="bi bi-envelope"></i>
            <h2>Email</h2>
            <p>aeriavoyages@yahoo.fr</p>
        </section>
    </div>

    <section class="form_section">
        <h2>Envoyer un message</h2>

        <form class="form_contact">
            <div class="field">
                <label for="nom_complet">Nom complet</label>
                <input type="text" id="nom_complet" name="nom_complet" required>
            </div>
            <div class="field">
                <label for="email">Adresse e-mail</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="field">
                <label for="sujet">Sujet</label>
                <input type="text" id="sujet" name="sujet" required>
            </div>
            <div class="field">
                <label for="message">Message</label>
                <textarea id="message" name="message" rows="5" required></textarea>
            </div>
            <button  class="button_contact" type="submit">Envoyer</button>
        </form>
    </section>

    <section class="faq_section">
        <h2>Questions fréquentes</h2>
        <details>
            <summary>Comment réserver un vol sur Aeria Voyages ?</summary>
            <p>C'est très simple : recherchez votre destination dans la barre de recherche, choisissez le vol qui vous convient, sélectionnez votre tarif, puis confirmez votre réservation. Vous recevrez une confirmation par e-mail avec votre billet.</p>
        </details>
        <details>
            <summary>Puis-je annuler ou modifier ma réservation ?</summary>
            <p>Oui, selon les conditions du tarif choisi. Connectez-vous à votre espace « Mes réservations », sélectionnez la réservation concernée, puis choisissez « Annuler » ou « Modifier ». Les éventuels frais d'annulation sont indiqués avant validation.</p>
        </details>
        <details>
            <summary>Quels moyens de paiement acceptez-vous ?</summary>
            <p>Nous acceptons les principales cartes bancaires (Visa, Mastercard) ainsi que les paiements sécurisés en ligne. Toutes les transactions sont chiffrées et vos données bancaires ne sont jamais stockées sur nos serveurs.</p>
        </details>
        <details>
            <summary>Comment contacter le service client ?</summary>
            <p>Vous pouvez nous écrire via la page « Contact » de notre site, nous appeler au numéro indiqué dans le pied de page, ou nous envoyer un e-mail à aeriavoayages@yahoo.fr. Notre équipe vous répond sous 24 à 48 heures ouvrées.</p>
        </details>
        <details>
            <summary>Comment puis je m'inscrire</summary>
            <p>Vous pouvez vous inscrire en cliquant sur le bouton « Connexion » et cliquez sur le lien « Creer un compte » .</p>
        </details>
    </section>
</main>

<?php require __DIR__ . '/../layout/footer.php'; ?>