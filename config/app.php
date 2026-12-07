<?php

function appConfig($key, $default = null) {
    static $local;
    if ($local === null) {
        $file = __DIR__ . "/local.php";
        $local = is_file($file) ? require $file : [];
    }
    $environment = getenv($key);
    // Pri eksplicitnom izboru DB naloga ne preuzimati lozinku drugog lokalnog naloga.
    if ($key === "DB_PASSWORD" && getenv("DB_USER") !== false && $environment === false) {
        return "";
    }
    return $environment !== false ? $environment : ($local[$key] ?? $default);
}

date_default_timezone_set("Europe/Belgrade");
error_reporting(E_ALL);
ini_set("display_errors", "0");
ini_set("log_errors", "1");
set_exception_handler(function ($exception) {
    error_log("Application exception: " . get_class($exception) . " code=" . $exception->getCode());
    http_response_code(500);
    echo "Došlo je do greške. Pokušajte ponovo kasnije.";
    exit(1);
});

function appUrl($path = "") {
    $configured = appConfig("APP_BASE_PATH");
    if ($configured === null) {
        $script = str_replace("\\", "/", $_SERVER["SCRIPT_NAME"] ?? "");
        $directory = rtrim(dirname($script), "/.");
        if (basename($directory) === "admin") {
            $directory = rtrim(dirname($directory), "/.");
        }
        $configured = $directory;
    }
    return rtrim($configured, "/") . "/" . ltrim($path, "/");
}
