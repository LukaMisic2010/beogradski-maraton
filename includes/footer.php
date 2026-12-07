</main>

<footer class="footer">

    <div class="container footer-content">

        <div class="footer-brand">

            <a href="<?= e(appUrl('index.php')) ?>" class="logo">
                BELGRADE<span>MARATHON</span>
            </a>

            <p>
                Jedan grad. Hiljade trkača.
                Jedan zajednički cilj.
            </p>

        </div>

        <div class="footer-links">

            <h4>Brzi linkovi</h4>
            <a href="<?= e(appUrl('admin/login.php')) ?>">Administracija</a>

            <a href="<?= e(appUrl('index.php')) ?>">Početna</a>
            <a href="<?= e(appUrl('trke.php')) ?>">Trke</a>
            <a href="<?= e(appUrl('prijava.php')) ?>">Prijava</a>
            <a href="<?= e(appUrl('kontakt.php')) ?>">Kontakt</a>

        </div>

        <div class="footer-contact">

            <h4>Kontakt</h4>

            <a href="mailto:info@belgrademarathonhub.rs">
                info@belgrademarathonhub.rs
            </a>

            <p>Beograd, Srbija</p>

        </div>

    </div>

    <div class="container footer-bottom">

        <p>
            &copy; <?= date('Y') ?> Belgrade Marathon Hub.
            Sva prava zadržana.
        </p>

        <p>Tema se pamti na ovom uređaju, a izabrana trka tokom posete u ovoj kartici.</p>

    </div>

</footer>

<script src="<?= e(appUrl('js/script.js')) ?>"></script>
<?php if (isset($pageTitle) && $pageTitle === "Početna"): ?>
<script src="<?= e(appUrl('js/weather.js')) ?>"></script>
<?php endif; ?>

</body>
</html>
