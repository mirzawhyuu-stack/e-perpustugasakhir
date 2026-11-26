<?php require_once __DIR__ . '/../layout/sidebar.php'; ?>
<h1>Edit Data Buku</h1>
<div class="card form-card">
    <form action="index.php?page=buku_update" method="POST">
        <input type="hidden" name="id_buku" value="<?= $buku['id_buku'] ?>">
        <div class="form-group">
            <label>Judul Buku</label>
            <input type="text" name="judul" value="<?= htmlspecialchars($buku['judul']) ?>" required>
        </div>
        <div class="form-group">
            <label>Pengarang</label>
            <input type="text" name="pengarang" value="<?= htmlspecialchars($buku['pengarang']) ?>" required>
        </div>
        <div class="form-group">
            <label>Penerbit</label>
            <input type="text" name="penerbit" value="<?= htmlspecialchars($buku['penerbit']) ?>" required>
        </div>
        <div class="form-group">
            <label>Kategori</label>
            <input type="text" name="kategori" value="<?= htmlspecialchars($buku['kategori']) ?>" required>
        </div>
        <div class="form-group">
            <label>Stok Tersedia</label>
            <input type="number" name="stok" min="0" value="<?= $buku['stok'] ?>" required>
        </div>
        <div class="form-group">
            <label>Lokasi Rak</label>
            <input type="text" name="lokasi_rak" value="<?= htmlspecialchars($buku['lokasi_rak']) ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Update Buku</button>
        <a href="index.php?page=buku" class="btn btn-secondary">Batal</a>
    </form>
</div>
</main></div></body></html>
