<?php
require_once __DIR__ . '/../config/Database.php';

class PeminjamanModel {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function getAll() {
        $sql = "SELECT p.*, a.nama_lengkap, a.nomor_induk, b.judul, b.stok, pt.nama_petugas,
                k.id_kembali, k.tgl_aktual, k.kondisi_buku, k.denda_telat, k.denda_rusak, k.status_bayar
                FROM peminjaman p
                JOIN anggota a ON p.id_anggota = a.id_anggota
                JOIN buku b ON p.id_buku = b.id_buku
                LEFT JOIN petugas pt ON p.id_petugas = pt.id_petugas
                LEFT JOIN pengembalian k ON p.id_pinjam = k.id_pinjam
                ORDER BY p.id_pinjam DESC";
        return $this->conn->query($sql)->fetchAll();
    }

    public function getByAnggota($id_anggota) {
        $sql = "SELECT p.*, b.judul, b.pengarang, pt.nama_petugas,
                k.id_kembali, k.tgl_aktual, k.kondisi_buku, k.denda_telat, k.denda_rusak, k.status_bayar,
                k.metode_bayar, k.tgl_bayar
                FROM peminjaman p
                JOIN buku b ON p.id_buku = b.id_buku
                LEFT JOIN petugas pt ON p.id_petugas = pt.id_petugas
                LEFT JOIN pengembalian k ON p.id_pinjam = k.id_pinjam
                WHERE p.id_anggota = :id_anggota
                ORDER BY p.id_pinjam DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id_anggota' => $id_anggota]);
        return $stmt->fetchAll();
    }

    public function getById($id_pinjam) {
        $sql = "SELECT p.*, a.nama_lengkap, a.nomor_induk, b.judul, b.id_buku
                FROM peminjaman p
                JOIN anggota a ON p.id_anggota = a.id_anggota
                JOIN buku b ON p.id_buku = b.id_buku
                WHERE p.id_pinjam = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $id_pinjam]);
        return $stmt->fetch();
    }

    public function ajukanPinjam($id_anggota, $id_buku, $tgl_pinjam, $tgl_kembali) {
        $sql = "INSERT INTO peminjaman (id_anggota, id_buku, tgl_pinjam, tgl_kembali, status) 
                VALUES (:id_anggota, :id_buku, :tgl_pinjam, :tgl_kembali, 'diajukan')";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            'id_anggota' => $id_anggota,
            'id_buku' => $id_buku,
            'tgl_pinjam' => $tgl_pinjam,
            'tgl_kembali' => $tgl_kembali
        ]);
    }

    public function updateStatus($id_pinjam, $status, $id_petugas) {
        $sql = "UPDATE peminjaman SET status = :status, id_petugas = :id_petugas WHERE id_pinjam = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute(['status' => $status, 'id_petugas' => $id_petugas, 'id' => $id_pinjam]);
    }

    public function hasUnpaidFines($id_anggota) {
        $sql = "SELECT COUNT(*) as total FROM pengembalian k
                JOIN peminjaman p ON k.id_pinjam = p.id_pinjam
                WHERE p.id_anggota = :id_anggota AND k.status_bayar = 'belum' AND (k.denda_telat + k.denda_rusak) > 0";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id_anggota' => $id_anggota]);
        $row = $stmt->fetch();
        return $row['total'] > 0;
    }

    public function getTotalDendaAnggota($id_anggota) {
        $sql = "SELECT COALESCE(SUM(k.denda_telat + k.denda_rusak), 0) as total_denda
                FROM pengembalian k
                JOIN peminjaman p ON k.id_pinjam = p.id_pinjam
                WHERE p.id_anggota = :id_anggota AND k.status_bayar = 'belum'";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id_anggota' => $id_anggota]);
        return $stmt->fetch()['total_denda'];
    }
}
