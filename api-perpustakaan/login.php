<?php

header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . "/config/Database.php";

function sendResponse(int $status, $data): void {
    http_response_code($status);
    echo json_encode($data, JSON_PRETTY_PRINT);
    exit;
}

try {

    $db = new Database();
    $pdo = $db->connect();

    // Membaca data login dari JSON
    $body = json_decode(file_get_contents("php://input"), true) ?? [];

    $username = $body['username'] ?? '';
    $password = $body['password'] ?? '';

    // Mencari username
    $st = $pdo->prepare(
        "SELECT * FROM users WHERE username = ?"
    );

    $st->execute([$username]);

    $user = $st->fetch(PDO::FETCH_ASSOC);

    // Memeriksa username dan password
    if (
        !$user ||
        !password_verify($password, $user['password'])
    ) {
        sendResponse(401, [
            "error" => "Login gagal"
        ]);
    }

    // Membuat token acak
    $token = bin2hex(random_bytes(32));

    // Menyimpan token dengan masa berlaku 1 jam
    $st = $pdo->prepare(
        "INSERT INTO api_tokens (token, user_id, expired_at)
         VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 1 HOUR))"
    );

    $st->execute([$token, $user['id']]);

    sendResponse(200, [
        "pesan" => "Login berhasil",
        "token" => $token
    ]);

} catch (PDOException $e) {

    sendResponse(500, [
        "error" => "Terjadi kesalahan pada database"
    ]);

}

?>
