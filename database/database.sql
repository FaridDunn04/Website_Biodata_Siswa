CREATE TABLE users(
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama_lengkap VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE biodata(
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    nis VARCHAR(30) NOT NULL,
    kelas VARCHAR(20) NOT NULL,
    jurusan VARCHAR(50) NOT NULL,
    jenis_kelamin VARCHAR(20) NOT NULL,
    alamat TEXT NOT NULL,
    hobi VARCHAR(100) NOT NULL,
    cita_cita VARCHAR(100) NOT NULL
);

INSERT INTO biodata
(nama, nis, kelas, jurusan, jenis_kelamin, alamat, hobi, cita_cita)
VALUES
('Ahmad Fauzi', '2024001', 'XI RPL 1', 'RPL', 'Laki-laki', 'Surakarta', 'Coding', 'Software Engineer'),
('Siti Aminah', '2024002', 'XI RPL 1', 'RPL', 'Perempuan', 'Karanganyar', 'Membaca', 'UI/UX Designer'),
('Budi Santoso', '2024003', 'XI TKJ 1', 'TKJ', 'Laki-laki', 'Klaten', 'Gaming', 'Network Engineer'),
('Dewi Lestari', '2024004', 'XI RPL 2', 'RPL', 'Perempuan', 'Boyolali', 'Menulis', 'Data Analyst'),
('Rizky Pratama', '2024005', 'XI TKJ 2', 'TKJ', 'Laki-laki', 'Sukoharjo', 'Futsal', 'Cyber Security Specialist'),
('Nabila Putri', '2024006', 'XI RPL 1', 'RPL', 'Perempuan', 'Wonogiri', 'Desain Grafis', 'Frontend Developer'),
('Fajar Nugroho', '2024007', 'XI TKJ 1', 'TKJ', 'Laki-laki', 'Sragen', 'Basket', 'System Administrator'),
('Ayu Maharani', '2024008', 'XI RPL 2', 'RPL', 'Perempuan', 'Surakarta', 'Fotografi', 'Mobile Developer'),
('Dimas Saputra', '2024009', 'XI TKJ 2', 'TKJ', 'Laki-laki', 'Karanganyar', 'Memancing', 'Cloud Engineer'),
('Putri Ananda', '2024010', 'XI RPL 1', 'RPL', 'Perempuan', 'Klaten', 'Melukis', 'Backend Developer'),
('Yoga Prasetyo', '2024011', 'XI TKJ 1', 'TKJ', 'Laki-laki', 'Boyolali', 'Badminton', 'Network Engineer'),
('Rina Oktavia', '2024012', 'XI RPL 2', 'RPL', 'Perempuan', 'Sukoharjo', 'Membaca Novel', 'Software Tester'),
('Andi Kurniawan', '2024013', 'XI TKJ 2', 'TKJ', 'Laki-laki', 'Wonogiri', 'Sepak Bola', 'IT Support'),
('Lina Marlina', '2024014', 'XI RPL 1', 'RPL', 'Perempuan', 'Sragen', 'Coding', 'Full Stack Developer'),
('Bagas Aditya', '2024015', 'XI TKJ 1', 'TKJ', 'Laki-laki', 'Surakarta', 'Musik', 'DevOps Engineer'),
('Nisa Rahmawati', '2024016', 'XI RPL 2', 'RPL', 'Perempuan', 'Karanganyar', 'Menari', 'Data Scientist'),
('Arif Setiawan', '2024017', 'XI TKJ 2', 'TKJ', 'Laki-laki', 'Klaten', 'Voli', 'Cyber Security Analyst'),
('Citra Permata', '2024018', 'XI RPL 1', 'RPL', 'Perempuan', 'Boyolali', 'Menulis Blog', 'Web Developer'),
('Galih Ramadhan', '2024019', 'XI TKJ 1', 'TKJ', 'Laki-laki', 'Sukoharjo', 'Gaming', 'Cloud Architect'),
('Indah Puspitasari', '2024020', 'XI RPL 2', 'RPL', 'Perempuan', 'Wonogiri', 'Memasak', 'Project Manager');