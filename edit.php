<?php
// modules/user/edit.php
require_once __DIR__ . '/../../config/database.php';
include __DIR__ . '/../../views/header.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    echo "<p>ID tidak valid.</p>";
    include __DIR__ . '/../../views/footer.php';
    exit;
}

// ambil data
$q = mysqli_query($conn, "SELECT * FROM data_barang WHERE id_barang = {$id}");
if (!$q || mysqli_num_rows($q) === 0) {
    echo "<p>Data tidak ditemukan.</p>";
    include __DIR__ . '/../../views/footer.php';
    exit;
}
$data = mysqli_fetch_assoc($q);
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $kategori = trim($_POST['kategori'] ?? '');
    $harga_beli = (float) ($_POST['harga_beli'] ?? 0);
    $harga_jual = (float) ($_POST['harga_jual'] ?? 0);
    $stok = (int) ($_POST['stok'] ?? 0);

    $gambarPath = $data['gambar'];

    // upload gambar baru jika dipilih
    if (!empty($_FILES['gambar']) && $_FILES['gambar']['error'] === 0) {
        $uploadDir = __DIR__ . '/../../assets/img/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

        $filename = time() . '_' . preg_replace('/[^a-z0-9\._-]/i', '_', basename($_FILES['gambar']['name']));
        $target = $uploadDir . $filename;

        if (move_uploaded_file($_FILES['gambar']['tmp_name'], $target)) {
            // hapus file lama jika ada
            if (!empty($gambarPath) && file_exists(__DIR__ . '/../../' . $gambarPath)) {
                @unlink(__DIR__ . '/../../' . $gambarPath);
            }
            $gambarPath = 'assets/img/' . $filename;
        } else {
            $errors[] = "Gagal mengupload gambar baru.";
        }
    }

    if (empty($nama)) $errors[] = "Nama barang harus diisi.";

    if (empty($errors)) {
        $sql = "UPDATE data_barang SET
                nama = '" . mysqli_real_escape_string($conn, $nama) . "',
                kategori = '" . mysqli_real_escape_string($conn, $kategori) . "',
                harga_beli = '" . mysqli_real_escape_string($conn, $harga_beli) . "',
                harga_jual = '" . mysqli_real_escape_string($conn, $harga_jual) . "',
                stok = '" . mysqli_real_escape_string($conn, $stok) . "',
                gambar = '" . mysqli_real_escape_string($conn, $gambarPath) . "'
                WHERE id_barang = {$id}";
        mysqli_query($conn, $sql);
        header('Location: /lab9_php_modular/project/index.php?page=user/list');
        exit;
    }
}
?>

<h2>Ubah Barang</h2>

<?php if($errors): ?>
    <div class="alert error">
        <?php foreach($errors as $e) echo "<p>" . htmlspecialchars($e) . "</p>"; ?>
    </div>
<?php endif; ?>

<form method="post" action="/lab9_php_modular/project/index.php?page=user/edit&id=<?= $id ?>" enctype="multipart/form-data" class="form">
    <label>Nama Barang</label>
    <input type="text" name="nama" value="<?= htmlspecialchars($data['nama']) ?>" required>

    <label>Kategori</label>
    <input type="text" name="kategori" value="<?= htmlspecialchars($data['kategori']) ?>">

    <label>Harga Beli</label>
    <input type="number" name="harga_beli" step="1" min="0" value="<?= htmlspecialchars($data['harga_beli']) ?>">

    <label>Harga Jual</label>
    <input type="number" name="harga_jual" step="1" min="0" value="<?= htmlspecialchars($data['harga_jual']) ?>">

    <label>Stok</label>
    <input type="number" name="stok" step="1" min="0" value="<?= (int)$data['stok'] ?>">

    <label>Gambar Saat Ini</label>
    <div>
        <?php if(!empty($data['gambar']) && file_exists(__DIR__ . '/../../' . $data['gambar'])): ?>
            <img src="/lab9_php_modular/project/<?= $data['gambar'] ?>" class="thumb">
        <?php else: ?>
            <span class="muted">Tidak ada gambar</span>
        <?php endif; ?>
    </div>

    <label>Ganti Gambar (opsional)</label>
    <input type="file" name="gambar">

    <button type="submit">Simpan Perubahan</button>
</form>

<?php include __DIR__ . '/../../views/footer.php'; ?>
