
<?php

require_once "config/Database.php";

$db = new Database();
$pdo = $db->connect();

echo "Koneksi PDO berhasil!";

?>
