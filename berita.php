<?php
// Daftar berita yang aktif ada di pages/berita.php. File ini hanya meneruskan tautan lama.
$query = $_SERVER['QUERY_STRING'] ?? '';
header('Location: pages/berita.php' . ($query !== '' ? '?' . $query : ''));
exit;
