<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

const NAMA_EVENT = "SIM-EVENT";
define('PENYELENGGARA', 'Himpunan Mahasiswa Jurusan Ilmu Komputer');

$daftar_instansi = [
    "Universitas Lampung",
    "Institut Teknologi Sumatera",
    "Universitas Bandar Lampung",
    "Universitas Teknokrat Indonesia",
    "Lainnya"
];
$daftar_sesi = [
    "Seminar Nasional AI",
    "Workshop Web Modern",
    "Workshop Keamanan Siber",
    "Kompetisi UI/UX"
];

mysqli_report(MYSQLI_REPORT_OFF);
$koneksi = mysqli_connect("localhost", "root", "", "db_uap_simevent");
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
mysqli_set_charset($koneksi, "utf8mb4");

function nomor_urut()
{
    static $no = 0;
    $no++;
    return $no;
}


function hitung_data($sql)
{
    global $koneksi;
    $hasil = mysqli_query($koneksi, $sql);
    $baris = $hasil ? mysqli_fetch_row($hasil) : [0];
    return (int) ($baris[0] ?? 0);
}

function e($teks)
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

function wajib_login()
{
    if (!isset($_SESSION['user_id'])) {
        header("Location: auth.php");
        exit;
    }
}
