<?php
$page = $_GET['page'] ?? 'dashboard';

// Halaman publik (tanpa login)
if ($page === 'login') {
    require_once __DIR__ . '/../app/controllers/AuthController.php';
    (new AuthController())->loginForm();
    exit;
}
if ($page === 'login_process') {
    require_once __DIR__ . '/../app/controllers/AuthController.php';
    (new AuthController())->loginProcess();
    exit;
}

// Cek sesi login untuk semua halaman di bawah ini
if (!isset($_SESSION['user'])) {
    header("Location: index.php?page=login");
    exit;
}

$role = $_SESSION['user']['role'];

switch ($page) {
    case 'logout':
        require_once __DIR__ . '/../app/controllers/AuthController.php';
        (new AuthController())->logout();
        break;

    case 'dashboard':
        require_once __DIR__ . '/../app/controllers/DashboardController.php';
        (new DashboardController())->index();
        break;

    // BUKU
    case 'buku':
        require_once __DIR__ . '/../app/controllers/BukuController.php';
        (new BukuController())->index();
        break;
    case 'buku_create':
        if ($role !== 'admin') die('Akses ditolak');
        require_once __DIR__ . '/../app/controllers/BukuController.php';
        (new BukuController())->create();
        break;
    case 'buku_store':
        if ($role !== 'admin') die('Akses ditolak');
        require_once __DIR__ . '/../app/controllers/BukuController.php';
        (new BukuController())->store();
        break;
    case 'buku_edit':
        if ($role !== 'admin') die('Akses ditolak');
        require_once __DIR__ . '/../app/controllers/BukuController.php';
        (new BukuController())->edit();
        break;
    case 'buku_update':
        if ($role !== 'admin') die('Akses ditolak');
        require_once __DIR__ . '/../app/controllers/BukuController.php';
        (new BukuController())->update();
        break;
    case 'buku_delete':
        if ($role !== 'admin') die('Akses ditolak');
        require_once __DIR__ . '/../app/controllers/BukuController.php';
        (new BukuController())->delete();
        break;

    // IMPOR / EKSPOR DATA BUKU
    case 'buku_export':
        if ($role === 'anggota') die('Akses ditolak');
        require_once __DIR__ . '/../app/controllers/BukuController.php';
        (new BukuController())->export();
        break;
    case 'buku_template':
        if ($role !== 'admin') die('Akses ditolak');
        require_once __DIR__ . '/../app/controllers/BukuController.php';
        (new BukuController())->template();
        break;
    case 'buku_import':
        if ($role !== 'admin') die('Akses ditolak');
        require_once __DIR__ . '/../app/controllers/BukuController.php';
        (new BukuController())->import();
        break;

    // ANGGOTA (Admin Only)
    case 'anggota':
        if ($role !== 'admin') die('Akses ditolak');
        require_once __DIR__ . '/../app/controllers/AnggotaController.php';
        (new AnggotaController())->index();
        break;
    case 'anggota_create':
        if ($role !== 'admin') die('Akses ditolak');
        require_once __DIR__ . '/../app/controllers/AnggotaController.php';
        (new AnggotaController())->create();
        break;
    case 'anggota_store':
        if ($role !== 'admin') die('Akses ditolak');
        require_once __DIR__ . '/../app/controllers/AnggotaController.php';
        (new AnggotaController())->store();
        break;
    case 'anggota_edit':
        if ($role !== 'admin') die('Akses ditolak');
        require_once __DIR__ . '/../app/controllers/AnggotaController.php';
        (new AnggotaController())->edit();
        break;
    case 'anggota_update':
        if ($role !== 'admin') die('Akses ditolak');
        require_once __DIR__ . '/../app/controllers/AnggotaController.php';
        (new AnggotaController())->update();
        break;
    case 'anggota_delete':
        if ($role !== 'admin') die('Akses ditolak');
        require_once __DIR__ . '/../app/controllers/AnggotaController.php';
        (new AnggotaController())->delete();
        break;

    // PETUGAS (Admin Only)
    case 'petugas':
        if ($role !== 'admin') die('Akses ditolak');
        require_once __DIR__ . '/../app/controllers/PetugasController.php';
        (new PetugasController())->index();
        break;
    case 'petugas_create':
        if ($role !== 'admin') die('Akses ditolak');
        require_once __DIR__ . '/../app/controllers/PetugasController.php';
        (new PetugasController())->create();
        break;
    case 'petugas_store':
        if ($role !== 'admin') die('Akses ditolak');
        require_once __DIR__ . '/../app/controllers/PetugasController.php';
        (new PetugasController())->store();
        break;
    case 'petugas_edit':
        if ($role !== 'admin') die('Akses ditolak');
        require_once __DIR__ . '/../app/controllers/PetugasController.php';
        (new PetugasController())->edit();
        break;
    case 'petugas_update':
        if ($role !== 'admin') die('Akses ditolak');
        require_once __DIR__ . '/../app/controllers/PetugasController.php';
        (new PetugasController())->update();
        break;
    case 'petugas_delete':
        if ($role !== 'admin') die('Akses ditolak');
        require_once __DIR__ . '/../app/controllers/PetugasController.php';
        (new PetugasController())->delete();
        break;

    // PEMINJAMAN
    case 'peminjaman':
        require_once __DIR__ . '/../app/controllers/PeminjamanController.php';
        (new PeminjamanController())->index();
        break;
    case 'peminjaman_create':
        require_once __DIR__ . '/../app/controllers/PeminjamanController.php';
        (new PeminjamanController())->create();
        break;
    case 'peminjaman_store':
        require_once __DIR__ . '/../app/controllers/PeminjamanController.php';
        (new PeminjamanController())->store();
        break;
    case 'peminjaman_acc':
        if ($role === 'anggota') die('Akses ditolak');
        require_once __DIR__ . '/../app/controllers/PeminjamanController.php';
        (new PeminjamanController())->acc();
        break;
    case 'peminjaman_tolak':
        if ($role === 'anggota') die('Akses ditolak');
        require_once __DIR__ . '/../app/controllers/PeminjamanController.php';
        (new PeminjamanController())->tolak();
        break;

    // PENGEMBALIAN & DENDA
    case 'pengembalian':
        if ($role === 'anggota') die('Akses ditolak');
        require_once __DIR__ . '/../app/controllers/PengembalianController.php';
        (new PengembalianController())->index();
        break;
    case 'pengembalian_form':
        if ($role === 'anggota') die('Akses ditolak');
        require_once __DIR__ . '/../app/controllers/PengembalianController.php';
        (new PengembalianController())->form();
        break;
    case 'pengembalian_store':
        if ($role === 'anggota') die('Akses ditolak');
        require_once __DIR__ . '/../app/controllers/PengembalianController.php';
        (new PengembalianController())->store();
        break;
    case 'pengembalian_lunasi':
        if ($role === 'anggota') die('Akses ditolak');
        require_once __DIR__ . '/../app/controllers/PengembalianController.php';
        (new PengembalianController())->lunasi();
        break;

    // PEMBAYARAN DENDA OLEH SISWA (Anggota Only)
    case 'denda_bayar':
        if ($role !== 'anggota') die('Akses ditolak');
        require_once __DIR__ . '/../app/controllers/PengembalianController.php';
        (new PengembalianController())->bayarForm();
        break;
    case 'denda_proses':
        if ($role !== 'anggota') die('Akses ditolak');
        require_once __DIR__ . '/../app/controllers/PengembalianController.php';
        (new PengembalianController())->bayarProses();
        break;

    // LAPORAN & ATURAN (Admin Only)
    case 'laporan':
        if ($role !== 'admin') die('Akses ditolak');
        require_once __DIR__ . '/../app/controllers/LaporanController.php';
        (new LaporanController())->index();
        break;
    case 'laporan_aturan':
        if ($role !== 'admin') die('Akses ditolak');
        require_once __DIR__ . '/../app/controllers/LaporanController.php';
        (new LaporanController())->updateAturan();
        break;

    default:
        header("Location: index.php?page=dashboard");
        break;
}
