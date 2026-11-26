<?php require_once __DIR__ . '/../layout/sidebar.php'; ?>
<h1>+ Tambah Petugas Baru</h1>
<div class="card form-card">
    <form action="index.php?page=petugas_store" method="POST">
        <div class="form-group">
            <label>Nama Lengkap Petugas</label>
            <input type="text" name="nama_petugas" required>
        </div>
        <div class="form-group">
            <label>Username Login</label>
            <input type="text" name="username" required>
        </div>
        <div class="form-group">
            <label>Password Login</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit" class="btn btn-primary">Simpan Petugas</button>
        <a href="index.php?page=petugas" class="btn btn-secondary">Batal</a>
    </form>
</div>
</main></div></body></html>
