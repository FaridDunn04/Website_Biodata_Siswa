<?php $page = 'form_biodata'; include 'layout/header.php'; ?>

<div class="form-header-text">
    <h1>Form Biodata</h1>
    <p>Lengkapi data diri secara akurat untuk pembaruan basis data sekolah.</p>
</div>


<div class="form-container">
    <form action="../simpan_biodata.php" method="POST">
        
        <fieldset class="form-section">
            <legend><i class="fa-solid fa-user"></i> Informasi Personal</legend>
            
            <div class="form-grid-2">
                <div class="form-group">
                    <label for="nama_lengkap">Nama Lengkap</label>
                    <input type="text" id="nama_lengkap" name="nama_lengkap" placeholder="Masukkan nama lengkap" required>
                </div>
                <div class="form-group">
                    <label for="nis">NIS (Nomor Induk Siswa)</label>
                    <input type="text" id="nis" name="nis" placeholder="Masukkan NIS" required>
                </div>
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="kelas">Kelas</label>
                    <select id="kelas" name="kelas" required>
                        <option value="" disabled selected>Pilih Kelas</option>
                        <option value="X">Kelas X</option>
                        <option value="XI">Kelas XI</option>
                        <option value="XII">Kelas XII</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="jurusan">Jurusan</label>
                    <select id="jurusan" name="jurusan" required>
                        <option value="" disabled selected>Pilih Jurusan</option>
                        <option value="TKJ">Teknik Komputer & Jaringan (TKJ)</option>
                        <option value="TSM">Teknik Sepeda Motor (TSM)</option>
                        <option value="TKR">Teknik Kendaraan Ringan (TKR)</option>
                        <option value="SI">Sistem Informasi</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Jenis Kelamin</label>
                <div class="radio-group">
                    <label class="radio-label">
                        <input type="radio" name="jenis_kelamin" value="Laki-laki" required>
                        <span>Laki-laki</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="jenis_kelamin" value="Perempuan">
                        <span>Perempuan</span>
                    </label>
                </div>
            </div>
        </fieldset>

        <fieldset class="form-section">
            <legend><i class="fa-solid fa-location-dot"></i> Detail Domisili & Aspirasi</legend>
            
            <div class="form-group">
                <label for="alamat">Alamat Lengkap</label>
                <textarea id="alamat" name="alamat" rows="4" placeholder="Masukkan alamat lengkap rumah" required></textarea>
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="hobi">Hobi</label>
                    <input type="text" id="hobi" name="hobi" placeholder="Contoh: Coding, Olahraga">
                </div>
                <div class="form-group">
                    <label for="cita_cita">Cita-cita</label>
                    <input type="text" id="cita_cita" name="cita_cita" placeholder="Contoh: Software Engineer">
                </div>
            </div>
        </fieldset>

        <div class="form-actions">
            <button type="reset" class="btn-reset">Reset</button>
            <button type="submit" class="btn-submit"><i class="fa-solid fa-floppy-disk"></i> Simpan Data</button>
        </div>

    </form>
</div>
    
<?php include 'layout/footer.php'; ?>