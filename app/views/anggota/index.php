<?php require_once __DIR__ . '/../layout/sidebar.php'; ?>
<div class="header-action">
    <h1> Data Anggota (Siswa/Guru)</h1>
    <a href="index.php?page=anggota_create" class="btn btn-primary">+ Tambah Anggota</a>
</div>
<div class="card">
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Lengkap</th>
                <th>NIS / NIP</th>
                <th>Username Login</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no=1; foreach ($anggota as $row): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                <td><?= htmlspecialchars($row['nomor_induk']) ?></td>
                <td><code><?= htmlspecialchars($row['username']) ?></code></td>
                <td>
                    <a href="index.php?page=anggota_edit&id=<?= $row['id_anggota'] ?>" class="btn btn-sm btn-warning bi bi-pencil-square"></a>
                    <a href="index.php?page=anggota_delete&id=<?= $row['id_anggota'] ?>" class="btn btn-sm btn-danger bi bi-trash3-fill" onclick="return confirm('Hapus anggota beserta akunnya?')"></a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</main></div></body></html>
