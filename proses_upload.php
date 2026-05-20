<?php
header('Content-Type: application/json');
$target_dir = "uploads/";
if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

if (!isset($_FILES['fileToUpload'])) {
    echo json_encode(['success' => false, 'message' => 'Tidak ada file']);
    exit;
}

$clean_name = preg_replace("/[^a-zA-Z0-9.]/", "_", basename($_FILES['fileToUpload']['name']));
$target_file = $target_dir . $clean_name;
$fileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

if ($_FILES['fileToUpload']['size'] > 500000) {
    echo json_encode(['success' => false, 'message' => 'File terlalu besar (max 500KB)']);
    exit;
}

if (!in_array($fileType, ['jpg', 'jpeg', 'png', 'gif'])) {
    echo json_encode(['success' => false, 'message' => 'Format tidak didukung']);
    exit;
}

if (move_uploaded_file($_FILES['fileToUpload']['tmp_name'], $target_file)) {
    echo json_encode(['success' => true, 'message' => 'Upload berhasil']);
} else {
    echo json_encode(['success' => false, 'message' => 'Gagal menyimpan']);
}
?>