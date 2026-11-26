CREATE DATABASE IF NOT EXISTS db_perpustakaan_neww;
USE db_perpustakaan_neww;

CREATE TABLE users (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'petugas', 'anggota') NOT NULL

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE anggota (
    id_anggota INT AUTO_INCREMENT PRIMARY KEY,
    nama_lengkap VARCHAR(100) NOT NULL,
    nomor_induk VARCHAR(30) NOT NULL UNIQUE,
    id_user INT NOT NULL,
    FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE CASCADE

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE petugas (
    id_petugas INT AUTO_INCREMENT PRIMARY KEY,
    nama_petugas VARCHAR(100) NOT NULL,
    id_user INT NOT NULL,
    FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE CASCADE

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE buku (
    id_buku INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(150) NOT NULL,
    pengarang VARCHAR(100) NOT NULL,
    penerbit VARCHAR(100) NOT NULL,
    kategori VARCHAR(50) DEFAULT 'Umum',
    stok INT NOT NULL DEFAULT 0,
    lokasi_rak VARCHAR(30) NOT NULL

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE pengaturan (
    id_pengaturan INT AUTO_INCREMENT PRIMARY KEY,
    denda_per_hari INT NOT NULL DEFAULT 2000,
    maks_hari_pinjam INT NOT NULL DEFAULT 7,
    denda_rusak INT NOT NULL DEFAULT 25000,
    denda_hilang INT NOT NULL DEFAULT 50000

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE peminjaman (
    id_pinjam INT AUTO_INCREMENT PRIMARY KEY,
    id_anggota INT NOT NULL,
    id_buku INT NOT NULL,
    id_petugas INT NULL,
    tgl_pinjam DATE NOT NULL,
    tgl_kembali DATE NOT NULL,
    status ENUM('diajukan', 'dipinjam', 'kembali', 'ditolak') NOT NULL DEFAULT 'diajukan',
    FOREIGN KEY (id_anggota) REFERENCES anggota(id_anggota) ON DELETE CASCADE,
    FOREIGN KEY (id_buku) REFERENCES buku(id_buku) ON DELETE CASCADE,
    FOREIGN KEY (id_petugas) REFERENCES petugas(id_petugas) ON DELETE SET NULL

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE pengembalian (
    id_kembali INT AUTO_INCREMENT PRIMARY KEY,
    id_pinjam INT NOT NULL,
    tgl_aktual DATE NOT NULL,
    kondisi_buku ENUM('Baik', 'Rusak', 'Hilang') NOT NULL DEFAULT 'Baik',
    denda_telat INT NOT NULL DEFAULT 0,
    denda_rusak INT NOT NULL DEFAULT 0,
    status_bayar ENUM('belum', 'lunas') NOT NULL DEFAULT 'belum',
    metode_bayar ENUM('tunai', 'ewallet') NULL,
    ewallet_provider VARCHAR(30) NULL,
    ewallet_nomor VARCHAR(20) NULL,
    ewallet_nama VARCHAR(100) NULL,
    bukti_pembayaran VARCHAR(255) NULL,
    tgl_bayar DATETIME NULL,
    FOREIGN KEY (id_pinjam) REFERENCES peminjaman(id_pinjam) ON DELETE CASCADE

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Data awal akun demo (password sesuai nilai pada setiap baris INSERT)
INSERT INTO pengaturan (denda_per_hari, maks_hari_pinjam, denda_rusak, denda_hilang) VALUES (2000, 7, 25000, 50000);

INSERT INTO users (id_user, username, password, role) VALUES
(1, 'admin', 'admin123', 'admin'),
(2, 'petugas1', 'petugas123', 'petugas'),
(3, 'siswa1', 'siswa123', 'anggota');
INSERT INTO petugas (id_petugas, nama_petugas, id_user) VALUES
(1, 'Budi Santoso, S.Pust', 2);

INSERT INTO anggota (id_anggota, nama_lengkap, nomor_induk, id_user) VALUES
(1, 'Ahmad Fauzi (XII RPL 1)', '20241001', 3);

INSERT INTO buku (judul, pengarang, penerbit, kategori, stok, lokasi_rak) VALUES
('Pemrograman Web PHP & MySQL', 'Abdul Kadir', 'Andi Publisher', 'Teknologi', 5, 'Rak A-01'),
('Laskar Pelangi', 'Andrea Hirata', 'Bentang Pustaka', 'Novel', 3, 'Rak B-02'),
('Bumi Manusia', 'Pramoedya Ananta Toer', 'Lentera Dipantara', 'Sastra', 4, 'Rak B-03'),
('Dasar-Dasar Basis Data', 'Fathansyah', 'Informatika', 'Teknologi', 6, 'Rak A-02'),
('Matematika Diskrit', 'Rinaldi Munir', 'Informatika', 'Sains', 2, 'Rak C-01');

