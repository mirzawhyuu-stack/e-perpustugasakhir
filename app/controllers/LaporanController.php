<?php
require_once __DIR__ . '/../helpers/helpers.php';
require_once __DIR__ . '/../models/BukuModel.php';
require_once __DIR__ . '/../models/PengembalianModel.php';

class LaporanController {
    private function tanggalValid($v, $default) {
        $d = DateTime::createFromFormat('Y-m-d', (string)$v);
        return ($d && $d->format('Y-m-d') === $v) ? $v : $default;
    }

    public function index() {
        $bukuModel = new BukuModel();
        $kembaliModel = new PengembalianModel();

        $popularBooks = $bukuModel->getPopularBooks();
        $pengaturan = $kembaliModel->getPengaturan();

        // Periode laporan (default: awal bulan ini s/d hari ini)
        $dari   = $this->tanggalValid($_GET['dari'] ?? '', date('Y-m-01'));
        $sampai = $this->tanggalValid($_GET['sampai'] ?? '', date('Y-m-d'));
        if ($dari > $sampai) { $tmp = $dari; $dari = $sampai; $sampai = $tmp; }
        
        $transaksi = $kembaliModel->getLaporan($dari, $sampai);

        $ringkasan = [
            'total' => count($transaksi), 'dipinjam' => 0, 'kembali' => 0,
            'rusak' => 0, 'hilang' => 0, 'terlambat' => 0,
            'denda_total' => 0, 'denda_lunas' => 0, 'denda_belum' => 0,
            
        ];
        
        $today = date('Y-m-d');
        foreach ($transaksi as $t) {
            if ($t['status'] === 'dipinjam') {
                $ringkasan['dipinjam']++;
                if ($today > $t['tgl_kembali']) $ringkasan['terlambat']++;
            } else {
                $ringkasan['kembali']++;
                if ($t['kondisi_buku'] === 'Rusak') $ringkasan['rusak']++;
                if ($t['kondisi_buku'] === 'Hilang') $ringkasan['hilang']++;
                if ($t['denda_telat'] > 0) $ringkasan['terlambat']++;
                $denda = $t['denda_telat'] + $t['denda_rusak'];
                $ringkasan['denda_total'] += $denda;
                if ($denda > 0) {
                    $ringkasan[$t['status_bayar'] === 'lunas' ? 'denda_lunas' : 'denda_belum'] += $denda;
                    $transaksiSemua = $transaksi;     // BARU: semua baris, dipakai saat cetak
                    $pg = paginate($transaksi);       // BARU
                }
            }
            
        }
        
        require_once __DIR__ . '/../views/laporan/index.php';
    }

    public function updateAturan() {
        $kembaliModel = new PengembalianModel();
        $kembaliModel->updatePengaturan(
            max(0, (int)$_POST['denda_per_hari']),
            max(1, (int)$_POST['maks_hari_pinjam']),
            max(0, (int)$_POST['denda_rusak']),
            max(0, (int)$_POST['denda_hilang'])
        );
        $_SESSION['success'] = "Aturan denda & peminjaman berhasil diperbarui.";
        header("Location: index.php?page=laporan");
        exit;
    }
}
