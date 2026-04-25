<?php
require_once 'includes/config.php';
requireRole('beacukai');
require_once 'includes/header.php';

$db = getDB();
$uid = $_SESSION['user_id'];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dokId = (int)$_POST['dokumen_id'];
    $keputusan = $_POST['keputusan'];
    $catatan = trim($_POST['catatan'] ?? '');
    
    if (in_array($keputusan, ['Approved','Hold/Review'])) {
        $newStatus = ($keputusan === 'Approved') ? 'Approved' : 'Menunggu Persetujuan';
        $stmt = $db->prepare("UPDATE dokumen SET status_peb_pib = ? WHERE id = ?");
        $stmt->bind_param("si", $newStatus, $dokId);
        $stmt->execute();
        
        $stmt2 = $db->prepare("INSERT INTO beacukai_keputusan (dokumen_id, beacukai_id, keputusan, catatan) VALUES (?,?,?,?)");
        $stmt2->bind_param("iiss", $dokId, $uid, $keputusan, $catatan);
        $stmt2->execute();
        
        $label = ($keputusan === 'Approved') ? 'Bea Cukai: PEB/PIB Approved' : 'Bea Cukai: Hold/Review';
        logTracking($dokId, $label, $catatan ?: "Keputusan: $keputusan", $uid, 'beacukai');
        
        $msg = ($keputusan === 'Approved') ? 'Dokumen Approved. Hasil dikirim ke Forwarder.' : 'Dokumen Hold/Review. Use Case perbaikan dokumen aktif.';
        $success = $msg;
    }
}

$data = $db->query("SELECT d.id, d.ref_id, u2.nama_lengkap as forwarder_name, d.status_peb_pib, d.updated_at
    FROM dokumen d 
    LEFT JOIN users u2 ON d.forwarder_id = u2.id
    WHERE d.status_peb_pib IN ('Menunggu Persetujuan','Approved','Ditolak','Pending Jaringan')
    ORDER BY d.updated_at DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Approval / Hold — Sistem Logistik</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="layout">
    <?php include 'includes/sidebar.php'; ?>
    <main class="main-content">
        <div class="page-header">
            <h1 class="page-title">Beacukai: Approval / Hold</h1>
            <p class="page-subtitle">Proses persetujuan pengajuan PEB/PIB dari Forwarder</p>
        </div>
        
        <?php if ($success): ?><div class="alert alert-success" data-auto-dismiss="5000">✓ <?= htmlspecialchars($success) ?></div><?php endif; ?>
        
        <div class="card">
            <div class="card-header"><span class="card-title">Daftar Pengajuan</span></div>
            <div class="table-container">
                <table>
                    <thead><tr><th>Ref ID</th><th>Forwarder</th><th>Waktu Pengajuan</th><th>Status</th><th>Keputusan</th></tr></thead>
                    <tbody>
                        <?php while ($row = $data->fetch_assoc()): ?>
                        <tr>
                            <td class="font-mono" style="font-size:12px;font-weight:600"><?= htmlspecialchars($row['ref_id']) ?></td>
                            <td><?= htmlspecialchars($row['forwarder_name'] ?? 'N/A') ?></td>
                            <td style="font-size:12px;color:var(--text-muted)"><?= date('H.i, d/m/Y', strtotime($row['updated_at'])) ?></td>
                            <td>
                                <?php $p=$row['status_peb_pib'];
                                $cls=['Approved'=>'badge-success','Menunggu Persetujuan'=>'badge-warning','Ditolak'=>'badge-danger'][$p]??'badge-info';
                                echo "<span class='badge $cls'>$p</span>"; ?>
                            </td>
                            <td>
                                <?php if ($row['status_peb_pib'] === 'Menunggu Persetujuan'): ?>
                                <div style="display:flex;gap:6px;align-items:center;flex-wrap:wrap;">
                                    <form method="POST" style="display:inline">
                                        <input type="hidden" name="dokumen_id" value="<?= $row['id'] ?>">
                                        <input type="hidden" name="keputusan" value="Approved">
                                        <input type="hidden" name="catatan" value="Dokumen telah diverifikasi">
                                        <button type="submit" class="btn btn-success btn-sm">Approved</button>
                                    </form>
                                    <form method="POST" style="display:inline">
                                        <input type="hidden" name="dokumen_id" value="<?= $row['id'] ?>">
                                        <input type="hidden" name="keputusan" value="Hold/Review">
                                        <input type="hidden" name="catatan" value="Perlu review lebih lanjut">
                                        <button type="submit" class="btn btn-warning btn-sm">Hold/Review</button>
                                    </form>
                                </div>
                                <?php elseif ($row['status_peb_pib'] === 'Approved'): ?>
                                <span class="badge badge-success">✓ Approved</span>
                                <?php else: ?>
                                <span class="badge badge-muted">—</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <div style="display:flex;gap:12px;font-size:12px;color:var(--text-muted);">
            <div class="alert alert-success" style="margin:0;flex:1">✓ Dokumen Approved. Hasil dikirim ke Forwarder.</div>
            <div class="alert alert-warning" style="margin:0;flex:1">⚠ Dokumen Hold/Review. Use Case perbaikan dokumen aktif.</div>
        </div>
    </main>
</div>
<script src="js/main.js"></script>
</body>
</html>
