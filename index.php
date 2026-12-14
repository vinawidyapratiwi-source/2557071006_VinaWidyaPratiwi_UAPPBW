<?php
require 'koneksi.php';
wajib_login();

$cari        = trim($_GET['cari'] ?? '');
$f_instansi  = $_GET['instansi'] ?? '';
$f_jenis     = $_GET['jenis'] ?? '';

$sql   = "SELECT * FROM peserta_event WHERE 1=1";
$tipe  = "";
$param = [];

if ($cari !== '') {
    $sql  .= " AND (kode_tiket LIKE ? OR nama_peserta LIKE ? OR instansi LIKE ?)";
    $like  = "%" . $cari . "%";
    $tipe .= "sss";
    array_push($param, $like, $like, $like);
}
if ($f_instansi !== '') {
    $sql  .= " AND instansi = ?";
    $tipe .= "s";
    $param[] = $f_instansi;
}
if ($f_jenis !== '') {
    $sql  .= " AND jenis_peserta = ?";
    $tipe .= "s";
    $param[] = $f_jenis;
}
$sql .= " ORDER BY id DESC";

$stmt = mysqli_prepare($koneksi, $sql);
if ($tipe !== "") {
    mysqli_stmt_bind_param($stmt, $tipe, ...$param);
}
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);

$pesan = $_SESSION['pesan'] ?? '';
unset($_SESSION['pesan']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Peserta - <?= e(NAMA_EVENT) ?></title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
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
        <h1>Data Peserta Event</h1>

        <?php if ($pesan): ?><div class="alert alert-sukses"><?= e($pesan) ?></div><?php endif; ?>

        <form method="GET" action="index.php" class="form-cari">
            <fieldset>
                <legend>Pencarian &amp; Filter</legend>
                <div class="baris-inline">
                    <input type="search" name="cari" placeholder="Cari kode tiket / nama / instansi..." value="<?= e($cari) ?>">
                    <select name="instansi">
                        <option value="">Semua Instansi</option>
                        <?php foreach ($daftar_instansi as $ins): ?>
                            <option value="<?= e($ins) ?>" <?= $f_instansi === $ins ? 'selected' : '' ?>><?= e($ins) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <select name="jenis">
                        <option value="">Semua Jenis</option>
                        <option value="Mahasiswa" <?= $f_jenis === 'Mahasiswa' ? 'selected' : '' ?>>Mahasiswa</option>
                        <option value="Umum" <?= $f_jenis === 'Umum' ? 'selected' : '' ?>>Umum</option>
                    </select>
                    <button type="submit" class="btn">Cari</button>
                    <a href="index.php" class="btn btn-abu">Reset</a>
                </div>
            </fieldset>
        </form>

        <p><a href="tambah.php" class="btn">+ Tambah Peserta</a></p>

        <div class="tabel-wrapper">
        <table class="tabel-data">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Tiket</th>
                    <th>Nama Peserta</th>
                    <th>Instansi</th>
                    <th>Tiket</th>
                    <th>Jenis</th>
                    <th>Fasilitas</th>
                    <th>Tanggal Daftar</th>
                    <th>Jam Sesi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($row = mysqli_fetch_assoc($hasil)): ?>
                <tr>
                    <td><?= nomor_urut() ?></td>
                    <td><?= e($row['kode_tiket']) ?></td>
                    <td><?= e($row['nama_peserta']) ?></td>
                    <td><?= e($row['instansi']) ?></td>
                    <td><?= e($row['jumlah_tiket']) ?></td>
                    <td><?= e($row['jenis_peserta']) ?></td>
                    <td><?= e($row['fasilitas']) ?></td>
                    <td><?= e($row['tanggal_daftar']) ?></td>
                    <td><?= e(substr($row['jam_sesi'], 0, 5)) ?></td>
                    <td class="aksi">
                        <a href="edit.php?id=<?= (int) $row['id'] ?>" class="btn btn-kecil">Edit</a>
                        <a href="hapus.php?id=<?= (int) $row['id'] ?>" class="btn btn-kecil btn-bahaya"
                           data-konfirm="Yakin ingin menghapus data peserta ini?">Hapus</a>
                    </td>
                </tr>
            <?php endwhile; ?>
            <?php if (nomor_urut() === 1): ?>
                <tr><td colspan="10" class="kosong">Data peserta tidak ditemukan.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
        </div>
    </section>
</main>

<footer class="footer-utama">
    <p>&copy; 2026 <?= e(NAMA_EVENT) ?> - <?= e(PENYELENGGARA) ?></p>
</footer>
</body>
</html>
