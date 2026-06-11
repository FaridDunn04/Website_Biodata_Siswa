Tahap Pertama :
- Cek php , buka cdm masukkan perintah : php -v
- Kalau belum ada install php dulu
- Aktifkan MySQL dan Apache di Exampp
- Buka localhost dengan tekan tombol Admin di samping tombol start
- Buat database dengan nama : db_biodata
- tidak usah buat tabel nya dulu

Tahap Dua:
- Buat Folder dengan nama : BiodataSiswa
- Buka Folder BiodataSiswa di Vs Code
- Buat dulu 4 Folder dan 8 file yang sejajar:
			>Folder :
				-assets
				-config
				-database
				-pages
			>File :
				-hapus_biodata.php
				-index.html
				-logout.php
				-proses_login.php
				-proses_registrasi.php
				-simpan_biodata.php
				-style.css
				-update_biodata.php
- Di dalam folder assets buat folder : -images , yang di dalam nya di taro file foto foto 
- di dalam folder config buat 2 file:  -koneksi.php dan -migrate.php
- di dalam folder database buat 1 file : - database.sql
- di dalam pages buat 1 folder dan 7 file yaitu : >folder :-layout
						  > file :
							-beranda.php
							-biodata.php
							-edit_biodata.php
							-form_biodata.php
							-galeri.php
							-login.php
							-register.php
- di dalam folder layout yang ada di dalam  pages itu terdapat 3 file : -footer.php
									-header.php
									-layout.css

- Kalau udah jadi struktur folder nya, isi dulu file koneksi.php dan migrate.php yang ada di folder config
- isi juga file database.sql yang ada di dalam folder database
- kalau sudah terisi ketiga file, pastikan lagi di exampp MySQL dan Apache nya udah di nyalain , lalu buka localhost dengan tekan tombol admin di exampp , dan buat database db_biodata
- jika sudah di lakukan semua lanjut tahap 3

Tahap Tiga:
- Buka terminal di vscode : titik tiga atas -> terminal -> new terminal
- ketik perintah : php config/migrate.php
- jika bacaan nya berhasil coba cek database yang di localhost apakah sudah terbuat tabel nya, jika sudah berarti berhasil untuk tahap 3


Tahap ke empat:
- ngoding semua file yang ada 
- utamakan ngoding dari file index.html->pages->login.php->register.php->proses_login.php->proses_registrasi.php->layout->header.php->footer.php->layout.css -> lalu turun ke beranda , lalu setiap ngoding misal form_biodata.php koding dulu yang berhubungan dengan halamn itu, yaitu update_biodata.php dan edit_biodata.php dan hapus_biodata.php

- setelah ngoding semua nya jalan kan perintah di terminal : php -S localhost:8000
lalu salin http nya dan buka di browser dan paste

- pages -> register.php   : kesalahan ()