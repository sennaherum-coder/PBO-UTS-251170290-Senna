<?php
require_once 'db.php';

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$pesan = '';
$editMobil = null;

// Tambah atau ubah data mobil
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';
    $nama = trim($_POST['nama_mobil'] ?? '');
    $merek = trim($_POST['merek'] ?? '');
    $tahun = (int)($_POST['tahun'] ?? 0);
    $harga = (int)($_POST['harga_per_hari'] ?? 0);
    $status = $_POST['status'] ?? 'Tersedia';

    if ($nama === '' || $merek === '' || $tahun < 1900 || $harga < 0 ||
        !in_array($status, ['Tersedia', 'Disewa'], true)) {
        $pesan = 'Data belum valid. Periksa kembali formulir.';
    } else {
        if ($id !== '') {
            $stmt = $pdo->prepare('UPDATE mobil SET nama_mobil=?, merek=?, tahun=?, harga_per_hari=?, status=? WHERE id=?');
            $stmt->execute([$nama, $merek, $tahun, $harga, $status, (int)$id]);
            $pesan = 'Data mobil berhasil diperbarui.';
        } else {
            $stmt = $pdo->prepare('INSERT INTO mobil (nama_mobil, merek, tahun, harga_per_hari, status) VALUES (?, ?, ?, ?, ?)');
            $stmt->execute([$nama, $merek, $tahun, $harga, $status]);
            $pesan = 'Mobil berhasil ditambahkan.';
        }
    }
}

// Hapus data
if (isset($_GET['hapus'])) {
    $stmt = $pdo->prepare('DELETE FROM mobil WHERE id = ?');
    $stmt->execute([(int)$_GET['hapus']]);
    header('Location: index.php?pesan=hapus');
    exit;
}

// Ambil data untuk form edit
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM mobil WHERE id = ?');
    $stmt->execute([(int)$_GET['edit']]);
    $editMobil = $stmt->fetch(PDO::FETCH_ASSOC);
}

if (isset($_GET['pesan']) && $_GET['pesan'] === 'hapus') {
    $pesan = 'Data mobil berhasil dihapus.';
}

$dataMobil = $pdo->query('SELECT * FROM mobil ORDER BY id DESC')->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rental Mobil | CRUD</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="header">
    <div class="container">
        <h1>Rental Mobil</h1>
        <p>Project CRUD dengan materi OOP pertemuan 1 - 4</p>
    </div>
</header>

<main class="container">
    <?php if ($pesan): ?><div class="alert"><?= e($pesan) ?></div><?php endif; ?>

    <section class="panel">
        <h2><?= $editMobil ? 'Edit Data Mobil' : 'Tambah Mobil' ?></h2>
        <form method="post" action="index.php" class="form-grid">
            <input type="hidden" name="id" value="<?= e($editMobil['id'] ?? '') ?>">
            <label>Nama mobil
                <input type="text" name="nama_mobil" required placeholder="Contoh: Avanza" value="<?= e($editMobil['nama_mobil'] ?? '') ?>">
            </label>
            <label>Merek
                <input type="text" name="merek" required placeholder="Contoh: Toyota" value="<?= e($editMobil['merek'] ?? '') ?>">
            </label>
            <label>Tahun
                <input type="number" name="tahun" min="1900" max="2100" required value="<?= e($editMobil['tahun'] ?? date('Y')) ?>">
            </label>
            <label>Harga per hari (Rp)
                <input type="number" name="harga_per_hari" min="0" required placeholder="350000" value="<?= e($editMobil['harga_per_hari'] ?? '') ?>">
            </label>
            <label>Status
                <select name="status">
                    <option value="Tersedia" <?= (($editMobil['status'] ?? 'Tersedia') === 'Tersedia') ? 'selected' : '' ?>>Tersedia</option>
                    <option value="Disewa" <?= (($editMobil['status'] ?? '') === 'Disewa') ? 'selected' : '' ?>>Disewa</option>
                </select>
            </label>
            <div class="form-actions">
                <button type="submit"><?= $editMobil ? 'Simpan Perubahan' : 'Tambah Mobil' ?></button>
                <?php if ($editMobil): ?><a class="button secondary" href="index.php">Batal</a><?php endif; ?>
            </div>
        </form>
    </section>

    <section class="panel">
        <h2>Daftar Mobil</h2>
        <div class="table-wrap">
        <table>
            <thead><tr><th>No.</th><th>Nama Mobil</th><th>Merek</th><th>Tahun</th><th>Harga / Hari</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php if (!$dataMobil): ?>
                <tr><td colspan="7" class="empty">Belum ada data mobil. Silakan tambahkan melalui formulir.</td></tr>
            <?php else: foreach ($dataMobil as $i => $mobil): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= e($mobil['nama_mobil']) ?></td>
                    <td><?= e($mobil['merek']) ?></td>
                    <td><?= e($mobil['tahun']) ?></td>
                    <td>Rp <?= number_format($mobil['harga_per_hari'], 0, ',', '.') ?></td>
                    <td><span class="status <?= $mobil['status'] === 'Tersedia' ? 'available' : 'rented' ?>"><?= e($mobil['status']) ?></span></td>
                    <td class="actions">
                        <a class="button small secondary" href="?edit=<?= (int)$mobil['id'] ?>">Edit</a>
                        <a class="button small danger" href="?hapus=<?= (int)$mobil['id'] ?>" onclick="return confirm('Yakin ingin menghapus mobil ini?')">Hapus</a>
                    </td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
        </div>
    </section>

    <section class="panel links">
        <h2>Materi OOP PHP</h2>
        <p>Contoh penerapan konsep OOP pada tema rental mobil:</p>
        <a href="01_class_object.php">Class & Object</a>
        <a href="02_constructor_destructor.php">Constructor & Destructor</a>
        <a href="03_encapsulation_constant.php">Encapsulation & Constant</a>
        <a href="04_inheritance.php">Inheritance</a>
    </section>
</main>
<footer>Project UTS PHP OOP & CRUD dengan tema Rental Mobil</footer>
</body>
</html>
