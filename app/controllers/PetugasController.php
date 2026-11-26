<?php
require_once __DIR__ . '/../helpers/helpers.php';
require_once __DIR__ . '/../models/PetugasModel.php';
require_once __DIR__ . '/../models/UserModel.php';

class PetugasController {
    private $model;
    private $userModel;

    public function __construct() {
        $this->model = new PetugasModel();
        $this->userModel = new UserModel();
    }

    public function index() {
        $petugas = $this->model->getAll();
        $pg = paginate($petugas);         // BARU
        $petugas = $pg['items'];          // BARU
        require_once __DIR__ . '/../views/petugas/index.php';
    }

    public function create() {
        require_once __DIR__ . '/../views/petugas/create.php';
    }

    public function store() {
        $id_user = $this->userModel->createUser($_POST['username'], $_POST['password'], 'petugas');
        $this->model->create($_POST['nama_petugas'], $id_user);
        $_SESSION['success'] = "Data petugas berhasil ditambahkan.";
        header("Location: index.php?page=petugas");
        exit;
    }

    public function edit() {
        $petugas = $this->model->getById($_GET['id']);
        require_once __DIR__ . '/../views/petugas/edit.php';
    }

    public function update() {
        $this->model->update($_POST['id_petugas'], $_POST['nama_petugas']);
        $_SESSION['success'] = "Data petugas berhasil diperbarui.";
        header("Location: index.php?page=petugas");
        exit;
    }

    public function delete() {
        $petugas = $this->model->getById($_GET['id']);
        if ($petugas) {
            $this->userModel->deleteUser($petugas['id_user']);
        }
        $_SESSION['success'] = "Data petugas berhasil dihapus.";
        header("Location: index.php?page=petugas");
        exit;
    }
}
