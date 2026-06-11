
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - SMKS Musda Perbaungan</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="app-container">
        
        <nav class="navbar">
            <div class="brand">
                <h3>SMKS Musda Perbaungan</h3>
            </div>
            <div class="nav-links">
                <a href="#bantuan" class="btn-help">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><path d="M12 17h.01"/></svg>
                    Bantuan
                </a>
            </div>
        </nav>

        <main class="main-content">
            <div class="login-card">
                <div class="card-header">
                    <div class="icon-wrapper">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.42 10.922a1 1 0 0 0-.019-1.838L12.83 5.18a2 2 0 0 0-1.66 0L2.6 9.08a1 1 0 0 0 0 1.832l8.57 3.908a2 2 0 0 0 1.66 0z"/><path d="M22 10v6"/><path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5"/></svg>
                    </div>
                    <h2>Daftar Akun</h2>
                    <p>Sistem Informasi Biodata Siswa Terpadu</p>
                </div>

                <form action="../proses_registrasi.php" method="POST" class="login-form">
                    
                    <div class="input-group">
                        <label for="name">Nama Lengkap</label>
                        <input type="text" id="name" name="name" placeholder="Masukkan nama lengkap" required>
                    </div>
                    
                    <div class="input-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" placeholder="Buat username baru" required>
                        <?php
                            if (isset($_GET['error']) && $_GET['error'] == 'username') {
                                echo "<small style='color:red'>Username sudah digunakan.</small>";
                            }
                        ?>
                    </div>
                    
                    <div class="input-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" placeholder="Masukkan alamat email aktif" required>
                        <?php
                            if (isset($_GET['error']) && $_GET['error'] == 'email') {
                                echo "<small style='color:red'>Email sudah digunakan.</small>";
                            }
                        ?>
                    </div>

                    <div class="input-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" placeholder="Buat kata sandi" required>
                    </div>

                    <div class="input-group">
                        <label for="confirm_password">Konfirmasi Password</label>
                        <input type="password" id="confirm_password" name="confirm_password" placeholder="Ketik ulang kata sandi" required>
                        <?php
                            if (isset($_GET['error']) && $_GET['error'] == 'password_mismatch') {
                                echo "<small style='color:red'>Password dan konfirmasi password tidak cocok.</small>";
                            }
                        ?>
                    </div>

                    <div class="checkbox-group">
                        <input type="checkbox" id="remember" name="remember" required>
                        <label for="remember" style="font-size: 0.8rem; line-height: 1.4;">Saya menyetujui <a href="#syarat" style="color: var(--primary); text-decoration: underline;">syarat & ketentuan</a> serta <a href="#kebijakan" style="color: var(--primary); text-decoration: underline;">Kebijakan Privasi</a> sekolah.</label>
                    </div>

                    <button type="submit" class="btn-submit">
                        Daftar Akun 
                    </button>

                    <div class="register-link">
                        <p>Sudah punya akun? <a href="login.php">Masuk sekarang</a></p>
                    </div>
                
                </form>
            </div>
        </main>

        <footer class="footer">
            <div class="footer-top">
                <div class="footer-brand">
                    <h3>SMKS Musda Perbaungan</h3>
                    <p>Sistem Informasi Biodata Siswa Terpadu.</p>
                </div>
                <div class="footer-links">
                    <a href="#kebijakan">Kebijakan Privasi</a>
                    <a href="#syarat">Syarat & Ketentuan</a>
                    <a href="#kontak">Kontak Sekolah</a>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2026 SMKS Musda Perbaungan. Dikembangkan untuk efisiensi akademik.</p>
            </div>
        </footer>
        
    </div>
</body>
</html>