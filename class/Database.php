<?php
class Database
{
    protected $conn;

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

    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    /* ---------- helper prepared statement ---------- */

    private function select($sql, $types = "", $params = [])
    {
        $stmt = $this->conn->prepare($sql);
        if ($types !== "") $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    /** Menjalankan INSERT/UPDATE/DELETE, mengembalikan jumlah baris terpengaruh. */
    private function run($sql, $types, $params)
    {
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $affected = $stmt->affected_rows;
        $stmt->close();
        return $affected;
    }

    /* ---------- USERS (Latihan 3) ---------- */

    public function getAllUsers()
    {
        return $this->select("SELECT id, nama, email FROM users ORDER BY id");
    }

    /**
     * Dipakai Latihan 3 (users.php). Sejak Praktikum 11, kolom password_hash wajib diisi,
     * sehingga akun dari halaman ini diberi hash acak (tidak bisa dipakai login).
     * Untuk akun yang bisa login gunakan registerUser().
     */
    public function insertUser($nama, $email)
    {
        $hash = password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT);
        return $this->run(
            "INSERT INTO users (nama, email, password_hash, role) VALUES (?, ?, ?, 'user')",
            "sss", [$nama, $email, $hash]
        ) > 0;
    }

    /* ---------- AUTENTIKASI (Praktikum 11) ---------- */

    public function findUserByEmail($email)
    {
        $stmt = $this->conn->prepare(
            "SELECT id, nama, email, password_hash, role
             FROM users WHERE email = ? LIMIT 1"
        );
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc() ?: null;
        $stmt->close();
        return $row;
    }

    public function registerUser($nama, $email, $passwordHash)
    {
        $role = "user"; // role selalu 'user'; admin hanya diatur lewat phpMyAdmin
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email, password_hash, role)
             VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $nama, $email, $passwordHash, $role);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function deleteUser($id)
    {
        return $this->run("DELETE FROM users WHERE id = ?", "i", [$id]) > 0;
    }

    /* ---------- KATEGORI ---------- */

    public function getAllKategori()
    {
        return $this->select(
            "SELECT k.id, k.nama, COUNT(a.id) AS jumlah_artikel
             FROM kategori k LEFT JOIN artikel a ON a.kategori_id = k.id
             GROUP BY k.id, k.nama ORDER BY k.nama"
        );
    }

    public function getKategori($id)
    {
        $rows = $this->select("SELECT id, nama FROM kategori WHERE id = ?", "i", [$id]);
        return $rows[0] ?? null;
    }

    public function insertKategori($nama)
    {
        return $this->run("INSERT INTO kategori (nama) VALUES (?)", "s", [$nama]) > 0;
    }

    public function updateKategori($id, $nama)
    {
        $this->run("UPDATE kategori SET nama = ? WHERE id = ?", "si", [$nama, $id]);
        return true; // execute() berhasil (affected_rows bisa 0 jika nilai sama)
    }

    public function deleteKategori($id)
    {
        return $this->run("DELETE FROM kategori WHERE id = ?", "i", [$id]) > 0;
    }

    /* ---------- ARTIKEL ---------- */

    public function getAllArtikel()
    {
        return $this->select(
            "SELECT a.id, a.judul, a.status, a.tag, a.created_at, k.nama AS kategori
             FROM artikel a LEFT JOIN kategori k ON k.id = a.kategori_id
             ORDER BY a.id DESC"
        );
    }

    public function getArtikel($id)
    {
        $rows = $this->select("SELECT * FROM artikel WHERE id = ?", "i", [$id]);
        return $rows[0] ?? null;
    }

    public function insertArtikel($judul, $kategoriId, $status, $tag, $isi)
    {
        return $this->run(
            "INSERT INTO artikel (judul, kategori_id, status, tag, isi) VALUES (?, ?, ?, ?, ?)",
            "sisss", [$judul, $kategoriId, $status, $tag, $isi]
        ) > 0;
    }

    public function updateArtikel($id, $judul, $kategoriId, $status, $tag, $isi)
    {
        $this->run(
            "UPDATE artikel SET judul = ?, kategori_id = ?, status = ?, tag = ?, isi = ? WHERE id = ?",
            "sisssi", [$judul, $kategoriId, $status, $tag, $isi, $id]
        );
        return true;
    }

    public function deleteArtikel($id)
    {
        return $this->run("DELETE FROM artikel WHERE id = ?", "i", [$id]) > 0;
    }

    /* ---------- API ARTIKEL (Praktikum 12) ----------
     * Method publik khusus endpoint api/artikel.php. Properti $conn tetap protected
     * (enkapsulasi dipertahankan); semua query memakai prepared statement.
     */

    /** Daftar artikel untuk API (urut terbaru). */
    public function getArtikelApi()
    {
        return $this->select(
            "SELECT id, judul, isi, status, created_at FROM artikel ORDER BY id DESC"
        );
    }

    /** Satu artikel untuk API, atau null jika tidak ada. */
    public function getArtikelApiById($id)
    {
        $rows = $this->select(
            "SELECT id, judul, isi, status, created_at FROM artikel WHERE id = ?",
            "i", [$id]
        );
        return $rows[0] ?? null;
    }

    /** INSERT artikel (judul + isi; kolom lain memakai default skema). Mengembalikan ID baru. */
    public function insertArtikelApi($judul, $isi)
    {
        $stmt = $this->conn->prepare("INSERT INTO artikel (judul, isi) VALUES (?, ?)");
        $stmt->bind_param("ss", $judul, $isi);
        $stmt->execute();
        $id = $stmt->insert_id;
        $stmt->close();
        return (int)$id;
    }

    /**
     * UPDATE sebagian kolom (judul dan/atau isi). Nama kolom berasal dari daftar tetap di
     * dalam method ini, bukan dari input client. Mengembalikan false jika ID tidak ada.
     */
    public function updateArtikelApi($id, array $fields)
    {
        $set = [];
        $types = "";
        $params = [];
        foreach (["judul", "isi"] as $col) {
            if (array_key_exists($col, $fields)) {
                $set[] = "$col = ?";
                $types .= "s";
                $params[] = $fields[$col];
            }
        }
        if (!$set) return $this->getArtikelApiById($id) !== null;

        $types .= "i";
        $params[] = $id;
        $this->run("UPDATE artikel SET " . implode(", ", $set) . " WHERE id = ?", $types, $params);
        // affected_rows bernilai 0 jika nilainya sama, jadi keberadaan data dicek terpisah
        return $this->getArtikelApiById($id) !== null;
    }

    public function close()
    {
        $this->conn->close();
    }
}
?>
