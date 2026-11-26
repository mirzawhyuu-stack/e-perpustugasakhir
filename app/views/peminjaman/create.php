<?php require_once __DIR__ . '/../layout/sidebar.php'; ?>
<h1>+ Form Peminjaman Buku</h1>
<div class="card form-card">
    <form action="index.php?page=peminjaman_store" method="POST">
        <?php if ($_SESSION['user']['role'] !== 'anggota'): ?>
        <div class="form-group">
            <label>Pilih Anggota</label>
            <select name="id_anggota" required>
                <option value="">-- Pilih Anggota --</option>
                <?php foreach ($anggota as $a): ?>
                    <option value="<?= $a['id_anggota'] ?>"><?= htmlspecialchars($a['nama_lengkap']) ?> (<?= $a['nomor_induk'] ?>)</option>
                <?php endforeach; ?>
            </select>
        </div>
        <?php endif; ?>

        <div class="form-group">
            <label>Pilih Buku</label>
            <select name="id_buku" required>
                <option value="">-- Pilih Buku --</option>
                <?php $selectedBuku = $_GET['id_buku'] ?? ''; ?>
                <?php foreach ($buku as $b): ?>
                    <option value="<?= $b['id_buku'] ?>" <?= $selectedBuku == $b['id_buku'] ? 'selected' : '' ?> <?= $b['stok'] <= 0 ? 'disabled' : '' ?>>
                        <?= htmlspecialchars($b['judul']) ?> (Stok: <?= $b['stok'] ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Tanggal Pinjam</label>
            <input type="date" name="tgl_pinjam" value="<?= date('Y-m-d') ?>" required>
        </div>

        <div class="form-group">
            <label>Rencana Tanggal Kembali (Maks <?= $pengaturan['maks_hari_pinjam'] ?> hari)</label>
            <input type="date" name="tgl_kembali" value="<?= date('Y-m-d', strtotime('+' . $pengaturan['maks_hari_pinjam'] . ' days')) ?>" required>
        </div>

        <button type="submit" class="btn btn-primary">Ajukan Peminjaman</button>
        <a href="index.php?page=peminjaman" class="btn btn-secondary">Batal</a>
    </form>
</div>
</main></div></body></html>
