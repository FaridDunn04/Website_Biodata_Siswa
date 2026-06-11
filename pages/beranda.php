<?php $page = 'beranda'; include 'layout/header.php'; ?>

<div class="welcome-banner">
    <h1>Selamat Datang di Portal Biodata Siswa</h1>
    <p>Kelola data identitas diri Anda melalui platform resmi SMKS Musda Perbaungan. Pastikan informasi yang Anda masukkan akurat untuk keperluan administrasi sekolah.</p>
</div>

<div class="form-grid-2">
    
    <div class="action-card">
        <div class="action-icon-wrapper">
            <i class="fa-solid fa-clipboard-list"></i>
        </div>
        <h3>Mulai Isi Biodata</h3>
        <p>Lengkapi data pribadi, orang tua, dan alamat domisili terbaru Anda.</p>
        <a href="form_biodata.php" class="action-link primary">
            Lanjutkan <i class="fa-solid fa-arrow-right"></i>
        </a>
    </div>

    <div class="action-card">
        <div class="action-icon-wrapper">
            <i class="fa-solid fa-eye"></i>
        </div>
        <h3>Lihat Data Biodata</h3>
        <p>Periksa kembali data yang telah Anda kirimkan untuk validasi akademik.</p>
        <a href="biodata.php" class="action-link secondary">
            Lihat Detail <i class="fa-solid fa-arrow-right"></i>
        </a>
    </div>

</div>

<?php include 'layout/footer.php'; ?>