<?php
require "koneksi.php";
wajibLogin();

$cari = trim($_GET["cari"] ?? "");
$instansiDipilih = $_GET["instansi"] ?? "";
$jenisDipilih = $_GET["jenis"] ?? "";
$kata = "%" . $cari . "%";

$stmt = $conn->prepare("SELECT * FROM peserta_event WHERE (nama_peserta LIKE ? OR kode_tiket LIKE ?) AND (? = '' OR instansi = ?) AND (? = '' OR jenis_peserta = ?) ORDER BY id DESC");
$stmt->bind_param("ssssss", $kata, $kata, $instansiDipilih, $instansiDipilih, $jenisDipilih, $jenisDipilih);
$stmt->execute();
$hasil = $stmt->get_result();

kepala("Data Peserta");
?>
<section class="card">
    <h1>Data Peserta</h1>
    <form method="GET" class="filter">
        <input type="search" name="cari" placeholder="Cari nama atau kode tiket" value="<?= e($cari) ?>">
        <select name="instansi">
            <option value="">Semua instansi</option>
            <?php foreach (daftarInstansi() as $item): ?>
            <option value="<?= e($item) ?>" <?= $instansiDipilih === $item ? "selected" : "" ?>><?= e($item) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="jenis">
            <option value="">Semua jenis</option>
            <?php foreach ($jenisPeserta as $item): ?>
            <option value="<?= e($item) ?>" <?= $jenisDipilih === $item ? "selected" : "" ?>><?= e($item) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="tombol">Cari</button>
        <a href="index.php">Reset</a>
    </form>
    <div class="gulung">
        <table id="tabel-peserta">
            <thead>
                <tr><th>No</th><th>Kode</th><th>Nama</th><th>Instansi</th><th>Tiket</th><th>Jenis</th><th>Fasilitas</th><th>Tanggal</th><th>Jam</th><th>Aksi</th></tr>
            </thead>
            <tbody>
            <?php while ($p = mysqli_fetch_assoc($hasil)): ?>
                <tr>
                    <td><?= nomorUrut() ?></td>
                    <td><?= e($p["kode_tiket"]) ?></td>
                    <td><?= e($p["nama_peserta"]) ?></td>
                    <td><?= e($p["instansi"]) ?></td>
                    <td><?= (int) $p["jumlah_tiket"] ?></td>
                    <td><?= e($p["jenis_peserta"]) ?></td>
                    <td><?= e($p["fasilitas"] ?: "-") ?></td>
                    <td><?= e($p["tanggal_daftar"]) ?></td>
                    <td><?= e(substr($p["jam_sesi"], 0, 5)) ?></td>
                    <td><a href="edit.php?id=<?= (int) $p["id"] ?>">Edit</a> <a class="hapus" href="hapus.php?id=<?= (int) $p["id"] ?>">Hapus</a></td>
                </tr>
            <?php endwhile; ?>
            <?php if ($hasil->num_rows === 0): ?>
                <tr><td colspan="10">Belum ada data yang cocok.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php kaki(); ?>
