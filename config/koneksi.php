<?php
// koneksi.php

$host     = "localhost";
$user     = "root";         // Default user XAMPP/Laragon
$password = "";             // Kosongkan jika menggunakan XAMPP default
$database = "db_biodata";   // Sesuaikan dengan nama database-mu nanti

// Membuat koneksi
$conn = new mysqli($host, $user, $password, $database);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}
?>