<?php
require_once __DIR__ . '/../config/Database.php';

class AnggotaModel {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function getAll() {
        $sql = "SELECT a.*, u.username FROM anggota a JOIN users u ON a.id_user = u.id_user ORDER BY a.id_anggota DESC";
        return $this->conn->query($sql)->fetchAll();
    }

    public function getById($id) {
        $sql = "SELECT a.*, u.username FROM anggota a JOIN users u ON a.id_user = u.id_user WHERE a.id_anggota = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function getByUserId($id_user) {
        $stmt = $this->conn->prepare("SELECT * FROM anggota WHERE id_user = :id_user");
        $stmt->execute(['id_user' => $id_user]);
        return $stmt->fetch();
    }

    public function create($nama_lengkap, $nomor_induk, $id_user) {
        $stmt = $this->conn->prepare("INSERT INTO anggota (nama_lengkap, nomor_induk, id_user) VALUES (:nama, :ni, :uid)");
        return $stmt->execute(['nama' => $nama_lengkap, 'ni' => $nomor_induk, 'uid' => $id_user]);
    }

    public function update($id_anggota, $nama_lengkap, $nomor_induk) {
        $stmt = $this->conn->prepare("UPDATE anggota SET nama_lengkap = :nama, nomor_induk = :ni WHERE id_anggota = :id");
        return $stmt->execute(['nama' => $nama_lengkap, 'ni' => $nomor_induk, 'id' => $id_anggota]);
    }
}
