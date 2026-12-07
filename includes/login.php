<?php

// Limit traje 15 minuta, nezavisno od kolačića i sesije pregledača.
function loginBuckets($username, $ip) {
    return [
        hash("sha256", "account:" . strtolower($username)) => 5,
        hash("sha256", "ip:" . $ip) => 20
    ];
}

function reserveLoginAttempt($pdo, $username, $ip, $now = null) {
    $now = $now ?? time();
    $buckets = loginBuckets($username, $ip);
    ksort($buckets);
    $pdo->beginTransaction();
    try {
        foreach ($buckets as $bucket => $limit) {
            $stmt = $pdo->prepare("INSERT INTO login_attempts (bucket, attempts, window_started)
                VALUES (?,0,?) ON DUPLICATE KEY UPDATE bucket=VALUES(bucket)");
            $stmt->execute([$bucket, $now]);
            $stmt = $pdo->prepare("SELECT attempts, window_started FROM login_attempts WHERE bucket=? FOR UPDATE");
            $stmt->execute([$bucket]);
            $row = $stmt->fetch();
            $expired = $now - (int)$row["window_started"] >= 900;
            if (!$expired && (int)$row["attempts"] >= $limit) {
                $pdo->rollBack();
                return false;
            }
            $stmt = $pdo->prepare("UPDATE login_attempts SET attempts=?, window_started=? WHERE bucket=?");
            $stmt->execute([$expired ? 1 : (int)$row["attempts"] + 1, $expired ? $now : $row["window_started"], $bucket]);
        }
        $pdo->commit();
        $stmt = $pdo->prepare("DELETE FROM login_attempts WHERE window_started < ?");
        $stmt->execute([$now - 86400]);
        return true;
    } catch (Throwable $error) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        throw $error;
    }
}

function clearSuccessfulLoginAttempts($pdo, $username, $ip) {
    $buckets = array_keys(loginBuckets($username, $ip));
    $stmt = $pdo->prepare("DELETE FROM login_attempts WHERE bucket=?");
    $stmt->execute([$buckets[0]]);
    $stmt = $pdo->prepare("UPDATE login_attempts SET attempts=GREATEST(attempts-1,0) WHERE bucket=?");
    $stmt->execute([$buckets[1]]);
}
