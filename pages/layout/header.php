<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("location: login.php?pesan=belum_login");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMKS Musda Perbauangan</title>
    <link rel="stylesheet" href="./layout/layout.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    
    <aside class="sidebar">
        <div class="sidebar-brand">
            <img src="../assets/images/musda.png" alt="Logo SMKS Musda" class="brand-logo">
            <div class="brand-text">
                <h2>SMKS Musda</h2>
                <p>Sistem Informasi Siswa</p>
            </div>
        </div>
        
        <nav class="sidebar-menu">
            <ul>
                <li class="nav-item <?php echo (isset($page) && $page == 'beranda') ? 'active' : ''; ?>">
                    <a href="beranda.php"><i class="fa-solid fa-house"></i> Beranda</a>
                </li>
                
                <li class="nav-item <?php echo (isset($page) && $page == 'form_biodata') ? 'active' : ''; ?>">
                    <a href="form_biodata.php"><i class="fa-solid fa-file-pen"></i> Form Biodata</a>
                </li>
                
                <li class="nav-item <?php echo (isset($page) && $page == 'data_biodata') ? 'active' : ''; ?>">
                    <a href="biodata.php"><i class="fa-solid fa-table-list"></i> Data Biodata</a>
                </li>
                
                <li class="nav-item <?php echo (isset($page) && $page == 'galeri') ? 'active' : ''; ?>">
                    <a href="galeri.php"><i class="fa-solid fa-image"></i> Galeri</a>
                </li>
            </ul>
        </nav>

        <div class="sidebar-footer">
            <a href="../../logout.php" class="logout-btn"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        </div>
    </aside>

    <div class="main-content">
        
        <header class="navbar-top">
            <div class="navbar-left">
                <div class="icon-wrapper">
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.42 10.922a1 1 0 0 0-.019-1.838L12.83 5.18a2 2 0 0 0-1.66 0L2.6 9.08a1 1 0 0 0 0 1.832l8.57 3.908a2 2 0 0 0 1.66 0z"/><path d="M22 10v6"/><path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5"/></svg>
                </div>
                <span class="sub-title">Biodata Mahasiswa</span>
            </div>
            <div class="navbar-right">
                <button class="nav-icon-btn" aria-label="Notifikasi">
                    <i class="fa-regular fa-bell"></i>
                </button>
                <button class="nav-icon-btn" aria-label="Bantuan">
                    <i class="fa-regular fa-circle-question"></i>
                </button>
            </div>
        </header>

        <main class="content-body">
