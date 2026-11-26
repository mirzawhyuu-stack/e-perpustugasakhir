<?php require_once __DIR__ . '/../layout/sidebar.php'; ?>
<div class="header-action">
    <h1> Data Petugas Perpustakaan</h1>
    <a href="index.php?page=petugas_create" class="btn btn-primary">+ Tambah Petugas</a>
</div>
<div class="card">
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Petugas</th>
                <th>Username Login</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no=1; foreach ($petugas as $row): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($row['nama_petugas']) ?></td>
                <td><code><?= htmlspecialchars($row['username']) ?></code></td>
                <td>
                    <a href="index.php?page=petugas_edit&id=<?= $row['id_petugas'] ?>" class="btn btn-sm btn-warning bi bi-pencil-square"></a>
                    <a href="index.php?page=petugas_delete&id=<?= $row['id_petugas'] ?>" class="btn btn-sm btn-danger bi bi-trash3-fill" onclick="return confirm('Hapus petugas beserta akunnya?')"></a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</main></div></body></html>
