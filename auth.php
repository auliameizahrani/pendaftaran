<?php
session_start();

if (isset($_SESSION['error'])) {
    unset($_SESSION['error']);
}

$valid_username = "adminbrimapa";
$valid_password = "sandiadmin"; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = htmlspecialchars($_POST['username']);
    $password = htmlspecialchars($_POST['password']);

    if ($username === $valid_username && $password === $valid_password) {
        
        $_SESSION['logged_in'] = true;
        
        header("Location: data_pendaftar.php");
        exit();
        
    } else {
        $_SESSION['error'] = "Username atau password salah.";
        
        header("Location: login.php");
        exit();
    }
} else {
    header("Location: login.php");
    exit();
}
?>