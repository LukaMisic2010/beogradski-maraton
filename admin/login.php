<?php

require_once __DIR__ . "/../includes/session.php";
startAppSession();
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../includes/login.php";

if (isset($_SESSION["admin_id"])) {
    require __DIR__ . "/../includes/admin.php";
    redirectTo("admin/index.php");
}
$error = "";
$username = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = formText($_POST, "username");
    $password = isset($_POST["password"]) && is_string($_POST["password"]) ? $_POST["password"] : "";
    if (!validCsrf($_POST)) {
        $error = "Sesija forme je istekla. Pokušajte ponovo.";
    } elseif ($username === "" || $password === "" || textLength($username) > 100 || strlen($password) > 4096) {
        $error = "Unesite ispravno korisničko ime i lozinku.";
    } else {
        $ip = $_SERVER["REMOTE_ADDR"] ?? "unknown";
        try {
            $stmt = $pdo->prepare("SELECT id, username, password FROM admins WHERE username=?");
            $stmt->execute([$username]);
            $admin = $stmt->fetch();
            // Ista kolaciono prepoznata prijava mora koristiti isti limit.
            $rateUsername = $admin ? $admin["username"] : $username;
            if (!reserveLoginAttempt($pdo, $rateUsername, $ip)) {
                http_response_code(429);
                header("Retry-After: 900");
                $error = "Previše pokušaja prijave. Pokušajte ponovo za 15 minuta.";
            } else {
                $dummy = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi';
                $verified = password_verify($password, $admin ? $admin["password"] : $dummy);
                if ($admin && $verified) {
                    clearSuccessfulLoginAttempts($pdo, $rateUsername, $ip);
                    session_regenerate_id(true);
                    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
                    $_SESSION["admin_id"] = $admin["id"];
                    $_SESSION["admin_username"] = $admin["username"];
                    $_SESSION["authenticated_at"] = $_SESSION["last_activity"] = time();
                    redirectTo("admin/index.php");
                }
                $error = "Pogrešno korisničko ime ili lozinka.";
            }
        } catch (PDOException $exception) {
            error_log("Login unavailable; code=" . $exception->getCode());
            $error = "Prijavljivanje trenutno nije dostupno. Pokušajte ponovo kasnije.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="sr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Administratorska prijava | Belgrade Marathon Hub</title>

    <script src="../js/theme.js"></script>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<section class="admin-login-section">

    <div class="admin-login-box">

        <a href="../index.php" class="logo">
            BELGRADE<span>MARATHON</span>
        </a>

        <button type="button" class="theme-toggle" data-theme-toggle aria-label="Uključi svetlu temu" aria-pressed="false">☀ Svetla tema</button>
        <h1>Administratorska prijava</h1>

        <p>Prijavite se kako biste pristupili kontrolnoj tabli.</p>

        <?php if ($error !== ""): ?>

            <div class="alert alert-error">
                <?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?>
            </div>

        <?php endif; ?>

        <form method="POST" action="login.php">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">

            <div class="form-group">

                <label for="username">Korisničko ime</label>

                <input
                    type="text"
                    id="username"
                    name="username"
                    maxlength="100"
                    autocomplete="username"
                    value="<?= e($username) ?>"
                    placeholder="Unesite korisničko ime"
                    required
                >

            </div>

            <div class="form-group">

                <label for="password">Lozinka</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    autocomplete="current-password"
                    placeholder="Unesite lozinku"
                    required
                >

            </div>

            <button type="submit" class="btn-primary form-submit">
                Prijavi se
            </button>

        </form>

        <a href="../index.php" class="admin-back-link">
            ← Povratak na sajt
        </a>

    </div>

</section>

</body>
</html>
