<?php
function rupiah($n) {
    return 'Rp ' . number_format((int)$n, 0, ',', '.');
}

// Hitung keterlambatan BERJALAN untuk buku yang belum dikembalikan.
function hitungTelatBerjalan($tgl_kembali, $tarif) {
    $hari = 0;
    $today = new DateTime('today');
    $rencana = new DateTime($tgl_kembali);
    if ($today > $rencana) {
        $hari = $rencana->diff($today)->days;
    }
    return ['hari' => $hari, 'denda' => $hari * (int)$tarif];
}

// Status peminjaman: otomatis mengenali terlambat, rusak, ganti rugi.
function statusPinjam($row, $tarif) {
    $status  = $row['status'];
    $kondisi = $row['kondisi_buku'] ?? null;

    if ($status === 'diajukan') return ['label' => 'DIAJUKAN', 'badge' => 'badge-warning', 'telat' => null];
    if ($status === 'ditolak')  return ['label' => 'DITOLAK',  'badge' => 'badge-danger',  'telat' => null];

    if ($status === 'dipinjam') {
        $telat = hitungTelatBerjalan($row['tgl_kembali'], $tarif);
        if ($telat['hari'] > 0) {
            return ['label' => 'TERLAMBAT', 'badge' => 'badge-danger', 'telat' => $telat];
        }
        return ['label' => 'DIPINJAM', 'badge' => 'badge-primary', 'telat' => null];
    }

    // status = kembali
    if ($kondisi === 'Hilang') return ['label' => 'GANTI RUGI', 'badge' => 'badge-danger',  'telat' => null];
    if ($kondisi === 'Rusak')  return ['label' => 'RUSAK',      'badge' => 'badge-warning', 'telat' => null];
    return ['label' => 'KEMBALI', 'badge' => 'badge-success', 'telat' => null];
}

function labelMetodeBayar($row) {
    if (empty($row['metode_bayar'])) return '-';
    if ($row['metode_bayar'] === 'tunai') return 'Tunai';
    $nomor = $row['ewallet_nomor'] ?? '';
    $mask  = strlen($nomor) > 4 ? str_repeat('•', strlen($nomor) - 4) . substr($nomor, -4) : $nomor;
    return 'E-Wallet ' . ($row['ewallet_provider'] ?? '') . ' ' . $mask;
}

// ===== PAGINASI =====

// Memotong data sesuai halaman (?hal=2). Mengembalikan data halaman ini + info untuk tampilan.
function paginate(array $items, $perPage = 5) {
    $total = count($items);
    $pages = max(1, (int)ceil($total / $perPage));
    $page  = min(max(1, (int)($_GET['hal'] ?? 1)), $pages);
    $offset = ($page - 1) * $perPage;
    return [
        'items'   => array_slice($items, $offset, $perPage),
        'total'   => $total,
        'page'    => $page,
        'pages'   => $pages,
        'perPage' => $perPage,
        'offset'  => $offset,
    ];
}

// URL halaman tertentu; parameter lain (page, search, dari, sampai, dll) dipertahankan.
function urlHalaman($n) {
    $q = $_GET;
    $q['hal'] = $n;
    return htmlspecialchars('index.php?' . http_build_query($q));
}

function renderPagination($pg) {
    if ($pg['total'] === 0) return '';

    $awal  = $pg['offset'] + 1;
    $akhir = min($pg['offset'] + $pg['perPage'], $pg['total']);
    $html  = '<div class="pagination-wrap no-print">';
    $html .= '<span class="pagination-info">Menampilkan ' . $awal . '-' . $akhir . ' dari ' . $pg['total'] . ' data</span>';

    if ($pg['pages'] > 1) {
        $cur = $pg['page'];
        $last = $pg['pages'];

        // Nomor yang ditampilkan: pertama, terakhir, dan 2 di kiri/kanan halaman aktif
        $nomor = [1, $last];
        for ($i = $cur - 2; $i <= $cur + 2; $i++) {
            if ($i >= 1 && $i <= $last) $nomor[] = $i;
        }
        $nomor = array_values(array_unique($nomor));
        sort($nomor);

        $html .= '<ul class="pagination">';
        $html .= $cur > 1
            ? '<li><a href="' . urlHalaman($cur - 1) . '">&laquo; Sebelumnya</a></li>'
            : '<li class="disabled"><span>&laquo; Sebelumnya</span></li>';

        $prev = 0;
        foreach ($nomor as $n) {
            if ($prev && $n - $prev > 1) $html .= '<li class="disabled"><span>&hellip;</span></li>';
            $html .= $n === $cur
                ? '<li class="active"><span>' . $n . '</span></li>'
                : '<li><a href="' . urlHalaman($n) . '">' . $n . '</a></li>';
            $prev = $n;
        }

        $html .= $cur < $last
            ? '<li><a href="' . urlHalaman($cur + 1) . '">Berikutnya &raquo;</a></li>'
            : '<li class="disabled"><span>Berikutnya &raquo;</span></li>';
        $html .= '</ul>';
    }
    return $html . '</div>';
}