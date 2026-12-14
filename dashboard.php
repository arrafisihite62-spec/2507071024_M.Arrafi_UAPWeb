<?php
require "koneksi.php";
wajibLogin();

$stat = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS peserta, COALESCE(SUM(jumlah_tiket), 0) AS tiket, COALESCE(SUM(jenis_peserta = 'Mahasiswa'), 0) AS mahasiswa FROM peserta_event"));

kepala("Dashboard");
?>
<section class="banner">
    <img src="assets/logo.svg" alt="Logo acara SIM-EVENT" width="96" height="96">
    <div>
        <h1>Halo, <?= e($_SESSION["nama"]) ?></h1>
        <p><a href="#aturan-acara">Lihat aturan acara</a> | <a href="https://www.unila.ac.id" target="_blank" rel="noopener">Website Unila</a></p>
    </div>
</section>
<section class="statistik">
    <article class="card stat"><span class="badge">Total</span><h2><?= (int) $stat["peserta"] ?></h2><p>Pendaftar</p></article>
    <article class="card stat"><span class="badge">Tiket</span><h2><?= (int) $stat["tiket"] ?></h2><p>Tiket dipesan</p></article>
    <article class="card stat"><span class="badge">Kampus</span><h2><?= (int) $stat["mahasiswa"] ?></h2><p>Mahasiswa</p></article>
</section>
<section class="card">
    <h2>Rundown Acara</h2>
    <div class="gulung">
        <table>
            <thead>
                <tr><th rowspan="2">Hari</th><th colspan="2">Sesi</th><th rowspan="2">Lokasi</th></tr>
                <tr><th>Sesi Pagi</th><th>Sesi Siang</th></tr>
            </thead>
            <tbody>
                <tr><td>Hari ke-1</td><td>Seminar Nasional AI</td><td>Workshop Web Modern</td><td>Aula Gedung G</td></tr>
                <tr><td>Hari ke-2</td><td>Workshop Keamanan Siber</td><td>Kompetisi UI/UX</td><td>Lab Komputer 1 &amp; 2</td></tr>
                <tr><td colspan="4">Catatan: Peserta wajib melakukan registrasi ulang 30 menit sebelum sesi dimulai</td></tr>
            </tbody>
        </table>
    </div>
</section>
<section class="info" id="aturan-acara">
    <article class="kotak">
        <h2>Alur Registrasi Ulang</h2>
        <ol><li>Datang ke meja panitia.</li><li>Tunjukkan kode tiket.</li><li>Isi daftar hadir.</li><li>Ambil fasilitas peserta.</li></ol>
    </article>
    <aside class="kotak">
        <h2>Sesi Workshop</h2>
        <ul><li>Web Modern</li><li>Keamanan Siber</li><li>UI/UX</li></ul>
    </aside>
    <div class="bersih"></div>
</section>
<?php kaki(); ?>
