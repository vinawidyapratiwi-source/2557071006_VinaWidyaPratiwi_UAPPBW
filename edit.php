<?php
require 'koneksi.php';
wajib_login();

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);

$stmt = mysqli_prepare($koneksi, "SELECT * FROM peserta_event WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$data) {
    $_SESSION['pesan'] = "Data peserta tidak ditemukan.";
    header("Location: index.php");
    exit;
}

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
        // tampilkan kembali input terakhir
        $data = array_merge($data, [
            'kode_tiket' => $kode, 'nama_peserta' => $nama, 'instansi' => $instansi,
            'jumlah_tiket' => $jumlah, 'jenis_peserta' => $jenis, 'fasilitas' => $fasil,
            'tanggal_daftar' => $tanggal, 'jam_sesi' => $jam
        ]);
    } else {
        $upd = mysqli_prepare($koneksi,
            "UPDATE peserta_event SET kode_tiket=?, nama_peserta=?, instansi=?, jumlah_tiket=?, jenis_peserta=?, fasilitas=?, tanggal_daftar=?, jam_sesi=? WHERE id=?");
        mysqli_stmt_bind_param($upd, "sssissssi", $kode, $nama, $instansi, $jumlah, $jenis, $fasil, $tanggal, $jam, $id);
        if (mysqli_stmt_execute($upd)) {
            $_SESSION['pesan'] = "Data peserta berhasil diperbarui.";
            header("Location: index.php");
            exit;
        } else {
            $error = "Gagal memperbarui data.";
        }
    }
}

$fasilitas_terpilih = array_map('trim', explode(",", (string) $data['fasilitas']));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Peserta - <?= e(NAMA_EVENT) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="header-utama">
    <nav class="navbar">
        <a href="dashboard.php" class="brand"><?= e(NAMA_EVENT) ?></a>
        <ul class="menu">
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="index.php" class="aktif">Data Peserta</a></li>
            <li><a href="tambah.php">Tambah Peserta</a></li>
            <li><a href="logout.php" class="btn-keluar">Logout (<?= e($_SESSION['nama']) ?>)</a></li>
        </ul>
    </nav>
</header>

<main class="konten">
    <section class="card">
        <h1>Edit Peserta</h1>
        <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>

        <form method="POST" action="edit.php?id=<?= (int) $id ?>" class="form-grid">
            <input type="hidden" name="id" value="<?= (int) $id ?>">
            <input type="hidden" name="nama_panitia" value="<?= e($_SESSION['nama']) ?>">

            <fieldset>
                <legend>Data Peserta</legend>
                <div class="baris-form">
                    <label for="kode_tiket">Kode Tiket</label>
                    <input type="text" id="kode_tiket" name="kode_tiket" list="saran-kode" maxlength="20"
                           value="<?= e($data['kode_tiket']) ?>" required>
                    <datalist id="saran-kode">
                        <option value="EVT-VIP-01">
                        <option value="EVT-REG-02">
                        <option value="EVT-REG-03">
                        <option value="EVT-STD-04">
                    </datalist>
                </div>
                <div class="baris-form">
                    <label for="nama_peserta">Nama Peserta</label>
                    <input type="text" id="nama_peserta" name="nama_peserta" maxlength="100"
                           value="<?= e($data['nama_peserta']) ?>" required>
                </div>
                <div class="baris-form">
                    <label for="instansi">Instansi / Asal Kampus</label>
                    <select id="instansi" name="instansi" required>
                        <option value="">-- Pilih Instansi --</option>
                        <?php foreach ($daftar_instansi as $ins): ?>
                            <option value="<?= e($ins) ?>" <?= $data['instansi'] === $ins ? 'selected' : '' ?>><?= e($ins) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="baris-form">
                    <label for="jumlah_tiket">Jumlah Tiket</label>
                    <input type="number" id="jumlah_tiket" name="jumlah_tiket" min="1"
                           value="<?= e($data['jumlah_tiket']) ?>" required>
                </div>
            </fieldset>

            <fieldset>
                <legend>Detail Pendaftaran</legend>
                <div class="baris-form">
                    <span class="label-grup">Jenis Peserta</span>
                    <label><input type="radio" name="jenis_peserta" value="Mahasiswa" required
                        <?= $data['jenis_peserta'] === 'Mahasiswa' ? 'checked' : '' ?>> Mahasiswa</label>
                    <label><input type="radio" name="jenis_peserta" value="Umum"
                        <?= $data['jenis_peserta'] === 'Umum' ? 'checked' : '' ?>> Umum</label>
                </div>
                <div class="baris-form">
                    <span class="label-grup">Fasilitas Tambahan</span>
                    <label><input type="checkbox" name="fasilitas[]" value="Sertifikat Cetak"
                        <?= in_array("Sertifikat Cetak", $fasilitas_terpilih) ? 'checked' : '' ?>> Sertifikat Cetak</label>
                    <label><input type="checkbox" name="fasilitas[]" value="Modul Workshop"
                        <?= in_array("Modul Workshop", $fasilitas_terpilih) ? 'checked' : '' ?>> Modul Workshop</label>
                    <label><input type="checkbox" name="fasilitas[]" value="Makan Siang"
                        <?= in_array("Makan Siang", $fasilitas_terpilih) ? 'checked' : '' ?>> Makan Siang</label>
                </div>
                <div class="baris-form">
                    <label for="tanggal_daftar">Tanggal Daftar</label>
                    <input type="date" id="tanggal_daftar" name="tanggal_daftar"
                           value="<?= e($data['tanggal_daftar']) ?>" required>
                </div>
                <div class="baris-form">
                    <label for="jam_sesi">Jam Sesi</label>
                    <input type="time" id="jam_sesi" name="jam_sesi"
                           value="<?= e(substr($data['jam_sesi'], 0, 5)) ?>" required>
                </div>
            </fieldset>

            <div class="aksi-form">
                <button type="submit" class="btn">Simpan Perubahan</button>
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
