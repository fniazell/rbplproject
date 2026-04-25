<?php
require_once 'includes/config.php';
requireRole('pelayaran');
require_once 'includes/header.php';

$db = getDB();
$data = $db->query("SELECT m.*, d.ref_id, d.tipe_kiriman, d.jenis_dokumen, u.nama_lengkap, u.perusahaan
    FROM manifest m 
    JOIN dokumen d ON m.dokumen_id = d.id
    JOIN users u ON d.customer_id = u.id
    ORDER BY m.submitted_at DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Manifest — Sistem Logistik</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="layout">
    <?php include 'includes/sidebar.php'; ?>
    <main class="main-content">
        <div class="page-header">
            <h1 class="page-title">Daftar Manifest</h1>
            <p class="page-subtitle">Semua manifest yang telah dikirimkan Forwarder</p>
        </div>
        <div class="card">
            <div class="card-header"><span class="card-title">Manifest Masuk</span></div>
            <div class="table-container">
                <table>
                    <thead>
                        <tr><th>Ref ID</th><th>Customer</th><th>Tipe</th><th>No. Kontainer</th><th>Segel</th><th>Jenis</th><th>Status</th><th>Tanggal</th></tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $data->fetch_assoc()): ?>
                        <tr>
                            <td class="font-mono" style="font-size:12px;font-weight:600"><?= htmlspecialchars($row['ref_id']) ?></td>
                            <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                            <td><span class="badge badge-info"><?= $row['tipe_kiriman'] ?></span></td>
                            <td class="font-mono" style="font-size:12px"><?= htmlspecialchars($row['no_kontainer'] ?? '-') ?></td>
                            <td style="font-size:12px"><?= htmlspecialchars($row['segel_kontainer'] ?? '-') ?></td>
                            <td style="font-size:12px"><?= htmlspecialchars($row['jenis_kontainer'] ?? '-') ?></td>
                            <td>
                                <?php $ms=$row['status'];
                                $cls=['Terkirim'=>'badge-success','Diterima'=>'badge-success','Ditolak'=>'badge-danger','Pending'=>'badge-pending'][$ms]??'badge-muted';
                                echo "<span class='badge $cls'>$ms</span>"; ?>
                            </td>
                            <td style="font-size:12px;color:var(--text-muted)"><?= date('d/m/Y H:i', strtotime($row['submitted_at'])) ?></td>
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
