<?php

require_once __DIR__ . "/app.php";

$host = appConfig("DB_HOST", "localhost");
$port = appConfig("DB_PORT", "3306");
$dbname = appConfig("DB_NAME", "belgrade_marathon");
$username = appConfig("DB_USER", "marathon_app");
$password = appConfig("DB_PASSWORD", "");

try {
    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

} catch (PDOException $e) {
    error_log("Database connection failed; code=" . $e->getCode());
    http_response_code(503);
    echo "Baza trenutno nije dostupna. Pokušajte ponovo kasnije.";
    exit(1);
}
