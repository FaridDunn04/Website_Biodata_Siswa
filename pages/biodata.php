<?php 
// Memanggil file proses logika di atas
include '../update_biodata.php'; 

$page = 'data_biodata'; 
include 'layout/header.php'; 
?>

<div class="content-header">
    <div>
        <h1>Data Biodata Siswa</h1>
        <p>Kelola informasi lengkap seluruh peserta didik SMKS Musda Perbaungan.</p>
    </div>
    
    <div class="content-header-actions">
        <form action="" method="GET" class="search-form">
            <i class="fa-solid fa-magnifying-glass search-icon"></i>
            <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Cari nama atau NIS...">
        </form>
        <a href="form_biodata.php" class="btn-add-data">
            <i class="fa-solid fa-plus"></i> Tambah Data
        </a>
    </div>
</div>

<?php if (isset($_SESSION['sukses'])): ?>
    <div class="alert-success-box">
        <div class="alert-content">
            <i class="fa-solid fa-circle-check alert-icon"></i>
            <span><?php echo $_SESSION['sukses']; ?></span>
        </div>
        <button class="alert-close-btn" onclick="this.parentElement.style.display='none';">&times;</button>
    </div>
    <?php unset($_SESSION['sukses']); ?>
<?php endif; ?>

<div class="table-card-container">
    <div class="table-responsive">
        <table class="styled-table">
            <thead>
                <tr>
                    <th style="width: 5%;">NO</th>
                    <th style="width: 15%;">NAMA LENGKAP</th>
                    <th style="width: 10%;">NIS</th>
                    <th style="width: 10%;">KELAS</th>
                    <th style="width: 15%;">JURUSAN</th>
                    <th style="width: 5%;">L/P</th>
                    <th style="width: 20%;">ALAMAT</th>
                    <th style="width: 10%;">HOBI</th>
                    <th style="width: 10%;">CITA-CITA</th>
                    <th style="width: 5%;">AKSI</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($jumlah_tampil > 0): ?>
                    <?php $no = $no_awal; ?>
                    <?php while($row = $result_table->fetch_assoc()): ?>
                        <?php $lp = ($row['jenis_kelamin'] == 'Laki-laki') ? 'L' : 'P'; ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td class="text-primary-bold"><?php echo htmlspecialchars($row['nama']); ?></td>
                            <td><?php echo htmlspecialchars($row['nis']); ?></td>
                            <td><?php echo htmlspecialchars($row['kelas']); ?></td>
                            <td><?php echo htmlspecialchars($row['jurusan']); ?></td>
                            <td><?php echo $lp; ?></td>
                            <td><?php echo htmlspecialchars($row['alamat']); ?></td>
                            <td><?php echo htmlspecialchars($row['hobi']); ?></td>
                            <td><?php echo htmlspecialchars($row['cita_cita']); ?></td>
                            <td>
                                <a href="edit_biodata.php?id=<?php echo $row['id']; ?>" class="btn-edit-table" aria-label="Edit">
                                    <i class="fa-solid fa-pen"></i>
                                </a>
                                <a href="../hapus_biodata.php?id=<?php echo $row['id']; ?>" class="btn-delete-table" aria-label="Hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                    <i class="fa-solid fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="10" style="text-align: center; color: #94A3B8; padding: 30px;">
                            <i class="fa-solid fa-folder-open" style="font-size: 2rem; margin-bottom: 8px; display:block;"></i>
                            Data tidak ditemukan atau masih kosong.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="pagination-wrapper">
        <div class="pagination-info">
            Menampilkan <span><?php echo $jumlah_tampil; ?></span> dari <span><?php echo $total_siswa; ?></span> data siswa
        </div>
        <div class="pagination-buttons">
            <a href="?pagi=1&search=<?php echo urlencode($search); ?>" class="page-btn <?php echo ($halaman_aktif <= 1) ? 'disabled' : ''; ?>"><i class="fa-solid fa-angles-left"></i></a>
            <a href="?pagi=<?php echo $halaman_aktif - 1; ?>&search=<?php echo urlencode($search); ?>" class="page-btn <?php echo ($halaman_aktif <= 1) ? 'disabled' : ''; ?>"><i class="fa-solid fa-angle-left"></i></a>
            
            <?php for ($i = 1; $i <= $total_halaman; $i++): ?>
                <a href="?pagi=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>" class="page-btn <?php echo ($halaman_aktif == $i) ? 'active' : ''; ?>">
                    <?php echo $i; ?>
                </a>
            <?php endfor; ?>
            
            <a href="?pagi=<?php echo $halaman_aktif + 1; ?>&search=<?php echo urlencode($search); ?>" class="page-btn <?php echo ($halaman_aktif >= $total_halaman) ? 'disabled' : ''; ?>"><i class="fa-solid fa-angle-right"></i></a>
            <a href="?pagi=<?php echo $total_halaman; ?>&search=<?php echo urlencode($search); ?>" class="page-btn <?php echo ($halaman_aktif >= $total_halaman) ? 'disabled' : ''; ?>"><i class="fa-solid fa-angles-right"></i></a>
        </div>
    </div>
</div>

<div class="stats-grid-container">
    <div class="stat-card card-primary-dark">
        <div class="card-header-flex">
            <div class="stat-icon-wrapper"><i class="fa-solid fa-users"></i></div>
        </div>
        <div class="stat-content">
            <p class="stat-label">TOTAL SISWA</p>
            <h3><?php echo number_format($total_siswa); ?></h3>
        </div>
    </div>

    <div class="stat-card">
        <div class="card-header-flex">
            <div class="stat-icon-wrapper bg-light-blue"><i class="fa-solid fa-user-tie text-blue"></i></div>
        </div>
        <div class="stat-content">
            <p class="stat-label">SISWA LAKI-LAKI</p>
            <h3><?php echo number_format($total_laki); ?></h3>
        </div>
    </div>

    <div class="stat-card">
        <div class="card-header-flex">
            <div class="stat-icon-wrapper bg-light-pink"><i class="fa-solid fa-user-nurse text-pink"></i></div>
        </div>
        <div class="stat-content">
            <p class="stat-label">SISWA PEREMPUAN</p>
            <h3><?php echo number_format($total_perempuan); ?></h3>
        </div>
    </div>

    <div class="stat-card card-quote-bg">
        <div class="quote-content">
            <p class="quote-text">"Pendidikan adalah senjata paling ampuh untuk mengubah dunia."</p>
            <span class="quote-author">- NELSON MANDELA</span>
        </div>
        <i class="fa-solid fa-graduation-cap quote-watermark-icon"></i>
    </div>
</div>

<?php 
if (isset($conn)) { $conn->close(); }
include 'layout/footer.php'; 
?>