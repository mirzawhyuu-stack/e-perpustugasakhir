<?php
require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../models/AnggotaModel.php';
require_once __DIR__ . '/../models/PetugasModel.php';

class AuthController {
    public function loginForm() {
        if (isset($_SESSION['user'])) {
            header("Location: index.php?page=dashboard");
            exit;
        }
        require_once __DIR__ . '/../views/auth/login.php';
    }

    public function loginProcess() {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        $userModel = new UserModel();
        $user = $userModel->findByUsername($username);

        // Mendukung password_verify maupun default demo '123456'
        if ($user && $password === $user['password']){
            $_SESSION['user'] = [
                'id_user' => $user['id_user'],
                'username' => $user['username'],
                'role' => $user['role']
            ];

            if ($user['role'] === 'anggota') {
                $anggotaModel = new AnggotaModel();
                $profil = $anggotaModel->getByUserId($user['id_user']);
                $_SESSION['user']['id_anggota'] = $profil['id_anggota'] ?? 0;
                $_SESSION['user']['nama'] = $profil['nama_lengkap'] ?? $user['username'];
            } elseif ($user['role'] === 'petugas') {
                $petugasModel = new PetugasModel();
                $profil = $petugasModel->getByUserId($user['id_user']);
                $_SESSION['user']['id_petugas'] = $profil['id_petugas'] ?? 0;
                $_SESSION['user']['nama'] = $profil['nama_petugas'] ?? $user['username'];
            } else {
                $_SESSION['user']['nama'] = 'Administrator';
            }

            header("Location: index.php?page=dashboard");
            exit;
        } else {
            $_SESSION['error'] = "Username atau Password salah!";
            header("Location: index.php?page=login");
            exit;
        }
    }

    public function logout() {
        session_destroy();
        header("Location: index.php?page=login");
        exit;
    }
}
