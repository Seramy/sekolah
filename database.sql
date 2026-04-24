CREATE DATABASE IF NOT EXISTS ekstrakurikuler;
USE ekstrakurikuler;

-- Tabel pengguna
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    role ENUM('admin', 'guru', 'siswa') DEFAULT 'siswa',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel ekstrakurikuler
CREATE TABLE ekskul (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama_ekskul VARCHAR(100) NOT NULL,
    pembina VARCHAR(100),
    jadwal VARCHAR(100),
    ruangan VARCHAR(50),
    kuota INT DEFAULT 30,
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel pendaftaran
CREATE TABLE pendaftaran (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    ekskul_id INT,
    tanggal_daftar DATE,
    status ENUM('pending', 'diterima', 'ditolak') DEFAULT 'pending',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (ekskul_id) REFERENCES ekskul(id) ON DELETE CASCADE
);

-- Tabel absensi
CREATE TABLE absensi (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    ekskul_id INT,
    tanggal DATE,
    status ENUM('hadir', 'izin', 'sakit', 'alpha') DEFAULT 'hadir',
    keterangan TEXT,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (ekskul_id) REFERENCES ekskul(id)
);

-- Tabel pengumuman
CREATE TABLE pengumuman (
    id INT PRIMARY KEY AUTO_INCREMENT,
    judul VARCHAR(200) NOT NULL,
    isi TEXT,
    created_by INT,
    tanggal DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id)
);

-- Insert data contoh
INSERT INTO users (username, password, nama_lengkap, role) VALUES 
('admin', MD5('admin123'), 'Administrator', 'admin'),
('guru1', MD5('guru123'), 'Bpk. Ahmad', 'guru');

INSERT INTO ekskul (nama_ekskul, pembina, jadwal, ruangan, kuota, deskripsi) VALUES
('Paskibra', 'Bpk. Budi', 'Jumat 15:00-17:00', 'Lapangan', 30, 'Ekstrakurikuler Pasukan Pengibar Bendera'),
('Basket', 'Ibu Citra', 'Rabu 14:00-16:00', 'Lapangan Basket', 25, 'Ekstrakurikuler Bola Basket'),
('Pramuka', 'Bpk. Dedi', 'Sabtu 07:00-10:00', 'Lapangan', 40, 'Gerakan Pramuka');