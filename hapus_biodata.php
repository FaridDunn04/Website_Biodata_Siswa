<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$conn = new mysqli("localhost", "root", "", "db_biodata");

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

if (isset($_GET['id'])) {
    $id = $conn->real_escape_string($_GET['id']);
    $sql = "DELETE FROM biodata WHERE id = '$id'";
    if ($conn->query($sql) === TRUE) {
        $_SESSION['sukses'] = "Data siswa berhasil dihapus secara permanen.";
    } else {
        $_SESSION['error'] = "Gagal menghapus data: " . $conn->error;
    }
}

header("Location: pages/biodata.php");
exit();
?>