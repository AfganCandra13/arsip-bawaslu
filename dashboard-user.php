<?php
session_start();
include 'koneksi.php';

// Hancurkan cache browser agar tombol "Kembali" tidak me-logout session secara sepihak
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

// Keamanan: Jika belum login atau bukan karyawan, tendang kembali ke halaman login
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'karyawan') {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$page = isset($_GET['page']) ? $_GET['page'] : 'input';

// Ambil status filter folder jika ada
$filter_folder = isset($_GET['filter_folder']) ? mysqli_real_escape_string($koneksi, $_GET['filter_folder']) : '';

// ==========================================
// PROSES KUNCI DOKUMEN & UPLOAD BERKAS
// ==========================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['kunci_dokumen'])) {
    $doc_type   = mysqli_real_escape_string($koneksi, $_POST['docType']);
    $doc_title  = mysqli_real_escape_string($koneksi, $_POST['docTitle']);
    $doc_amount = !empty($_POST['docAmount']) ? mysqli_real_escape_string($koneksi, $_POST['docAmount']) : 0;
    $doc_desc   = mysqli_real_escape_string($koneksi, $_POST['docDesc']);
    
    $nama_file  = "";
    $upload_sukses = false;
    
    if (isset($_FILES['docFile'])) {
        $file_error = $_FILES['docFile']['error'];
        
        if ($file_error === 0) {
            $filename    = $_FILES['docFile']['name'];
            $file_tmp    = $_FILES['docFile']['tmp_name'];
            $ext         = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            
            $nama_file   = time() . '_' . uniqid() . '.' . $ext;
            
            // File dimasukkan ke sub-folder berdasarkan jenis dokumen
            $target_dir  = 'uploads/' . $doc_type . '/';
            
            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0777, true);
            }
            
            if (move_uploaded_file($file_tmp, $target_dir . $nama_file)) {
                $upload_sukses = true;
            } else {
                echo "<script>alert('Gagal memindahkan file ke sub-folder jenis dokumen!');</script>";
            }
        }
    }

    // Cek draf autosave
    $cek_draft = mysqli_query($koneksi, "SELECT id FROM documents WHERE user_id = '$user_id' AND (doc_file IS NULL OR doc_file = '') AND saved_at >= NOW() - INTERVAL 5 MINUTE ORDER BY id DESC LIMIT 1");
    
    if (mysqli_num_rows($cek_draft) > 0) {
        $row = mysqli_fetch_assoc($cek_draft);
        $doc_id = $row['id'];
        $query = "UPDATE documents SET doc_type = '$doc_type', doc_title = '$doc_title', doc_amount = '$doc_amount', doc_desc = '$doc_desc'" . ($upload_sukses ? ", doc_file = '$nama_file'" : "") . " WHERE id = '$doc_id'";
    } else {
        $query = "INSERT INTO documents (user_id, doc_type, doc_title, doc_amount, doc_desc, doc_file) VALUES ('$user_id', '$doc_type', '$doc_title', '$doc_amount', '$doc_desc', " . ($upload_sukses ? "'$nama_file'" : "NULL") . ")";
    }

    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Dokumen berhasil disimpan ke folder " . $doc_type . "!'); window.location.href='dashboard-user.php?page=riwayat';</script>";
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Karyawan - E-Arsip BAWASLU</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="dashboard-container">
        <aside class="sidebar">
            <div class="sidebar-brand">
                <h3>E-Arsip BAWASLU</h3>
                <span class="user-role">Halo, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
            </div>
            <nav class="sidebar-menu">
                <a href="dashboard-user.php?page=input" class="<?php echo $page === 'input' ? 'active' : ''; ?>">📝 Input Arsip Baru</a>
                <a href="dashboard-user.php?page=riwayat" class="<?php echo $page === 'riwayat' ? 'active' : ''; ?>">📁 Riwayat Dokumen</a>
                <a href="logout.php" class="logout-link">🚪 Keluar</a>
            </nav>
        </aside>

        <main class="main-content">
            
            <?php if ($page === 'input'): ?>
                <header class="content-header">
                    <h2>Formulir Penginputan Dokumen</h2>
                    <div id="save-status" class="status-badge" style="background: #10b981; color: white; padding: 5px 10px; border-radius: 4px; font-size: 12px;">Semua perubahan disimpan</div>
                </header>

                <section class="form-section">
                    <form id="archiveForm" action="dashboard-user.php?page=input" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="kunci_dokumen" value="1">
                        
                        <div class="form-group">
                            <label for="docType">Pilih Folder / Jenis Dokumen</label>
                            <select id="docType" name="docType" required>
                                <option value="">-- Pilih Jenis Dokumen --</option>
                                <option value="Pengeluaran">Nota / Data Pengeluaran</option>
                                <option value="Perjalanan Dinas">SPPD / Perjalanan Dinas</option>
                                <option value="Lainnya">Dokumen Penting Lainnya</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="docTitle">Judul / Nama Kegiatan</label>
                            <input type="text" id="docTitle" name="docTitle" required>
                        </div>

                        <div class="form-group">
                            <label for="docAmount">Jumlah Anggaran</label>
                            <input type="number" id="docAmount" name="docAmount">
                        </div>

                        <div class="form-group">
                            <label for="docDesc">Deskripsi Catatan</label>
                            <textarea id="docDesc" name="docDesc" rows="4"></textarea>
                        </div>

                        <div class="form-group">
                            <label for="docFile">Unggah Berkas</label>
                            <input type="file" id="docFile" name="docFile" required>
                        </div>

                        <button type="submit" class="btn-submit">Selesai & Kunci Dokumen</button>
                    </form>
                </section>

            <?php else: ?>
                <header class="content-header">
                    <h2>Riwayat Arsip Dokumen Anda</h2>
                </header>

                <section class="table-section" style="background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-top: 20px;">
                    
                    <div style="margin-bottom: 20px; background: #f8fafc; padding: 15px; border-radius: 6px; display: flex; align-items: center; gap: 10px;">
                        <span style="font-weight: 600; font-size: 14px; color: #334155;">📁 Buka Folder:</span>
                        <form method="GET" action="dashboard-user.php" style="display: flex; gap: 10px; width: 100%; max-width: 400px;">
                            <input type="hidden" name="page" value="riwayat">
                            <select name="filter_folder" onchange="this.form.submit()" style="flex: 1; padding: 8px; border-radius: 4px; border: 1px solid #cbd5e1; outline: none; font-size: 14px;">
                                <option value="">-- Tampilkan Semua Folder --</option>
                                <option value="Pengeluaran" <?php echo $filter_folder === 'Pengeluaran' ? 'selected' : ''; ?>>Folder Pengeluaran</option>
                                <option value="Perjalanan Dinas" <?php echo $filter_folder === 'Perjalanan Dinas' ? 'selected' : ''; ?>>Folder Perjalanan Dinas</option>
                                <option value="Lainnya" <?php echo $filter_folder === 'Lainnya' ? 'selected' : ''; ?>>Folder Lainnya</option>
                            </select>
                        </form>
                    </div>

                    <div style="overflow-x: auto;">
                        <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 14px;">
                            <thead>
                                <tr style="background: #f1f5f9; border-bottom: 2px solid #cbd5e1;">
                                    <th style="padding: 12px; color: #475569;">Waktu Arsip</th>
                                    <th style="padding: 12px; color: #475569;">Lokasi Folder</th>
                                    <th style="padding: 12px; color: #475569;">Judul Kegiatan</th>
                                    <th style="padding: 12px; color: #475569;">Anggaran</th>
                                    <th style="padding: 12px; color: #475569;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                // Menyesuaikan query berdasarkan filter folder yang dipilih
                                $sql = "SELECT * FROM documents WHERE user_id = '$user_id'";
                                if (!empty($filter_folder)) {
                                    $sql .= " AND doc_type = '$filter_folder'";
                                }
                                $sql .= " ORDER BY id DESC";
                                
                                $ambil_arsip = mysqli_query($koneksi, $sql);
                                
                                if (mysqli_num_rows($ambil_arsip) > 0) {
                                    while ($arsip = mysqli_fetch_assoc($ambil_arsip)) {
                                        ?>
                                        <tr style="border-bottom: 1px solid #e2e8f0;">
                                            <td style="padding: 12px;"><?php echo date('d M Y, H:i', strtotime($arsip['saved_at'])); ?> WIB</td>
                                            <td style="padding: 12px;">
                                                <span style="background: #003366; color: white; padding: 4px 10px; border-radius: 4px; font-size: 12px; font-weight: 600;">
                                                    📁 <?php echo htmlspecialchars($arsip['doc_type']); ?>
                                                </span>
                                            </td>
                                            <td style="padding: 12px; font-weight: 500; color: #1e293b;"><?php echo htmlspecialchars($arsip['doc_title']); ?></td>
                                            <td style="padding: 12px;">Rp <?php echo number_format($arsip['doc_amount'], 0, ',', '.'); ?></td>
                                            <td style="padding: 12px;">
                                                <?php if (!empty($arsip['doc_file'])): ?>
                                                    <a href="view_file.php?file=<?php echo urlencode($arsip['doc_file']); ?>&type=<?php echo urlencode($arsip['doc_type']); ?>" target="_blank" style="background: #e2e8f0; color: #1e293b; padding: 5px 10px; border-radius: 4px; text-decoration: none; font-size: 12px; font-weight: 600; display: inline-block;">👁️ Lihat File</a>
                                                <?php else: ?>
                                                    <span style="color: #94a3b8; font-style: italic;">Tidak ada file</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <?php
                                    }
                                } else {
                                    echo "<tr><td colspan='5' style='text-align:center; padding:20px; color:#94a3b8;'>Folder ini kosong atau belum ada dokumen.</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </section>
            <?php endif; ?>

        </main>
    </div>
    <script src="js/app.js"></script>
</body>
</html>