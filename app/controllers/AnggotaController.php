<?php
require_once __DIR__ . '/../helpers/helpers.php';
require_once __DIR__ . '/../models/AnggotaModel.php';
require_once __DIR__ . '/../models/UserModel.php';

class AnggotaController {
    private $model;
    private $userModel;

    public function __construct() {
        $this->model = new AnggotaModel();
        $this->userModel = new UserModel();
    }

    public function index() {
        $anggota = $this->model->getAll();
        $pg = paginate($anggota);         // BARU
        $anggota = $pg['items'];          // BARU
        require_once __DIR__ . '/../views/anggota/index.php';
    }

    public function create() {
        require_once __DIR__ . '/../views/anggota/create.php';
    }

    public function store() {
        $id_user = $this->userModel->createUser($_POST['username'], $_POST['password'], 'anggota');
        $this->model->create($_POST['nama_lengkap'], $_POST['nomor_induk'], $id_user);
        $_SESSION['success'] = "Data anggota berhasil ditambahkan.";
        header("Location: index.php?page=anggota");
        exit;
    }

    public function edit() {
        $anggota = $this->model->getById($_GET['id']);
        require_once __DIR__ . '/../views/anggota/edit.php';
    }

    public function update() {
        $this->model->update($_POST['id_anggota'], $_POST['nama_lengkap'], $_POST['nomor_induk']);
        $_SESSION['success'] = "Data anggota berhasil diperbarui.";
        header("Location: index.php?page=anggota");
        exit;
    }

    public function delete() {
        $anggota = $this->model->getById($_GET['id']);
        if ($anggota) {
            $this->userModel->deleteUser($anggota['id_user']);
        }
        $_SESSION['success'] = "Data anggota berhasil dihapus.";
        header("Location: index.php?page=anggota");
        exit;
    }
}
