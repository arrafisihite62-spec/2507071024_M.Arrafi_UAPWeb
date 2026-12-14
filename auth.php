<?php
require "koneksi.php";

if (!empty($_SESSION["user_id"])) {
    header("Location: dashboard.php");
    exit;
}

$mode = ($_GET["mode"] ?? "") === "daftar" ? "daftar" : "login";
$error = "";
$sukses = isset($_GET["sukses"]) ? "Registrasi berhasil, silakan login." : "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($nama === "" || $password === "" || ($mode === "daftar" && $email === "")) {
        $error = "Semua input wajib diisi.";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter.";
    } elseif ($mode === "daftar") {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($nama) > 50 || strlen($email) > 100) {
            $error = "Nama atau email tidak valid.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            try {
                $stmt = $conn->prepare("INSERT INTO users (nama, email, password) VALUES (?, ?, ?)");
                $stmt->bind_param("sss", $nama, $email, $hash);
                $stmt->execute();
                header("Location: auth.php?sukses=1");
                exit;
            } catch (mysqli_sql_exception $ex) {
                $error = $ex->getCode() === 1062 ? "Nama sudah dipakai." : "Registrasi gagal.";
            }
        }
    } else {
        $stmt = $conn->prepare("SELECT id, nama, password FROM users WHERE nama = ?");
        $stmt->bind_param("s", $nama);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        if ($user && password_verify($password, $user["password"])) {
            session_regenerate_id(true);
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["nama"] = $user["nama"];
            header("Location: dashboard.php");
            exit;
        }
        $error = "Nama atau password salah.";
    }
}

kepala($mode === "daftar" ? "Registrasi" : "Login");
?>
<section class="kartu-auth">
    <article class="card">
        <h1><?= $mode === "daftar" ? "Registrasi Panitia" : "Login Panitia" ?></h1>
        <?php if ($error): ?><p class="pesan gagal"><?= e($error) ?></p><?php endif; ?>
        <?php if ($sukses): ?><p class="pesan"><?= e($sukses) ?></p><?php endif; ?>
        <form method="POST">
            <fieldset>
                <legend><?= $mode === "daftar" ? "Akun baru" : "Masuk ke akun" ?></legend>
                <label>Nama <input type="text" name="nama" maxlength="50" required></label>
                <?php if ($mode === "daftar"): ?>
                <label>Email <input type="email" name="email" maxlength="100" required></label>
                <?php endif; ?>
                <label>Password <input type="password" name="password" minlength="6" required></label>
                <button type="submit" class="tombol"><?= $mode === "daftar" ? "Daftar" : "Login" ?></button>
            </fieldset>
        </form>
    </article>
    <aside>
        <p><?php if ($mode === "daftar"): ?>Sudah punya akun? <a href="auth.php">Login</a><?php else: ?>Belum punya akun? <a href="auth.php?mode=daftar">Registrasi</a><?php endif; ?></p>
    </aside>
</section>
<?php kaki(); ?>
