<?php

require_once __DIR__ . "/../includes/admin.php";
require_once __DIR__ . "/../includes/functions.php";

$registrations = $pdo->query("
    SELECT
        registrations.id,
        registrations.shirt_size,
        registrations.status,
        registrations.registered_at,
        participants.first_name,
        participants.last_name,
        participants.email,
        participants.birth_year,
        participants.gender,
        races.name AS race_name
    FROM registrations
    INNER JOIN participants ON registrations.participant_id = participants.id
    INNER JOIN races ON registrations.race_id = races.id
    ORDER BY registrations.registered_at DESC, registrations.id DESC
")->fetchAll();

?>

<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prijave učesnika | Belgrade Marathon Hub</title>
    <script src="../js/theme.js"></script>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="admin-layout">
    <aside class="admin-sidebar">
        <a href="index.php" class="logo">BELGRADE<span>MARATHON</span></a>
        <button type="button" class="theme-toggle" data-theme-toggle aria-label="Uključi svetlu temu" aria-pressed="false">☀ Svetla tema</button>
        <p class="admin-sidebar-label">ADMINISTRACIJA</p>
        <nav class="admin-navigation">
            <a href="index.php">Kontrolna tabla</a>
            <a href="trke.php">Upravljanje trkama</a>
            <a href="prijave.php" class="active">Prijave učesnika</a>
            <a href="poruke.php">Kontakt poruke</a>
            <a href="../index.php">Pogledaj sajt</a>
            <form method="POST" action="logout.php">
                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                <button type="submit" class="admin-logout">Odjava</button>
            </form>
        </nav>
    </aside>

    <main class="admin-main">
        <div class="admin-topbar">
            <div>
                <span class="section-label">PREGLED PRIJAVA</span>
                <h1>Prijave učesnika</h1>
            </div>
            <p>Ukupno prijava: <strong><?= count($registrations) ?></strong></p>
        </div>

        <section class="admin-content-section">
            <div class="admin-table-wrapper">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Učesnik</th>
                            <th>Email</th>
                            <th>Godina rođenja</th>
                            <th>Pol</th>
                            <th>Trka</th>
                            <th>Majica</th>
                            <th>Status</th>
                            <th>Datum prijave</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($registrations as $registration): ?>
                            <tr>
                                <td><?= e($registration["first_name"] . " " . $registration["last_name"]) ?></td>
                                <td><?= e($registration["email"]) ?></td>
                                <td><?= (int)$registration["birth_year"] ?></td>
                                <td><?= e($registration["gender"]) ?></td>
                                <td><?= e($registration["race_name"]) ?></td>
                                <td><?= e($registration["shirt_size"]) ?></td>
                                <td><?= e($registration["status"]) ?></td>
                                <td>
                                    <?= $registration["registered_at"]
                                        ? e(date("d.m.Y. H:i", strtotime($registration["registered_at"])))
                                        : "—" ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                        <?php if (count($registrations) === 0): ?>
                            <tr><td colspan="8">Još uvek nema prijava.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</div>

</body>
</html>
