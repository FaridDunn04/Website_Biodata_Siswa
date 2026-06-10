<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        header("Location: pages/login.php?error=empty_fields");
        exit;
    }

    $host       = "localhost";
    $user       = "root";
    $dbPassword = "";
    $database   = "db_biodata";

    $conn = new mysqli($host, $user, $dbPassword, $database);

    if ($conn->connect_error) {
        die("Koneksi gagal: " . $conn->connect_error);
    }

    // 1. PERBAIKAN: Gunakan Prepared Statement (?) untuk mengunci SQL Injection
    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
        if (password_verify($password, $row['password'])) {
            // 2. Tambahkan session status untuk pelindung halaman (sesuai bahasan sebelumnya)
            $_SESSION['username'] = $username;
            $_SESSION['status']   = "login"; 

            // Jangan lupa tutup koneksi tepat sebelum pindah halaman
            $stmt->close();
            $conn->close();

            header("Location: pages/beranda.php");
            exit;
        } else {
            $stmt->close();
            $conn->close();
            header("Location: pages/login.php?error=invalid_password");
            exit;
        }
    } else {
        $stmt->close();
        $conn->close();
        header("Location: pages/login.php?error=user_not_found");
        exit;
    }
}
?>