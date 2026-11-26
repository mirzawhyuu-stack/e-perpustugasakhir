<?php require_once __DIR__ . '/../layout/sidebar.php'; ?>
<h1>+ Tambah Data Buku</h1>
<div class="card form-card">
    <form action="index.php?page=buku_store" method="POST">
        <div class="form-group">
            <label>Judul Buku</label>
            <input type="text" name="judul" required>
        </div>
        <div class="form-group">
            <label>Pengarang</label>
            <input type="text" name="pengarang" required>
        </div>
        <div class="form-group">
            <label>Penerbit</label>
            <input type="text" name="penerbit" required>
        </div>
        <div class="form-group">
            <label>Kategori</label>
            <input type="text" name="kategori" required placeholder="Contoh: Teknologi, Novel, Sains">
        </div>
        <div class="form-group">
            <label>Stok Tersedia</label>
            <input type="number" name="stok" min="0" required>
        </div>
        <div class="form-group">
            <label>Lokasi Rak</label>
            <input type="text" name="lokasi_rak" required placeholder="Contoh: Rak A-01">
        </div>
        <button type="submit" class="btn btn-primary">Simpan Buku</button>
        <a href="index.php?page=buku" class="btn btn-secondary">Batal</a>
    </form>
</div>
</main></div></body></html>
