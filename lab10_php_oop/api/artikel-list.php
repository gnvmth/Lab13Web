<?php
/** Daftar artikel dengan pagination dan pencarian (Praktikum 13). Publik, hanya GET. */
require_once __DIR__ . "/_bootstrap.php";

api_allow_methods(["GET"]);
try {
    $q = $_GET["q"] ?? "";
    $q = is_string($q) ? trim($q) : "";
    $page = filter_input(INPUT_GET, "page", FILTER_VALIDATE_INT);
    $page = ($page && $page > 0) ? $page : 1;
    $perPage = 10;
    $like = "%" . addcslashes($q, "%_\\") . "%";   // % dan _ dicari sebagai teks biasa

    $db = new Database();
    $total = (int) $db->query("SELECT COUNT(*) AS total FROM artikel WHERE judul LIKE ?", [$like])[0]["total"];
    $totalPages = (int) ceil($total / $perPage);
    $page = min($page, max($totalPages, 1));

    $items = $db->query(
        "SELECT a.id, a.judul, LEFT(a.isi, 80) AS isi, k.nama AS kategori, a.status, a.tag
           FROM artikel a LEFT JOIN kategori k ON k.id = a.kategori_id
          WHERE a.judul LIKE ? ORDER BY a.id DESC LIMIT ? OFFSET ?",
        [$like, $perPage, ($page - 1) * $perPage]
    );
    api_send(200, ["success" => true, "data" => $items, "pagination" => [
        "current_page" => $page, "per_page" => $perPage,
        "total" => $total, "total_pages" => $totalPages,
    ]]);
} catch (Throwable $e) {
    error_log($e->getMessage());
    api_fail(500, "Terjadi kesalahan saat mengambil data.");
}
