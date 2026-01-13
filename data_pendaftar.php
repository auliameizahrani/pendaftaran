<?php
session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "db_paskibra";

$pendaftar_data = [];
$error = '';

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $sql = "SELECT id, nama, kelas, jurusan, jenis_kelamin, alasan, kontak, tanggal_daftar FROM pendaftar ORDER BY id DESC";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    
    $pendaftar_data = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch(PDOException $e) {
    $error = "Gagal memuat data: Error Koneksi Database. Pastikan tabel 'pendaftar' ada. (Detail: " . $e->getMessage() . ")";
}

$conn = null;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pendaftar Ekstrakurikuler (ADMIN)</title>
    <link rel="stylesheet" href="styles/bootstrap.min.css">
    <style>
        body { padding: 20px; background-color: #f4f4f9; }
        .container { max-width: 1200px; margin-top: 20px; }
        h1 { color: #130346; margin-bottom: 20px; }
        .table-responsive { margin-top: 20px; }
        .action-links { margin-bottom: 20px; display: flex; justify-content: space-between; }
    </style>
</head>
<body>
    <div class="container">
        <div class="action-links">
            <a href="index.php" class="btn btn-secondary">&larr; Kembali ke Halaman Utama</a>
            <a href="logout.php" class="btn btn-warning">Logout</a>
        </div>
        
        <h1>Data Pendaftar Brigade Samapta SMK Negeri 4 Bojonegoro</h1>

        <?php if ($error): ?>
            <div class="alert alert-danger" role="alert">
                <?php echo $error; ?>
            </div>
        <?php elseif (empty($pendaftar_data)): ?>
            <div class="alert alert-info" role="alert">
                Belum ada data pendaftar yang tercatat.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped table-bordered table-hover">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th>No</th>
                            <th>Nama Lengkap</th>
                            <th>Kelas</th>
                            <th>Jurusan</th>
                            <th>Jenis Kelamin</th>
                            <th>Kontak (HP)</th>
                            <th>Alasan Bergabung</th>
                            <th>Tanggal Daftar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $nomor = 1;
                        
                        foreach ($pendaftar_data as $row):
                        
                        $jurusan_database = htmlspecialchars($row['jurusan']);
                        $kelas_prefix = htmlspecialchars($row['kelas']) . ' ';

                        if (strpos($jurusan_database, $kelas_prefix) === 0) {
                            $jurusan_tampilan = substr($jurusan_database, strlen($kelas_prefix));
                        } else {
                            $jurusan_tampilan = $jurusan_database;
                        }
                        
                        ?>
                        <tr>
                            <td><?php echo $nomor; ?></td>
                            
                            <td><?php echo htmlspecialchars($row['nama']); ?></td>
                            <td><?php echo htmlspecialchars($row['kelas']); ?></td>
                            <td><?php echo $jurusan_tampilan; ?></td>
                            <td><?php echo htmlspecialchars($row['jenis_kelamin']); ?></td>
                            <td><?php echo htmlspecialchars($row['kontak']); ?></td>
                            <td><?php echo nl2br(htmlspecialchars($row['alasan'])); ?></td>
                            <td><?php echo date("d M Y H:i", strtotime($row['tanggal_daftar'])); ?></td>
                            
                            <td>
                                <a href="hapus.php?id=<?php echo htmlspecialchars($row['id']); ?>"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Apakah Anda yakin ingin menghapus data pendaftar ini?');">
                                    Hapus
                                </a>
                            </td>
                        </tr>
                        <?php
                        $nomor++;
                        endforeach; ?>
                    </tbody>
                </table>
            </div>
            <p>Total Pendaftar: <strong><?php echo count($pendaftar_data); ?></strong> orang</p>
        <?php endif; ?>

    </div>
</body>
</html>