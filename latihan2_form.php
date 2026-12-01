<?php
require_once __DIR__ . '/class/Form.php';

$form = new Form("proses_form.php", "Kirim Data");
$form->addField("nama", "Nama Lengkap", "text", [], true);
$form->addField("email", "Email", "text", [], true);
$form->addField("pass", "Password", "password", [], true);
$form->addField("tgl_lahir", "Tanggal Lahir", "date", [], true, "2006-01-01");
$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", [
    "L" => "Laki-laki",
    "P" => "Perempuan"
], true, "L");
$form->addField("agama", "Agama", "select", [
    "Islam"   => "Islam",
    "Kristen" => "Kristen",
    "Katolik" => "Katolik",
    "Hindu"   => "Hindu",
    "Budha"   => "Budha"
], true, "Islam");
$form->addField("hobi", "Hobi", "checkbox", [
    "Membaca"   => "Membaca",
    "Coding"    => "Coding",
    "Traveling" => "Traveling"
], false, ["Coding"]);
$form->addField("alamat", "Alamat Lengkap", "textarea", [], true, "Cikarang, Kabupaten Bekasi");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Latihan 2 - Pengembangan Form</title>
</head>
<body>
    <h2>Latihan 2: Form Dinamis</h2>
    <?php $form->displayForm(); ?>
</body>
</html>
