<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host       = "localhost";
$user       = "root";
$dbPassword = "";
$database   = "db_biodata";

$conn = new mysqli($host, $user, $dbPassword, $database);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$limit = 4; 


$halaman_aktif = isset($_GET['pagi']) ? (int)$_GET['pagi'] : 1;
if ($halaman_aktif < 1) { $halaman_aktif = 1; }

$offset = ($halaman_aktif - 1) * $limit;

$row_total = $conn->query("SELECT COUNT(*) as total FROM biodata")->fetch_assoc();
$total_siswa = $row_total['total'];

$row_laki = $conn->query("SELECT COUNT(*) as total FROM biodata WHERE jenis_kelamin = 'Laki-laki'")->fetch_assoc();
$total_laki = $row_laki['total'];

$row_perempuan = $conn->query("SELECT COUNT(*) as total FROM biodata WHERE jenis_kelamin = 'Perempuan'")->fetch_assoc();
$total_perempuan = $row_perempuan['total'];

$search = "";
if (isset($_GET['search']) && $_GET['search'] != '') {
    $search = $conn->real_escape_string($_GET['search']);
    $sql_count_search = "SELECT COUNT(*) as total FROM biodata WHERE nama LIKE '%$search%' OR nis LIKE '%$search%'";
    $row_search = $conn->query($sql_count_search)->fetch_assoc();
    $total_siswa_dicari = $row_search['total'];
    $total_halaman = ceil($total_siswa_dicari / $limit);
    $sql_table = "SELECT * FROM biodata WHERE nama LIKE '%$search%' OR nis LIKE '%$search%' ORDER BY id DESC LIMIT $limit OFFSET $offset";
} else {
    $total_halaman = ceil($total_siswa / $limit);
    $sql_table = "SELECT * FROM biodata ORDER BY id DESC LIMIT $limit OFFSET $offset";
}

$result_table = $conn->query($sql_table);
$jumlah_tampil = $result_table->num_rows;

$no_awal = $offset + 1;
?>