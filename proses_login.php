<?php
session_start();
include 'config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = md5($_POST['password']); // Enkripsi password dengan MD5

    if (empty($username) || empty($password)) {
        $_SESSION['error'] = "Username dan Password tidak boleh kosong!";
        header("Location: login.php");
        exit();
    }

    $stmt = $koneksi->prepare("SELECT id, username FROM admin WHERE username = ? AND password = ?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $admin = $result->fetch_assoc();
        // Set session
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];

        // Redirect ke dashboard admin
        header("Location: admin/dashboard.php");
        exit();
    } else {
        $_SESSION['error'] = "Username atau Password salah!";
        header("Location: login.php");
        exit();
    }
    $stmt->close();
} else {
    header("Location: login.php");
    exit();
}
?>