<?php include __DIR__ . "/../../views/header.php"; ?>

<h2>Tambah Barang</h2>

<?php
if (isset($_POST['submit'])) {

    $nama = $_POST['nama'];
    $kategori = $_POST['kategori'];
    $harga_beli = $_POST['harga_beli'];
    $harga_jual = $_POST['harga_jual'];
    $stok = $_POST['stok'];

    $gambar = "";

    if ($_FILES['gambar']['error'] === 0) {
        $nama_file = time() . "_" . $_FILES['gambar']['name'];
        move_uploaded_file($_FILES['gambar']['tmp_name'], 
            __DIR__ . "/../../assets/img/" . $nama_file);

        $gambar = "assets/img/" . $nama_file;
    }

    $sql = "INSERT INTO data_barang (kategori,nama,gambar,harga_beli,harga_jual,stok)
            VALUES ('$kategori','$nama','$gambar','$harga_beli','$harga_jual','$stok')";

    mysqli_query($conn, $sql);

    header("Location: index.php?page=user/list");
    exit;
}
?>

<form method="POST" enctype="multipart/form-data">
    <label>Nama</label>
    <input type="text" name="nama">

    <label>Kategori</label>
    <input type="text" name="kategori">

    <label>Harga Beli</label>
    <input type="number" name="harga_beli">

    <label>Harga Jual</label>
    <input type="number" name="harga_jual">

    <label>Stok</label>
    <input type="number" name="stok">

    <label>Gambar</label>
    <input type="file" name="gambar">

    <button name="submit">Simpan</button>
</form>

<?php include __DIR__ . "/../../views/footer.php"; ?>
