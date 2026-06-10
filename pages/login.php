<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SMKS Musda Perbaungan</title>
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
                    <h2>Masuk ke Portal</h2>
                    <p>Sistem Informasi Biodata Siswa Terpadu</p>
                </div>

                <form action="../proses_login.php" method="POST" class="login-form">
                    <div class="input-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" placeholder="Masukkan username atau NIS anda" required>
                        <?php 
                            if (isset($_GET['error']) && $_GET['error'] == 'user_not_found') {
                                echo "<small style='color:red'>Username tidak ditemukan.</small>";
                            }
                        ?>
                    </div>

                    <div class="input-group">
                        <div class="label-row">
                            <label for="password">Kata Sandi</label>
                            <a href="#lupa" class="forgot-password">Lupa Password?</a>
                        </div>
                        <input type="password" id="password" name="password" placeholder="Masukkan kata sandi" required>
                        <?php 
                            if (isset($_GET['error']) && $_GET['error'] == 'invalid_password') {
                                echo "<small style='color:red'>Kata sandi salah.</small>";
                            }
                        ?>
                    </div>

                    <div class="checkbox-group">
                        <input type="checkbox" id="remember" name="remember">
                        <label for="remember">Ingat Saya</label>
                    </div>

                    <button type="submit" class="btn-submit">
                        Masuk 
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m10 17 5-5-5-5"/><path d="M15 12H3"/><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/></svg>
                    </button>

                    <div class="register-link">
                        <p>Belum punya akun? <a href="register.php">Daftar Sekarang</a></p>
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