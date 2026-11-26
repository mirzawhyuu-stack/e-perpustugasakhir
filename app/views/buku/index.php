<?php require_once __DIR__ . '/../layout/sidebar.php'; ?>
<link rel="stylesheet" href="public/css/style.css">
<?php $role = $_SESSION['user']['role']; ?>
<div class="header-action">
    <h1> Katalog Buku</h1>
    <?php if ($role === 'admin'): ?>
        <a href="index.php?page=buku_create" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Buku</a>
    <?php endif; ?>
</div>

<div class="card">
    <?php if ($role !== 'anggota'): ?>
    <div class="toolbar">
        <a href="index.php?page=buku_export&search=<?= urlencode($_GET['search'] ?? '') ?>" class="btn btn-success"><i class="bi bi-file-earmark-arrow-down"></i> Ekspor CSV</a>
        <?php if ($role === 'admin'): ?>
            <a href="index.php?page=buku_template" class="btn btn-secondary"><i class="bi bi-file-earmark-text"></i> Template</a>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <?php if ($role === 'admin'): ?>
    <form action="index.php?page=buku_import" method="POST" enctype="multipart/form-data" class="import-form">
        <i class="bi bi-file-earmark-arrow-up"></i>
        <b>Impor buku:</b>
        <input type="file" name="file_csv" accept=".csv" required>
        <button type="submit" class="btn btn-sm btn-primary">Impor</button>
        <small>Format CSV (lihat Template). Buku yang sudah ada dilewati.</small>
    </form>
    <?php endif; ?>

    <form method="GET" action="index.php" class="search-form">
        <input type="hidden" name="page" value="buku">
        <input type="text" name="search" placeholder="Cari judul, pengarang, atau kategori..." value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
        <button type="submit" class="btn btn-secondary"><i class="bi bi-search"></i> Cari</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Pengarang</th>
                <th>Penerbit</th>
                <th>Kategori</th>
                <th>Lokasi Rak</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = $pg['offset'] + 1; foreach ($buku as $row): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><b><?= htmlspecialchars($row['judul']) ?></b></td>
                <td><?= htmlspecialchars($row['pengarang']) ?></td>
                <td><?= htmlspecialchars($row['penerbit']) ?></td>
                <td><?= htmlspecialchars($row['kategori']) ?></td>
                <td><?= htmlspecialchars($row['lokasi_rak']) ?></td>
                <td><span class="badge <?= $row['stok']>0?'badge-success':'badge-danger' ?>"><?= $row['stok'] ?></span></td>
                <td>
                    <?php if ($role === 'admin'): ?>
                        <a href="index.php?page=buku_edit&id=<?= $row['id_buku'] ?>" class="btn btn-icon btn-warning" title="Edit"><i class="bi bi-pencil-square"></i></a>
                        <a href="index.php?page=buku_delete&id=<?= $row['id_buku'] ?>" class="btn btn-icon btn-danger" title="Hapus" onclick="return confirm('Hapus buku ini?')"><i class="bi bi-trash3-fill"></i></a>
                    <?php elseif ($role === 'anggota' && $row['stok'] > 0): ?>
                        <a href="index.php?page=peminjaman_create&id_buku=<?= $row['id_buku'] ?>" class="btn btn-sm btn-primary">Ajukan Pinjam</a>
                    <?php else: ?>
                        <span class="text-muted">-</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
     <?= renderPagination($pg) ?>
</div>
</main></div></body></html>
