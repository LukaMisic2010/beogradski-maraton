<?php

$pageTitle = "Trke";

require_once "config/database.php";
require_once "includes/functions.php";

$races = getAllRaces($pdo);

include "includes/header.php";

?>

<section class="page-hero">

    <div class="container">

        <span class="section-label">IZABERI SVOJ IZAZOV</span>

        <h1>Trke</h1>

        <p>
            Bez obzira na tvoje iskustvo i fizičku spremnost,
            pronađi distancu koja odgovara tvojim ciljevima.
        </p>

    </div>

</section>

<section class="races-section">

    <div class="container">

        <div class="section-heading">

            <div>
                <span class="section-label">PONUDA TRKA</span>
                <h2>Pronađi svoju distancu</h2>
            </div>

        </div>

        <?php if (count($races) > 0): ?>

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

        <?php else: ?>

            <p class="empty-message">
                Trenutno nema dostupnih trka.
            </p>

        <?php endif; ?>

    </div>

</section>

<section class="cta-section">

    <div class="container">

        <span class="section-label">SPREMAN ZA IZAZOV?</span>

        <h2>Izaberi svoju trku<br>i prijavi se.</h2>

        <a href="prijava.php#prijavni-formular" class="btn-primary">
            Prijavi se sada
        </a>

    </div>

</section>

<?php include "includes/footer.php"; ?>
