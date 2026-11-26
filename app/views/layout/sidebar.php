<?php require_once __DIR__ . '/../../helpers/helpers.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Perpustakaan</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/sidebar.css">
</head>
<body>
<div class="wrapper">
    <aside class="sidebar">
        <div class="sidebar-header">
            <h2>E-Perpus</h2>
            <p><?= htmlspecialchars($_SESSION['user']['nama']) ?> <br><span class="badge-role"><?= strtoupper($_SESSION['user']['role']) ?></span></p>
        </div>
        <ul class="sidebar-menu">
            <?php $p = $_GET['page'] ?? 'dashboard'; $role = $_SESSION['user']['role']; ?>
            <li><a href="index.php?page=dashboard" class="<?= $p=='dashboard'?'active':'' ?>"> Dashboard</a></li>
            <li><a href="index.php?page=buku" class="<?= $p=='buku'?'active':'' ?>"> Katalog Buku</a></li>
            
            <?php if ($role === 'admin'): ?>
                <li><a href="index.php?page=anggota" class="<?= $p=='anggota'?'active':'' ?>"> Data Anggota</a></li>
                <li><a href="index.php?page=petugas" class="<?= $p=='petugas'?'active':'' ?>"> Data Petugas</a></li>
            <?php endif; ?>

            <li><a href="index.php?page=peminjaman" class="<?= $p=='peminjaman'?'active':'' ?>"> Peminjaman</a></li>
            
            <?php if ($role === 'admin' || $role === 'petugas'): ?>
                <li><a href="index.php?page=pengembalian" class="<?= $p=='pengembalian'?'active':'' ?>"> Pengembalian & Denda</a></li>
            <?php endif; ?>

            <?php if ($role === 'admin'): ?>
                <li><a href="index.php?page=laporan" class="<?= $p=='laporan'?'active':'' ?>"> Laporan & Aturan</a></li>
            <?php endif; ?>

            <li><a href="index.php?page=logout" class="logout-btn"  onclick="return confirm('Yakin ingin keluar?')"> Logout</a></li>
        </ul>
    </aside>
    <main class="main-content">
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>
