<?php
require_once 'includes/config.php';
requireRole('pelayaran');
require_once 'includes/header.php';

$db = getDB();
$uid = $_SESSION['user_id'];
$success = '';
$error = '';
$blLog = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $dokId = (int)($_POST['dokumen_id'] ?? 0);
    $manifId = (int)($_POST['manifest_id'] ?? 0);
    
    if ($action === 'terbitkan_bl') {
        $noBl = 'BL-' . date('Y') . '-' . str_pad(rand(1,999), 3, '0', STR_PAD_LEFT);
        
        $stmt = $db->prepare("INSERT INTO bill_of_lading (dokumen_id, manifest_id, pelayaran_id, no_bl, status, tanggal_terbit) VALUES (?,?,?,?,'Terbit',CURDATE())");
        $stmt->bind_param("iiis", $dokId, $manifId, $uid, $noBl);
        $stmt->execute();
        
        $stmt2 = $db->prepare("UPDATE dokumen SET status_bl_final = 'Terbit' WHERE id = ?");
        $stmt2->bind_param("i", $dokId);
        $stmt2->execute();
        
        $stmt3 = $db->prepare("UPDATE manifest SET status = 'Diterima' WHERE id = ?");
        $stmt3->bind_param("i", $manifId);
        $stmt3->execute();
        
        logTracking($dokId, 'Bill of Lading Terbit', "No BL: $noBl. Data dikirim ke Customer/Forwarder.", $uid, 'pelayaran');
        
        $success = "Bill of Lading berhasil diterbitkan! No BL: <strong>$noBl</strong>";
        $blLog = "Proses Penerbitan BL:\n• Verifikasi Manifest: Dilakukan\n• No BL: $noBl\n• Data Disimpan & Dikirim ke Customer/Forwarder\n• Status Pengiriman: Selesai";
    } elseif ($action === 'tolak_bl') {
        $stmt = $db->prepare("UPDATE dokumen SET status_bl_final = 'Ditolak' WHERE id = ?");
        $stmt->bind_param("i", $dokId);
        $stmt->execute();
        logTracking($dokId, 'Bill of Lading Ditolak', 'Pelayaran menolak pengajuan BL', $uid, 'pelayaran');
        $error = 'Bill of Lading ditolak.';
    }
}

$data = $db->query("SELECT d.id, d.ref_id, u.nama_lengkap, u.perusahaan, m.id as manifest_id, m.status as manifest_status, m.no_kontainer,
    d.status_bl_final, bl.no_bl
    FROM manifest m 
    JOIN dokumen d ON m.dokumen_id = d.id
    JOIN users u ON d.customer_id = u.id
    LEFT JOIN bill_of_lading bl ON bl.dokumen_id = d.id
    ORDER BY m.submitted_at DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penerbitan Bill of Lading — Sistem Logistik</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="layout">
    <?php include 'includes/sidebar.php'; ?>
    <main class="main-content">
        <div class="page-header">
            <h1 class="page-title">Penerbitan Bill of Lading Final</h1>
            <p class="page-subtitle">Verifikasi manifest yang diterima dan terbitkan Bill of Lading Final</p>
        </div>
        
        <?php if ($success): ?><div class="alert alert-success" data-auto-dismiss="6000">✓ <?= $success ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert alert-error" data-auto-dismiss="5000">✕ <?= $error ?></div><?php endif; ?>
        
        <div class="card">
            <div class="card-header"><span class="card-title">Daftar Manifest & BL</span></div>
            <div class="table-container">
                <table>
                    <thead>
                        <tr><th>Ref ID</th><th>Forwarder / Customer</th><th>Kontainer</th><th>Status Manifest</th><th>BL Final</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $data->fetch_assoc()): ?>
                        <tr>
                            <td class="font-mono" style="font-size:12px;font-weight:600"><?= htmlspecialchars($row['ref_id']) ?></td>
                            <td><?= htmlspecialchars($row['nama_lengkap']) ?><br><span style="font-size:11px;color:var(--text-muted)"><?= htmlspecialchars($row['perusahaan']) ?></span></td>
                            <td style="font-size:12px"><?= htmlspecialchars($row['no_kontainer'] ?? '-') ?></td>
                            <td>
                                <?php $ms=$row['manifest_status'];
                                $cls=['Terkirim'=>'badge-success','Diterima'=>'badge-success','Ditolak'=>'badge-danger','Pending'=>'badge-pending'][$ms]??'badge-muted';
                                echo "<span class='badge $cls'>$ms</span>"; ?>
                            </td>
                            <td>
                                <?php $b=$row['status_bl_final'];
                                $cls=['Terbit'=>'badge-success','Belum Terbit'=>'badge-muted','Ditolak'=>'badge-danger','Diproses'=>'badge-warning'][$b]??'badge-muted';
                                echo "<span class='badge $cls'>$b</span>";
                                if ($row['no_bl']): ?>
                                <br><span class="font-mono" style="font-size:11px;color:var(--text-muted)"><?= htmlspecialchars($row['no_bl']) ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($row['manifest_status'] === 'Terkirim' && $row['status_bl_final'] === 'Belum Terbit'): ?>
                                <form method="POST" style="display:inline">
                                    <input type="hidden" name="action" value="terbitkan_bl">
                                    <input type="hidden" name="dokumen_id" value="<?= $row['id'] ?>">
                                    <input type="hidden" name="manifest_id" value="<?= $row['manifest_id'] ?>">
                                    <button type="submit" class="btn btn-success btn-sm">Terbitkan BL Final</button>
                                </form>
                                <form method="POST" style="display:inline;margin-left:4px">
                                    <input type="hidden" name="action" value="tolak_bl">
                                    <input type="hidden" name="dokumen_id" value="<?= $row['id'] ?>">
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Tolak BL ini?')">Tolak BL</button>
                                </form>
                                <?php elseif ($row['status_bl_final'] === 'Terbit'): ?>
                                <span class="badge badge-success">✓ BL Terbit</span>
                                <?php elseif ($row['status_bl_final'] === 'Ditolak'): ?>
                                <span class="badge badge-danger">BL Ditolak</span>
                                <?php else: ?>
                                <span style="font-size:12px;color:var(--text-muted)">Manifest Belum Disetujui</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <?php if ($blLog): ?>
        <div class="card">
            <div class="card-header"><span class="card-title">Log Proses BL</span></div>
            <div class="card-body">
                <pre style="font-family:'Space Mono',monospace;font-size:12px;line-height:1.8;color:var(--text);background:var(--surface2);padding:16px;border-radius:2px;"><?= htmlspecialchars($blLog) ?></pre>
            </div>
        </div>
        <?php endif; ?>
    </main>
</div>
<script src="js/main.js"></script>
</body>
</html>
