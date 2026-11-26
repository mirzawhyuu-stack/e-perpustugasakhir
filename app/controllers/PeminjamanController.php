<?php
require_once __DIR__ . '/../helpers/helpers.php';
require_once __DIR__ . '/../models/PeminjamanModel.php';
require_once __DIR__ . '/../models/BukuModel.php';
require_once __DIR__ . '/../models/AnggotaModel.php';
require_once __DIR__ . '/../models/PengembalianModel.php';

class PeminjamanController {
    private $model;
    private $bukuModel;

    public function __construct() {
        $this->model = new PeminjamanModel();
        $this->bukuModel = new BukuModel();
    }

    public function index() {
        if ($_SESSION['user']['role'] === 'anggota') {
            $peminjaman = $this->model->getByAnggota($_SESSION['user']['id_anggota']);
        } else {
            $peminjaman = $this->model->getAll();
        }
        $pg = paginate($peminjaman);      // BARU
        $peminjaman = $pg['items'];       // BARU
        $kembaliModel = new PengembalianModel();
        $pengaturan = $kembaliModel->getPengaturan();
        require_once __DIR__ . '/../views/peminjaman/index.php';
    }

    public function create() {
        $buku = $this->bukuModel->getAll();
        $anggotaModel = new AnggotaModel();
        $anggota = $anggotaModel->getAll();
        $kembaliModel = new PengembalianModel();
        $pengaturan = $kembaliModel->getPengaturan();
        require_once __DIR__ . '/../views/peminjaman/create.php';
    }

    public function store() {
        $id_anggota = ($_SESSION['user']['role'] === 'anggota') ? $_SESSION['user']['id_anggota'] : $_POST['id_anggota'];
        $id_buku = $_POST['id_buku'];
        $tgl_pinjam = $_POST['tgl_pinjam'];
        $tgl_kembali = $_POST['tgl_kembali'];

        $buku = $this->bukuModel->getById($id_buku);
        if (!$buku || $buku['stok'] <= 0) {
            $_SESSION['error'] = "Stok buku sedang kosong!";
            header("Location: index.php?page=peminjaman");
            exit;
        }

        if ($this->model->hasUnpaidFines($id_anggota)) {
            $_SESSION['error'] = "Pengajuan ditolak: Anggota masih memiliki tanggungan denda yang belum lunas!";
            header("Location: index.php?page=peminjaman");
            exit;
        }

        $this->model->ajukanPinjam($id_anggota, $id_buku, $tgl_pinjam, $tgl_kembali);
        $_SESSION['success'] = "Pengajuan peminjaman berhasil dikirim.";
        header("Location: index.php?page=peminjaman");
        exit;
    }

    public function acc() {
        $id_pinjam = $_GET['id'];
        $pinjam = $this->model->getById($id_pinjam);
        $buku = $this->bukuModel->getById($pinjam['id_buku']);

        if ($buku['stok'] <= 0) {
            $_SESSION['error'] = "Stok buku habis, tidak dapat di-ACC!";
            header("Location: index.php?page=peminjaman");
            exit;
        }

        if ($this->model->hasUnpaidFines($pinjam['id_anggota'])) {
            $_SESSION['error'] = "Anggota masih memiliki denda belum lunas!";
            header("Location: index.php?page=peminjaman");
            exit;
        }

        $id_petugas = $_SESSION['user']['id_petugas'] ?? null;
        $this->model->updateStatus($id_pinjam, 'dipinjam', $id_petugas);
        $this->bukuModel->kurangiStok($pinjam['id_buku']);

        $_SESSION['success'] = "Peminjaman di-ACC & stok buku berkurang.";
        header("Location: index.php?page=peminjaman");
        exit;
    }

    public function tolak() {
        $id_pinjam = $_GET['id'];
        $id_petugas = $_SESSION['user']['id_petugas'] ?? null;
        $this->model->updateStatus($id_pinjam, 'ditolak', $id_petugas);
        $_SESSION['success'] = "Pengajuan peminjaman ditolak.";
        header("Location: index.php?page=peminjaman");
        exit;
    }
}
