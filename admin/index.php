<?php

require_once __DIR__ . "/../includes/admin.php";

$pageTitle = "Administracija";

// Broj trka
$totalRaces = $pdo->query("
    SELECT COUNT(*) FROM races
")->fetchColumn();

// Broj učesnika
$totalParticipants = $pdo->query("
    SELECT COUNT(*) FROM participants
")->fetchColumn();

// Broj prijava
$totalRegistrations = $pdo->query("
    SELECT COUNT(*) FROM registrations
")->fetchColumn();

// Broj prijava na čekanju
$pendingRegistrations = $pdo->query("
    SELECT COUNT(*)
    FROM registrations
    WHERE status = 'Pending'
")->fetchColumn();

// Poslednjih pet prijava
$recentRegistrations = $pdo->query("
    SELECT
        registrations.id,
        participants.first_name,
        participants.last_name,
        participants.email,
        races.name AS race_name,
        registrations.status,
        registrations.registered_at
    FROM registrations
    INNER JOIN participants
        ON registrations.participant_id = participants.id
    INNER JOIN races
        ON registrations.race_id = races.id
    ORDER BY registrations.registered_at DESC
    LIMIT 5
")->fetchAll();

?>

<!DOCTYPE html>
<html lang="sr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Administracija | Belgrade Marathon Hub</title>

    <script src="../js/theme.js"></script>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<div class="admin-layout">

    <aside class="admin-sidebar">

        <a href="index.php" class="logo">
            BELGRADE<span>MARATHON</span>
        </a>

        <button type="button" class="theme-toggle" data-theme-toggle aria-label="Uključi svetlu temu" aria-pressed="false">☀ Svetla tema</button>
        <p class="admin-sidebar-label">ADMINISTRACIJA</p>

        <nav class="admin-navigation">

            <a href="index.php" class="active">
                Kontrolna tabla
            </a>

            <a href="trke.php">
                Upravljanje trkama
            </a>

            <a href="prijave.php">
                Prijave učesnika
            </a>
            <a href="poruke.php">Kontakt poruke</a>

            <a href="../index.php">
                Pogledaj sajt
            </a>

            <form method="POST" action="logout.php">
                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                <button type="submit" class="admin-logout">Odjava</button>
            </form>

        </nav>

    </aside>

    <main class="admin-main">

        <div class="admin-topbar">

            <div>
                <span class="section-label">PREGLED SISTEMA</span>
                <h1>Kontrolna tabla</h1>
            </div>

            <p>
                Dobrodošli,
                <strong>
                    <?= htmlspecialchars($_SESSION["admin_username"], ENT_QUOTES, "UTF-8") ?>
                </strong>
            </p>

        </div>

        <section class="admin-stats">

            <article class="admin-stat-card">
                <span>Ukupno trka</span>
                <h2><?= (int)$totalRaces ?></h2>
            </article>

            <article class="admin-stat-card">
                <span>Ukupno učesnika</span>
                <h2><?= (int)$totalParticipants ?></h2>
            </article>

            <article class="admin-stat-card">
                <span>Ukupno prijava</span>
                <h2><?= (int)$totalRegistrations ?></h2>
            </article>

            <article class="admin-stat-card">
                <span>Prijave na čekanju</span>
                <h2><?= (int)$pendingRegistrations ?></h2>
            </article>

        </section>

        <section class="admin-content-section">

            <div class="admin-section-heading">

                <div>
                    <span class="section-label">NAJNOVIJE AKTIVNOSTI</span>
                    <h2>Poslednje prijave</h2>
                </div>

                <a href="prijave.php" class="text-link">
                    Sve prijave →
                </a>

            </div>

            <div class="admin-table-wrapper">

                <table class="admin-table">

                    <thead>
                        <tr>
                            <th>Učesnik</th>
                            <th>Email</th>
                            <th>Trka</th>
                            <th>Status</th>
                            <th>Datum prijave</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (count($recentRegistrations) > 0): ?>

                            <?php foreach ($recentRegistrations as $registration): ?>

                                <tr>

                                    <td>
                                        <?= htmlspecialchars(
                                            $registration["first_name"] . " " . $registration["last_name"],
                                            ENT_QUOTES,
                                            "UTF-8"
                                        ) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($registration["email"], ENT_QUOTES, "UTF-8") ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($registration["race_name"], ENT_QUOTES, "UTF-8") ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($registration["status"], ENT_QUOTES, "UTF-8") ?>
                                    </td>

                                    <td>
                                        <?= date("d.m.Y. H:i", strtotime($registration["registered_at"])) ?>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="5">Još uvek nema prijava.</td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>

    </main>

</div>

</body>
</html>
