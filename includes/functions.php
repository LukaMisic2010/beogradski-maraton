
<?php

require_once __DIR__ . "/../config/app.php";

// Bezbedan prikaz podataka u HTML-u
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function formText($input, $key) {
    return isset($input[$key]) && is_string($input[$key]) ? trim($input[$key]) : "";
}

function textLength($value) {
    $length = preg_match_all('/./us', $value, $matches);
    return $length === false ? -1 : $length;
}

function redirectTo($path) {
    header("Location: " . appUrl($path), true, 303);
    exit;
}

// Formatiranje cene
function formatPrice($price) {
    return number_format((float)$price, 0, ',', '.') . ' RSD';
}

// Provera aktivne stranice u navigaciji
function isActivePage($page) {
    $currentPage = basename($_SERVER['PHP_SELF']);

    return $currentPage === $page ? 'active' : '';
}

// Preuzimanje svih trka iz baze
function getAllRaces($pdo) {
    $sql = "SELECT * FROM races ORDER BY distance DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    return $stmt->fetchAll();
}

// Preuzimanje jedne trke na osnovu ID-a
function getRaceById($pdo, $id) {
    $sql = "SELECT * FROM races WHERE id = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':id' => $id
    ]);

    return $stmt->fetch();
}

// Broj svih prijavljenih učesnika
function getTotalParticipants($pdo) {
    $sql = "SELECT COUNT(*) FROM registrations";

    return (int)$pdo->query($sql)->fetchColumn();
}
