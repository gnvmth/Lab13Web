<?php
/**
 * api/artikel.php - REST API artikel (Praktikum 12).
 *
 *  GET    /api/artikel.php          daftar artikel                    (publik)
 *  GET    /api/artikel.php?id=5     satu artikel                      (publik)
 *  POST   /api/artikel.php          buat artikel                      (login + CSRF)
 *  PUT    /api/artikel.php?id=5     ganti seluruh artikel             (login + CSRF)
 *  PATCH  /api/artikel.php?id=5     ubah sebagian field               (login + CSRF)
 *  DELETE /api/artikel.php?id=5     hapus artikel                     (admin + CSRF)
 *
 * Format sukses : {"success":true, "data":..., "message":"..."}
 * Format gagal  : {"success":false, "message":"...", "errors":{...}}
 */
require_once __DIR__ . "/_bootstrap.php";

const ARTIKEL_STATUS_VALID = ["draft", "publish"];

/**
 * Validasi field artikel di sisi server.
 * $partial=false (POST/PUT): judul dan isi wajib. $partial=true (PATCH): hanya field yang dikirim.
 * Mengembalikan [$clean, $errors].
 */
function validasi_artikel(array $in, $partial, Database $db)
{
    $clean = [];
    $err = [];

    // judul
    if (array_key_exists("judul", $in) || !$partial) {
        $judul = is_string($in["judul"] ?? null) ? trim($in["judul"]) : "";
        if ($judul === "")                        $err["judul"] = "Judul wajib diisi";
        elseif (panjang($judul) > 150)            $err["judul"] = "Judul maksimal 150 karakter";
        else                                      $clean["judul"] = $judul;
    }
    // isi
    if (array_key_exists("isi", $in) || !$partial) {
        $isi = is_string($in["isi"] ?? null) ? trim($in["isi"]) : "";
        if ($isi === "")                          $err["isi"] = "Isi wajib diisi";
        else                                      $clean["isi"] = $isi;
    }
    // status (opsional; default draft pada POST/PUT)
    if (array_key_exists("status", $in)) {
        if (!is_string($in["status"]) || !in_array($in["status"], ARTIKEL_STATUS_VALID, true))
            $err["status"] = "Status harus draft atau publish";
        else $clean["status"] = $in["status"];
    } elseif (!$partial) {
        $clean["status"] = "draft";
    }
    // kategori_id (opsional; null = tanpa kategori)
    if (array_key_exists("kategori_id", $in)) {
        $k = $in["kategori_id"];
        if ($k === null || $k === "") {
            $clean["kategori_id"] = null;
        } else {
            $kid = filter_var($k, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
            if ($kid === false || !$db->kategoriExists($kid)) $err["kategori_id"] = "Kategori tidak ditemukan";
            else $clean["kategori_id"] = $kid;
        }
    } elseif (!$partial) {
        $clean["kategori_id"] = null;
    }
    // tag (opsional; teks, dipisah koma)
    if (array_key_exists("tag", $in)) {
        if (!is_string($in["tag"]) || panjang(trim($in["tag"])) > 100) $err["tag"] = "Tag maksimal 100 karakter";
        else $clean["tag"] = trim($in["tag"]);
    } elseif (!$partial) {
        $clean["tag"] = "";
    }

    if ($partial && !$clean && !$err) {
        $err["body"] = "Kirim minimal satu field: judul, isi, status, kategori_id, atau tag";
    }
    return [$clean, $err];
}

$method = api_allow_methods(["GET", "POST", "PUT", "PATCH", "DELETE"]);

try {
    // Autentikasi/otorisasi diperiksa SEBELUM menyentuh database atau membaca body.
    if ($method === "POST" || $method === "PUT" || $method === "PATCH") {
        api_require_login();
        api_require_csrf();
    } elseif ($method === "DELETE") {
        api_require_role("admin");
        api_require_csrf();
    }

    $db = new Database();

    /* ---------- GET: baca data ---------- */
    if ($method === "GET") {
        $id = api_query_id();
        if ($id === null) {
            // Tabel kosong tetap sukses: data = []
            api_send(200, ["success" => true, "data" => $db->getAllArticles()]);
        }
        $artikel = $db->getArticleById($id);
        if (!$artikel) api_fail(404, "Artikel tidak ditemukan");
        api_send(200, ["success" => true, "data" => $artikel]);
    }

    /* ---------- POST: buat data ---------- */
    if ($method === "POST") {
        [$clean, $err] = validasi_artikel(api_json_body(), false, $db);
        if ($err) {
            $wajib = isset($err["judul"]) || isset($err["isi"]);
            api_fail(400, $wajib ? "Judul dan isi wajib diisi" : "Data tidak valid", $err);
        }

        $newId = $db->createArticle(
            $clean["judul"], $clean["isi"], $clean["kategori_id"], $clean["status"], $clean["tag"]
        );
        header("Location: " . $_SERVER["SCRIPT_NAME"] . "?id=" . $newId);
        api_send(201, [
            "success" => true,
            "message" => "Artikel berhasil ditambahkan",
            "id"      => $newId,
            "data"    => $db->getArticleById($newId),
        ]);
    }

    /* ---------- PUT / PATCH / DELETE: butuh ?id= ---------- */
    $id = api_query_id();
    if ($id === null) api_fail(400, "ID tidak valid");

    if ($method === "DELETE") {
        $terhapus = $db->deleteArticle($id);
        if ($terhapus < 1) api_fail(404, "Artikel tidak ditemukan");
        api_send(200, ["success" => true, "message" => "Artikel berhasil dihapus", "id" => $id]);
    }

    // PUT = ganti seluruh resource (judul & isi wajib), PATCH = ubah sebagian field.
    $partial = ($method === "PATCH");
    [$clean, $err] = validasi_artikel(api_json_body(), $partial, $db);
    if ($err) api_fail(400, "Data tidak valid", $err);

    // Periksa keberadaan dulu: UPDATE tanpa perubahan nilai juga memberi affected_rows = 0.
    if (!$db->getArticleById($id)) api_fail(404, "Artikel tidak ditemukan");

    $db->updateArticle($id, $clean);
    api_send(200, [
        "success" => true,
        "message" => "Artikel berhasil diperbarui",
        "data"    => $db->getArticleById($id),
    ]);
} catch (Throwable $e) {
    // Detail error hanya ke log server, client menerima pesan umum.
    error_log($e->getMessage());
    api_fail(500, "Terjadi kesalahan pada server");
}
