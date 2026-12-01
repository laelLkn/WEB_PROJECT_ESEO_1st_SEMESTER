
    <footer class="text-white py-5 site-footer">
    <div class="container-xl">
        <div class="row g-4">

            <section class="col-12 col-md-6 col-xl-4">
                <h2 class="h4">Aéria Voyages</h2>
                <p>Des voyages pensés pour vous, partout dans le monde.</p>
                <a href="#">Instagram</a>
                <a href="#">Facebook</a>
            </section>

            <nav class="col-6 col-md-3 col-xl-2" aria-label="À propos">
                <h2 class="h5">À propos</h2>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="#">Notre agence</a></li>
                    <li><a href="#">Nos engagements</a></li>
                </ul>
            </nav>

            <nav class="col-6 col-md-3 col-xl-2" aria-label="Voyager">
                <h2 class="h5">Voyager</h2>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="<?= $projectPath ?>index.php?page=vols">Vols</a></li>
                    <li class="mb-2"><a href="<?= $projectPath ?>index.php?page=hotels">Hôtels</a></li>
                    <li><a href="<?= $projectPath ?>index.php?page=vols">Destinations</a></li>
                </ul>
            </nav>

            <nav class="col-6 col-md-3 col-xl-2" aria-label="Informations">
                <h2 class="h5">Informations</h2>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="<?= $projectPath ?>index.php?page=contact">Aide / FAQ</a></li>
                    <li class="mb-2"><a href="#">Conditions générales</a></li>
                    <li><a href="#">Confidentialité</a></li>
                </ul>
            </nav>

            <section class="col-6 col-md-3 col-xl-2">
                <h2 class="h5">Contact</h2>
                <p><a href="mailto:contact@exemple.fr">aeriavoayages@yahoo.fr</a></p>
                <p>+ 33 0677777777</p>
            </section>

        </div>

        <div class="border-top mt-4 pt-3 text-center">
            <p class="mb-0">&copy; <?= date('Y') ?> Aéria Voyages</p>
        </div>
    </div>
</footer>