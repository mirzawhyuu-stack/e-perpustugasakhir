<?php require_once __DIR__ . '/../layout/sidebar.php'; ?>
<?php $isAnggota = $_SESSION['user']['role'] === 'anggota'; $tarif = (int)$pengaturan['denda_per_hari']; ?>
<div class="header-action">
    <h1> Sirkulasi & Riwayat Peminjaman</h1>
    <a href="index.php?page=peminjaman_create" class="btn btn-primary">+ Ajukan Peminjaman</a>
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>No</th>
                <?php if (!$isAnggota): ?>
                    <th>Peminjam</th>
                <?php endif; ?>
                <th>Judul Buku</th>
                <th>Tgl Pinjam</th>
                <th>Rencana Kembali</th>
                <th>Status</th>
                <th>Denda</th>
                <th>Petugas</th>
                <?php if (!$isAnggota): ?>
                    <th>Aksi Validasi</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php $no=1; foreach ($peminjaman as $row): ?>
            <?php $st = statusPinjam($row, $tarif); ?>
            <tr>
                <td><?= $no++ ?></td>
                <?php if (!$isAnggota): ?>
                    <td><?= htmlspecialchars($row['nama_lengkap']) ?><br><small><?= htmlspecialchars($row['nomor_induk']) ?></small></td>
                <?php endif; ?>
                <td><b><?= htmlspecialchars($row['judul']) ?></b></td>
                <td><?= $row['tgl_pinjam'] ?></td>
                <td><?= $row['tgl_kembali'] ?></td>
                <td><span class="badge <?= $st['badge'] ?>"><?= $st['label'] ?></span></td>
                <td>
                    <?php if ($st['telat']): ?>
                        <b class="text-danger"><?= rupiah($st['telat']['denda']) ?></b><br>
                        <small>Telat <?= $st['telat']['hari'] ?> hari (denda berjalan)</small>
                    <?php elseif (!empty($row['id_kembali']) && ($row['denda_telat'] + $row['denda_rusak']) > 0): ?>
                        <?php $total = $row['denda_telat'] + $row['denda_rusak']; ?>
                        <b><?= rupiah($total) ?></b>
                        <span class="badge <?= $row['status_bayar']==='lunas' ? 'badge-success' : 'badge-danger' ?>"><?= strtoupper($row['status_bayar']) ?></span><br>
                        <small>
                            <?php if ($row['denda_telat'] > 0): ?>Telat <?= rupiah($row['denda_telat']) ?><?php endif; ?>
                            <?php if ($row['denda_telat'] > 0 && $row['denda_rusak'] > 0): ?> + <?php endif; ?>
                            <?php if ($row['denda_rusak'] > 0): ?><?= $row['kondisi_buku']==='Hilang' ? 'Ganti' : 'Rusak' ?> <?= rupiah($row['denda_rusak']) ?><?php endif; ?>
                        </small>
                        <?php if ($isAnggota && $row['status_bayar'] === 'belum'): ?>
                            <br><a href="index.php?page=denda_bayar&id=<?= $row['id_kembali'] ?>" class="btn btn-sm btn-success"><i class="bi bi-wallet2"></i> Bayar Denda</a>
                        <?php endif; ?>
                    <?php else: ?>
                        <span class="text-muted">-</span>
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($row['nama_petugas'] ?? '-') ?></td>
                <?php if (!$isAnggota): ?>
                <td>
                    <?php if ($row['status'] === 'diajukan'): ?>
                        <a href="index.php?page=peminjaman_acc&id=<?= $row['id_pinjam'] ?>" class="btn btn-sm btn-success" onclick="return confirm('ACC peminjaman ini? Stok akan berkurang 1.')">ACC</a>
                        <a href="index.php?page=peminjaman_tolak&id=<?= $row['id_pinjam'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Tolak pengajuan ini?')">Tolak</a>
                    <?php elseif ($row['status'] === 'dipinjam'): ?>
                        <a href="index.php?page=pengembalian_form&id=<?= $row['id_pinjam'] ?>" class="btn btn-sm btn-primary">Proses Kembali</a>
                    <?php else: ?>
                        <span class="text-muted">Selesai</span>
                    <?php endif; ?>
                </td>
                <?php endif; ?>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</main></div></body></html>
