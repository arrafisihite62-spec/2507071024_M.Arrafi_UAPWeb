<?php
require "koneksi.php";
require "form.php";
wajibLogin();

$d = dataKosong();
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $d = ambilInput();
    $error = cekInput($d);
    if ($error === "") {
        $jumlah = (int) $d["jumlah_tiket"];
        $stmt = $conn->prepare("INSERT INTO peserta_event (kode_tiket, nama_peserta, instansi, jumlah_tiket, jenis_peserta, fasilitas, tanggal_daftar, jam_sesi) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssissss", $d["kode_tiket"], $d["nama_peserta"], $d["instansi"], $jumlah, $d["jenis_peserta"], $d["fasilitas"], $d["tanggal_daftar"], $d["jam_sesi"]);
        $stmt->execute();
        header("Location: index.php");
        exit;
    }
}

kepala("Tambah Peserta");
tampilForm($d, "Tambah Peserta", $error);
kaki();
