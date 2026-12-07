<?php

if (PHP_SAPI !== "cli") {
    http_response_code(404);
    exit;
}
require_once __DIR__ . "/../config/database.php";
$local = require __DIR__ . "/../config/local.php";
$account = $pdo->quote($local["DB_USER"]) . "@'localhost'";
$pdo->exec("CREATE USER " . $account . " IDENTIFIED BY " . $pdo->quote($local["DB_PASSWORD"]));
$database = str_replace("`", "``", $local["DB_NAME"]);
$pdo->exec("GRANT SELECT, INSERT, UPDATE, DELETE ON `" . $database . "`.* TO " . $account);
echo "Local application account created (DML permissions only).\n";
