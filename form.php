<?php
function dataKosong()
{
    return ["kode_tiket" => "", "nama_peserta" => "", "instansi" => "", "jumlah_tiket" => 1, "jenis_peserta" => "Mahasiswa", "fasilitas" => "", "tanggal_daftar" => date("Y-m-d"), "jam_sesi" => ""];
}

function ambilInput()
{
    $data = [];
    foreach (["kode_tiket", "nama_peserta", "instansi", "jumlah_tiket", "jenis_peserta", "tanggal_daftar", "jam_sesi"] as $kunci) {
        $data[$kunci] = trim($_POST[$kunci] ?? "");
    }
    $data["fasilitas"] = implode(", ", (array) ($_POST["fasilitas"] ?? []));
    return $data;
}

function cekInput($d)
{
    global $jenisPeserta;
    foreach (["kode_tiket", "nama_peserta", "instansi", "jenis_peserta", "tanggal_daftar", "jam_sesi"] as $kunci) {
        if ($d[$kunci] === "") {
            return "Semua input wajib diisi.";
        }
    }
    if ((int) $d["jumlah_tiket"] < 1) {
        return "Jumlah tiket minimal 1.";
    }
    if (strlen($d["kode_tiket"]) > 20 || strlen($d["nama_peserta"]) > 100 || !in_array($d["instansi"], daftarInstansi()) || !in_array($d["jenis_peserta"], $jenisPeserta)) {
        return "Data tidak valid.";
    }
    return "";
}

function tampilForm($d, $judul, $error)
{
    global $jenisPeserta, $fasilitas;
    $terpilih = explode(", ", $d["fasilitas"]);
    ?>
<section class="card">
    <h1><?= e($judul) ?></h1>
    <?php if ($error): ?><p class="pesan gagal"><?= e($error) ?></p><?php endif; ?>
    <form method="POST">
        <input type="hidden" name="petugas" value="<?= e($_SESSION["nama"]) ?>">
        <fieldset class="grid-form">
            <legend>Data peserta</legend>
            <label>Kode Tiket <input type="text" name="kode_tiket" list="saran-kode" maxlength="20" value="<?= e($d["kode_tiket"]) ?>" required></label>
            <datalist id="saran-kode"><option value="EVT-VIP-01"><option value="EVT-REG-02"><option value="EVT-REG-03"></datalist>
            <label>Nama Peserta <input type="text" name="nama_peserta" maxlength="100" value="<?= e($d["nama_peserta"]) ?>" required></label>
            <label>Instansi
                <select name="instansi" required>
                    <option value="">Pilih instansi</option>
                    <?php foreach (daftarInstansi() as $item): ?>
                    <option value="<?= e($item) ?>" <?= $d["instansi"] === $item ? "selected" : "" ?>><?= e($item) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Jumlah Tiket <input type="number" name="jumlah_tiket" min="1" max="100" value="<?= e($d["jumlah_tiket"]) ?>" required></label>
            <label>Tanggal Daftar <input type="date" name="tanggal_daftar" value="<?= e($d["tanggal_daftar"]) ?>" required></label>
            <label>Jam Sesi <input type="time" name="jam_sesi" value="<?= e(substr($d["jam_sesi"], 0, 5)) ?>" required></label>
        </fieldset>
        <fieldset>
            <legend>Jenis peserta</legend>
            <?php foreach ($jenisPeserta as $item): ?>
            <label class="pilihan"><input type="radio" name="jenis_peserta" value="<?= e($item) ?>" <?= $d["jenis_peserta"] === $item ? "checked" : "" ?> required> <?= e($item) ?></label>
            <?php endforeach; ?>
        </fieldset>
        <fieldset>
            <legend>Fasilitas tambahan</legend>
            <?php foreach ($fasilitas as $item): ?>
            <label class="pilihan"><input type="checkbox" name="fasilitas[]" value="<?= e($item) ?>" <?= in_array($item, $terpilih) ? "checked" : "" ?>> <?= e($item) ?></label>
            <?php endforeach; ?>
        </fieldset>
        <button type="submit" class="tombol">Simpan</button>
        <a href="index.php">Batal</a>
    </form>
</section>
    <?php
}
