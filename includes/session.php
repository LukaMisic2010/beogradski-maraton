<?php

require_once __DIR__ . "/functions.php";

function startAppSession() {
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    ini_set("session.use_strict_mode", "1");
    ini_set("session.use_only_cookies", "1");
    ini_set("session.gc_maxlifetime", (string)appConfig("SESSION_MAX_SECONDS", 28800));
    session_name("marathon_session");
    session_set_cookie_params([
        "lifetime" => 0,
        "path" => appUrl(),
        "secure" => !empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off",
        "httponly" => true,
        "samesite" => "Lax"
    ]);
    if (!session_start()) {
        throw new RuntimeException("Session unavailable");
    }
    header("Cache-Control: no-store");
}

function clearAppSession() {
    $_SESSION = [];
    $cookie = session_get_cookie_params();
    setcookie(session_name(), "", [
        "expires" => time() - 3600,
        "path" => $cookie["path"],
        "secure" => $cookie["secure"],
        "httponly" => true,
        "samesite" => "Lax"
    ]);
    session_destroy();
}

function csrfToken() {
    if (empty($_SESSION["csrf_token"])) {
        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["csrf_token"];
}

function validCsrf($input) {
    return isset($_SESSION["csrf_token"], $input["csrf_token"])
        && is_string($input["csrf_token"])
        && hash_equals($_SESSION["csrf_token"], $input["csrf_token"]);
}

function flashMessage($key, $message) {
    $_SESSION["flash"][$key] = $message;
}

function takeFlash($key) {
    $message = $_SESSION["flash"][$key] ?? "";
    unset($_SESSION["flash"][$key]);
    return $message;
}
