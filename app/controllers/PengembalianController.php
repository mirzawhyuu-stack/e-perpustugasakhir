<?php
require_once __DIR__ . '/../models/PengembalianModel.php';
require_once __DIR__ . '/../models/PeminjamanModel.php';
require_once __DIR__ . '/../models/BukuModel.php';
require_once __DIR__ . '/../helpers/helpers.php';


class PengembalianController {
    private $model;
    private $pinjamModel;
    private $bukuModel;

    public function __construct() {
        $this->model = new PengembalianModel();
        $this->pinjamModel = new PeminjamanModel();
        $this->bukuModel = new BukuModel();
    }

    public function index() {
        $pengembalian = $this->model->getAll();
        $pg = paginate($pengembalian);        // BARU
        $pengembalian = $pg['items'];         // BARU
        require_once __DIR__ . '/../views/pengembalian/index.php';
    }

    public function form() {
        $id_pinjam = $_GET['id'];
        $pinjam = $this->pinjamModel->getById($id_pinjam);
        $pengaturan = $this->model->getPengaturan();
        require_once __DIR__ . '/../views/pengembalian/create.php';
    }

    public function store() {
        $id_pinjam = $_POST['id_pinjam'];
        $tgl_aktual = $_POST['tgl_aktual'];
        $kondisi_buku = $_POST['kondisi_buku'];
        $denda_rusak = (int)($_POST['denda_rusak'] ?? 0);
        $status_bayar = $_POST['status_bayar'] ?? 'belum';

        if (!in_array($kondisi_buku, ['Baik', 'Rusak', 'Hilang'], true)) {
            $_SESSION['error'] = "Kondisi buku tidak valid.";
            header("Location: index.php?page=peminjaman");
            exit;
        }

        $pinjam = $this->pinjamModel->getById($id_pinjam);

        // Cegah pengembalian diproses dua kali (stok akan bertambah ganda)
        if (!$pinjam || $pinjam['status'] !== 'dipinjam') {
            $_SESSION['error'] = "Peminjaman ini sudah diproses atau tidak ditemukan.";
            header("Location: index.php?page=peminjaman");
            exit;
        }

        $pengaturan = $this->model->getPengaturan();
        $tarif_denda = (int)$pengaturan['denda_per_hari'];

        // Denda keterlambatan: OTOMATIS
        $tgl_rencana = new DateTime($pinjam['tgl_kembali']);
        $tgl_kembali_aktual = new DateTime($tgl_aktual);
        $denda_telat = 0;
        if ($tgl_kembali_aktual > $tgl_rencana) {
            $selisih = $tgl_rencana->diff($tgl_kembali_aktual)->days;
            $denda_telat = $selisih * $tarif_denda;
        }

        // Denda rusak / hilang: OTOMATIS dari pengaturan (petugas masih boleh mengubah nominalnya)
        if ($kondisi_buku === 'Baik') {
            $denda_rusak = 0;
        } elseif ($denda_rusak <= 0) {
            $denda_rusak = (int)($kondisi_buku === 'Hilang' ? $pengaturan['denda_hilang'] : $pengaturan['denda_rusak']);
        }

        $metode_bayar = null;
        $tgl_bayar = null;
        if ($denda_telat + $denda_rusak == 0) {
            $status_bayar = 'lunas';
        } elseif ($status_bayar === 'lunas') {
            // Petugas menerima uang tunai langsung di tempat
            $metode_bayar = 'tunai';
            $tgl_bayar = date('Y-m-d H:i:s');
        } else {
            $status_bayar = 'belum';
        }

        $this->model->create([
            'id_pinjam' => $id_pinjam,
            'tgl_aktual' => $tgl_aktual,
            'kondisi_buku' => $kondisi_buku,
            'denda_telat' => $denda_telat,
            'denda_rusak' => $denda_rusak,
            'status_bayar' => $status_bayar,
            'metode_bayar' => $metode_bayar,
            'tgl_bayar' => $tgl_bayar
        ]);

        $id_petugas = $_SESSION['user']['id_petugas'] ?? null;
        $this->pinjamModel->updateStatus($id_pinjam, 'kembali', $id_petugas);

        // Jika buku tidak hilang, stok bertambah kembali
        if ($kondisi_buku !== 'Hilang') {
            $this->bukuModel->tambahStok($pinjam['id_buku']);
        }

        $total = $denda_telat + $denda_rusak;
        $_SESSION['success'] = $total > 0
            ? "Pengembalian diproses. Denda otomatis tercatat: " . rupiah($total) . " (" . ($status_bayar === 'lunas' ? 'lunas' : 'menunggu pembayaran siswa') . ")."
            : "Pengembalian buku berhasil diproses. Tidak ada denda.";
        header("Location: index.php?page=pengembalian");
        exit;
    }

