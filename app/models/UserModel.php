<?php
require_once __DIR__ . '/../config/Database.php';

class UserModel {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function findByUsername($username) {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE username = :username LIMIT 1");
        $stmt->execute(['username' => $username]);
        return $stmt->fetch();
    }

    public function getAllUsers() {
        $stmt = $this->conn->query("SELECT * FROM users ORDER BY id_user DESC");
        return $stmt->fetchAll();
    }

   public function createUser($username, $password, $role) {
        $stmt = $this->conn->prepare("INSERT INTO users (username, password, role) VALUES (:u, :p, :r)");
        $stmt->execute(['u' => $username, 'p' => $password, 'r' => $role]);
        return $this->conn->lastInsertId();
    }

    public function deleteUser($id_user) {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id_user = :id");
        return $stmt->execute(['id' => $id_user]);
    }
}
