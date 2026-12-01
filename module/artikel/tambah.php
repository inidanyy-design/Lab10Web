<?php
$judul = trim($_POST["judul"] ?? "");
$isi   = trim($_POST["isi"] ?? "");
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if ($judul === "" || $isi === "") {
        $error = "Judul dan isi artikel wajib diisi.";
    } else {
        $db = new Database();
        $ok = $db->insertArtikel($judul, $isi);
        $db->close();

        if ($ok) {
            $_SESSION["flash_artikel"] = "Artikel berhasil ditambahkan.";
            header("Location: /lab10_php_oop/artikel/index");
            exit;
        } else {
            $error = "Gagal menyimpan artikel ke database.";
        }
    }
}
?>
<h2>Tambah Artikel</h2>
<?php if ($error !== ""): ?>
    <p style="color:#b91c1c;"><strong><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></strong></p>
<?php endif; ?>
<form method="post">
    <label>Judul</label><br>
    <input type="text" name="judul" value="<?= htmlspecialchars($judul, ENT_QUOTES, "UTF-8") ?>" required><br><br>
    <label>Isi</label><br>
    <textarea name="isi" rows="5" cols="40" required><?= htmlspecialchars($isi, ENT_QUOTES, "UTF-8") ?></textarea><br><br>
    <button type="submit">Simpan</button>
    <a href="/lab10_php_oop/artikel/index">Batal</a>
</form>
