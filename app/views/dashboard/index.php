<?php require_once __DIR__ . '/../layout/sidebar.php'; ?>
<h1>Dashboard Perpustakaan</h1>
<p>Selamat datang kembali, <b><?= htmlspecialchars($_SESSION['user']['nama']) ?></b>!</p>

<div class="cards-grid">
    <div class="card stat-card">
        <h3>Total Judul Buku</h3>
        <p class="stat-num"><?= $totalBuku ?></p>
    </div>
    <div class="card stat-card">
        <h3>Total Anggota</h3>
        <p class="stat-num"><?= $totalAnggota ?></p>
    </div>
    <div class="card stat-card">
        <h3>Tarif Denda / Hari</h3>
        <p class="stat-num">Rp <?= number_format($pengaturan['denda_per_hari'], 0, ',', '.') ?></p>
    </div>
    <?php if ($_SESSION['user']['role'] === 'anggota'): ?>
    <div class="card stat-card danger-border">
        <h3>Tanggungan Denda Anda</h3>
        <p class="stat-num text-danger">Rp <?= number_format($totalDendaAnggota, 0, ',', '.') ?></p>
        <?php if ($totalDendaAnggota > 0): ?>
            <a href="index.php?page=peminjaman" class="btn btn-sm btn-success"><i class="bi bi-wallet2"></i> Bayar Denda</a>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</div>

<div class="card">
    <h3> Buku Paling Populer</h3>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Judul Buku</th>
                <th>Pengarang</th>
                <th>Total Dipinjam</th>
            </tr>
        </thead>
        <tbody>
            <?php $no=1; foreach ($popularBooks as $b): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($b['judul']) ?></td>
                <td><?= htmlspecialchars($b['pengarang']) ?></td>
                <td><?= $b['total_pinjam'] ?> kali</td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

</div></main></div></body></html>
