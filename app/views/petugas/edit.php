<?php require_once __DIR__ . '/../layout/sidebar.php'; ?>
<h1>Edit Data Petugas</h1>
<div class="card form-card">
    <form action="index.php?page=petugas_update" method="POST">
        <input type="hidden" name="id_petugas" value="<?= $petugas['id_petugas'] ?>">
        <div class="form-group">
            <label>Nama Lengkap Petugas</label>
            <input type="text" name="nama_petugas" value="<?= htmlspecialchars($petugas['nama_petugas']) ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Update Petugas</button>
        <a href="index.php?page=petugas" class="btn btn-secondary">Batal</a>
    </form>
</div>
</main></div></body></html>
