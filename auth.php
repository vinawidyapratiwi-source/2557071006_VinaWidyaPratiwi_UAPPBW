<?php
require 'koneksi.php';

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

$mode  = (($_GET['mode'] ?? '') === 'daftar') ? 'daftar' : 'login';
$error = "";
$sukses = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi     = $_POST['aksi'] ?? '';
    $nama     = trim($_POST['nama'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($aksi === 'daftar') {
        $mode  = 'daftar';
        $email = trim($_POST['email'] ?? '');

        if ($nama === '' || $email === '' || $password === '') {
            $error = "Semua kolom wajib diisi.";
        } elseif (strlen($password) < 6) {
            $error = "Password minimal 6 karakter.";
        } else {
            $cek = mysqli_prepare($koneksi, "SELECT id FROM users WHERE nama = ?");
            mysqli_stmt_bind_param($cek, "s", $nama);
            mysqli_stmt_execute($cek);
            mysqli_stmt_store_result($cek);

            if (mysqli_stmt_num_rows($cek) > 0) {
                $error = "Nama panitia sudah terdaftar.";
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = mysqli_prepare($koneksi, "INSERT INTO users (nama, email, password) VALUES (?, ?, ?)");
                mysqli_stmt_bind_param($stmt, "sss", $nama, $email, $hash);
                if (mysqli_stmt_execute($stmt)) {
                    $sukses = "Registrasi berhasil. Silakan login.";
                    $mode   = 'login';
                } else {
                    $error = "Registrasi gagal, coba lagi.";
                }
            }
        }
    } elseif ($aksi === 'login') {
        $mode = 'login';

        if ($nama === '' || $password === '') {
            $error = "Nama dan password wajib diisi.";
        } elseif (strlen($password) < 6) {
            $error = "Password minimal 6 karakter.";
        } else {
            $stmt = mysqli_prepare($koneksi, "SELECT id, nama, email, password FROM users WHERE nama = ?");
            mysqli_stmt_bind_param($stmt, "s", $nama);
            mysqli_stmt_execute($stmt);
            $hasil = mysqli_stmt_get_result($stmt);
            $user  = mysqli_fetch_assoc($hasil);

            if ($user && password_verify($password, $user['password'])) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['nama']    = $user['nama'];
                $_SESSION['email']   = $user['email'];
                header("Location: dashboard.php");
                exit;
            } else {
                $error = "Nama atau password salah.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e(NAMA_EVENT) ?> - Autentikasi Panitia</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="halaman-auth">
<header class="header-utama">
    <nav class="navbar">
        <a href="auth.php" class="brand"><?= e(NAMA_EVENT) ?></a>
        <ul class="menu">
            <li><a href="auth.php?mode=login">Login</a></li>
            <li><a href="auth.php?mode=daftar">Registrasi</a></li>
        </ul>
    </nav>
</header>

<main class="konten konten-auth">
    <section class="card kartu-auth">
        <article>
            <img src="assets/banner.svg" alt="Banner <?= e(NAMA_EVENT) ?>" width="360" height="90" class="banner-kecil">
            <h1 id="judul-auth"><?= $mode === 'daftar' ? 'Registrasi Panitia' : 'Login Panitia' ?></h1>
            <p class="teks-kecil"><?= e(PENYELENGGARA) ?></p>

            <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
            <?php if ($sukses): ?><div class="alert alert-sukses"><?= e($sukses) ?></div><?php endif; ?>

            <?php if ($mode === 'daftar'): ?>
            <form method="POST" action="auth.php?mode=daftar">
                <input type="hidden" name="aksi" value="daftar">
                <fieldset>
                    <legend>Data Registrasi Panitia</legend>
                    <div class="baris-form">
                        <label for="nama">Nama Panitia</label>
                        <input type="text" id="nama" name="nama" maxlength="50" required>
                    </div>
                    <div class="baris-form">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" maxlength="100" required>
                    </div>
                    <div class="baris-form">
                        <label for="password">Password (min. 6 karakter)</label>
                        <input type="password" id="password" name="password" required>
                    </div>
                </fieldset>
                <button type="submit" class="btn">Daftar</button>
            </form>
            <p class="teks-kecil">Sudah punya akun? <a href="auth.php?mode=login">Login di sini</a></p>
            <?php else: ?>
            <form method="POST" action="auth.php?mode=login">
                <input type="hidden" name="aksi" value="login">
                <fieldset>
                    <legend>Data Login</legend>
                    <div class="baris-form">
                        <label for="nama">Nama Panitia</label>
                        <input type="text" id="nama" name="nama" maxlength="50" required>
                    </div>
                    <div class="baris-form">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required>
                    </div>
                </fieldset>
                <button type="submit" class="btn">Login</button>
            </form>
            <p class="teks-kecil">Belum punya akun? <a href="auth.php?mode=daftar">Registrasi di sini</a></p>
            <?php endif; ?>
        </article>
    </section>
</main>

<footer class="footer-utama">
    <p>&copy; 2026 <?= e(NAMA_EVENT) ?> - <?= e(PENYELENGGARA) ?></p>
</footer>
</body>
</html>
