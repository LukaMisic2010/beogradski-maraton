<?php

if (PHP_SAPI !== "cli") {
    http_response_code(404);
    exit;
}
require_once __DIR__ . "/../config/database.php";

// DDL u MySQL-u automatski potvrđuje transakciju: prvo napraviti backup.
$pdo->exec("ALTER TABLE races MODIFY distance DECIMAL(7,3) NOT NULL");
$foreignKey = $pdo->query("SELECT rc.CONSTRAINT_NAME, rc.DELETE_RULE
    FROM information_schema.REFERENTIAL_CONSTRAINTS rc
    JOIN information_schema.KEY_COLUMN_USAGE kcu
      ON rc.CONSTRAINT_SCHEMA = kcu.CONSTRAINT_SCHEMA
      AND rc.CONSTRAINT_NAME = kcu.CONSTRAINT_NAME AND rc.TABLE_NAME = kcu.TABLE_NAME
    WHERE rc.CONSTRAINT_SCHEMA = DATABASE() AND rc.TABLE_NAME = 'registrations'
      AND kcu.COLUMN_NAME = 'race_id'")->fetch();
if ($foreignKey && $foreignKey["DELETE_RULE"] !== "RESTRICT") {
    $name = str_replace("`", "``", $foreignKey["CONSTRAINT_NAME"]);
    $pdo->exec("ALTER TABLE registrations DROP FOREIGN KEY `" . $name . "`,
        ADD CONSTRAINT registrations_race_restrict FOREIGN KEY (race_id) REFERENCES races(id) ON DELETE RESTRICT");
}
$pdo->exec("CREATE TABLE IF NOT EXISTS contact_messages (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    contact_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    subject VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
$pdo->exec("CREATE TABLE IF NOT EXISTS login_attempts (
    bucket CHAR(64) NOT NULL PRIMARY KEY,
    attempts INT UNSIGNED NOT NULL DEFAULT 0,
    window_started BIGINT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

// Menjati samo poznate, ranije zaokružene početne vrednosti.
$stmt = $pdo->prepare("UPDATE races SET distance = :distance WHERE name = :name AND distance = :previous");
$stmt->execute([":distance" => "42.195", ":name" => "Maraton", ":previous" => "42.200"]);
$stmt->execute([":distance" => "21.097", ":name" => "Polumaraton", ":previous" => "21.100"]);
echo "Migration complete.\n";
