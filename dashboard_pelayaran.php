<?php
require_once 'includes/config.php';
requireRole('pelayaran');
require_once 'includes/header.php';

$db = getDB();
$uid = $_SESSION['user_id'];

$r = $db->query("SELECT COUNT(*) as c FROM manifest WHERE status = 'Terkirim'"); $manifestMenunggu = $r->fetch_assoc()['c'];
$r = $db->query("SELECT COUNT(*) as c FROM bill_of_lading WHERE DATE(created_at) = CURDATE()"); $blHariIni = $r->fetch_assoc()['c'];
$r = $db->query("SELECT COUNT(*) as c FROM manifest WHERE status IN ('Terkirim','Diterima')"); $totalAktif = $r->fetch_assoc()['c'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pelayaran — Sistem Logistik</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="layout">
    <?php include 'includes/sidebar.php'; ?>
    <main class="main-content">
        <div class="page-header">
            <h1 class="page-title">Dashboard Pelayaran</h1>
            <p class="page-subtitle">Kelola manifest dan penerbitan Bill of Lading — <?= date('d F Y') ?></p>
        </div>
        <div class="stats-grid">
            <div class="stat-card"><div class="stat-label">Manifest Menunggu Verifikasi</div><div class="stat-value" style="color:var(--warning)"><?= $manifestMenunggu ?></div></div>
            <div class="stat-card"><div class="stat-label">BL Final Terbit Hari Ini</div><div class="stat-value" style="color:var(--success)"><?= $blHariIni ?></div></div>
            <div class="stat-card"><div class="stat-label">Total Pengiriman Aktif</div><div class="stat-value"><?= $totalAktif ?></div></div>
        </div>
        <div class="card">
            <div class="card-header"><span class="card-title">Aktivitas Utama</span></div>
            <div class="card-body">
                <div class="quick-actions">
                    <a href="pelayaran_bl.php" class="btn btn-primary">📋 Terbitkan BL Final</a>
                    <a href="pelayaran_manifest.php" class="btn btn-secondary">📦 Lihat Daftar Manifest</a>
                </div>
            </div>
        </div>
    </main>
</div>
<script src="js/main.js"></script>
</body>
</html>
