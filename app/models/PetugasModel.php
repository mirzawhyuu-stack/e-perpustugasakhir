<?php
require_once __DIR__ . '/../config/Database.php';

class PetugasModel {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function getAll() {
        $sql = "SELECT p.*, u.username FROM petugas p JOIN users u ON p.id_user = u.id_user ORDER BY p.id_petugas DESC";
        return $this->conn->query($sql)->fetchAll();
    }

    public function getById($id) {
        $sql = "SELECT p.*, u.username FROM petugas p JOIN users u ON p.id_user = u.id_user WHERE p.id_petugas = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function getByUserId($id_user) {
        $stmt = $this->conn->prepare("SELECT * FROM petugas WHERE id_user = :id_user");
        $stmt->execute(['id_user' => $id_user]);
        return $stmt->fetch();
    }

    public function create($nama_petugas, $id_user) {
        $stmt = $this->conn->prepare("INSERT INTO petugas (nama_petugas, id_user) VALUES (:nama, :uid)");
        return $stmt->execute(['nama' => $nama_petugas, 'uid' => $id_user]);
    }

    public function update($id_petugas, $nama_petugas) {
        $stmt = $this->conn->prepare("UPDATE petugas SET nama_petugas = :nama WHERE id_petugas = :id");
        return $stmt->execute(['nama' => $nama_petugas, 'id' => $id_petugas]);
    }
}
