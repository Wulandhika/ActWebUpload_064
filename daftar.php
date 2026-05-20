<!DOCTYPE html>
<html>
<head>
    <title>Daftar Berkas</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f0f2f5; padding: 20px; }
        .container { max-width: 1100px; margin: 0 auto; background: white; border-radius: 16px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); overflow: hidden; }
        .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px 25px; display: flex; justify-content: space-between; align-items: center; }
        .header h1 { font-size: 22px; }
        .btn-upload-new { background: white; color: #667eea; padding: 10px 20px; border-radius: 30px; text-decoration: none; font-weight: 600; }
        .btn-upload-new:hover { background: #f0f0f0; }
        .content { padding: 25px; }
        .alert { padding: 12px 15px; border-radius: 10px; margin-bottom: 20px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8f9fa; padding: 12px; text-align: left; border-bottom: 2px solid #e9ecef; }
        td { padding: 12px; border-bottom: 1px solid #e9ecef; vertical-align: middle; }
        tr:hover { background: #f8f9fa; }
        .preview-img { width: 50px; height: 50px; object-fit: cover; border-radius: 8px; }
        .badge { background: #e9ecef; padding: 4px 10px; border-radius: 20px; font-size: 11px; }
        .btn-download { background: #28a745; color: white; padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 12px; display: inline-block; margin-right: 5px; }
        .btn-download:hover { background: #218838; }
        .btn-hapus { background: #dc3545; color: white; padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 12px; display: inline-block; }
        .btn-hapus:hover { background: #c82333; }
        .empty-state { text-align: center; padding: 50px; color: #999; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1>Daftar Berkas yang Diunggah</h1>
        <a href="upload.html" class="btn-upload-new">+ Unggah File Baru</a>
    </div>
    <div class="content">

        <?php
        if (isset($_GET['success'])) {
            echo '<div class="alert alert-success"> File berhasil diunggah!</div>';
        }
        if (isset($_GET['deleted'])) {
            echo '<div class="alert alert-success"> File berhasil dihapus!</div>';
        }

        if (!is_dir("uploads")) {
            mkdir("uploads");
        }

        $files = array_diff(scandir("uploads"), array('.', '..'));

        if (count($files) > 0) {
            echo ' <table border="0" cellpadding="10" cellspacing="0" width="100%"> ';
            echo '<tr style="background:#f8f9fa;"> <th>Pratinjau</th> <th>Nama Berkas</th> <th>Tipe</th> <th>Ukuran</th> <th>Aksi</th> </tr>';
            
            foreach ($files as $file) {
                $file_path = "uploads/" . $file;
                $file_ext = strtolower(pathinfo($file_path, PATHINFO_EXTENSION));
                $file_size = round(filesize($file_path) / 1024, 2);
                
                echo '<tr>';
                
                // Pratinjau
                echo '<td>';
                if (in_array($file_ext, ['jpg', 'jpeg', 'png', 'gif'])) {
                    echo '<img src="' . $file_path . '" class="preview-img">';
                } else {
                    echo '📄';
                }
                echo '</td>';
                
                // Nama file
                echo '<td>' . htmlspecialchars($file) . '</td>';
                
                // Tipe
                echo '<td><span class="badge">' . strtoupper($file_ext) . '</span></td>';
                
                // Ukuran
                echo '<td>' . $file_size . ' KB</td>';
                
                // Aksi: Tombol Unduh dan Hapus
                echo '<td>';
                echo '<a href="download.php?file=' . urlencode($file) . '" class="btn-download">Unduh</a>';
                echo '<a href="hapus.php?file=' . urlencode($file) . '" class="btn-hapus" onclick="return confirm(\'Yakin hapus?\')">Hapus</a>';
                echo '</td>';
                
                echo '</tr>';
            }
            echo '</table>';
        } else {
            echo '<div class="empty-state">Belum ada file yang diunggah</div>';
        }
        ?>

    </div>
</div>
</body>
</html>