<?php require_once __DIR__ . '/../layout/sidebar.php'; ?>
<?php $total = $denda['denda_telat'] + $denda['denda_rusak']; ?>
<h1><i class="bi bi-wallet2"></i> Bayar Denda</h1>
<div class="card form-card">
    <p><b>Buku:</b> <?= htmlspecialchars($denda['judul']) ?></p>
    <p><b>Rencana kembali:</b> <?= $denda['tgl_kembali'] ?> &nbsp;|&nbsp; <b>Dikembalikan:</b> <?= $denda['tgl_aktual'] ?></p>
    <table class="rincian">
        <tr><td>Denda keterlambatan</td><td class="text-right"><?= rupiah($denda['denda_telat']) ?></td></tr>
        <tr><td><?= $denda['kondisi_buku']==='Hilang' ? 'Ganti rugi (buku hilang)' : 'Denda kerusakan buku' ?></td><td class="text-right"><?= rupiah($denda['denda_rusak']) ?></td></tr>
        <tr><th>Total yang harus dibayar</th><th class="text-right"><?= rupiah($total) ?></th></tr>
    </table>
    <hr>

    <form action="index.php?page=denda_proses" method="POST" id="formBayar" enctype="multipart/form-data">
        <input type="hidden" name="id_kembali" value="<?= (int)$denda['id_kembali'] ?>">

        <div class="form-group">
            <label>Pilih Metode Pembayaran</label>
            <label class="radio-opt"><input type="radio" name="metode_bayar" value="tunai" checked> <i class="bi bi-cash-coin"></i> Tunai (Cash)</label>
            <label class="radio-opt"><input type="radio" name="metode_bayar" value="ewallet"> <i class="bi bi-phone"></i> E-Wallet</label>
        </div>

        <div id="boxEwallet" style="display:none;">
            <div class="form-group">
                <label>Jenis E-Wallet</label>
                <select name="ewallet_provider" id="ew_provider">
                    <option value="">-- Pilih e-wallet --</option>
                    <?php foreach (['DANA','OVO','GoPay','ShopeePay','LinkAja'] as $pv): ?>
                        <option value="<?= $pv ?>"><?= $pv ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Screenshot Bukti Transfer</label>
                <input type="file" name="bukti_pembayaran" id="bukti_pembayaran" accept="image/jpeg,image/png,image/webp">
                <small>Unggah screenshot hasil transfer (JPG, PNG, atau WEBP; maksimal 3 MB).</small>
            </div>
            <p class="text-muted"><small>Setelah screenshot berhasil diunggah, status pembayaran akan otomatis berubah menjadi LUNAS.</small></p>
        </div>

        <button type="submit" class="btn btn-success" onclick="return confirm('Kirim pembayaran denda sebesar <?= rupiah($total) ?>? Pastikan screenshot bukti transfer sudah benar.')"><i class="bi bi-check-circle"></i> Bayar <?= rupiah($total) ?></button>
        <a href="index.php?page=peminjaman" class="btn btn-secondary">Batal</a>
    </form>
</div>

<script>
(function () {
    var radios = document.querySelectorAll('input[name="metode_bayar"]');
    var box = document.getElementById('boxEwallet');
    var fields = [document.getElementById('ew_provider'), document.getElementById('bukti_pembayaran')];
    function toggle() {
        var ew = document.querySelector('input[name="metode_bayar"]:checked').value === 'ewallet';
        box.style.display = ew ? 'block' : 'none';
        fields.forEach(function (f) { f.required = ew; });
    }
    radios.forEach(function (r) { r.addEventListener('change', toggle); });
    toggle();
})();
</script>
</main></div></body></html>