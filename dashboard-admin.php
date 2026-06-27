<?php
session_start();
include 'koneksi.php';

// Hancurkan cache browser agar tombol "Kembali" tidak me-logout session secara sepihak
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

// Keamanan: Jika belum login atau bukan admin, tendang kembali ke halaman login
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
$filter_folder = isset($_GET['filter_folder']) ? mysqli_real_escape_string($koneksi, $_GET['filter_folder']) : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - E-Arsip BAWASLU</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="dashboard-container">
        <aside class="sidebar" style="background: #0f172a;">
            <div class="sidebar-brand">
                <h3>E-Arsip BAWASLU</h3>
                <span class="user-role" style="background: #dc2626; color: white; padding: 2px 8px; border-radius: 4px; font-size: 11px;">🛠️ Administrator</span>
            </div>
            <nav class="sidebar-menu">
                <a href="dashboard-admin.php?page=dashboard" class="<?php echo $page === 'dashboard' ? 'active' : ''; ?>">📊 Semua Arsip</a>
                <a href="logout.php" class="logout-link">🚪 Keluar</a>
            </nav>
        </aside>

        <main class="main-content">
            
            <header class="content-header">
                <h2>Panel Kendali Administrator</h2>
                <div class="status-badge" style="background: #fee2e2; color: #991b1b;">Mode Pemantauan Global</div>
            </header>

            <section class="table-section" style="background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-top: 20px;">
                <h3 style="margin-bottom: 20px; color: #1e293b;">Seluruh Berkas Masuk (Semua Karyawan)</h3>
                
                <div style="margin-bottom: 20px; background: #f8fafc; padding: 15px; border-radius: 6px; display: flex; align-items: center; gap: 10px;">
                    <span style="font-weight: 600; font-size: 14px; color: #334155;">🔍 Sortir Berdasarkan Folder:</span>
                    <form method="GET" action="dashboard-admin.php" style="display: flex; gap: 10px; width: 100%; max-width: 400px;">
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
                                <th style="padding: 12px; color: #475569;">Pengirim</th>
                                <th style="padding: 12px; color: #475569;">Waktu Arsip</th>
                                <th style="padding: 12px; color: #475569;">Nama Folder</th>
                                <th style="padding: 12px; color: #475569;">Judul Kegiatan</th>
                                <th style="padding: 12px; color: #475569;">Anggaran</th>
                                <th style="padding: 12px; color: #475569;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Susun Query Dinamis Admin Berdasarkan Filter Folder
                            $sql = "SELECT documents.*, users.username FROM documents 
                                    JOIN users ON documents.user_id = users.id";
                            if (!empty($filter_folder)) {
                                $sql .= " WHERE documents.doc_type = '$filter_folder'";
                            }
                            $sql .= " ORDER BY documents.id DESC";
                            
                            $ambil_semua = mysqli_query($koneksi, $sql);
                            
                            if (mysqli_num_rows($ambil_semua) > 0) {
                                while ($arsip = mysqli_fetch_assoc($ambil_semua)) {
                                    ?>
                                    <tr style="border-bottom: 1px solid #e2e8f0;">
                                        <td style="padding: 12px; font-weight: 600; color: #0f172a;">@<?php echo htmlspecialchars($arsip['username']); ?></td>
                                        <td style="padding: 12px; color: #64748b;"><?php echo date('d M Y, H:i', strtotime($arsip['saved_at'])); ?> WIB</td>
                                        <td style="padding: 12px;">
                                            <span style="background: #e0f2fe; color: #0369a1; padding: 4px 10px; border-radius: 4px; font-size: 12px; font-weight: 600;">
                                                📁 <?php echo htmlspecialchars($arsip['doc_type']); ?>
                                            </span>
                                        </td>
                                        <td style="padding: 12px; font-weight: 500; color: #334155;"><?php echo htmlspecialchars($arsip['doc_title']); ?></td>
                                        <td style="padding: 12px; font-weight: 600; color: #0f172a;">Rp <?php echo number_format($arsip['doc_amount'], 0, ',', '.'); ?></td>
                                        <td style="padding: 12px;">
                                            <?php if (!empty($arsip['doc_file'])): ?>
                                                <a href="view_file.php?file=<?php echo urlencode($arsip['doc_file']); ?>&type=<?php echo urlencode($arsip['doc_type']); ?>" target="_blank" style="background: #0f172a; color: white; padding: 5px 10px; border-radius: 4px; text-decoration: none; font-size: 12px; font-weight: 600; display: inline-block;">👁️ Periksa Berkas</a>
                                            <?php else: ?>
                                                <span style="color: #94a3b8; font-style: italic;">Belum unggah file</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                echo "<tr><td colspan='6' style='text-align:center; padding:20px; color:#94a3b8;'>Tidak ada arsip dokumen di dalam folder ini.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </section>

        </main>
    </div>
</body>
</html>