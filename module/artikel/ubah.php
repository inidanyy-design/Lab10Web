<?php
$id = (int)($_GET["id"] ?? $_POST["id"] ?? 0);
if ($id <= 0) {
    echo "<p>ID artikel tidak valid.</p><a href='/lab10_php_oop/artikel/index'>Kembali</a>";
    return;
}

$db = new Database();
$artikel = $db->getArtikelById($id);

if (!$artikel) {
    $db->close();
    echo "<p>Artikel tidak ditemukan.</p><a href='/lab10_php_oop/artikel/index'>Kembali</a>";
    return;
}

$judul = $artikel["judul"];
$isi   = $artikel["isi"];
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim($_POST["judul"] ?? "");
    $isi   = trim($_POST["isi"] ?? "");

    if ($judul === "" || $isi === "") {
        $error = "Judul dan isi artikel wajib diisi.";
    } else {
        $ok = $db->updateArtikel($id, $judul, $isi);
        $db->close();

        if ($ok) {
            $_SESSION["flash_artikel"] = "Artikel berhasil diperbarui.";
            header("Location: /lab10_php_oop/artikel/index");
            exit;
        } else {
            $error = "Gagal memperbarui artikel.";
        }
    }
} else {
    $db->close();
}
?>
<h2>Ubah Artikel</h2>
<?php if ($error !== ""): ?>
    <p style="color:#b91c1c;"><strong><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></strong></p>
<?php endif; ?>
<form method="post">
    <input type="hidden" name="id" value="<?= htmlspecialchars((string)$id, ENT_QUOTES, "UTF-8") ?>">
    <label>Judul</label><br>
    <input type="text" name="judul" value="<?= htmlspecialchars($judul, ENT_QUOTES, "UTF-8") ?>" required><br><br>
    <label>Isi</label><br>
    <textarea name="isi" rows="5" cols="40" required><?= htmlspecialchars($isi, ENT_QUOTES, "UTF-8") ?></textarea><br><br>
    <button type="submit">Update</button>
    <a href="/lab10_php_oop/artikel/index">Kembali ke Daftar Artikel</a>
</form>
