<?php
// Latihan 3 - Uji koneksi database
require_once __DIR__ . '/class/Database.php';

try {
    $db = new Database();
    echo "Koneksi database berhasil.";
} catch (RuntimeException $e) {
    echo $e->getMessage();
}
?>
