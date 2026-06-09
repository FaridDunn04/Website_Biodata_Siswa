<?php
// migrate.php

$host     = "localhost";
$user     = "root";
$password = "";
$database = "db_biodata";

// 1. Buat koneksi ke server MySQL tanpa memilih database dulu
$conn = new mysqli($host, $user, $password);

if ($conn->connect_error) {
    die("Koneksi server gagal: " . $conn->connect_error);
}

// 2. Buat database jika belum ada
$sqlCreateDB = "CREATE DATABASE IF NOT EXISTS $database";
if ($conn->query($sqlCreateDB) === TRUE) {
    echo "Database '$database' berhasil disiapkan.<br>";
} else {
    die("Error membuat database: " . $conn->error);
}

// 3. Pilih database tersebut untuk diisi tabel
$conn->select_db($database);

// 4. Baca isi file database.sql
$sqlFile = '../database/database.sql';

if (file_exists($sqlFile)) {
    $query = file_get_contents($sqlFile);

    // 5. Eksekusi banyak query sekaligus menggunakan multi_query
    if ($conn->multi_query($query)) {
        // Proses setiap hasil query agar tidak terjadi sinkronisasi error
        do {
            if ($result = $conn->store_result()) {
                $result->free();
            }
        } while ($conn->more_results() && $conn->next_result());
        
        echo "<b>SUKSES:</b> Migrasi tabel dari file $sqlFile berhasil dijalankan!";
    } else {
        echo "<b>GAGAL:</b> Terjadi kesalahan saat menjalankan migrasi: " . $conn->error;
    }
} else {
    echo "<b>ERROR:</b> File $sqlFile tidak ditemukan di direktori.";
}

$conn->close();
?>