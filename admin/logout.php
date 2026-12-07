<?php
require_once __DIR__ . "/../includes/session.php";
startAppSession();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    header("Allow: POST");
    exit("Za odjavu koristite dugme Odjava u administraciji.");
}
if (!validCsrf($_POST)) {
    http_response_code(403);
    exit("Sesija forme je istekla. Osvežite administraciju i pokušajte ponovo.");
}
clearAppSession();
redirectTo("admin/login.php");
