<?php include "koneksi.php"; ?>

<h2>Tambah Tiket</h2>

<form method="post">
    Nama: <input type="text" name="nama"><br><br>
    Kategori: 
    <select name="kategori">
        <option>wisata</option>
        <option>transportasi</option>
        <option>penginapan</option>
    </select><br><br>
    Harga: <input type="number" name="harga"><br><br>

    <button name="simpan">Simpan</button>
</form>

<?php
if (isset($_POST['simpan'])) {
    $conn->query("INSERT INTO tiket (nama_tiket, kategori, harga) 
                  VALUES ('$_POST[nama]', '$_POST[kategori]', '$_POST[harga]')");
    header("Location: dashboard.php");
}
?>