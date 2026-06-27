<?php
session_start();
include 'koneksi.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'karyawan') {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id    = $_SESSION['user_id'];
    $doc_type   = isset($_POST['docType']) ? mysqli_real_escape_string($koneksi, $_POST['docType']) : '';
    $doc_title  = isset($_POST['docTitle']) ? mysqli_real_escape_string($koneksi, $_POST['docTitle']) : '';
    $doc_amount = !empty($_POST['docAmount']) ? mysqli_real_escape_string($koneksi, $_POST['docAmount']) : 0;
    $doc_desc   = isset($_POST['docDesc']) ? mysqli_real_escape_string($koneksi, $_POST['docDesc']) : '';

    // PROTEKSI KETAT: Hanya update baris data draf yang belum memiliki file fisik dalam rentang waktu 5 menit terakhir
    $cek_draft = mysqli_query($koneksi, "SELECT id FROM documents 
                                         WHERE user_id = '$user_id' 
                                         AND (doc_file IS NULL OR doc_file = '') 
                                         AND saved_at >= NOW() - INTERVAL 5 MINUTE
                                         ORDER BY id DESC LIMIT 1");

    if (mysqli_num_rows($cek_draft) > 0) {
        $row = mysqli_fetch_assoc($cek_draft);
        $doc_id = $row['id'];
        
        $query = "UPDATE documents SET 
                    doc_type = '$doc_type', 
                    doc_title = '$doc_title', 
                    doc_amount = '$doc_amount', 
                    doc_desc = '$doc_desc' 
                  WHERE id = '$doc_id'";
        $mode = 'update';
    } else {
        // Jika tidak ada draf kosong, autosave membuat baris draf baru (tidak menimpa arsip final)
        $query = "INSERT INTO documents (user_id, doc_type, doc_title, doc_amount, doc_desc) 
                  VALUES ('$user_id', '$doc_type', '$doc_title', '$doc_amount', '$doc_desc')";
        $mode = 'insert';
    }

    if (mysqli_query($koneksi, $query)) {
        echo json_encode(['status' => 'success', 'mode' => $mode, 'time' => date('H:i:s')]);
    } else {
        echo json_encode(['status' => 'error', 'message' => mysqli_error($koneksi)]);
    }
}
?>