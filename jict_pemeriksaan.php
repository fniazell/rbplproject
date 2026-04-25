<?php
require_once 'includes/config.php';
requireRole('jict');
require_once 'includes/header.php';

$db = getDB();
$uid = $_SESSION['user_id'];
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pfId = (int)$_POST['pf_id'];
    $action = $_POST['action_type'] ?? 'fisik';
    
    $stmt = $db->prepare("SELECT * FROM pemeriksaan_fisik WHERE id = ?");
    $stmt->bind_param("i", $pfId);
    $stmt->execute();
    $pf = $stmt->get_result()->fetch_assoc();
    
    if ($pf && $pf['status_beacukai'] === 'Approved') {
        if ($action === 'fisik') {
            $stmt2 = $db->prepare("UPDATE pemeriksaan_fisik SET konfirmasi_jict = 1, jict_id = ? WHERE id = ?");
            $stmt2->bind_param("ii", $uid, $pfId);
            $stmt2->execute();
            logTracking($pf['dokumen_id'], 'Kontainer Terverifikasi Fisik oleh JICT', "Kontainer: {$pf['no_kontainer']}", $uid, 'jict');
            $success = "Kontainer berhasil dikonfirmasi fisik oleh JICT. Status diperbarui menjadi 'Terverifikasi Fisik'";
        } elseif ($action === 'muat_kapal') {
            $stmt2 = $db->prepare("UPDATE pemeriksaan_fisik SET konfirmasi_muat_kapal = 1, jict_id = ? WHERE id = ?");
            $stmt2->bind_param("ii", $uid, $pfId);
            $stmt2->execute();
            logTracking($pf['dokumen_id'], 'Kontainer Dimuat ke Kapal', "Konfirmasi muat kapal oleh JICT", $uid, 'jict');
            $success = "Kontainer berhasil dikonfirmasi muat ke kapal.";
        }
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
    <title>Pemeriksaan Fisik JICT — Sistem Logistik</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="layout">
    <?php include 'includes/sidebar.php'; ?>
    <main class="main-content">
        <div class="page-header">
            <h1 class="page-title">JICT: Pemeriksaan Fisik & Status</h1>
            <p class="page-subtitle">Konfirmasi pemeriksaan fisik dan muat kapal</p>
        </div>
        
        <?php if ($success): ?><div class="alert alert-success" data-auto-dismiss="6000">✓ <?= $success ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert alert-error" data-auto-dismiss="5000">✕ <?= $error ?></div><?php endif; ?>
        
        <div class="card">
            <div class="card-header"><span class="card-title">Daftar Kontainer</span></div>
            <div class="table-container">
                <table>
                    <thead><tr><th>No. Kontainer</th><th>Ref ID</th><th>Status Beacukai</th><th>Konfirmasi Fisik</th><th>Muat Kapal</th><th>Aksi JICT</th></tr></thead>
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
                            <td><?= $row['konfirmasi_jict'] ? '<span class="badge badge-success">✓</span>' : '<span class="badge badge-muted">Belum</span>'; ?></td>
                            <td><?= $row['konfirmasi_muat_kapal'] ? '<span class="badge badge-success">✓ Dimuat</span>' : '<span class="badge badge-muted">Belum</span>'; ?></td>
                            <td>
                                <?php if ($row['status_beacukai'] === 'Approved'): ?>
                                    <?php if (!$row['konfirmasi_jict']): ?>
                                    <form method="POST" style="display:inline">
                                        <input type="hidden" name="pf_id" value="<?= $row['id'] ?>">
                                        <input type="hidden" name="action_type" value="fisik">
                                        <button type="submit" class="btn btn-primary btn-sm">Konfirmasi Fisik</button>
                                    </form>
                                    <?php endif; ?>
                                    <?php if ($row['konfirmasi_jict'] && !$row['konfirmasi_muat_kapal']): ?>
                                    <form method="POST" style="display:inline;margin-left:6px">
                                        <input type="hidden" name="pf_id" value="<?= $row['id'] ?>">
                                        <input type="hidden" name="action_type" value="muat_kapal">
                                        <button type="submit" class="btn btn-success btn-sm">Konfirmasi Muat Kapal</button>
                                    </form>
                                    <?php endif; ?>
                                    <?php if ($row['konfirmasi_muat_kapal']): ?>
                                    <span class="badge badge-success">✓ Selesai</span>
                                    <?php endif; ?>
                                <?php else: ?>
                                <span style="font-size:11px;color:var(--text-muted)">Tidak diizinkan sampai status beacukai 'Approved'</span>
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
