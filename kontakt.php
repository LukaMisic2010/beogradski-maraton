<?php

require_once __DIR__ . "/includes/session.php";
startAppSession();
require_once __DIR__ . "/config/database.php";
require_once __DIR__ . "/includes/contact.php";

$pageTitle = "Kontakt";
$successMessage = takeFlash("contact_success");
$errors = [];
$contact = ["contact_name" => "", "contact_email" => "", "subject" => "", "message" => ""];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $validation = validateContact($_POST);
    $contact = $validation["data"];
    $errors = $validation["errors"];
    if (!validCsrf($_POST)) $errors[] = "Sesija forme je istekla. Pokušajte ponovo.";
    if (!$errors) {
        try {
            $stmt = $pdo->prepare("INSERT INTO contact_messages (contact_name,email,subject,message) VALUES (?,?,?,?)");
            $stmt->execute([$contact["contact_name"],$contact["contact_email"],$contact["subject"],$contact["message"]]);
            flashMessage("contact_success", "Poruka je uspešno poslata organizatoru.");
            redirectTo("kontakt.php#kontakt-formular");
        } catch (PDOException $exception) {
            error_log("Contact message failed; code=" . $exception->getCode());
            $errors[] = "Poruka nije poslata. Pokušajte ponovo.";
        }
    }
}
include __DIR__ . "/includes/header.php";
?>

<section class="page-hero">

    <div class="container">

        <span class="section-label">TU SMO ZA TEBE</span>

        <h1>Kontakt</h1>

        <p>
            Imaš pitanje ili ti je potrebna dodatna informacija?
            Pošalji nam poruku.
        </p>

    </div>

</section>

<section class="contact-section">

    <div class="container contact-container">

        <div class="contact-info">

            <span class="section-label">KONTAKT INFORMACIJE</span>

            <h2>Hajde da razgovaramo.</h2>

            <p>
                Za pitanja u vezi sa prijavama, trkama i korišćenjem
                aplikacije možeš nas kontaktirati putem navedenih
                kontakt podataka.
            </p>

            <div class="contact-item">

                <span class="contact-icon">✉</span>

                <div>
                    <h3>Email</h3>

                    <a href="mailto:info@belgrademarathonhub.rs">
                        info@belgrademarathonhub.rs
                    </a>
                </div>

            </div>

            <div class="contact-item">

                <span class="contact-icon">⌖</span>

                <div>
                    <h3>Lokacija</h3>
                    <p>Beograd, Srbija</p>
                </div>

            </div>

            <div class="contact-item">

                <span class="contact-icon">◎</span>

                <div>
                    <h3>Projekat</h3>
                    <p>Belgrade Marathon Hub</p>
                </div>

            </div>

        </div>

        <div class="contact-form-wrapper" id="kontakt-formular">

            <h2>Pošalji poruku</h2>

            <p class="form-description">
                Popuni podatke i napiši svoje pitanje.
            </p>

            <?php if ($successMessage !== ""): ?>
                <div class="alert alert-success" role="status"><?= e($successMessage) ?></div>
            <?php endif; ?>
            <?php if ($errors): ?>
                <div class="alert alert-error" role="alert">
                    <?php foreach ($errors as $error): ?><p><?= e($error) ?></p><?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form id="contactForm" method="POST" action="kontakt.php#kontakt-formular" novalidate>
                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">

                <div class="form-group">

                    <label for="contact_name">Ime i prezime *</label>

                    <input
                        type="text"
                        id="contact_name"
                        name="contact_name"
                        maxlength="100"
                        value="<?= e($contact['contact_name']) ?>"
                        placeholder="Unesite ime i prezime"
                        required
                    >

                    <small class="field-error"></small>

                </div>

                <div class="form-group">

                    <label for="contact_email">Email adresa *</label>

                    <input
                        type="email"
                        id="contact_email"
                        name="contact_email"
                        maxlength="150"
                        value="<?= e($contact['contact_email']) ?>"
                        placeholder="primer@email.com"
                        required
                    >

                    <small class="field-error"></small>

                </div>

                <div class="form-group">

                    <label for="subject">Tema poruke *</label>

                    <select id="subject" name="subject" required>

                        <option value="">Izaberite temu</option>
                        <option value="Prijava" <?= $contact["subject"] === "Prijava" ? "selected" : "" ?>>Prijava za trku</option>
                        <option value="Trke" <?= $contact["subject"] === "Trke" ? "selected" : "" ?>>Informacije o trkama</option>
                        <option value="Tehnicka podrska" <?= $contact["subject"] === "Tehnicka podrska" ? "selected" : "" ?>>Tehnička podrška</option>
                        <option value="Ostalo" <?= $contact["subject"] === "Ostalo" ? "selected" : "" ?>>Ostalo</option>

                    </select>

                    <small class="field-error"></small>

                </div>

                <div class="form-group">

                    <label for="message">Poruka *</label>

                    <textarea
                        id="message"
                        name="message"
                        maxlength="5000"
                        rows="5"
                        placeholder="Unesite svoju poruku..."
                        required
                    ><?= e($contact["message"]) ?></textarea>

                    <small class="field-error"></small>

                </div>

                <button type="submit" class="btn-primary form-submit">
                    Pošalji poruku
                </button>

                <p id="contactFeedback" class="form-feedback"></p>

            </form>

        </div>

    </div>

</section>

<?php include "includes/footer.php"; ?>
