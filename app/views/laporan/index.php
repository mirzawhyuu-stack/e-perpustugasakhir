<?php require_once __DIR__ . '/../layout/sidebar.php'; ?>

<div class="header-action no-print">
    <h1> Laporan Perpustakaan</h1>
    <button type="button" class="btn btn-primary" onclick="window.print()"><i class="bi bi-printer"></i> Cetak Laporan</button>
</div>

<!-- Filter periode -->
<div class="card no-print">
    <form method="GET" action="index.php" class="filter-form">
        <input type="hidden" name="page" value="laporan">
        <div class="form-group">
            <label>Dari Tanggal</label>
            <input type="date" name="dari" value="<?= htmlspecialchars($dari) ?>">
        </div>
        <div class="form-group">
            <label>Sampai Tanggal</label>
            <input type="date" name="sampai" value="<?= htmlspecialchars($sampai) ?>">
        </div>
        <button type="submit" class="btn btn-secondary"><i class="bi bi-funnel"></i> Tampilkan</button>
    </form>
</div>

<!-- Kop surat (hanya tampil saat dicetak) -->
<div class="print-only kop">
    <h2>LAPORAN PEMINJAMAN, PENGEMBALIAN & DENDA</h2>
    <p>Sistem Informasi Perpustakaan (E-Perpus)</p>
    <p>Periode: <?= date('d/m/Y', strtotime($dari)) ?> s/d <?= date('d/m/Y', strtotime($sampai)) ?> &nbsp;|&nbsp; Dicetak: <?= date('d/m/Y H:i') ?></p>
</div>

<!-- Ringkasan -->
<div class="cards-grid">
    <div class="card stat-card"><h3>Total Transaksi</h3><p class="stat-num"><?= $ringkasan['total'] ?></p></div>
    <div class="card stat-card"><h3>Masih Dipinjam</h3><p class="stat-num"><?= $ringkasan['dipinjam'] ?></p></div>
    <div class="card stat-card"><h3>Sudah Kembali</h3><p class="stat-num"><?= $ringkasan['kembali'] ?></p></div>
    <div class="card stat-card"><h3>Terlambat</h3><p class="stat-num"><?= $ringkasan['terlambat'] ?></p></div>
    <div class="card stat-card"><h3>Buku Rusak / Hilang</h3><p class="stat-num"><?= $ringkasan['rusak'] ?> / <?= $ringkasan['hilang'] ?></p></div>
    <div class="card stat-card"><h3>Total Denda</h3><p class="stat-num"><?= rupiah($ringkasan['denda_total']) ?></p>
        <small>Lunas <?= rupiah($ringkasan['denda_lunas']) ?> · Belum <?= rupiah($ringkasan['denda_belum']) ?></small></div>
</div>

<!-- Rincian transaksi -->
<div class="card">
    <h3>Rincian Transaksi</h3>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Peminjam</th>
                <th>Judul Buku</th>
                <th>Tgl Pinjam</th>
                <th>Rencana Kembali</th>
                <th>Tgl Kembali</th>
                <th>Status</th>
                <th>Denda</th>
                <th>Pembayaran</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!$transaksi): ?>
                <tr><td colspan="9" class="text-muted">Tidak ada transaksi pada periode ini.</td></tr>
            <?php endif; ?>
            <?php $no=1; foreach ($transaksi as $t): ?>
            <?php $st = statusPinjam($t, (int)$pengaturan['denda_per_hari']); $denda = (int)$t['denda_telat'] + (int)$t['denda_rusak']; ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($t['nama_lengkap']) ?><br><small><?= htmlspecialchars($t['nomor_induk']) ?></small></td>
                <td><?= htmlspecialchars($t['judul']) ?></td>
                <td><?= $t['tgl_pinjam'] ?></td>
                <td><?= $t['tgl_kembali'] ?></td>
                <td><?= $t['tgl_aktual'] ?? '-' ?></td>
                <td><span class="badge <?= $st['badge'] ?>"><?= $st['label'] ?></span></td>
                <td><?= $denda > 0 ? rupiah($denda) : '-' ?></td>
                <td>
                    <?php if ($denda > 0): ?>
                        <?= strtoupper($t['status_bayar']) ?><?= $t['metode_bayar'] ? ' (' . ($t['metode_bayar']==='ewallet' ? 'E-Wallet' : 'Tunai') . ')' : '' ?>
                    <?php else: ?>-<?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Buku populer -->
<div class="card">
    <h3>📈 Peringkat Buku Paling Populer</h3>
    <?php
    $maxPinjam = 1;
    foreach ($popularBooks as $pb) {
        if ($pb['total_pinjam'] > $maxPinjam) $maxPinjam = $pb['total_pinjam'];
    }
    ?>
    <div class="chart-box">
        <?php foreach ($popularBooks as $pb): ?>
            <?php $persen = ($pb['total_pinjam'] / $maxPinjam) * 100; ?>
            <div class="bar-item">
                <div class="bar-label">
                    <span><?= htmlspecialchars($pb['judul']) ?></span>
                    <b><?= $pb['total_pinjam'] ?>x</b>
                </div>
                <div class="bar-track">
                    <div class="bar-fill" style="width: <?= max($persen, 5) ?>%;"></div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="print-only ttd">
    <div>
        <p>Mengetahui,</p>
        <p>Kepala Perpustakaan</p>
        <br><br><br>
        <p>( ______________________ )</p>
    </div>
</div>

<!-- Pengaturan aturan (tidak ikut tercetak) -->
<div class="card no-print">
    <h3>⚙️ Pengaturan Aturan Perpustakaan</h3>
    <form action="index.php?page=laporan_aturan" method="POST" class="form-card">
        <div class="form-group">
            <label>Denda Keterlambatan / Hari (Rp)</label>
            <input type="number" name="denda_per_hari" min="0" value="<?= $pengaturan['denda_per_hari'] ?>" required>
        </div>
        <div class="form-group">
            <label>Denda Buku Rusak (Rp)</label>
            <input type="number" name="denda_rusak" min="0" value="<?= $pengaturan['denda_rusak'] ?>" required>
        </div>
        <div class="form-group">
            <label>Denda Buku Hilang / Ganti Rugi (Rp)</label>
            <input type="number" name="denda_hilang" min="0" value="<?= $pengaturan['denda_hilang'] ?>" required>
        </div>
        <div class="form-group">
            <label>Maksimal Lama Peminjaman (Hari)</label>
            <input type="number" name="maks_hari_pinjam" min="1" value="<?= $pengaturan['maks_hari_pinjam'] ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Simpan Aturan</button>
    </form>
</div>
</main></div></body></html>
