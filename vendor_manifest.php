<?php
require_once 'includes/config.php';
requireRole('vendor');
require_once 'includes/header.php';

$db = getDB();
$uid = $_SESSION['user_id'];
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $noKontainer = trim($_POST['no_kontainer'] ?? '');
    $file = $_FILES['file_manifest'] ?? null;
    
    if (!$noKontainer) {
        $error = 'Input Data Kontainer Utama wajib diisi.';
    } elseif (!$file || $file['error'] !== UPLOAD_ERR_OK) {
        $error = 'Data Manifest tidak valid.';
    } else {
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['xml','xlsx','csv'])) {
            $error = 'Data Manifest tidak valid. Format harus .xml, .xlsx, atau .csv';
        } else {
            if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0755, true);
            $fname = 'vendor_manifest_' . time() . '.' . $ext;
            if (move_uploaded_file($file['tmp_name'], UPLOAD_DIR . $fname)) {
                $success = "Manifest berhasil disubmit ke Pelayaran. Kontainer: <strong>$noKontainer</strong>";
            } else {
                $error = 'Gagal menyimpan file manifest.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Manifest — Sistem Logistik</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="layout">
    <?php include 'includes/sidebar.php'; ?>
    <main class="main-content">
        <div class="page-header">
            <h1 class="page-title">Submit Manifest</h1>
        </div>
        
        <?php if ($success): ?><div class="alert alert-success" data-auto-dismiss="5000">✓ <?= $success ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert alert-error" data-auto-dismiss="5000">✕ <?= $error ?></div><?php endif; ?>
        
        <div class="card" style="max-width:560px;">
            <div class="card-header"><span class="card-title">Form Pengajuan Manifest</span></div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label class="form-label">Unggah File Manifest (.xml/.xlsx)</label>
                        <div class="upload-zone" id="manifestZone">
                            <div class="upload-icon">📊</div>
                            <div class="upload-text">Pilih atau Seret File Manifest</div>
                        </div>
                        <input type="file" name="file_manifest" id="manifestInput" accept=".xml,.xlsx,.csv" style="display:none">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Input Data Kontainer Utama</label>
                        <input type="text" name="no_kontainer" class="form-control" 
                               placeholder="Nomor kontainer, Segel, Jenis..." required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-block btn-lg">🚢 Submit Manifest ke Pelayaran</button>
                </form>
                
                <div class="alert alert-error" style="margin-top:16px;display:none" id="errorMsg">Data Manifest tidak valid.</div>
            </div>
        </div>
    </main>
</div>
<script src="js/main.js"></script>
<script>
initUploadZone('manifestZone', 'manifestInput', null);
</script>
</body>
</html>
