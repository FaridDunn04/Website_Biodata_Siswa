<?php 
session_start();
session_unset();
session_destroy();

// 4. Alihkan kembali ke halaman login dengan pesan sukses logout
header("location: pages/login.php?pesan=logout");
exit();
?>