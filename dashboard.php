<?php
require 'koneksi.php';
wajib_login();

$total_peserta = hitung_data("SELECT COUNT(*) FROM peserta_event");
$total_tiket   = hitung_data("SELECT COALESCE(SUM(jumlah_tiket),0) FROM peserta_event");
$total_mhs     = hitung_data("SELECT COUNT(*) FROM peserta_event WHERE jenis_peserta = 'Mahasiswa'");
$total_umum    = hitung_data("SELECT COUNT(*) FROM peserta_event WHERE jenis_peserta = 'Umum'");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?= e(NAMA_EVENT) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="header-utama">
    <nav class="navbar">
        <a href="dashboard.php" class="brand"><?= e(NAMA_EVENT) ?></a>
        <ul class="menu">
            <li><a href="dashboard.php" class="aktif">Dashboard</a></li>
            <li><a href="index.php">Data Peserta</a></li>
            <li><a href="tambah.php">Tambah Peserta</a></li>
            <li><a href="#aturan-acara">Aturan Acara</a></li>
            <li><a href="logout.php" class="btn-keluar">Logout (<?= e($_SESSION['nama']) ?>)</a></li>
        </ul>
    </nav>
</header>

<main class="konten">
    <section class="hero">
        <img src="assets/banner.svg" alt="Banner <?= e(NAMA_EVENT) ?>" width="720" height="180" class="banner">
        <h1>Selamat datang, <?= e($_SESSION['nama']) ?>!</h1>
        <p><?= e(PENYELENGGARA) ?> menyelenggarakan rangkaian seminar dan workshop teknologi.
           Kelola pendaftaran peserta melalui <?= e(NAMA_EVENT) ?>.</p>
    </section>

    <section class="grid-kartu">
        <article class="card kartu-ringkasan">
            <span class="badge badge-biru">Total</span>
            <h3>Peserta Terdaftar</h3>
            <p class="angka"><?= $total_peserta ?></p>
        </article>
        <article class="card kartu-ringkasan">
            <span class="badge badge-hijau">Tiket</span>
            <h3>Tiket Terjual</h3>
            <p class="angka"><?= $total_tiket ?></p>
        </article>
        <article class="card kartu-ringkasan">
            <span class="badge badge-ungu">Mahasiswa</span>
            <h3>Peserta Mahasiswa</h3>
            <p class="angka"><?= $total_mhs ?></p>
        </article>
        <article class="card kartu-ringkasan">
            <span class="badge badge-oranye">Umum</span>
            <h3>Peserta Umum</h3>
            <p class="angka"><?= $total_umum ?></p>
        </article>
    </section>

    <section class="card" id="rundown">
        <h2>Rundown Acara</h2>
        <div class="tabel-wrapper">
        <table class="tabel-rundown">
            <thead>
                <tr>
                    <th rowspan="2">Hari</th>
                    <th colspan="2">Sesi Kegiatan</th>
                    <th rowspan="2">Lokasi</th>
                </tr>
                <tr>
                    <th>Sesi Pagi</th>
                    <th>Sesi Siang</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Hari ke-1</td>
                    <td>Seminar Nasional AI</td>
                    <td>Workshop Web Modern</td>
                    <td>Aula Gedung G</td>
                </tr>
                <tr>
                    <td>Hari ke-2</td>
                    <td>Workshop Keamanan Siber</td>
                    <td>Kompetisi UI/UX</td>
                    <td>Lab Komputer 1 &amp; 2</td>
                </tr>
                <tr>
                    <td colspan="4" class="catatan">Catatan: Peserta wajib melakukan registrasi ulang 30 menit sebelum sesi dimulai</td>
                </tr>
            </tbody>
        </table>
        </div>
    </section>

    <section id="aturan-acara">
        <h2>Aturan &amp; Informasi Acara</h2>

        <article class="box-ketentuan">
            <h3>Alur Registrasi Ulang Peserta</h3>
            <ol>
                <li>Datang 30 menit sebelum sesi dimulai.</li>
                <li>Tunjukkan kode tiket kepada panitia.</li>
                <li>Panitia memverifikasi data peserta.</li>
                <li>Peserta menerima kartu tanda peserta dan fasilitas.</li>
            </ol>
        </article>

        <article class="box-ketentuan">
            <h3>Daftar Sesi Workshop</h3>
            <ul>
                <?php foreach ($daftar_sesi as $sesi): ?>
                    <li><?= e($sesi) ?></li>
                <?php endforeach; ?>
            </ul>
        </article>

        <div class="bersih"></div>
    </section>

    <aside class="card aside-info">
        <h3>Informasi Lanjutan</h3>
        <p>Informasi kampus penyelenggara dapat dilihat di
            <a href="https://www.unila.ac.id" target="_blank" rel="noopener">situs resmi Universitas Lampung</a>.
            Kembali ke <a href="#rundown">rundown acara</a>.</p>
    </aside>
</main>

<footer class="footer-utama">
    <p>&copy; 2026 <?= e(NAMA_EVENT) ?> - <?= e(PENYELENGGARA) ?></p>
</footer>
</body>
</html>
