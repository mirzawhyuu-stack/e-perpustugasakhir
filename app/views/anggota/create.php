<?php require_once __DIR__ . '/../layout/sidebar.php'; ?>
<h1>+ Tambah Anggota Baru</h1>
<div class="card form-card">
    <form action="index.php?page=anggota_store" method="POST">
        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama_lengkap" required>
        </div>
        <div class="form-group">
            <label>Nomor Induk (NIS / NIP)</label>
            <input type="text" name="nomor_induk" required>
        </div>
        <div class="form-group">
            <label>Username Login</label>
            <input type="text" name="username" required>
        </div>
        <div class="form-group">
            <label>Password Login</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit" class="btn btn-primary">Simpan Anggota</button>
        <a href="index.php?page=anggota" class="btn btn-secondary">Batal</a>
    </form>
</div>
</main></div></body></html>
