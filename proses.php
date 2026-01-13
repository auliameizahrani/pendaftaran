<?php
if ($_SERVER["REQUEST_METHOD"] != "POST" || !isset($_POST['nama'])) {
    header("Location: index.php");
    exit();
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "db_paskibra";

$nama = htmlspecialchars($_POST['nama']);
$kelas = htmlspecialchars($_POST['kelas']);

$jurusan_singkat = htmlspecialchars($_POST['jurusan']);

$jurusan_database = $kelas . " " . $jurusan_singkat;
$jurusan_tampilan = $jurusan_singkat;

$jenis_kelamin = htmlspecialchars($_POST['jenis_kelamin']);
$alasan = htmlspecialchars($_POST['alasan']);
$kontak = htmlspecialchars($_POST['kontak']);

$koneksi_berhasil = true;
$error_message = '';

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $sql = "INSERT INTO pendaftar (nama, kelas, jurusan, jenis_kelamin, alasan, kontak) 
            VALUES (:nama, :kelas, :jurusan, :jenis_kelamin, :alasan, :kontak)";
    
    $stmt = $conn->prepare($sql);

    $stmt->bindParam(':nama', $nama);
    $stmt->bindParam(':kelas', $kelas);
    $stmt->bindParam(':jurusan', $jurusan_database); 
    $stmt->bindParam(':jenis_kelamin', $jenis_kelamin);
    $stmt->bindParam(':alasan', $alasan);
    $stmt->bindParam(':kontak', $kontak);

    $stmt->execute();

} catch(PDOException $e) {
    $koneksi_berhasil = false;
    $error_message = "Error: " . $e->getMessage();
}

$conn = null;

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Pendaftaran</title>
    <style>
        body { font-family: 'Arial', sans-serif; background-color: #f4f4f9; text-align: center; padding: 50px; line-height: 1.6;}
        .status-box { background: #ffffff; padding: 30px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1); display: inline-block; max-width: 500px;}
        .success { color: #2e7d32; }
        .error { color: #d32f2f; }
        .data-output { text-align: left; margin-top: 20px; border-top: 1px dashed #ccc; padding-top: 15px; }
        .data-output p { margin: 8px 0; }
        strong { color: #130346; }
        .back-link { color: #ff9800; text-decoration: none; font-weight: bold; }
        .back-link:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="status-box">

        <?php if ($koneksi_berhasil): ?>
            <h1 class="success">Pendaftaran Berhasil Diterima!</h1>
            <p>Terima kasih <?php echo htmlspecialchars($nama); ?>! Data pendaftaran Anda telah berhasil dicatat.</p>
        <?php else: ?>
            <h1 class="error">Gagal Menyimpan Data!</h1>
            <p>Terjadi kesalahan saat menyimpan data pendaftaran Anda. (Detail Error: <?php echo htmlspecialchars($error_message); ?>)</p>
        <?php endif; ?>
        
        <div class="data-output">
            <h2>Ringkasan Data Anda:</h2>
            <p><strong>Nama:</strong> <?php echo htmlspecialchars($nama); ?></p>
            <p><strong>Kelas:</strong> <?php echo htmlspecialchars($kelas); ?></p>
            <p><strong>Jurusan:</strong> <?php echo htmlspecialchars($jurusan_tampilan); ?></p> 
            <p><strong>Jenis Kelamin:</strong> <?php echo htmlspecialchars($jenis_kelamin); ?></p>
            <p><strong>Nomor HP:</strong> <?php echo htmlspecialchars($kontak); ?></p>
            <p><strong>Alasan:</strong> <em><?php echo nl2br(htmlspecialchars($alasan)); ?></em></p>
        </div>
        
        <p style="margin-top: 30px;"><a href="index.php" class="back-link">&larr; Kembali ke Halaman Utama</a></p>
    </div>
</body>
</html>