<?php require_once __DIR__ . '/../layout/sidebar.php'; ?>
<h1>Edit Data Anggota</h1>
<div class="card form-card">
    <form action="index.php?page=anggota_update" method="POST">
        <input type="hidden" name="id_anggota" value="<?= $anggota['id_anggota'] ?>">
        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama_lengkap" value="<?= htmlspecialchars($anggota['nama_lengkap']) ?>" required>
        </div>
        <div class="form-group">
            <label>Nomor Induk (NIS / NIP)</label>
            <input type="text" name="nomor_induk" value="<?= htmlspecialchars($anggota['nomor_induk']) ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Update Anggota</button>
        <a href="index.php?page=anggota" class="btn btn-secondary">Batal</a>
    </form>
</div>
</main></div></body></html>
