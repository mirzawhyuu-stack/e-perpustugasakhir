<?php
require_once __DIR__ . '/../helpers/helpers.php';
require_once __DIR__ . '/../models/BukuModel.php';

// di dalam index()



class BukuController {
    private $model;

    public function __construct() {
        $this->model = new BukuModel();
    }

    public function index() {
        $keyword = $_GET['search'] ?? '';
        $buku = $this->model->getAll($keyword);
        $pg = paginate($buku);            // BARU
        $buku = $pg['items'];             // BARU
        require_once __DIR__ . '/../views/buku/index.php';
    }

    public function create() {
        require_once __DIR__ . '/../views/buku/create.php';
    }

    public function store() {
        $this->model->create([
            'judul' => $_POST['judul'],
            'pengarang' => $_POST['pengarang'],
            'penerbit' => $_POST['penerbit'],
            'kategori' => $_POST['kategori'],
            'stok' => (int)$_POST['stok'],
            'lokasi_rak' => $_POST['lokasi_rak']
        ]);
        $_SESSION['success'] = "Data buku berhasil ditambahkan.";
        header("Location: index.php?page=buku");
        exit;
    }

    public function edit() {
        $id = $_GET['id'];
        $buku = $this->model->getById($id);
        require_once __DIR__ . '/../views/buku/edit.php';
    }

    public function update() {
        $id = $_POST['id_buku'];
        $this->model->update($id, [
            'judul' => $_POST['judul'],
            'pengarang' => $_POST['pengarang'],
            'penerbit' => $_POST['penerbit'],
            'kategori' => $_POST['kategori'],
            'stok' => (int)$_POST['stok'],
            'lokasi_rak' => $_POST['lokasi_rak']
        ]);
        $_SESSION['success'] = "Data buku berhasil diperbarui.";
        header("Location: index.php?page=buku");
        exit;
    }

    public function delete() {
        $id = $_GET['id'];
        $this->model->delete($id);
        $_SESSION['success'] = "Data buku berhasil dihapus.";
        header("Location: index.php?page=buku");
        exit;
    }

    // ===== EKSPOR / IMPOR CSV =====

    private $kolom = ['judul', 'pengarang', 'penerbit', 'kategori', 'stok', 'lokasi_rak'];

    // Cegah CSV/Excel injection: sel yang diawali = + - @ dianggap rumus oleh Excel
    private function amanCsv($v) {
        $v = (string)$v;
        return preg_match('/^[=+\-@\t\r]/', $v) ? "'" . $v : $v;
    }

