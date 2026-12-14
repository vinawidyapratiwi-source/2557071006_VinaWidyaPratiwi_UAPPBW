CREATE DATABASE IF NOT EXISTS db_uap_simevent;
USE db_uap_simevent;

CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(50) UNIQUE,
    email VARCHAR(100),
    password VARCHAR(255)
);

CREATE TABLE IF NOT EXISTS peserta_event (
    id INT PRIMARY KEY AUTO_INCREMENT,
    kode_tiket VARCHAR(20),
    nama_peserta VARCHAR(100),
    instansi VARCHAR(100),
    jumlah_tiket INT,
    jenis_peserta VARCHAR(30),
    fasilitas VARCHAR(150),
    tanggal_daftar DATE,
    jam_sesi TIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO peserta_event (kode_tiket, nama_peserta, instansi, jumlah_tiket, jenis_peserta, fasilitas, tanggal_daftar, jam_sesi) VALUES
('EVT-VIP-01', 'Budi Santoso', 'Universitas Lampung', 1, 'Mahasiswa', 'Sertifikat Cetak, Makan Siang', '2026-12-10', '08:00:00'),
('EVT-REG-02', 'Siti Aisyah', 'Institut Teknologi Sumatera', 2, 'Umum', 'Modul Workshop', '2026-12-11', '13:00:00'),
('EVT-REG-03', 'Andi Pratama', 'Universitas Teknokrat Indonesia', 1, 'Mahasiswa', 'Sertifikat Cetak, Modul Workshop, Makan Siang', '2026-12-12', '08:00:00');
