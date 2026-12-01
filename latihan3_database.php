<?php
require_once __DIR__ . '/class/Database.php';

function e($val)
{
    return htmlspecialchars((string)$val, ENT_QUOTES, "UTF-8");
}

$pesan = "";
$users = [];

try {
    $db = new Database();

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $aksi = $_POST["aksi"] ?? "";

        if ($aksi === "tambah") {
            $nama  = trim($_POST["nama"] ?? "");
            $email = trim($_POST["email"] ?? "");

            if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $pesan = "Gagal: Nama wajib diisi dan email harus valid.";
            } else {
                $pesan = $db->insertUser($nama, $email)
                    ? "Berhasil: Data user berhasil ditambahkan."
                    : "Gagal: Data gagal disimpan (mungkin email sudah terdaftar).";
            }
        } elseif ($aksi === "hapus") {
            $id = (int)($_POST["id"] ?? 0);
            if ($id > 0) {
                $pesan = $db->deleteUser($id)
                    ? "Berhasil: Data user berhasil dihapus."
                    : "Gagal: Data user gagal dihapus.";
            }
        }
    }

    $users = $db->getAllUsers();
    $db->close();
} catch (Throwable $e) {
    error_log($e->getMessage());
    $pesan = "Koneksi database gagal atau terjadi kesalahan.";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Latihan 3 - Class Database</title>
</head>
<body>
    <h2>Latihan 3: Pengujian Class Database</h2>

    <?php if ($pesan !== ""): ?>
        <p><strong><?= e($pesan) ?></strong></p>
    <?php endif; ?>

    <h3>Tambah User</h3>
    <form method="POST">
        <input type="hidden" name="aksi" value="tambah">
        <label>Nama:</label><br>
        <input type="text" name="nama" required><br><br>
        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>
        <button type="submit">Simpan User</button>
    </form>

    <h3>Daftar User</h3>
    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($users) === 0): ?>
                <tr><td colspan="4">Belum ada data user.</td></tr>
            <?php else: ?>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td><?= e($u["id"]) ?></td>
                        <td><?= e($u["nama"]) ?></td>
                        <td><?= e($u["email"]) ?></td>
                        <td>
                            <form method="POST" style="display:inline;" onsubmit="return confirm('Hapus user ini?');">
                                <input type="hidden" name="aksi" value="hapus">
                                <input type="hidden" name="id" value="<?= e($u["id"]) ?>">
                                <button type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
