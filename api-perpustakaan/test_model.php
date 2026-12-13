<?php

require_once __DIR__ . "/config/Database.php";
require_once __DIR__ . "/models/Buku.php";

header("Content-Type: application/json; charset=UTF-8");

$db = new Database();
$pdo = $db->connect();

$buku = new Buku($pdo);

echo json_encode([
    "semua_buku" => $buku->semua(),
    "buku_id_1" => $buku->cari(1)
], JSON_PRETTY_PRINT);

?>
