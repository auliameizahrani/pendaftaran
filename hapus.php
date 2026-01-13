<?php
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: data_pendaftar.php");
    exit();
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "db_paskibra";

$id_to_delete = htmlspecialchars($_GET['id']);

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $sql = "DELETE FROM pendaftar WHERE id = :id";
    
    $stmt = $conn->prepare($sql);

    $stmt->bindParam(':id', $id_to_delete, PDO::PARAM_INT);

    $stmt->execute();

    $conn = null;

} catch(PDOException $e) {
    echo "<h1>❌ Gagal Menghapus Data!</h1>";
    echo "<p>Terjadi kesalahan saat menjalankan perintah hapus. Detail Error: " . $e->getMessage() . "</p>";
    echo "<a href='data_pendaftar.php'>&larr; Kembali</a>";
    exit();
}

header("Location: data_pendaftar.php");
exit();
?>