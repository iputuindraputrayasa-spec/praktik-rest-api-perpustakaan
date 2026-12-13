<?php

header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . "/config/Database.php";
require_once __DIR__ . "/models/Buku.php";
require_once __DIR__ . "/auth.php";

// Mengirim response JSON
function sendResponse(int $status, $data = null): void {
    http_response_code($status);
    echo json_encode($data, JSON_PRETTY_PRINT);
    exit;
}

try {

    // Membuat koneksi dan objek Model
    $db = new Database();
    $pdo = $db->connect();
    $m = new Buku($pdo);

    // Mengambil metode HTTP dan ID
    $method = $_SERVER['REQUEST_METHOD'];
    $id = isset($_GET['id']) ? (int) $_GET['id'] : null;

    // Membaca body JSON
    $body = json_decode(file_get_contents("php://input"), true);

    if (!is_array($body)) {
        $body = [];
    }

    switch ($method) {

        // GET: Wajib menggunakan API Key
        case 'GET':

            authApiKey();

            if ($id === null) {
                sendResponse(200, $m->semua());
            }

            $row = $m->cari($id);

            if ($row) {
                sendResponse(200, $row);
            }

            sendResponse(404, [
                "error" => "Data buku tidak ditemukan"
            ]);


        // POST: Wajib menggunakan Token Bearer
        case 'POST':

            authToken($pdo);

            if (
                empty(trim((string)($body['judul'] ?? ''))) ||
                empty(trim((string)($body['penulis'] ?? '')))
            ) {
                sendResponse(400, [
                    "error" => "Judul dan penulis wajib diisi"
                ]);
            }

            $tahun = (string)($body['tahun'] ?? '');

            if (preg_match('/^\d{4}$/', $tahun) !== 1) {
                sendResponse(422, [
                    "error" => "Tahun harus berupa 4 digit angka"
                ]);
            }

            $newId = $m->tambah($body);

            sendResponse(201, [
                "id" => $newId,
                "pesan" => "Buku berhasil ditambahkan"
            ]);


        // PUT: Wajib menggunakan Token Bearer
        case 'PUT':

            authToken($pdo);

            if (!$id || !$m->cari($id)) {
                sendResponse(404, [
                    "error" => "Data buku tidak ditemukan"
                ]);
            }

            if (
                empty(trim((string)($body['judul'] ?? ''))) ||
                empty(trim((string)($body['penulis'] ?? '')))
            ) {
                sendResponse(400, [
                    "error" => "Judul dan penulis wajib diisi"
                ]);
            }

            $tahun = (string)($body['tahun'] ?? '');

            if (preg_match('/^\d{4}$/', $tahun) !== 1) {
                sendResponse(422, [
                    "error" => "Tahun harus berupa 4 digit angka"
                ]);
            }

            $m->ubah($id, $body);

            sendResponse(200, [
                "pesan" => "Buku berhasil diubah"
            ]);


        // DELETE: Wajib menggunakan Token Bearer
        case 'DELETE':

            authToken($pdo);

            if (!$id || !$m->cari($id)) {
                sendResponse(404, [
                    "error" => "Data buku tidak ditemukan"
                ]);
            }

            $m->hapus($id);

            sendResponse(200, [
                "pesan" => "Buku berhasil dihapus"
            ]);


        default:

            sendResponse(405, [
                "error" => "Metode tidak diizinkan"
            ]);
    }

} catch (PDOException $e) {

    sendResponse(500, [
        "error" => "Terjadi kesalahan pada database"
    ]);

}

?>
