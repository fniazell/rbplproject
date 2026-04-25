<?php
require_once 'includes/config.php';
requireRole('gudang');
require_once 'includes/header.php';

$db = getDB();
$r = $db->query("SELECT COUNT(*) as c FROM pemeriksaan_fisik"); $total = $r->fetch_assoc()['c'];
$r = $db->query("SELECT COUNT(*) as c FROM pemeriksaan_fisik WHERE status_beacukai = 'Approved' AND konfirmasi_gudang = 0"); $perlu = $r->fetch_assoc()['c'];
$r = $db->query("SELECT COUNT(*) as c FROM pemeriksaan_fisik WHERE konfirmasi_gudang = 1"); $selesai = $r->fetch_assoc()['c'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Gudang — Sistem Logistik</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="layout">
    <?php include 'includes/sidebar.php'; ?>
    <main class="main-content">
        <div class="page-header">
            <h1 class="page-title">Dashboard Gudang</h1>
            <p class="page-subtitle">Kelola pemeriksaan fisik kontainer — <?= date('d F Y') ?></p>
        </div>
        <div class="stats-grid">
            <div class="stat-card"><div class="stat-label">Total Transaksi</div><div class="stat-value"><?= $total ?></div></div>
            <div class="stat-card"><div class="stat-label">Perlu Tindakan</div><div class="stat-value" style="color:var(--warning)"><?= $perlu ?></div></div>
            <div class="stat-card"><div class="stat-label">Selesai</div><div class="stat-value" style="color:var(--success)"><?= $selesai ?></div></div>
        </div>
        <div class="card">
            <div class="card-header"><span class="card-title">Ringkasan Aktivitas Terbaru</span></div>
            <div class="card-body">
                <p style="color:var(--text-muted);font-size:13px;">Tabel ringkasan status terbaru sesuai peran Anda. <a href="gudang_pemeriksaan.php" class="btn btn-primary btn-sm" style="margin-left:8px;">Lihat Pemeriksaan</a></p>
            </div>
        </div>
    </main>
</div>
<script src="js/main.js"></script>
</body>
</html>
