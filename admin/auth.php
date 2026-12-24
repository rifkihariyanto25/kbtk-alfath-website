<?php
session_start();
require_once 'config.php';

// Fungsi untuk login
function login($username, $password) {
    global $conn;

    $stmt = $conn->prepare("SELECT id, username, password, nama FROM admin WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    // Password dicocokkan dengan hash yang tersimpan di database
    if (!$user || !password_verify($password, $user['password'])) {
        return false;
    }

    session_regenerate_id(true);
    $_SESSION['admin_id'] = $user['id'];
    $_SESSION['admin_username'] = $user['username'];
    $_SESSION['admin_nama'] = $user['nama'];
    $_SESSION['is_logged_in'] = true;

    return true;
}

// Fungsi untuk cek apakah user sudah login
function isLoggedIn() {
    return isset($_SESSION['is_logged_in']) && $_SESSION['is_logged_in'] === true;
}

// Fungsi untuk logout
function logout() {
    // Hapus semua data session
    session_unset();
    session_destroy();
    
    // Redirect ke halaman login
    header("Location: login.php");
    exit;
}

// Fungsi untuk mengecek apakah user sudah login, jika belum redirect ke halaman login
function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit;
    }
}
?>