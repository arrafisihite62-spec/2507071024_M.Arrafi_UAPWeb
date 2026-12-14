<?php
session_start();

const NAMA_EVENT = "SIM-EVENT";

$instansi = ["Universitas Lampung", "Institut Teknologi Sumatera", "Universitas Teknokrat Indonesia", "IIB Darmajaya", "Lainnya"];
$jenisPeserta = ["Mahasiswa", "Umum"];
$fasilitas = ["Sertifikat Cetak", "Modul Workshop", "Makan Siang"];

$conn = mysqli_connect("localhost", "root", "", "db_uap_simevent");
mysqli_set_charset($conn, "utf8mb4");

function nomorUrut()
{
    static $nomor = 0;
    return ++$nomor;
}

function daftarInstansi()
{
    global $instansi;
    return $instansi;
}

function e($teks)
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, "UTF-8");
}

function wajibLogin()
{
    if (empty($_SESSION["user_id"])) {
        header("Location: auth.php");
        exit;
    }
}

function kepala($judul)
{
    ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($judul) ?> | <?= NAMA_EVENT ?></title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>
<body>
<header id="atas">
    <strong class="merek"><?= NAMA_EVENT ?></strong>
    <nav>
    <?php if (!empty($_SESSION["user_id"])): ?>
        <a href="dashboard.php">Dashboard</a>
        <a href="index.php">Data Peserta</a>
        <a href="tambah.php">Tambah Peserta</a>
        <a href="logout.php">Logout</a>
    <?php else: ?>
        <a href="auth.php">Login</a>
        <a href="auth.php?mode=daftar">Registrasi</a>
    <?php endif; ?>
    </nav>
</header>
<main>
    <?php
}

function kaki()
{
    ?>
</main>
<footer>
    <p>&copy; 2026 <?= NAMA_EVENT ?> - M. Arrafi Parulian Sihite (2507071024)</p>
</footer>
</body>
</html>
    <?php
}
