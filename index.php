<?php

$pageTitle = "Početna";

require_once "config/database.php";
require_once "includes/functions.php";

$races = getAllRaces($pdo);

include "includes/header.php";

?>

<section class="hero">

    <div class="hero-overlay"></div>

    <div class="container hero-content">

        <span class="hero-label">BEOGRAD • SPORT • IZAZOV</span>

        <h1>
            POMERI SVOJE<br>
            <span>GRANICE.</span>
        </h1>

        <p>
            Jedan grad. Hiljade trkača. Jedan zajednički cilj.
            Izaberi svoju trku i postani deo Beogradskog maratona.
        </p>

        <div class="hero-buttons">
            <a href="prijava.php#prijavni-formular" class="btn-primary">Prijavi se sada</a>
            <a href="trke.php" class="btn-outline">Istraži trke</a>
        </div>

        <div class="hero-stats">

            <div>
                <h3>42.195</h3>
                <span>KILOMETARA</span>
            </div>

            <div>
                <h3>21.097</h3>
                <span>POLUMARATON</span>
            </div>

            <div>
                <h3>10 KM</h3>
                <span>REKREATIVNA TRKA</span>
            </div>

        </div>

    </div>

</section>

<section class="intro-section">

    <div class="container intro-content">

        <div>
            <span class="section-label">VIŠE OD TRKE</span>

            <h2>Beograd trči.<br>Beograd pobeđuje.</h2>
        </div>

        <p>
            Beogradski maraton predstavlja mnogo više od sportskog
            takmičenja. To je događaj koji okuplja ljude različitih
            generacija, iskustava i ciljeva. Izaberi svoju trku,
            prijavi se i postani deo ove sportske priče.
        </p>

    </div>

</section>

<section class="races-section">

    <div class="container">

        <div class="section-heading">

            <div>
                <span class="section-label">IZABERI SVOJ IZAZOV</span>
                <h2>Trke za svakoga</h2>
            </div>

            <a href="trke.php" class="text-link">Sve trke →</a>

        </div>

        <div class="race-grid">

            <?php foreach ($races as $race): ?>

                <article class="race-card">

                    <span class="race-distance">
                        <?= e($race["distance"]) ?> KM
                    </span>

                    <h3><?= e($race["name"]) ?></h3>

                    <p><?= e($race["description"]) ?></p>

                    <div class="race-card-bottom">

                        <strong>
                            <?= formatPrice($race["price"]) ?>
                        </strong>

                        <a href="prijava.php?trka=<?= (int)$race["id"] ?>#prijavni-formular">
                            Prijavi se →
                        </a>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    </div>

</section>

<section class="weather-section" id="belgrade-weather" aria-labelledby="weather-heading" aria-busy="true">
    <div class="container">
        <div class="section-heading">
            <div>
                <span class="section-label">ISPLANIRAJ SLEDEĆI TRENING</span>
                <h2 id="weather-heading">Vreme u Beogradu</h2>
            </div>
            <p class="weather-intro">Trenutni uslovi i prognoza za tri dana.</p>
        </div>
        <p class="weather-status" data-weather-status role="status">Učitavamo vremensku prognozu…</p>
        <noscript><p>Za prikaz vremenske prognoze uključi JavaScript u pregledaču.</p></noscript>
        <button type="button" class="theme-toggle" data-weather-retry hidden>Pokušaj ponovo</button>
        <div class="weather-content" data-weather-content hidden>
            <div class="weather-current">
                <span class="section-label">BEOGRAD · TRENUTNO</span>
                <strong class="weather-temperature" data-weather-temperature></strong>
                <p class="weather-description" data-weather-description></p>
                <dl class="weather-metrics">
                    <div><dt>Osećaj temperature</dt><dd data-weather-feels></dd></div>
                    <div><dt>Vetar</dt><dd data-weather-wind></dd></div>
                </dl>
                <p class="weather-updated" data-weather-updated></p>
            </div>
            <div class="weather-days" data-weather-days aria-label="Trodnevna prognoza"></div>
        </div>
        <p class="weather-source">Vremenski podaci:
            <a href="https://open-meteo.com/" target="_blank" rel="noopener noreferrer">Open-Meteo</a>
            · <a href="https://creativecommons.org/licenses/by/4.0/" target="_blank" rel="noopener noreferrer">CC BY 4.0</a>.
            Prognoza se odnosi na prikazane datume, ne na datum maratona.
        </p>
    </div>
</section>

<section class="cta-section">

    <div class="container">

        <span class="section-label">TVOJ IZAZOV TE ČEKA</span>

        <h2>Svaki kilometar<br>ima svoju priču.</h2>

        <a href="prijava.php#prijavni-formular" class="btn-primary">
            Postani deo maratona
        </a>

    </div>

</section>

<?php include "includes/footer.php"; ?>
