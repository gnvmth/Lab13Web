<?php
/**
 * Class Database - pengelola koneksi dan operasi data (MySQLi).
 * Semua operasi yang menerima input memakai prepared statement.
 */
class Database
{
    protected $conn;

    /** Daftar tabel yang boleh diakses lewat method get/insert/update/delete. */
    private $allowedTables = ["users", "kategori", "artikel"];

    public function __construct()
    {
        require __DIR__ . '/../config.php';
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        try {
            $this->conn = new mysqli(
                $config["host"], $config["username"],
                $config["password"], $config["db_name"]
            );
            $this->conn->set_charset("utf8mb4");
        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());
            throw new RuntimeException("Koneksi database gagal.");
        }
    }

    /* ---------- Helper keamanan identifier ---------- */

    private function table($name)
    {
        if (!in_array($name, $this->allowedTables, true)) {
            throw new InvalidArgumentException("Tabel tidak diizinkan.");
        }
        return "`" . $name . "`";
    }

    private function column($name)
    {
        // Identifier (nama kolom) tidak bisa memakai parameter, maka dibatasi pola ketat.
        if (!preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $name)) {
            throw new InvalidArgumentException("Nama kolom tidak valid.");
        }
        return "`" . $name . "`";
    }

    /* ---------- Query umum (prepared statement) ---------- */

    /**
     * Jalankan SQL berparameter (tanda ?).
     * SELECT  -> array hasil (assoc). Selain SELECT -> jumlah baris terpengaruh.
     */
    public function query($sql, $params = [])
    {
        $stmt = $this->conn->prepare($sql);
        if ($params) {
            $types = "";
            foreach ($params as $p) {
                $types .= is_int($p) ? "i" : (is_float($p) ? "d" : "s");
            }
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result instanceof mysqli_result) {
            $rows = $result->fetch_all(MYSQLI_ASSOC);
            $stmt->close();
            return $rows;
        }
        $affected = $stmt->affected_rows;
        $stmt->close();
        return $affected;
    }

    /* ---------- CRUD generik ---------- */

    /** Ambil banyak baris. $where = ["kolom" => nilai] (digabung AND). */
    public function get($table, $where = [], $orderBy = "id DESC")
    {
        $sql = "SELECT * FROM " . $this->table($table);
        $params = [];
        if ($where) {
            $cond = [];
            foreach ($where as $col => $val) {
                $cond[] = $this->column($col) . " = ?";
                $params[] = $val;
            }
            $sql .= " WHERE " . implode(" AND ", $cond);
        }
        if (!preg_match('/^[a-zA-Z_]+( (ASC|DESC))?$/i', $orderBy)) {
            throw new InvalidArgumentException("ORDER BY tidak valid.");
        }
        $sql .= " ORDER BY " . $orderBy;
        return $this->query($sql, $params);
    }

    /** Ambil satu baris berdasarkan id (null jika tidak ada). */
    public function find($table, $id)
    {
        $rows = $this->query("SELECT * FROM " . $this->table($table) . " WHERE id = ? LIMIT 1", [(int)$id]);
        return $rows[0] ?? null;
    }

    /** Insert satu baris; mengembalikan id baru. */
    public function insert($table, array $data)
    {
        $cols = [];
        foreach (array_keys($data) as $c) $cols[] = $this->column($c);
        $marks = implode(", ", array_fill(0, count($data), "?"));
        $sql = "INSERT INTO " . $this->table($table)
             . " (" . implode(", ", $cols) . ") VALUES (" . $marks . ")";
        $this->query($sql, array_values($data));
        return $this->conn->insert_id;
    }

    /** Update baris yang cocok dengan $where; mengembalikan jumlah baris berubah. */
    public function update($table, array $data, array $where)
    {
        $set = []; $cond = []; $params = [];
        foreach ($data as $c => $v)  { $set[]  = $this->column($c) . " = ?"; $params[] = $v; }
        foreach ($where as $c => $v) { $cond[] = $this->column($c) . " = ?"; $params[] = $v; }
        $sql = "UPDATE " . $this->table($table) . " SET " . implode(", ", $set)
             . " WHERE " . implode(" AND ", $cond);
        return $this->query($sql, $params);
    }

    /** Hapus baris yang cocok dengan $where. */
    public function delete($table, array $where)
    {
        $cond = []; $params = [];
        foreach ($where as $c => $v) { $cond[] = $this->column($c) . " = ?"; $params[] = $v; }
        $sql = "DELETE FROM " . $this->table($table) . " WHERE " . implode(" AND ", $cond);
        return $this->query($sql, $params);
    }

    /* ---------- Method khusus tabel users (Latihan 3) ---------- */

    public function getAllUsers()
    {
        return $this->query("SELECT id, nama, email, role FROM users ORDER BY id");
    }

    public function insertUser($nama, $email)
    {
        $this->query("INSERT INTO users (nama, email) VALUES (?, ?)", [$nama, $email]);
        return true;
    }

    public function deleteUser($id)
    {
        $this->query("DELETE FROM users WHERE id = ?", [(int)$id]);
        return true;
    }

    /* ---------- Method autentikasi (Praktikum 11) ---------- */

    /** Cari user berdasarkan email (null jika tidak ada). */
    public function findUserByEmail($email)
    {
        $rows = $this->query(
            "SELECT id, nama, email, password_hash, role
               FROM users WHERE email = ? LIMIT 1",
            [(string)$email]
        );
        return $rows[0] ?? null;
    }

    /** Simpan user baru. $passwordHash HARUS hasil password_hash(). Role selalu 'user'. */
    public function registerUser($nama, $email, $passwordHash)
    {
        $role = "user";
        $this->query(
            "INSERT INTO users (nama, email, password_hash, role) VALUES (?, ?, ?, ?)",
            [(string)$nama, (string)$email, (string)$passwordHash, $role]
        );
        return true;
    }

    /* ---------- Method untuk REST API artikel (Praktikum 12) ---------- */
    // $conn bersifat protected, jadi endpoint API memakai method publik berikut
    // (enkapsulasi class tetap dipertahankan). Semua memakai prepared statement.

    private $artikelSelect =
        "SELECT a.id, a.judul, a.isi, a.kategori_id, k.nama AS kategori,
                a.status, a.tag, a.created_at
           FROM artikel a LEFT JOIN kategori k ON k.id = a.kategori_id";

    /** Semua artikel, terbaru lebih dulu. Tabel kosong menghasilkan array kosong []. */
    public function getAllArticles()
    {
        return $this->query($this->artikelSelect . " ORDER BY a.id DESC");
    }

    /** Satu artikel berdasarkan id (null jika tidak ada). */
    public function getArticleById($id)
    {
        $rows = $this->query($this->artikelSelect . " WHERE a.id = ? LIMIT 1", [(int)$id]);
        return $rows[0] ?? null;
    }

    /** Apakah kategori dengan id tersebut ada? */
    public function kategoriExists($id)
    {
        return $this->find("kategori", (int)$id) !== null;
    }

    /** Simpan artikel baru; mengembalikan id baru. */
    public function createArticle($judul, $isi, $kategoriId = null, $status = "draft", $tag = "")
    {
        return $this->insert("artikel", [
            "judul"       => (string)$judul,
            "isi"         => (string)$isi,
            "kategori_id" => $kategoriId === null ? null : (int)$kategoriId,
            "status"      => (string)$status,
            "tag"         => (string)$tag,
        ]);
    }

    /** Ubah kolom yang diberikan pada artikel $id. $fields = ["kolom" => nilai]. */
    public function updateArticle($id, array $fields)
    {
        $allowed = ["judul", "isi", "kategori_id", "status", "tag"];
        $data = array_intersect_key($fields, array_flip($allowed));
        if (!$data) return 0;
        return $this->update("artikel", $data, ["id" => (int)$id]);
    }

    /** Hapus artikel; mengembalikan jumlah baris terhapus (0 jika id tidak ada). */
    public function deleteArticle($id)
    {
        return $this->delete("artikel", ["id" => (int)$id]);
    }

    public function close()
    {
        $this->conn->close();
    }
}
?>
