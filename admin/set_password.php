<?php
// Ganti password admin dari terminal: php admin/set_password.php admin
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/config.php';

$username = $argv[1] ?? 'admin';
echo "Password baru untuk '$username' (minimal 8 karakter, terlihat saat diketik): ";
$password = rtrim((string) fgets(STDIN), "\r\n");

if (strlen($password) < 8) {
    fwrite(STDERR, "Password terlalu pendek.\n");
    exit(1);
}

$hash = password_hash($password, PASSWORD_DEFAULT);
$cek = $conn->prepare("SELECT id FROM admin WHERE username = ?");
$cek->bind_param("s", $username);
$cek->execute();
if (!$cek->get_result()->fetch_assoc()) {
    fwrite(STDERR, "Username '$username' tidak ditemukan.\n");
    exit(1);
}

$stmt = $conn->prepare("UPDATE admin SET password = ? WHERE username = ?");
$stmt->bind_param("ss", $hash, $username);
$stmt->execute();
echo "Password berhasil diganti.\n";
