<?php
require_once 'includes/config.php';
requireRole('beacukai');
require_once 'includes/header.php';

$db = getDB();
$r = $db->query("SELECT COUNT(*) as c FROM dokumen WHERE status_peb_pib IN ('Menunggu Persetujuan','Pending Jaringan')"); $perluTindakan = $r->fetch_assoc()['c'];
$r = $db->query("SELECT COUNT(*) as c FROM dokumen"); $total = $r->fetch_assoc()['c'];
$r = $db->query("SELECT COUNT(*) as c FROM beacukai_keputusan WHERE keputusan = 'Approved'"); $selesai = $r->fetch_assoc()['c'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Bea Cukai — Sistem Logistik</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="layout">
    <?php include 'includes/sidebar.php'; ?>
    <main class="main-content">
        <div class="page-header">
            <h1 class="page-title">Dashboard Beacukai</h1>
            <p class="page-subtitle">Kelola persetujuan pengajuan PEB/PIB — <?= date('d F Y') ?></p>
        </div>
        <div class="stats-grid">
            <div class="stat-card"><div class="stat-label">Total Transaksi</div><div class="stat-value"><?= $total ?></div></div>
            <div class="stat-card"><div class="stat-label">Perlu Tindakan</div><div class="stat-value" style="color:var(--warning)"><?= $perluTindakan ?></div></div>
            <div class="stat-card"><div class="stat-label">Selesai</div><div class="stat-value" style="color:var(--success)"><?= $selesai ?></div></div>
        </div>
        <div class="card">
            <div class="card-header"><span class="card-title">Ringkasan Aktivitas Terbaru</span></div>
            <div class="table-container">
                <?php $recent = $db->query("SELECT d.ref_id, u.nama_lengkap, u.perusahaan, d.status_peb_pib, d.tipe_kiriman FROM dokumen d JOIN users u ON d.customer_id = u.id ORDER BY d.updated_at DESC LIMIT 8"); ?>
                <table>
                    <thead><tr><th>Ref ID</th><th>Customer</th><th>Tipe</th><th>Status PEB/PIB</th><th>Aksi</th></tr></thead>
                    <tbody>
                        <?php while ($row = $recent->fetch_assoc()): ?>
                        <tr>
                            <td class="font-mono" style="font-size:12px"><?= htmlspecialchars($row['ref_id']) ?></td>
                            <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                            <td><span class="badge badge-info"><?= $row['tipe_kiriman'] ?></span></td>
                            <td><?php $p=$row['status_peb_pib']; $cls=['Approved'=>'badge-success','Menunggu Persetujuan'=>'badge-warning','Ditolak'=>'badge-danger','Belum Diajukan'=>'badge-muted'][$p]??'badge-info'; echo "<span class='badge $cls'>$p</span>"; ?></td>
                            <td><a href="beacukai_approval.php" class="btn btn-outline btn-sm">Proses</a></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>
<script src="js/main.js"></script>
</body>
</html>
