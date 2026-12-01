<?php
function e($val)
{
    return htmlspecialchars((string)$val, ENT_QUOTES, "UTF-8");
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: latihan2_form.php");
    exit;
}

$nama          = trim($_POST["nama"] ?? "");
$email         = trim($_POST["email"] ?? "");
$pass          = $_POST["pass"] ?? "";
$tglLahir      = trim($_POST["tgl_lahir"] ?? "");
$jenisKelamin  = trim($_POST["jenis_kelamin"] ?? "");
$agama         = trim($_POST["agama"] ?? "");
$hobi          = $_POST["hobi"] ?? [];
$alamat        = trim($_POST["alamat"] ?? "");

$hobiTeks = is_array($hobi) && count($hobi) > 0
    ? implode(", ", array_map("e", $hobi))
    : "-";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Pengiriman Form</title>
</head>
<body>
    <h2>Hasil Data yang Dikirim (POST)</h2>
    <p><strong>Nama Lengkap:</strong> <?= e($nama) ?></p>
    <p><strong>Email:</strong> <?= e($email) ?></p>
    <p><strong>Password:</strong> <?= str_repeat("*", strlen($pass)) ?> (<?= strlen($pass) ?> karakter)</p>
    <p><strong>Tanggal Lahir:</strong> <?= e($tglLahir) ?></p>
    <p><strong>Jenis Kelamin:</strong> <?= e($jenisKelamin) ?></p>
    <p><strong>Agama:</strong> <?= e($agama) ?></p>
    <p><strong>Hobi:</strong> <?= $hobiTeks ?></p>
    <p><strong>Alamat Lengkap:</strong> <?= nl2br(e($alamat)) ?></p>
    <br>
    <a href="latihan2_form.php">Kembali ke Form</a>
</body>
</html>
