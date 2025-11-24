<?php
// modules/user/delete.php
require_once __DIR__ . '/../../config/database.php';

// validasi id
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    header('Location: /lab9_php_modular/project/index.php?page=user/list');
    exit;
}

// ambil gambar lama untuk dihapus
$q = mysqli_query($conn, "SELECT gambar FROM data_barang WHERE id_barang = {$id}");
if ($q && mysqli_num_rows($q) > 0) {
    $row = mysqli_fetch_assoc($q);
    if (!empty($row['gambar']) && file_exists(__DIR__ . '/../../' . $row['gambar'])) {
        @unlink(__DIR__ . '/../../' . $row['gambar']);
    }
}

// hapus data
mysqli_query($conn, "DELETE FROM data_barang WHERE id_barang = {$id}");

header('Location: /lab9_php_modular/project/index.php?page=user/list');
exit;
