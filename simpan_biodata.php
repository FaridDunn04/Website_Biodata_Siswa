<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $nama          = $_POST['nama_lengkap']; // Ditampung ke variabel $nama
    $nis           = $_POST['nis'];
    $kelas         = $_POST['kelas'];
    $jurusan       = $_POST['jurusan'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $alamat        = $_POST['alamat'];
    $hobi          = $_POST['hobi'];
    $cita_cita     = $_POST['cita_cita'];

    if (empty($nama) || empty($nis) || empty($kelas) || empty($jurusan) || empty($jenis_kelamin) || empty($alamat)) {
        echo "Field utama wajib diisi.";
        exit;
    }

    // Koneksi ke database
    $host       = "localhost";
    $user       = "root";
    $dbPassword = "";
    $database   = "db_biodata";

    $conn = new mysqli($host, $user, $dbPassword, $database);

    if ($conn->connect_error) {
        die("Koneksi gagal: " . $conn->connect_error);
    }

    $sql = "INSERT INTO biodata (nama, nis, kelas, jurusan, jenis_kelamin, alamat, hobi, cita_cita) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    
    $stmt->bind_param("ssssssss", $nama, $nis, $kelas, $jurusan, $jenis_kelamin, $alamat, $hobi, $cita_cita);

    if ($stmt->execute()) {
        $stmt->close();
        $conn->close();
        header("Location: pages/form_biodata.php");
        exit;
    } else {
        echo "Error saat menyimpan data: " . $stmt->error;
        $stmt->close();
        $conn->close();
        header("Location: pages/form_biodata.php?error=save_failed");
        exit;
    }
} else {
    echo "Metode request tidak valid.";
}
?>