<?php

require_once __DIR__ . "/includes/session.php";
startAppSession();
require_once __DIR__ . "/config/database.php";
require_once __DIR__ . "/includes/registration.php";

$pageTitle = "Prijava";
$successMessage = takeFlash("registration_success");
$errors = [];
$termsAccepted = false;
$firstName = $lastName = $email = $birthYear = $gender = $shirtSize = "";
$raceParam = formText($_GET, "trka");
$raceId = filter_var($raceParam, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]) ?: 0;
$races = getAllRaces($pdo);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $validation = validateRegistration($_POST, $races);
    $data = $validation["data"];
    $errors = $validation["errors"];
    $firstName = $data["first_name"];
    $lastName = $data["last_name"];
    $email = $data["email"];
    $birthYear = $data["birth_year"];
    $gender = $data["gender"];
    $raceId = $data["race_id"];
    $shirtSize = $data["shirt_size"];
    $termsAccepted = $data["terms"] === "1";
    if (!validCsrf($_POST)) {
        $errors["csrf"] = "Sesija forme je istekla. Pokušajte ponovo.";
    }
    if (!$errors) {
        try {
            saveRegistration($pdo, $data);
            flashMessage("registration_success", "Uspešno ste se prijavili za izabranu trku!");
            redirectTo("prijava.php#prijavni-formular");
        } catch (DomainException $error) {
            $errors["registration"] = $error->getMessage();
        } catch (PDOException $error) {
            if ((int)($error->errorInfo[1] ?? 0) === 1062) {
                $errors["registration"] = "Prijava sa ovim emailom već postoji. Ako ste slali više zahteva istovremeno, osvežite stranicu i proverite prijavu.";
            } else {
                $errors["registration"] = "Došlo je do greške prilikom prijave. Proverite izbor trke i pokušajte ponovo.";
                error_log("Registration failed; code=" . $error->getCode());
            }
        }
    }
}
include __DIR__ . "/includes/header.php";

?>

<section class="page-hero">

    <div class="container">

        <span class="section-label">POSTANI DEO DOGAĐAJA</span>

        <h1>Prijava za trku</h1>

        <p>
            Popuni prijavni formular i napravi prvi korak
            ka svom sledećem sportskom izazovu.
        </p>

    </div>

</section>

<section class="registration-section">

    <div class="container registration-container">

        <div class="registration-info">

            <span class="section-label">TVOJ SLEDEĆI IZAZOV</span>

            <h2>Svaka trka počinje jednom odlukom.</h2>

            <p>
                Odaberi distancu, popuni podatke i pridruži se
                hiljadama ljudi koji dele istu strast prema trčanju.
            </p>

            <div class="registration-highlight">
                <strong>42.195 KM</strong>
                <span>MARATON</span>
            </div>

            <div class="registration-highlight">
                <strong>21.097 KM</strong>
                <span>POLUMARATON</span>
            </div>

            <div class="registration-highlight">
                <strong>10 KM</strong>
                <span>REKREATIVNA TRKA</span>
            </div>

        </div>

        <div class="registration-form-wrapper" id="prijavni-formular">

            <h2>Prijavni formular</h2>

            <p class="form-description">
                Popunite sva obavezna polja. Ako ste već prijavljivali trku, koristite iste lične podatke uz isti email.
            </p>

            <?php if ($successMessage !== ""): ?>

                <div class="alert alert-success">
                    <?= e($successMessage) ?>
                </div>

            <?php endif; ?>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-error" role="alert">
                    <p>Prijava nije poslata. Ispravite sledeće greške:</p>
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?= e($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" action="prijava.php#prijavni-formular" id="registrationForm"
                  data-restore-race="<?= $_SERVER["REQUEST_METHOD"] === "GET" && $successMessage === "" ? "true" : "false" ?>"
                  data-registration-success="<?= $successMessage !== "" ? "true" : "false" ?>" novalidate>
                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">

                <div class="form-row">

                    <div class="form-group">

                        <label for="first_name">Ime *</label>

                        <input
                            type="text"
                            id="first_name"
                            name="first_name"
                            maxlength="100"
                            placeholder="Unesite ime"
                            value="<?= e($firstName) ?>"
                        >

                        <small class="field-error"></small>

                    </div>

                    <div class="form-group">

                        <label for="last_name">Prezime *</label>

                        <input
                            type="text"
                            id="last_name"
                            name="last_name"
                            maxlength="100"
                            placeholder="Unesite prezime"
                            value="<?= e($lastName) ?>"
                        >

                        <small class="field-error"></small>

                    </div>

                </div>

                <div class="form-group">

                    <label for="email">Email adresa *</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                            maxlength="150"
                        placeholder="primer@email.com"
                        value="<?= e($email) ?>"
                    >

                    <small class="field-error"></small>

                </div>

                <div class="form-group">

                    <label for="birth_year">Godina rođenja *</label>

                    <input
                        type="number"
                        id="birth_year"
                        name="birth_year"
                        placeholder="Npr. 2000"
                        value="<?= e($birthYear) ?>"
                    >

                    <small class="field-error"></small>

                </div>

                <div class="form-group">

                    <label>Pol *</label>

                    <div class="radio-group">

                        <label>
                            <input
                                type="radio"
                                name="gender"
                                value="Muški"
                                <?= $gender === "Muški" ? "checked" : "" ?>
                            >
                            Muški
                        </label>

                        <label>
                            <input
                                type="radio"
                                name="gender"
                                value="Ženski"
                                <?= $gender === "Ženski" ? "checked" : "" ?>
                            >
                            Ženski
                        </label>

                        <label>
                            <input
                                type="radio"
                                name="gender"
                                value="Drugo"
                                <?= $gender === "Drugo" ? "checked" : "" ?>
                            >
                            Drugo
                        </label>

                    </div>

                    <small class="field-error" id="genderError"></small>

                </div>

                <div class="form-group">

                    <label for="race_id">Izaberite trku *</label>

                    <select id="race_id" name="race_id">

                        <option value="">Izaberite distancu</option>

                        <?php foreach ($races as $race): ?>

                            <option
                                value="<?= (int)$race["id"] ?>"
                                <?= $raceId == $race["id"] ? "selected" : "" ?>
                            >
                                <?= e($race["name"]) ?> -
                                <?= e($race["distance"]) ?> KM
                            </option>

                        <?php endforeach; ?>

                    </select>

                    <small class="field-error"></small>

                </div>

                <div class="form-group">

                    <label for="shirt_size">Veličina majice *</label>

                    <select id="shirt_size" name="shirt_size">

                        <option value="">Izaberite veličinu</option>

                        <?php foreach (["S", "M", "L", "XL", "XXL"] as $size): ?>

                            <option
                                value="<?= $size ?>"
                                <?= $shirtSize === $size ? "selected" : "" ?>
                            >
                                <?= $size ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                    <small class="field-error"></small>

                </div>

                <div class="form-group terms-group">

                    <label>

                        <input
                            type="checkbox"
                            name="terms"
                            id="terms"
                            value="1"
                            <?= $termsAccepted ? "checked" : "" ?>
                        >

                        Prihvatam uslove prijave i obradu podataka
                        u svrhu evidencije učesnika.

                    </label>

                    <small class="field-error" id="termsError"></small>

                </div>

                <button type="submit" class="btn-primary form-submit">
                    Pošalji prijavu
                </button>

                <p class="required-note">
                    * Obavezna polja
                </p>

            </form>

        </div>

    </div>

</section>

<?php include "includes/footer.php"; ?>
