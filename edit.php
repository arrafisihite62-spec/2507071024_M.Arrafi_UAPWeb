<?php
require "koneksi.php";
require "form.php";
wajibLogin();

$id = (int) ($_GET["id"] ?? 0);
$stmt = $conn->prepare("SELECT * FROM peserta_event WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$d = $stmt->get_result()->fetch_assoc();

if (!$d) {
    header("Location: index.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $d = ambilInput();
    $error = cekInput($d);
    if ($error === "") {
        $jumlah = (int) $d["jumlah_tiket"];
        $stmt = $conn->prepare("UPDATE peserta_event SET kode_tiket = ?, nama_peserta = ?, instansi = ?, jumlah_tiket = ?, jenis_peserta = ?, fasilitas = ?, tanggal_daftar = ?, jam_sesi = ? WHERE id = ?");
        $stmt->bind_param("sssissssi", $d["kode_tiket"], $d["nama_peserta"], $d["instansi"], $jumlah, $d["jenis_peserta"], $d["fasilitas"], $d["tanggal_daftar"], $d["jam_sesi"], $id);
        $stmt->execute();
        header("Location: index.php");
        exit;
    }
}

kepala("Edit Peserta");
tampilForm($d, "Edit Peserta", $error);
kaki();
