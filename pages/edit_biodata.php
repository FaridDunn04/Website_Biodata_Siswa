<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. KONEKSI DATABASE
$conn = new mysqli("localhost", "root", "", "db_biodata");

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Set charset agar karakter teks dibaca akurat
$conn->set_charset("utf8");

// 2. AMBIL ID DARI URL & AMBIL DATA LAMA SISWA
if (!isset($_GET['id'])) {
    header("Location: biodata.php");
    exit();
}
$id = $conn->real_escape_string($_GET['id']);
$result = $conn->query("SELECT * FROM biodata WHERE id = '$id'");
$data = $result->fetch_assoc();

if (!$data) {
    die("Data siswa tidak ditemukan!");
}

// 3. LOGIKA JIKA FORM DI-SUBMIT (PROSES UPDATE LENGKAP)
if (isset($_POST['update'])) {
    $nama          = $conn->real_escape_string($_POST['nama']);
    $nis           = $conn->real_escape_string($_POST['nis']);
    $kelas         = $conn->real_escape_string($_POST['kelas']);
    $jurusan       = $conn->real_escape_string($_POST['jurusan']);
    $jenis_kelamin = $conn->real_escape_string($_POST['jenis_kelamin']);
    $alamat        = $conn->real_escape_string($_POST['alamat']);
    $hobi          = $conn->real_escape_string($_POST['hobi']);
    $cita_cita     = $conn->real_escape_string($_POST['cita_cita']);

    // Query Update diperbarui untuk mencakup semua kolom tabel
    $sql_update = "UPDATE biodata SET 
                    nama = '$nama', 
                    nis = '$nis', 
                    kelas = '$kelas', 
                    jurusan = '$jurusan', 
                    jenis_kelamin = '$jenis_kelamin', 
                    alamat = '$alamat', 
                    hobi = '$hobi', 
                    cita_cita = '$cita_cita' 
                  WHERE id = '$id'";
    
    if ($conn->query($sql_update) === TRUE) {
        $_SESSION['sukses'] = "Biodata siswa atas nama " . htmlspecialchars($nama) . " berhasil diperbarui!";
        header("Location: biodata.php");
        exit();
    } else {
        $error_msg = "Gagal memperbarui data: " . $conn->error;
    }
}

$page = 'data_biodata';
include 'layout/header.php';
?>

<div class="content-header">
    <div>
        <h1>Edit Biodata Siswa</h1>
        <p>Ubah informasi data lengkap peserta didik secara akurat.</p>
    </div>
</div>

<?php if (isset($error_msg)): ?>
    <div class="alert-danger-box" style="background: #FEE2E2; color: #991B1B; padding: 12px; border-radius: 8px; margin-bottom: 16px;">
        <span><?php echo $error_msg; ?></span>
    </div>
<?php endif; ?>

<div class="form-card-container" style="background:#fff; padding:28px; border-radius:12px; border:1px solid #E2E8F0; max-width: 700px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
    <form action="" method="POST">
        
        <div style="margin-bottom: 16px;">
            <label style="display:block; margin-bottom:8px; font-weight:600; color: #334155;">Nama Lengkap</label>
            <input type="text" name="nama" value="<?php echo htmlspecialchars($data['nama']); ?>" required style="width:100%; padding:10px; border-radius:6px; border:1px solid #CBD5E1; font-size: 0.95rem;">
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
            <div>
                <label style="display:block; margin-bottom:8px; font-weight:600; color: #334155;">NIS</label>
                <input type="text" name="nis" value="<?php echo htmlspecialchars($data['nis']); ?>" required style="width:100%; padding:10px; border-radius:6px; border:1px solid #CBD5E1; font-size: 0.95rem;">
            </div>
            <div>
                <label style="display:block; margin-bottom:8px; font-weight:600; color: #334155;">Jenis Kelamin</label>
                <select name="jenis_kelamin" required style="width:100%; padding:10px; border-radius:6px; border:1px solid #CBD5E1; font-size: 0.95rem; background: #fff;">
                    <option value="Laki-laki" <?php echo ($data['jenis_kelamin'] == 'Laki-laki') ? 'selected' : ''; ?>>Laki-laki</option>
                    <option value="Perempuan" <?php echo ($data['jenis_kelamin'] == 'Perempuan') ? 'selected' : ''; ?>>Perempuan</option>
                </select>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
            <div>
                <label style="display:block; margin-bottom:8px; font-weight:600; color: #334155;">Kelas</label>
                <input type="text" name="kelas" value="<?php echo htmlspecialchars($data['kelas']); ?>" required placeholder="Contoh: XII" style="width:100%; padding:10px; border-radius:6px; border:1px solid #CBD5E1; font-size: 0.95rem;">
            </div>
            <div>
                <label style="display:block; margin-bottom:8px; font-weight:600; color: #334155;">Jurusan</label>
                <input type="text" name="jurusan" value="<?php echo htmlspecialchars($data['jurusan']); ?>" required placeholder="Contoh: Rekayasa Perangkat Lunak" style="width:100%; padding:10px; border-radius:6px; border:1px solid #CBD5E1; font-size: 0.95rem;">
            </div>
        </div>

        <div style="margin-bottom: 16px;">
            <label style="display:block; margin-bottom:8px; font-weight:600; color: #334155;">Alamat Rumah</label>
            <textarea name="alamat" required style="width:100%; padding:10px; border-radius:6px; border:1px solid #CBD5E1; height:75px; font-size: 0.95rem; resize: vertical;"><?php echo htmlspecialchars($data['alamat']); ?></textarea>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 20px;">
            <div>
                <label style="display:block; margin-bottom:8px; font-weight:600; color: #334155;">Hobi</label>
                <input type="text" name="hobi" value="<?php echo htmlspecialchars($data['hobi']); ?>" style="width:100%; padding:10px; border-radius:6px; border:1px solid #CBD5E1; font-size: 0.95rem;">
            </div>
            <div>
                <label style="display:block; margin-bottom:8px; font-weight:600; color: #334155;">Cita-Cita</label>
                <input type="text" name="cita_cita" value="<?php echo htmlspecialchars($data['cita_cita']); ?>" style="width:100%; padding:10px; border-radius:6px; border:1px solid #CBD5E1; font-size: 0.95rem;">
            </div>
        </div>

        <div style="display:flex; gap:12px; margin-top:28px; border-top: 1px solid #E2E8F0; padding-top: 20px;">
            <button type="submit" name="update" style="background:#2563EB; color:#fff; border:none; padding:11px 24px; border-radius:6px; cursor:pointer; font-weight:600; font-size: 0.95rem; transition: background 0.2s;">
                <i class="fa-solid fa-floppy-disk" style="margin-right: 6px;"></i> Simpan Perubahan
            </button>
            <a href="biodata.php" style="background:#64748B; color:#fff; text-decoration:none; padding:11px 24px; border-radius:6px; font-weight:600; font-size: 0.95rem; text-align: center;">
                Batal
            </a>
        </div>
    </form>
</div>

<?php include 'layout/footer.php'; ?>