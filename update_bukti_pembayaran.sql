-- Jalankan sekali jika database lama sudah pernah dibuat.
ALTER TABLE pengembalian ADD COLUMN bukti_pembayaran VARCHAR(255) NULL AFTER ewallet_nama;
