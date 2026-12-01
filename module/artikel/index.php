<<?php
function e($val)
{
    return htmlspecialchars((string)$val, ENT_QUOTES, "UTF-8");
}

$pesan = $_SESSION["flash_artikel"] ?? "";
unset($_SESSION["flash_artikel"]);

$db = new Database();

if ($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST["aksi"] ?? "") === "hapus") {
    $id = (int)($_POST["id"] ?? 0);
    if ($id > 0) {
        $_SESSION["flash_artikel"] = $db->deleteArtikel($id)
            ? "Artikel berhasil dihapus."
            : "Gagal menghapus artikel.";
    }
    header("Location: /lab10_php_oop/artikel/index");
    exit;
}

$daftarArtikel = $db->getAllArtikel();
$db->close();
?>
<h2>Daftar Artikel</h2>
<p><a href="/lab10_php_oop/artikel/tambah">+ Tambah Artikel</a></p>

<?php if ($pesan !== ""): ?>
    <p><strong><?= e($pesan) ?></strong></p>
<?php endif; ?>

<table border="1" cellpadding="8" cellspacing="0" width="100%">
    <thead>
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Isi</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php if (count($daftarArtikel) === 0): ?>
            <tr><td colspan="4">Belum ada artikel tersimpan.</td></tr>
        <?php else: ?>
            <?php foreach ($daftarArtikel as $i => $row): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= e($row["judul"]) ?></td>
                    <td><?= nl2br(e($row["isi"])) ?></td>
                    <td>
                        <a href="/lab10_php_oop/artikel/ubah?id=<?= e($row["id"]) ?>">Ubah</a> |
                        <form method="post" style="display:inline;" onsubmit="return confirm('Yakin hapus artikel ini?');">
                            <input type="hidden" name="aksi" value="hapus">
                            <input type="hidden" name="id" value="<?= e($row["id"]) ?>">
                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>
