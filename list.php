<?php
include __DIR__ . "/../../views/header.php";
require_once __DIR__ . "/../../config/database.php";

$sql = "SELECT * FROM data_barang ORDER BY id_barang DESC";
$res = mysqli_query($conn, $sql);
?>

<h2>Data Barang</h2>

<a class="btn" href="index.php?page=user/add">+ Tambah Barang</a>

<table class="table">
    <tr>
        <th>ID</th>
        <th>Gambar</th>
        <th>Nama</th>
        <th>Kategori</th>
        <th>Harga Beli</th>
        <th>Harga Jual</th>
        <th>Stok</th>
        <th>Aksi</th>
    </tr>

<?php while ($d = mysqli_fetch_assoc($res)): ?>
<tr>
    <td><?= $d['id_barang'] ?></td>

    <!-- Tampilkan gambar -->
    <td>
        <?php if (!empty($d['gambar'])): ?>
            <img src="/lab9_php_modular/project/assets/img/<?= $d['gambar'] ?>" 
                 width="80" style="border-radius:6px;">
        <?php else: ?>
            <span style="color:#888;">Tidak ada gambar</span>
        <?php endif; ?>
    </td>

    <td><?= htmlspecialchars($d['nama']) ?></td>
    <td><?= htmlspecialchars($d['kategori']) ?></td>
    <td><?= number_format($d['harga_beli']) ?></td>
    <td><?= number_format($d['harga_jual']) ?></td>
    <td><?= (int)$d['stok'] ?></td>

    <td>
        <a href="index.php?page=user/edit&id=<?= $d['id_barang'] ?>">Edit</a> |
        <a href="index.php?page=user/delete&id=<?= $d['id_barang'] ?>"
           onclick="return confirm('Yakin hapus?')">Hapus</a>
    </td>
</tr>
<?php endwhile; ?>

</table>

<?php include __DIR__ . "/../../views/footer.php"; ?>