    public function lunasi() {
        $id_kembali = $_GET['id'];
        $this->model->lunasiDenda($id_kembali);
        $_SESSION['success'] = "Status denda berhasil diubah menjadi LUNAS.";
        header("Location: index.php?page=pengembalian");
        exit;
    }

    // ===== Pembayaran denda oleh siswa =====

    // Ambil data denda milik siswa yang login; null jika bukan miliknya / sudah lunas
    private function dendaMilikSaya($id_kembali) {
        $d = $this->model->getById($id_kembali);
        if (!$d || (int)$d['id_anggota'] !== (int)$_SESSION['user']['id_anggota']) return null;
        if ($d['status_bayar'] !== 'belum' || ($d['denda_telat'] + $d['denda_rusak']) <= 0) return null;
        return $d;
    }

    public function bayarForm() {
        $denda = $this->dendaMilikSaya($_GET['id'] ?? 0);
        if (!$denda) {
            $_SESSION['error'] = "Data denda tidak ditemukan atau sudah lunas.";
            header("Location: index.php?page=peminjaman");
            exit;
        }
        require_once __DIR__ . '/../views/pengembalian/bayar.php';
    }

    public function bayarProses() {
        $id_kembali = (int)($_POST['id_kembali'] ?? 0);
        $denda = $this->dendaMilikSaya($id_kembali);
        if (!$denda) {
            $_SESSION['error'] = "Data denda tidak ditemukan atau sudah lunas.";
            header("Location: index.php?page=peminjaman");
            exit;
        }

        $metode = $_POST['metode_bayar'] ?? '';
        $back = "Location: index.php?page=denda_bayar&id=" . $id_kembali;

        if ($metode === 'tunai') {
            $ok = $this->model->bayarDenda($id_kembali, 'tunai');
            if (!$ok) {
                $_SESSION['error'] = "Denda ini sudah lunas sebelumnya.";
                header("Location: index.php?page=peminjaman");
                exit;
            }
            $_SESSION['success'] = "Pembayaran tunai berhasil dicatat. Status denda sekarang LUNAS.";
            header("Location: index.php?page=peminjaman");
            exit;
        }

        if ($metode !== 'ewallet') {
            $_SESSION['error'] = "Pilih metode pembayaran terlebih dahulu.";
            header($back); exit;
        }

        $providers = ['DANA', 'OVO', 'GoPay', 'ShopeePay', 'LinkAja'];
        $provider = $_POST['ewallet_provider'] ?? '';
        if (!in_array($provider, $providers, true)) {
            $_SESSION['error'] = "Pilih jenis E-Wallet yang valid.";
            header($back); exit;
        }

        if (empty($_FILES['bukti_pembayaran']) || $_FILES['bukti_pembayaran']['error'] !== UPLOAD_ERR_OK) {
            $_SESSION['error'] = "Silakan unggah screenshot bukti transfer terlebih dahulu.";
            header($back); exit;
        }

        $file = $_FILES['bukti_pembayaran'];
        if ($file['size'] > 3 * 1024 * 1024) {
            $_SESSION['error'] = "Ukuran screenshot maksimal 3 MB.";
            header($back); exit;
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);
        $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        if (!isset($allowed[$mime])) {
            $_SESSION['error'] = "Bukti harus berupa gambar JPG, PNG, atau WEBP.";
            header($back); exit;
        }

        $uploadDir = __DIR__ . '/../../public/uploads/bukti_pembayaran';
        if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true)) {
            $_SESSION['error'] = "Folder penyimpanan bukti pembayaran tidak dapat dibuat.";
            header($back); exit;
        }

        $namaFile = 'bukti_' . $id_kembali . '_' . bin2hex(random_bytes(8)) . '.' . $allowed[$mime];
        $tujuan = $uploadDir . '/' . $namaFile;
        if (!move_uploaded_file($file['tmp_name'], $tujuan)) {
            $_SESSION['error'] = "Screenshot gagal diunggah. Silakan coba lagi.";
            header($back); exit;
        }

        // Untuk alur tugas ini, upload bukti berhasil akan langsung mengubah status menjadi lunas.
        $pathBukti = 'uploads/bukti_pembayaran/' . $namaFile;
        $ok = $this->model->bayarDenda($id_kembali, 'ewallet', $provider, null, null, $pathBukti);
        if (!$ok) {
            @unlink($tujuan);
            $_SESSION['error'] = "Pembayaran tidak dapat diproses karena denda sudah berubah status.";
            header("Location: index.php?page=peminjaman");
            exit;
        }

        $_SESSION['success'] = "Screenshot bukti transfer berhasil diunggah. Status denda otomatis LUNAS.";
        header("Location: index.php?page=peminjaman");
        exit;
    }
}
