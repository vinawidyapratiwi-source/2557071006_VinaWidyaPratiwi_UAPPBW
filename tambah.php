<?php
require 'koneksi.php';
wajib_login();

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode     = trim($_POST['kode_tiket'] ?? '');
    $nama     = trim($_POST['nama_peserta'] ?? '');
    $instansi = $_POST['instansi'] ?? '';
    $jumlah   = (int) ($_POST['jumlah_tiket'] ?? 0);
    $jenis    = $_POST['jenis_peserta'] ?? '';
    $fasil    = implode(", ", $_POST['fasilitas'] ?? []);
    $tanggal  = $_POST['tanggal_daftar'] ?? '';
    $jam      = $_POST['jam_sesi'] ?? '';

    if ($kode === '' || $nama === '' || $instansi === '' || $jumlah < 1 || $jenis === '' || $tanggal === '' || $jam === '') {
        $error = "Semua kolom wajib diisi dengan benar.";
    } else {
        $stmt = mysqli_prepare($koneksi,
            "INSERT INTO peserta_event (kode_tiket, nama_peserta, instansi, jumlah_tiket, jenis_peserta, fasilitas, tanggal_daftar, jam_sesi)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sssissss", $kode, $nama, $instansi, $jumlah, $jenis, $fasil, $tanggal, $jam);
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['pesan'] = "Data peserta berhasil ditambahkan.";
            header("Location: index.php");
            exit;
        } else {
            $error = "Gagal menyimpan data.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Peserta - <?= e(NAMA_EVENT) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="header-utama">
    <nav class="navbar">
        <a href="dashboard.php" class="brand"><?= e(NAMA_EVENT) ?></a>
        <ul class="menu">
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="index.php">Data Peserta</a></li>
            <li><a href="tambah.php" class="aktif">Tambah Peserta</a></li>
            <li><a href="logout.php" class="btn-keluar">Logout (<?= e($_SESSION['nama']) ?>)</a></li>
        </ul>
    </nav>
</header>

<main class="konten">
    <section class="card">
        <h1>Tambah Peserta</h1>
        <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>

        <form method="POST" action="tambah.php" class="form-grid">
            <input type="hidden" name="nama_panitia" value="<?= e($_SESSION['nama']) ?>">

            <fieldset>
                <legend>Data Peserta</legend>
                <div class="baris-form">
                    <label for="kode_tiket">Kode Tiket</label>
                    <input type="text" id="kode_tiket" name="kode_tiket" list="saran-kode" maxlength="20" required>
                    <datalist id="saran-kode">
                        <option value="EVT-VIP-01">
                        <option value="EVT-REG-02">
                        <option value="EVT-REG-03">
                        <option value="EVT-STD-04">
                    </datalist>
                </div>
                <div class="baris-form">
                    <label for="nama_peserta">Nama Peserta</label>
                    <input type="text" id="nama_peserta" name="nama_peserta" maxlength="100" required>
                </div>
                <div class="baris-form">
                    <label for="instansi">Instansi / Asal Kampus</label>
                    <select id="instansi" name="instansi" required>
                        <option value="">-- Pilih Instansi --</option>
                        <?php foreach ($daftar_instansi as $ins): ?>
                            <option value="<?= e($ins) ?>"><?= e($ins) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="baris-form">
                    <label for="jumlah_tiket">Jumlah Tiket</label>
                    <input type="number" id="jumlah_tiket" name="jumlah_tiket" min="1" value="1" required>
                </div>
            </fieldset>

            <fieldset>
                <legend>Detail Pendaftaran</legend>
                <div class="baris-form">
                    <span class="label-grup">Jenis Peserta</span>
                    <label><input type="radio" name="jenis_peserta" value="Mahasiswa" required> Mahasiswa</label>
                    <label><input type="radio" name="jenis_peserta" value="Umum"> Umum</label>
                </div>
                <div class="baris-form">
                    <span class="label-grup">Fasilitas Tambahan</span>
                    <label><input type="checkbox" name="fasilitas[]" value="Sertifikat Cetak"> Sertifikat Cetak</label>
                    <label><input type="checkbox" name="fasilitas[]" value="Modul Workshop"> Modul Workshop</label>
                    <label><input type="checkbox" name="fasilitas[]" value="Makan Siang"> Makan Siang</label>
                </div>
                <div class="baris-form">
                    <label for="tanggal_daftar">Tanggal Daftar</label>
                    <input type="date" id="tanggal_daftar" name="tanggal_daftar" required>
                </div>
                <div class="baris-form">
                    <label for="jam_sesi">Jam Sesi</label>
                    <input type="time" id="jam_sesi" name="jam_sesi" required>
                </div>
            </fieldset>

            <div class="aksi-form">
                <button type="submit" class="btn">Simpan</button>
                <a href="index.php" class="btn btn-abu">Batal</a>
            </div>
        </form>
    </section>
</main>

<footer class="footer-utama">
    <p>&copy; 2026 <?= e(NAMA_EVENT) ?> - <?= e(PENYELENGGARA) ?></p>
</footer>
</body>
</html>
