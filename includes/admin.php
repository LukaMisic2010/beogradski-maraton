<?php

require_once __DIR__ . "/session.php";
startAppSession();

$now = time();
$expired = !isset($_SESSION["last_activity"], $_SESSION["authenticated_at"])
    || $now - $_SESSION["last_activity"] > (int)appConfig("SESSION_IDLE_SECONDS", 1800)
    || $now - $_SESSION["authenticated_at"] > (int)appConfig("SESSION_MAX_SECONDS", 28800);

if (empty($_SESSION["admin_id"]) || $expired) {
    clearAppSession();
    redirectTo("admin/login.php");
}

require_once __DIR__ . "/../config/database.php";
$adminCheck = $pdo->prepare("SELECT id, username FROM admins WHERE id = :id");
$adminCheck->execute([":id" => $_SESSION["admin_id"]]);
$currentAdmin = $adminCheck->fetch();
if (!$currentAdmin) {
    clearAppSession();
    redirectTo("admin/login.php");
}
$_SESSION["admin_username"] = $currentAdmin["username"];
$_SESSION["last_activity"] = $now;
