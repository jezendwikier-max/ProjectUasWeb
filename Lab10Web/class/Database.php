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

    // Hanya untuk SQL tetap, tanpa input pengguna.
    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    // Inti prepared statement: SQL dan nilai dikirim terpisah.
    private function run($sql, array $params = [])
    {
        $stmt = $this->conn->prepare($sql);
        if ($params) {
            $stmt->bind_param(str_repeat("s", count($params)), ...$params);
        }
        $stmt->execute();
        return $stmt;
    }

    private function fetchAll($sql, array $params = [])
    {
        return $this->run($sql, $params)->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    private function fetchOne($sql, array $params = [])
    {
        return $this->fetchAll($sql, $params)[0] ?? null;
    }

    private function execute($sql, array $params)
    {
        $this->run($sql, $params);
        return true;
    }

    /* ---------- USERS ---------- */
    public function getAllUsers()
    {
        return $this->fetchAll("SELECT id, nama, email, role FROM users ORDER BY id DESC");
    }

    public function insertUser($nama, $email)
    {
        return $this->execute("INSERT INTO users (nama, email) VALUES (?, ?)", [$nama, $email]);
    }

    public function deleteUser($id)
    {
        return $this->execute("DELETE FROM users WHERE id = ?", [$id]);
    }

    public function getUser($id)
    {
        return $this->fetchOne("SELECT id, nama, email, role FROM users WHERE id = ?", [$id]);
    }

    // Password hanya diubah jika $passwordHash diisi.
    public function updateUser($id, $nama, $email, $role, $passwordHash = null)
    {
        if ($passwordHash === null) {
            return $this->execute(
                "UPDATE users SET nama = ?, email = ?, role = ? WHERE id = ?",
                [$nama, $email, $role, $id]
            );
        }
        return $this->execute(
            "UPDATE users SET nama = ?, email = ?, role = ?, password_hash = ? WHERE id = ?",
            [$nama, $email, $role, $passwordHash, $id]
        );
    }

    public function countUsers()
    {
        return (int)$this->fetchOne("SELECT COUNT(*) AS total FROM users")["total"];
    }

    /* ---------- AUTENTIKASI (Praktikum 11) ---------- */
    public function findUserByEmail($email)
    {
        return $this->fetchOne(
            "SELECT id, nama, email, password_hash, role
             FROM users WHERE email = ? LIMIT 1",
            [$email]
        );
    }

    // Registrasi publik: role selalu "user", tidak pernah dari input.
    public function registerUser($nama, $email, $passwordHash)
    {
        return $this->execute(
            "INSERT INTO users (nama, email, password_hash, role) VALUES (?, ?, ?, ?)",
            [$nama, $email, $passwordHash, "user"]
        );
    }

    // Dipakai admin untuk membuat akun (role boleh dipilih).
    public function createUser($nama, $email, $passwordHash, $role)
    {
        return $this->execute(
            "INSERT INTO users (nama, email, password_hash, role) VALUES (?, ?, ?, ?)",
            [$nama, $email, $passwordHash, $role]
        );
    }

    /* ---------- ARTIKEL ---------- */
    public function insertArtikel(array $d)
    {
        return $this->execute(
            "INSERT INTO artikel (judul, kategori_id, status, tag, isi) VALUES (?, ?, ?, ?, ?)",
            [$d["judul"], $d["kategori_id"], $d["status"], implode(",", $d["tag"]), $d["isi"]]
        );
    }
    public function insertArtikelApi(string $judul, string $isi): int
    {
        $kategori = $this->fetchOne("SELECT id FROM kategori ORDER BY id ASC LIMIT 1");
        $kategoriId = $kategori['id'] ?? null;

        if ($kategoriId !== null) {
            $this->run(
                "INSERT INTO artikel (judul, kategori_id, status, tag, isi) VALUES (?, ?, ?, ?, ?)",
                [$judul, $kategoriId, 'draft', '', $isi]
            );
        } else {
            $this->run(
                "INSERT INTO artikel (judul, isi) VALUES (?, ?)",
                [$judul, $isi]
            );
        }

        return (int) $this->conn->insert_id;
    }

    public function getAllArtikel()
    {
        return $this->fetchAll(
            "SELECT a.id, a.judul, a.status, a.tag, k.nama AS kategori
             FROM artikel a JOIN kategori k ON k.id = a.kategori_id
             ORDER BY a.id DESC"
        );
    }

    // Susun WHERE untuk pencarian dan filter. Nilai tetap dikirim lewat placeholder.
    private function filterArtikel($cari, $kategoriId, $status)
    {
        $where = [];
        $params = [];
        if ($cari !== "") {
            $kata = "%" . addcslashes($cari, "%_\\") . "%";
            $where[] = "(a.judul LIKE ? OR a.isi LIKE ?)";
            array_push($params, $kata, $kata);
        }
        if ($kategoriId !== "") {
            $where[] = "a.kategori_id = ?";
            $params[] = $kategoriId;
        }
        if ($status !== "") {
            $where[] = "a.status = ?";
            $params[] = $status;
        }
        return [$where ? " WHERE " . implode(" AND ", $where) : "", $params];
    }

    public function countArtikel($cari = "", $kategoriId = "", $status = "")
    {
        [$where, $params] = $this->filterArtikel($cari, $kategoriId, $status);
        return (int)$this->fetchOne("SELECT COUNT(*) AS total FROM artikel a" . $where, $params)["total"];
    }

    public function cariArtikel($cari, $kategoriId, $status, $limit, $offset)
    {
        [$where, $params] = $this->filterArtikel($cari, $kategoriId, $status);
        // LIMIT dan OFFSET dipaksa integer, jadi aman digabung langsung.
        return $this->fetchAll(
            "SELECT a.id, a.judul, a.status, a.tag, k.nama AS kategori
             FROM artikel a JOIN kategori k ON k.id = a.kategori_id" . $where .
            " ORDER BY a.id DESC LIMIT " . (int)$limit . " OFFSET " . (int)$offset,
            $params
        );
    }

    public function getArtikel($id)
    {
        return $this->fetchOne("SELECT * FROM artikel WHERE id = ?", [$id]);
    }

    public function updateArtikel($id, array $d)
    {
        return $this->execute(
            "UPDATE artikel SET judul = ?, kategori_id = ?, status = ?, tag = ?, isi = ? WHERE id = ?",
            [$d["judul"], $d["kategori_id"], $d["status"], implode(",", $d["tag"]), $d["isi"], $id]
        );
    }

    public function deleteArtikel($id)
    {
        return $this->execute("DELETE FROM artikel WHERE id = ?", [$id]);
    }

    public function updateArtikelApi(int $id, string $judul, string $isi): int
    {
        $stmt = $this->run(
            "UPDATE artikel SET judul = ?, isi = ? WHERE id = ?",
            [$judul, $isi, $id]
        );
        return $stmt->affected_rows;
    }

    public function deleteArtikelApi(int $id): int
    {
        $stmt = $this->run(
            "DELETE FROM artikel WHERE id = ?",
            [$id]
        );
        return $stmt->affected_rows;
    }
    
    /* ---------- KATEGORI ---------- */
    public function getAllKategori()
    {
        return $this->fetchAll("SELECT id, nama FROM kategori ORDER BY nama");
    }

    public function getKategori($id)
    {
        return $this->fetchOne("SELECT id, nama FROM kategori WHERE id = ?", [$id]);
    }

    public function insertKategori($nama)
    {
        return $this->execute("INSERT INTO kategori (nama) VALUES (?)", [$nama]);
    }

    public function updateKategori($id, $nama)
    {
        return $this->execute("UPDATE kategori SET nama = ? WHERE id = ?", [$nama, $id]);
    }

    public function deleteKategori($id)
    {
        return $this->execute("DELETE FROM kategori WHERE id = ?", [$id]);
    }

    public function close()
    {
        $this->conn->close();
    }
}