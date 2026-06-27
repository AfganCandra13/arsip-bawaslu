<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    die("Akses diblokir. Silakan login terlebih dahulu.");
}

if (isset($_GET['file'])) {
    $file = basename($_GET['file']); 
    $type = isset($_GET['type']) ? basename($_GET['type']) : ''; 
    
    // 1. Coba cari di sub-folder baru terlebih dahulu (misal: uploads/Pengeluaran/nama_file.png)
    $filepath = 'uploads/' . $type . '/' . $file;
    
    // 2. JALAN CADANGAN: Jika tidak ada di sub-folder, atau parameter type kosong, cek di folder uploads utama (untuk file lama)
    if (!file_exists($filepath) || empty($type)) {
        $filepath = 'uploads/' . $file;
    }

    // Tampilkan file jika ditemukan di salah satu tempat tersebut
    if (file_exists($filepath)) {
        $mime_type = mime_content_type($filepath);
        
        header("Content-Type: " . $mime_type);
        header("Content-Length: " . filesize($filepath));
        header("Content-Disposition: inline; filename=\"" . $file . "\"");
        
        readfile($filepath);
        exit;
    } else {
        echo "<h3>Eror 404: Berkas fisik sama sekali tidak ditemukan!</h3>";
        echo "<p>Sistem sudah mencari di dua lokasi:</p>";
        echo "<ul>";
        echo "<li>Lokasi Baru: <code>C:\\xampp\\htdocs\\arsip-bawaslu\\uploads\\" . htmlspecialchars($type) . "\\" . htmlspecialchars($file) . "</code></li>";
        echo "<li>Lokasi Lama: <code>C:\\xampp\\htdocs\\arsip-bawaslu\\uploads\\" . htmlspecialchars($file) . "</code></li>";
        echo "</ul>";
        echo "<p>Pastikan file fisik tersebut beneran ada di dalam salah satu folder di atas.</p>";
    }
} else {
    echo "<h3>Eror: Parameter file tidak valid.</h3>";
}
?>