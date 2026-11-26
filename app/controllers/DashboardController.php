<?php
require_once __DIR__ . '/../models/BukuModel.php';
require_once __DIR__ . '/../models/AnggotaModel.php';
require_once __DIR__ . '/../models/PeminjamanModel.php';
require_once __DIR__ . '/../models/PengembalianModel.php';

class DashboardController {
    public function index() {
        $bukuModel = new BukuModel();
        $anggotaModel = new AnggotaModel();
        $pinjamModel = new PeminjamanModel();
        $kembaliModel = new PengembalianModel();

        $totalBuku = count($bukuModel->getAll());
        $totalAnggota = count($anggotaModel->getAll());
        $semuaPinjam = $pinjamModel->getAll();
        $popularBooks = $bukuModel->getPopularBooks();
        $pengaturan = $kembaliModel->getPengaturan();

        $totalDendaAnggota = 0;
        $riwayatAnggota = [];
        if ($_SESSION['user']['role'] === 'anggota') {
            $id_anggota = $_SESSION['user']['id_anggota'];
            $totalDendaAnggota = $pinjamModel->getTotalDendaAnggota($id_anggota);
            $riwayatAnggota = $pinjamModel->getByAnggota($id_anggota);
        }

        require_once __DIR__ . '/../views/dashboard/index.php';
    }
}
