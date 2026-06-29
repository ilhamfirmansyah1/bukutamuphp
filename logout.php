<?php
session_start();
// Hapus semua data session login
$_SESSION = [];
session_unset();
session_destroy();

// Lemparkan kembali ke halaman login setelah logout
header("Location: login.php");
exit;
?>