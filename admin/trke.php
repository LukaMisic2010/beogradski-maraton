<?php

require_once __DIR__ . "/../includes/admin.php";
require_once __DIR__ . "/../includes/races.php";

$errors = [];
$successMessage = takeFlash("race_success");
$name = $distance = $description = $price = "";
$editId = filter_var(formText($_GET, "edit"), FILTER_VALIDATE_INT, [
    "options" => ["min_range" => 1, "max_range" => 2147483647]
]) ?: 0;

if ($_SERVER["REQUEST_METHOD"] === "GET" && $editId > 0) {
    $stmt = $pdo->prepare("SELECT * FROM races WHERE id=?");
    $stmt->execute([$editId]);
    $raceToEdit = $stmt->fetch();
    if ($raceToEdit) {
        $name = $raceToEdit["name"];
        $distance = $raceToEdit["distance"];
        $description = $raceToEdit["description"] ?? "";
        $price = $raceToEdit["price"];
    } else {
        $errors[] = "Trka koju pokušavate da izmenite više ne postoji.";
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = formText($_POST, "action");
    if ($action === "save") {
        $validation = validateRace($_POST);
        $data = $validation["data"];
        $errors = $validation["errors"];
        $editId = $data["id"] === false ? 0 : $data["id"];
        $name = $data["name"];
        $distance = $data["distance"];
        $description = $data["description"];
        $price = $data["price"];
    } elseif ($action !== "delete") {
        $errors[] = "Nepoznata akcija.";
    }
    if (!validCsrf($_POST)) {
        $errors[] = "Sesija forme je istekla. Pokušajte ponovo.";
    }
    if (!$errors) {
        try {
            if ($action === "save") {
                saveRace($pdo, $data);
                flashMessage("race_success", $editId > 0 ? "Trka je uspešno izmenjena." : "Trka je uspešno dodata.");
            } else {
                $id = filter_var(formText($_POST, "id"), FILTER_VALIDATE_INT, [
                    "options" => ["min_range" => 1, "max_range" => 2147483647]
                ]);
                if ($id === false) {
                    throw new DomainException("Neispravan ID trke.");
                }
                deleteRace($pdo, $id);
                flashMessage("race_success", "Trka je uspešno obrisana.");
            }
            redirectTo("admin/trke.php");
        } catch (DomainException $error) {
            $errors[] = $error->getMessage();
        } catch (PDOException $error) {
            $errors[] = (int)($error->errorInfo[1] ?? 0) === 1451
                ? "Trka ima prijave i ne može biti obrisana."
                : "Promena nije sačuvana. Pokušajte ponovo.";
            error_log("Race operation failed; code=" . $error->getCode());
        }
    }
}

$races = $pdo->query("SELECT races.*,
    (SELECT COUNT(*) FROM registrations WHERE race_id=races.id) AS registrations_count
    FROM races ORDER BY distance DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="sr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Upravljanje trkama | Belgrade Marathon Hub</title>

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

            <a href="index.php">Kontrolna tabla</a>
            <a href="trke.php" class="active">Upravljanje trkama</a>
            <a href="prijave.php">Prijave učesnika</a>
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
                <span class="section-label">UPRAVLJANJE SADRŽAJEM</span>
                <h1>Trke</h1>
            </div>

        </div>

        <?php if ($successMessage !== ""): ?>

            <div class="alert alert-success">
                <?= htmlspecialchars($successMessage, ENT_QUOTES, "UTF-8") ?>
            </div>

        <?php endif; ?>

        <?php if (!empty($errors)): ?>

            <div class="alert alert-error">

                <?php foreach ($errors as $error): ?>
                    <p><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></p>
                <?php endforeach; ?>

            </div>

        <?php endif; ?>

        <section class="admin-content-section">

            <h2>
                <?= $editId > 0 ? "Izmena trke" : "Dodavanje nove trke" ?>
            </h2>

            <form method="POST" action="trke.php" class="admin-form">

                <input type="hidden" name="action" value="save">
                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                <input type="hidden" name="id" value="<?= (int)$editId ?>">

                <div class="form-group">

                    <label for="name">Naziv trke</label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        maxlength="100"
                        value="<?= htmlspecialchars($name, ENT_QUOTES, "UTF-8") ?>"
                        required
                    >

                </div>

                <div class="form-group">

                    <label for="distance">Distanca (KM)</label>

                    <input
                        type="number"
                        id="distance"
                        name="distance"
                        step="0.001"
                        min="0.001"
                        max="9999.999"
                        value="<?= htmlspecialchars((string)$distance, ENT_QUOTES, "UTF-8") ?>"
                        required
                    >

                </div>

                <div class="form-group">

                    <label for="description">Opis trke</label>

                    <textarea
                        id="description"
                        name="description"
                        rows="4"
                    ><?= htmlspecialchars($description, ENT_QUOTES, "UTF-8") ?></textarea>

                </div>

                <div class="form-group">

                    <label for="price">Cena (RSD)</label>

                    <input
                        type="number"
                        id="price"
                        name="price"
                        min="0"
                        max="99999999.99"
                        step="0.01"
                        value="<?= htmlspecialchars((string)$price, ENT_QUOTES, "UTF-8") ?>"
                        required
                    >

                </div>

                <button type="submit" class="btn-primary">
                    <?= $editId > 0 ? "Sačuvaj izmene" : "Dodaj trku" ?>
                </button>

                <?php if ($editId > 0): ?>

                    <a href="trke.php" class="btn-outline">
                        Otkaži izmenu
                    </a>

                <?php endif; ?>

            </form>

        </section>

        <section class="admin-content-section">

            <h2>Postojeće trke</h2>

            <div class="admin-table-wrapper">

                <table class="admin-table">

                    <thead>
                        <tr>
                            <th>Naziv</th>
                            <th>Distanca</th>
                            <th>Cena</th>
                            <th>Akcije</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($races as $race): ?>

                            <tr>

                                <td>
                                    <?= htmlspecialchars($race["name"], ENT_QUOTES, "UTF-8") ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars((string)$race["distance"], ENT_QUOTES, "UTF-8") ?> KM
                                </td>

                                <td>
                                    <?= number_format((float)$race["price"], 0, ",", ".") ?> RSD
                                </td>

                                <td class="admin-actions">

                                    <a
                                        href="trke.php?edit=<?= (int)$race["id"] ?>"
                                        class="admin-edit-link"
                                    >
                                        Izmeni
                                    </a>

                                    <form method="POST" action="trke.php"
                                          onsubmit="return confirm('Da li ste sigurni da želite da obrišete ovu trku?');">

                                        <input type="hidden" name="action" value="delete">
                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">

                                        <input
                                            type="hidden"
                                            name="id"
                                            value="<?= (int)$race["id"] ?>"
                                        >

                                        <button type="submit" class="admin-delete-button" <?= (int)$race["registrations_count"] > 0 ? 'disabled title="Trka ima prijave i ne može se obrisati."' : "" ?>>
                                            <?= (int)$race["registrations_count"] > 0 ? "Ima prijave" : "Obriši" ?>
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                        <?php if (count($races) === 0): ?>

                            <tr>
                                <td colspan="4">Nema unetih trka.</td>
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
