<?php
require_once 'includes/config.php';
requireRole('gudang');
require_once 'includes/header.php';

$db = getDB();
$uid = $_SESSION['user_id'];
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pfId = (int)$_POST['pf_id'];
    $stmt = $db->prepare("SELECT * FROM pemeriksaan_fisik WHERE id = ?");
    $stmt->bind_param("i", $pfId);
    $stmt->execute();
    $pf = $stmt->get_result()->fetch_assoc();
    
    if ($pf && $pf['status_beacukai'] === 'Approved') {
        $stmt2 = $db->prepare("UPDATE pemeriksaan_fisik SET konfirmasi_gudang = 1, gudang_id = ? WHERE id = ?");
        $stmt2->bind_param("ii", $uid, $pfId);
        $stmt2->execute();
        logTracking($pf['dokumen_id'], 'Kontainer Terverifikasi Fisik oleh Gudang', "Kontainer: {$pf['no_kontainer']}", $uid, 'gudang');
        $success = "Kontainer berhasil dikonfirmasi fisik oleh Gudang. Status diperbarui menjadi 'Terverifikasi Fisik'";
    } else {
        $error = 'Gagal memproses kontainer. Cek kembali data atau koneksi sistem.';
    }
}

$data = $db->query("SELECT pf.*, d.ref_id FROM pemeriksaan_fisik pf JOIN dokumen d ON pf.dokumen_id = d.id ORDER BY pf.updated_at DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemeriksaan Fisik — Sistem Logistik</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="layout">
    <?php include 'includes/sidebar.php'; ?>
    <main class="main-content">
        <div class="page-header">
            <h1 class="page-title">Gudang: Pemeriksaan Fisik & Status</h1>
            <p class="page-subtitle">Konfirmasi pemeriksaan fisik kontainer setelah bea cukai approved</p>
        </div>
        
        <?php if ($success): ?><div class="alert alert-success" data-auto-dismiss="6000">✓ <?= $success ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert alert-error" data-auto-dismiss="5000">✕ <?= $error ?></div><?php endif; ?>
        
        <div class="card">
            <div class="card-header"><span class="card-title">Daftar Kontainer</span></div>
            <div class="table-container">
                <table>
                    <thead><tr><th>No. Kontainer</th><th>Ref ID</th><th>Status Beacukai</th><th>Konfirmasi Gudang</th><th>Aksi</th></tr></thead>
                    <tbody>
                        <?php while ($row = $data->fetch_assoc()): ?>
                        <tr>
                            <td class="font-mono" style="font-size:13px;font-weight:600"><?= htmlspecialchars($row['no_kontainer'] ?? 'N/A') ?></td>
                            <td class="font-mono" style="font-size:12px"><?= htmlspecialchars($row['ref_id']) ?></td>
                            <td>
                                <?php $s=$row['status_beacukai'];
                                $cls=['Approved'=>'badge-success','Menunggu'=>'badge-warning','Ditolak'=>'badge-danger'][$s]??'badge-muted';
                                echo "<span class='badge $cls'>$s</span>"; ?>
                            </td>
                            <td>
                                <?php if ($row['konfirmasi_gudang']): ?>
                                <span class="badge badge-success">✓ Terverifikasi</span>
                                <?php else: ?>
                                <span class="badge badge-muted">Belum</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($row['status_beacukai'] === 'Approved' && !$row['konfirmasi_gudang']): ?>
                                <form method="POST" style="display:inline">
                                    <input type="hidden" name="pf_id" value="<?= $row['id'] ?>">
                                    <button type="submit" class="btn btn-primary btn-sm">Konfirmasi Fisik</button>
                                </form>
                                <?php elseif ($row['status_beacukai'] !== 'Approved'): ?>
                                <span style="font-size:11px;color:var(--text-muted)">Tidak diizinkan sampai status beacukai 'Approved'</span>
                                <?php else: ?>
                                <span class="badge badge-success">✓ Selesai</span>
                                <?php endif; ?>
                            </td>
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
