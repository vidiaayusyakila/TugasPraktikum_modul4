<?php
include "koneksi.php";

if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $kategori = $_POST['kategori'];
    $harga = $_POST['harga'];

    $conn->query("INSERT INTO tiket (nama_tiket,kategori,harga)
                  VALUES ('$nama','$kategori','$harga')");

    header("Location: dashboard.php");
}
?>

<h2>Tambah Tiket</h2>
<form method="POST">
    Nama: <input type="text" name="nama"><br>
    Kategori: <input type="text" name="kategori"><br>
    Harga: <input type="number" name="harga"><br>
    <button name="simpan">Simpan</button>
</form>