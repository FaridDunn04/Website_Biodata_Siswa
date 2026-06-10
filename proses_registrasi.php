<?php

// Proses registrasi akan ditempatkan di sini

// Cek apakah form registrasi telah disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data dari form
    $name = $_POST['name'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validasi input (pastikan tidak kosong)
    if (empty($name) || empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        echo "Semua field harus diisi.";
        exit;
    }

    // Cek apakah password dan konfirmasi password cocok
    if ($password !== $confirm_password) {
        header("Location: pages/register.php?error=password_mismatch");
        exit;
    }

    // Koneksi ke database
    $host     = "localhost";
    $user     = "root";
    $dbPassword = "";
    $database = "db_biodata";

    $conn = new mysqli($host, $user, $dbPassword, $database);

    // Cek koneksi
    if ($conn->connect_error) {
        die("Koneksi gagal: " . $conn->connect_error);
    }

    // Cek apakah username atau email sudah digunakan
    $cekEmail= "SELECT * FROM users WHERE email = '$email'";
    $cekUsername = "SELECT * FROM users WHERE username = '$username'";
    $resultEmail = $conn->query($cekEmail);
    $resultUsername = $conn->query($cekUsername);

    if ($resultEmail->num_rows > 0) {
        header("Location: pages/register.php?error=email");
        exit;
    }

    if ($resultUsername->num_rows > 0) {
        header("Location: register.php?error=username");
        exit;

    }

    // Hash password sebelum disimpan
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Query untuk menambahkan user baru
    $sql = "INSERT INTO users (nama_lengkap, username, email, password) VALUES ('$name', '$username', '$email', '$hashed_password')";
    

    //kalau registrasi berhasil langsung ke halaman login
    // 
    if ($conn->query($sql) === TRUE) {
        header("Location: ./login.php");
        exit;
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    // Tutup koneksi
    $conn->close();
}
?>