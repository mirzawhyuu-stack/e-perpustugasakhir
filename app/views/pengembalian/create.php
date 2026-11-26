<?php require_once __DIR__ . '/../layout/sidebar.php'; ?>
<h1>✅ Proses Pengembalian & Cek Kondisi Buku</h1>
<div class="card form-card">
    <p><b>Peminjam:</b> <?= htmlspecialchars($pinjam['nama_lengkap']) ?> (<?= htmlspecialchars($pinjam['nomor_induk']) ?>)</p>
    <p><b>Buku:</b> <?= htmlspecialchars($pinjam['judul']) ?></p>
    <p><b>Rencana Kembali:</b> <?= $pinjam['tgl_kembali'] ?> | <b>Tarif Denda Telat:</b> <?= rupiah($pengaturan['denda_per_hari']) ?>/hari</p>
    <hr>
    <form action="index.php?page=pengembalian_store" method="POST">
        <input type="hidden" name="id_pinjam" value="<?= $pinjam['id_pinjam'] ?>">

        <div class="form-group">
            <label>Tanggal Aktual Kembali</label>
            <input type="date" name="tgl_aktual" id="tgl_aktual" value="<?= date('Y-m-d') ?>" required>
        </div>

        <div class="form-group">
            <label>Cek Kondisi Fisik Buku</label>
            <select name="kondisi_buku" id="kondisi_buku" required>
                <option value="Baik">Baik (Stok kembali +1)</option>
                <option value="Rusak">Rusak (Stok kembali +1, denda kerusakan otomatis)</option>
                <option value="Hilang">Hilang (Stok tidak bertambah, denda ganti rugi otomatis)</option>
            </select>
        </div>

        <div class="auto-box" id="auto_telat"></div>

        <div class="form-group">
            <label>Denda Kerusakan / Ganti Rugi (Rp) <small>- terisi otomatis, bisa diubah petugas</small></label>
            <input type="number" name="denda_rusak" id="denda_rusak" value="0" min="0" required>
        </div>

        <div class="auto-box" id="auto_total"></div>

        <div class="form-group">
            <label>Status Pembayaran Denda (Jika Ada)</label>
            <select name="status_bayar">
                <option value="belum">Belum dibayar (siswa membayar sendiri lewat akunnya: tunai / e-wallet)</option>
                <option value="lunas">Sudah dibayar tunai langsung di meja petugas</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Selesaikan Pengembalian</button>
        <a href="index.php?page=peminjaman" class="btn btn-secondary">Batal</a>
    </form>
</div>

<script>
(function () {
    var tglRencana = new Date(<?= json_encode($pinjam['tgl_kembali']) ?> + 'T00:00:00');
    var tarif  = <?= (int)$pengaturan['denda_per_hari'] ?>;
    var dRusak = <?= (int)$pengaturan['denda_rusak'] ?>;
    var dHilang = <?= (int)$pengaturan['denda_hilang'] ?>;

    var elTgl = document.getElementById('tgl_aktual');
    var elKondisi = document.getElementById('kondisi_buku');
    var elRusak = document.getElementById('denda_rusak');
    var boxTelat = document.getElementById('auto_telat');
    var boxTotal = document.getElementById('auto_total');

    function rp(n) { return 'Rp ' + Number(n).toLocaleString('id-ID'); }

    function hitung() {
        var aktual = new Date(elTgl.value + 'T00:00:00');
        var hari = 0;
        if (!isNaN(aktual) && aktual > tglRencana) {
            hari = Math.round((aktual - tglRencana) / 86400000);
        }
        var dendaTelat = hari * tarif;
        boxTelat.innerHTML = hari > 0
            ? '⚠️ <b>Terlambat ' + hari + ' hari</b> terdeteksi otomatis. Denda keterlambatan: <b>' + rp(dendaTelat) + '</b>'
            : '✔️ Tidak terlambat. Denda keterlambatan: Rp 0';
        boxTelat.className = 'auto-box ' + (hari > 0 ? 'auto-warn' : 'auto-ok');

        var total = dendaTelat + (parseInt(elRusak.value) || 0);
        boxTotal.innerHTML = 'Total denda yang akan dicatat: <b>' + rp(total) + '</b>';
        boxTotal.className = 'auto-box ' + (total > 0 ? 'auto-warn' : 'auto-ok');
    }

    function isiDendaOtomatis() {
        var k = elKondisi.value;
        elRusak.value = k === 'Rusak' ? dRusak : (k === 'Hilang' ? dHilang : 0);
        hitung();
    }

    elTgl.addEventListener('input', hitung);
    elRusak.addEventListener('input', hitung);
    elKondisi.addEventListener('change', isiDendaOtomatis);
    isiDendaOtomatis();
})();
</script>
</main></div></body></html>
