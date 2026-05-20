<?php
if (isset($_GET['file'])) {
    $file = "uploads/" . basename($_GET['file']);
    if (file_exists($file)) unlink($file);
}
header("Location: daftar.php?deleted=1");
?>