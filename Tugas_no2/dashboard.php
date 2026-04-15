<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['nama'])) {
    header("Location: login.php");
    exit();
}

$result = $conn->query("SELECT * FROM tiket");
?>

<h2>Dashboard TRITIX</h2>
<p>Halo, <?= $_SESSION['nama']; ?>!</p>

<a href="tambah.php">+ Tambah Tiket</a> |
<a href="logout.php">Logout</a>

<h3>Daftar Tiket</h3>

<table border="1">
<tr>
    <th>ID</th>
    <th>Nama</th>
    <th>Kategori</th>
    <th>Harga</th>
    <th>Aksi</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['nama_tiket'] ?></td>
    <td><?= $row['kategori'] ?></td>
    <td><?= $row['harga'] ?></td>
    <td>
        <a href="edit.php?id=<?= $row['id'] ?>">Edit</a> |
        <a href="hapus.php?id=<?= $row['id'] ?>">Hapus</a> |
        <a href="beli.php?id=<?= $row['id'] ?>">Beli</a>
    </td>
</tr>
<?php } ?>
</table>

<br><br>

<h3>Tiket Saya</h3>

<?php
$email = $_SESSION['email'];

// ambil user
$user = $conn->query("SELECT * FROM users WHERE email='$email'")->fetch_assoc();
$user_id = $user['id'];

// ambil pembelian
$data = $conn->query("
    SELECT tiket.nama_tiket, tiket.kategori, tiket.harga
    FROM pembelian
    JOIN tiket ON pembelian.tiket_id = tiket.id
    WHERE pembelian.user_id = $user_id
");

if ($data->num_rows > 0) {
    while($row = $data->fetch_assoc()) {
        echo $row['nama_tiket']." - ".$row['kategori']." - Rp".$row['harga']."<br>";
    }
} else {
    echo "Belum ada tiket yang dibeli.";
}
?>