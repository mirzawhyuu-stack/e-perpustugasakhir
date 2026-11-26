<?php
require_once __DIR__ . '/../config/Database.php';

class BukuModel {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function getAll($keyword = '') {
        if ($keyword !== '') {
            $stmt = $this->conn->prepare("SELECT * FROM buku WHERE judul LIKE :kw OR pengarang LIKE :kw OR kategori LIKE :kw ORDER BY id_buku DESC");
            $stmt->execute(['kw' => "%$keyword%"]);
            return $stmt->fetchAll();
        }
        $stmt = $this->conn->query("SELECT * FROM buku ORDER BY id_buku DESC");
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM buku WHERE id_buku = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function create($data) {
        $sql = "INSERT INTO buku (judul, pengarang, penerbit, kategori, stok, lokasi_rak) VALUES (:judul, :pengarang, :penerbit, :kategori, :stok, :lokasi_rak)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($data);
    }

    public function update($id, $data) {
        $data['id_buku'] = $id;
        $sql = "UPDATE buku SET judul=:judul, pengarang=:pengarang, penerbit=:penerbit, kategori=:kategori, stok=:stok, lokasi_rak=:lokasi_rak WHERE id_buku=:id_buku";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($data);
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM buku WHERE id_buku = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function kurangiStok($id_buku) {
        $stmt = $this->conn->prepare("UPDATE buku SET stok = stok - 1 WHERE id_buku = :id AND stok > 0");
        return $stmt->execute(['id' => $id_buku]);
    }

    public function tambahStok($id_buku) {
        $stmt = $this->conn->prepare("UPDATE buku SET stok = stok + 1 WHERE id_buku = :id");
        return $stmt->execute(['id' => $id_buku]);
    }

    public function getPopularBooks() {
        $sql = "SELECT b.judul, b.pengarang, COUNT(p.id_pinjam) as total_pinjam 
                FROM buku b 
                LEFT JOIN peminjaman p ON b.id_buku = p.id_buku 
                GROUP BY b.id_buku 
                ORDER BY total_pinjam DESC LIMIT 5";
        return $this->conn->query($sql)->fetchAll();
    }

    // Impor banyak buku sekaligus dalam satu transaksi (cepat & aman: gagal = batal semua).
    // Buku dengan judul + pengarang yang sudah ada akan dilewati.
    public function importBatch(array $rows) {
        $inserted = 0;
        $dupes = 0;
        $check = $this->conn->prepare("SELECT COUNT(*) FROM buku WHERE judul = :judul AND pengarang = :pengarang");
        $ins = $this->conn->prepare("INSERT INTO buku (judul, pengarang, penerbit, kategori, stok, lokasi_rak) VALUES (:judul, :pengarang, :penerbit, :kategori, :stok, :lokasi_rak)");

        $this->conn->beginTransaction();
        try {
            foreach ($rows as $r) {
                $check->execute(['judul' => $r['judul'], 'pengarang' => $r['pengarang']]);
                if ((int)$check->fetchColumn() > 0) {
                    $dupes++;
                    continue;
                }
                $ins->execute($r);
                $inserted++;
            }
            $this->conn->commit();
        } catch (Exception $e) {
            $this->conn->rollBack();
            throw $e;
        }
        return [$inserted, $dupes];
    }
}
