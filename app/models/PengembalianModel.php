<?php
require_once __DIR__ . '/../config/Database.php';

class PengembalianModel {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function getAll() {
        $sql = "SELECT k.*, p.tgl_pinjam, p.tgl_kembali, a.nama_lengkap, a.nomor_induk, b.judul
                FROM pengembalian k
                JOIN peminjaman p ON k.id_pinjam = p.id_pinjam
                JOIN anggota a ON p.id_anggota = a.id_anggota
                JOIN buku b ON p.id_buku = b.id_buku
                ORDER BY k.id_kembali DESC";
        return $this->conn->query($sql)->fetchAll();
    }

    // Satu data pengembalian + pemilik (id_anggota) untuk cek hak akses saat bayar denda
    public function getById($id_kembali) {
        $sql = "SELECT k.*, p.tgl_pinjam, p.tgl_kembali, p.id_anggota, b.judul
                FROM pengembalian k
                JOIN peminjaman p ON k.id_pinjam = p.id_pinjam
                JOIN buku b ON p.id_buku = b.id_buku
                WHERE k.id_kembali = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $id_kembali]);
        return $stmt->fetch();
    }

    public function getPengaturan() {
        $stmt = $this->conn->query("SELECT * FROM pengaturan LIMIT 1");
        return $stmt->fetch();
    }

    public function updatePengaturan($denda_per_hari, $maks_hari_pinjam, $denda_rusak, $denda_hilang) {
        $stmt = $this->conn->prepare("UPDATE pengaturan SET denda_per_hari = :denda, maks_hari_pinjam = :maks, denda_rusak = :rusak, denda_hilang = :hilang WHERE id_pengaturan = 1");
        return $stmt->execute(['denda' => $denda_per_hari, 'maks' => $maks_hari_pinjam, 'rusak' => $denda_rusak, 'hilang' => $denda_hilang]);
    }

    public function create($data) {
        $sql = "INSERT INTO pengembalian (id_pinjam, tgl_aktual, kondisi_buku, denda_telat, denda_rusak, status_bayar, metode_bayar, tgl_bayar)
                VALUES (:id_pinjam, :tgl_aktual, :kondisi_buku, :denda_telat, :denda_rusak, :status_bayar, :metode_bayar, :tgl_bayar)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($data);
    }

    // Dilunasi manual oleh admin/petugas (pembayaran tunai di meja petugas)
    public function lunasiDenda($id_kembali) {
        $stmt = $this->conn->prepare("UPDATE pengembalian SET status_bayar = 'lunas', metode_bayar = 'tunai', tgl_bayar = :tgl
                                      WHERE id_kembali = :id AND status_bayar = 'belum'");
        return $stmt->execute(['tgl' => date('Y-m-d H:i:s'), 'id' => $id_kembali]);
    }

    // Dibayar sendiri oleh siswa. Mengembalikan true hanya jika memang berubah dari 'belum' ke 'lunas'
    // (mencegah bayar dua kali).
    public function bayarDenda($id_kembali, $metode, $provider = null, $nomor = null, $nama = null, $bukti = null) {
        $sql = "UPDATE pengembalian
                SET status_bayar = 'lunas', metode_bayar = :metode,
                    ewallet_provider = :provider, ewallet_nomor = :nomor, ewallet_nama = :nama,
                    bukti_pembayaran = :bukti, tgl_bayar = :tgl
                WHERE id_kembali = :id AND status_bayar = 'belum'";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            'metode' => $metode, 'provider' => $provider, 'nomor' => $nomor, 'nama' => $nama, 'bukti' => $bukti,
            'tgl' => date('Y-m-d H:i:s'), 'id' => $id_kembali
        ]);
        return $stmt->rowCount() > 0;
    }

    // Data untuk laporan cetak, difilter berdasarkan tanggal pinjam
    public function getLaporan($dari, $sampai) {
        $sql = "SELECT p.id_pinjam, p.tgl_pinjam, p.tgl_kembali, p.status,
                       a.nama_lengkap, a.nomor_induk, b.judul,
                       k.tgl_aktual, k.kondisi_buku, k.denda_telat, k.denda_rusak, k.status_bayar, k.metode_bayar
                FROM peminjaman p
                JOIN anggota a ON p.id_anggota = a.id_anggota
                JOIN buku b ON p.id_buku = b.id_buku
                LEFT JOIN pengembalian k ON k.id_pinjam = p.id_pinjam
                WHERE p.status IN ('dipinjam', 'kembali') AND p.tgl_pinjam BETWEEN :dari AND :sampai
                ORDER BY p.tgl_pinjam DESC, p.id_pinjam DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['dari' => $dari, 'sampai' => $sampai]);
        return $stmt->fetchAll();
    }
}
