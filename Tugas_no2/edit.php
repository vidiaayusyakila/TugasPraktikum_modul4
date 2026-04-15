<?php
include "koneksi.php";

$id = $_GET['id'];
$data = $conn->query("SELECT * FROM tiket WHERE id=$id")->fetch_assoc();

if (isset($_POST['update'])) {
    $conn->query("UPDATE tiket SET 
        nama_tiket='$_POST[nama]',
        kategori='$_POST[kategori]',
        harga='$_POST[harga]'
        WHERE id=$id");

    header("Location: dashboard.php");
}
?>

<form method="POST">
    <input type="text" name="nama" value="<?= $data['nama_tiket'] ?>"><br>
    <input type="text" name="kategori" value="<?= $data['kategori'] ?>"><br>
    <input type="number" name="harga" value="<?= $data['harga'] ?>"><br>
    <button name="update">Update</button>
</form>