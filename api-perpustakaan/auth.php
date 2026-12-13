<?php

// API Key untuk akses GET buku
define('API_KEY', 'abc123');

// Memeriksa API Key
function authApiKey(): void {

    $key = $_SERVER['HTTP_X_API_KEY'] ?? '';

    if (!hash_equals(API_KEY, $key)) {
        sendResponse(401, [
            "error" => "API key tidak valid"
        ]);
    }
}

// Memeriksa Token Bearer
function authToken(PDO $pdo): void {

    $h = $_SERVER['HTTP_AUTHORIZATION'] ?? '';

    if (!preg_match('/^Bearer\s+(\w+)$/', $h, $mt)) {
        sendResponse(401, [
            "error" => "Token tidak ada"
        ]);
    }

    $st = $pdo->prepare(
        "SELECT 1 FROM api_tokens
         WHERE token = ? AND expired_at > NOW()"
    );

    $st->execute([$mt[1]]);

    if (!$st->fetch()) {
        sendResponse(401, [
            "error" => "Token tidak valid atau kedaluwarsa"
        ]);
    }
}

?>
