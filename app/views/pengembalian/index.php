<?php require_once __DIR__ . '/../layout/sidebar.php'; ?>
<h1> Riwayat Pengembalian & Manajemen Denda</h1>
<div class="card">
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Peminjam</th>
                <th>Judul Buku</th>
                <th>Rencana Kembali</th>
                <th>Tgl Aktual</th>
                <th>Kondisi</th>
                <th>Denda Telat</th>
                <th>Denda Rusak / Ganti Rugi</th>
                <th>Total Denda</th>
                <th>Status Bayar</th>
                <th>Metode Bayar</th>
                <th>Bukti Transfer</th>
              
            </tr>
        </thead>
        <tbody>
            <?php $no=1; foreach ($pengembalian as $row): ?>
            <?php $total = $row['denda_telat'] + $row['denda_rusak']; ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                <td><?= htmlspecialchars($row['judul']) ?></td>
                <td><?= $row['tgl_kembali'] ?></td>
                <td><?= $row['tgl_aktual'] ?></td>
                <td>
                    <?php
                    $kb = ['Baik' => 'badge-success', 'Rusak' => 'badge-warning', 'Hilang' => 'badge-danger'][$row['kondisi_buku']] ?? 'badge-primary';
                    $kl = $row['kondisi_buku'] === 'Hilang' ? 'Ganti' : strtoupper($row['kondisi_buku']);
                    ?>
                    <span class="badge <?= $kb ?>"><?= $kl ?></span>
                </td>
                <td><?= rupiah($row['denda_telat']) ?></td>
                <td><?= rupiah($row['denda_rusak']) ?></td>
                <td><b><?= rupiah($total) ?></b></td>
                <td>
                    <span class="badge <?= $row['status_bayar']=='lunas'?'badge-success':'badge-danger' ?>">
                        <?= strtoupper($row['status_bayar']) ?>
                    </span>
                </td>
                <td>
                    <?php if ($total > 0 && $row['status_bayar'] === 'lunas'): ?>
                        <?= htmlspecialchars(labelMetodeBayar($row)) ?>
                        <?php if (($row['metode_bayar'] ?? '') === 'ewallet'): ?>
                            <br><small>a.n. <?= htmlspecialchars($row['ewallet_nama']) ?></small>
                        <?php endif; ?>
                        <?php if (!empty($row['tgl_bayar'])): ?><br><small><?= $row['tgl_bayar'] ?></small><?php endif; ?>
                    <?php else: ?>
                        <span class="text-muted">-</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if (!empty($row['bukti_pembayaran'])): ?>
                        <a href="<?= htmlspecialchars($row['bukti_pembayaran']) ?>" target="_blank" rel="noopener">Lihat Screenshot</a>
                    <?php else: ?>
                        <span class="text-muted">-</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</main></div></body></html>