    private function kirimCsvHeader($namaFile) {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $namaFile . '"');
        echo "\xEF\xBB\xBF"; // BOM supaya Excel membaca UTF-8 dengan benar
    }

    public function export() {
        $keyword = $_GET['search'] ?? '';
        $buku = $this->model->getAll($keyword);

        $this->kirimCsvHeader('data_buku_' . date('Ymd_His') . '.csv');
        $out = fopen('php://output', 'w');
        // Pemisah titik koma (;) agar langsung rapi di Excel versi Indonesia
        fputcsv($out, $this->kolom, ';', '"', '');
        foreach ($buku as $b) {
            fputcsv($out, [
                $this->amanCsv($b['judul']),
                $this->amanCsv($b['pengarang']),
                $this->amanCsv($b['penerbit']),
                $this->amanCsv($b['kategori']),
                (int)$b['stok'],
                $this->amanCsv($b['lokasi_rak'])
            ], ';', '"', '');
        }
        fclose($out);
        exit;
    }

    public function template() {
        $this->kirimCsvHeader('template_import_buku.csv');
        $out = fopen('php://output', 'w');
        fputcsv($out, $this->kolom, ';', '"', '');
        fputcsv($out, ['Contoh Judul Buku', 'Nama Pengarang', 'Nama Penerbit', 'Novel', 5, 'Rak A-01'], ';', '"', '');
        fputcsv($out, ['Contoh Buku Kedua', 'Pengarang Kedua', 'Penerbit Kedua', 'Sains', 3, 'Rak B-02'], ';', '"', '');
        fclose($out);
        exit;
    }

    private function bersihkanSel($v) {
        $v = (string)$v;
        if (!mb_check_encoding($v, 'UTF-8')) {
            $v = mb_convert_encoding($v, 'UTF-8', 'Windows-1252'); // CSV dari Excel versi lama
        }
        $v = trim($v);
        // kembalikan awalan ' yang ditambahkan saat ekspor
        if (preg_match("/^'[=+\-@]/", $v)) $v = substr($v, 1);
        return $v;
    }

    public function import() {
        $kembali = "Location: index.php?page=buku";

        if (!isset($_FILES['file_csv']) || $_FILES['file_csv']['error'] !== UPLOAD_ERR_OK) {
            $_SESSION['error'] = "File gagal diunggah. Pilih file CSV lalu coba lagi.";
            header($kembali); exit;
        }
        $f = $_FILES['file_csv'];
        if (strtolower(pathinfo($f['name'], PATHINFO_EXTENSION)) !== 'csv' || $f['size'] > 2 * 1024 * 1024) {
            $_SESSION['error'] = "File harus berformat .csv dengan ukuran maksimal 2 MB.";
            header($kembali); exit;
        }

        $fh = fopen($f['tmp_name'], 'r');
        $barisPertama = fgets($fh);
        if ($barisPertama === false) {
            fclose($fh);
            $_SESSION['error'] = "File CSV kosong.";
            header($kembali); exit;
        }
        $barisPertama = preg_replace('/^\xEF\xBB\xBF/', '', $barisPertama);
        $pemisah = substr_count($barisPertama, ';') >= substr_count($barisPertama, ',') ? ';' : ',';
        rewind($fh);

        $header = fgetcsv($fh, 0, $pemisah, '"', '');
        $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string)$header[0]);
        $alias = ['judul_buku' => 'judul', 'lokasi' => 'lokasi_rak', 'rak' => 'lokasi_rak'];
        $peta = [];
        foreach ($header as $i => $h) {
            $h = strtolower(trim(str_replace([' ', '-'], '_', $this->bersihkanSel($h))));
            $h = $alias[$h] ?? $h;
            $peta[$h] = $i;
        }
        foreach (['judul', 'pengarang', 'penerbit', 'stok', 'lokasi_rak'] as $wajib) {
            if (!isset($peta[$wajib])) {
                fclose($fh);
                $_SESSION['error'] = "Kolom wajib '$wajib' tidak ada. Gunakan template CSV dari tombol Template.";
                header($kembali); exit;
            }
        }

        $rows = [];
        $galat = [];
        $baris = 1;
        while (($line = fgetcsv($fh, 0, $pemisah, '"', '')) !== false) {
            $baris++;
            if (count($rows) >= 5000) { $galat[] = "Dibatasi maksimal 5000 baris per impor."; break; }
            if (count(array_filter($line, function ($c) { return trim((string)$c) !== ''; })) === 0) continue;

            $ambil = function ($k) use ($peta, $line) {
                return isset($peta[$k], $line[$peta[$k]]) ? $this->bersihkanSel($line[$peta[$k]]) : '';
            };
            $r = [
                'judul'      => $ambil('judul'),
                'pengarang'  => $ambil('pengarang'),
                'penerbit'   => $ambil('penerbit'),
                'kategori'   => $ambil('kategori') ?: 'Umum',
                'stok'       => $ambil('stok'),
                'lokasi_rak' => $ambil('lokasi_rak'),
            ];

            if ($r['judul'] === '' || $r['pengarang'] === '' || $r['penerbit'] === '' || $r['lokasi_rak'] === '') {
                $galat[] = "Baris $baris: judul, pengarang, penerbit, dan lokasi rak wajib diisi.";
            } elseif (!ctype_digit($r['stok'])) {
                $galat[] = "Baris $baris: stok harus berupa angka 0 atau lebih.";
            } elseif (mb_strlen($r['judul']) > 150 || mb_strlen($r['pengarang']) > 100 || mb_strlen($r['penerbit']) > 100
                      || mb_strlen($r['kategori']) > 50 || mb_strlen($r['lokasi_rak']) > 30) {
                $galat[] = "Baris $baris: ada isian yang terlalu panjang.";
            } else {
                $r['stok'] = (int)$r['stok'];
                $rows[] = $r;
            }
        }
        fclose($fh);

        $masuk = 0; $lewat = 0;
        if ($rows) {
            try {
                list($masuk, $lewat) = $this->model->importBatch($rows);
            } catch (Exception $e) {
                $_SESSION['error'] = "Impor dibatalkan karena terjadi kesalahan database. Tidak ada data yang tersimpan.";
                header($kembali); exit;
            }
        }

        $_SESSION['success'] = "Impor selesai: <b>$masuk</b> buku ditambahkan, <b>$lewat</b> dilewati (judul & pengarang sudah ada), <b>" . count($galat) . "</b> baris bermasalah.";
        if ($galat) {
            $_SESSION['error'] = implode('<br>', array_slice($galat, 0, 8)) . (count($galat) > 8 ? '<br>...dan ' . (count($galat) - 8) . ' lainnya.' : '');
        }
        header($kembali);
        exit;
    }
}
