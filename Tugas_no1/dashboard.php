<?php
session_start();

if (!isset($_SESSION['nama'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard TRITIX</title>
</head>
<body>

<h2>Selamat datang di TRITIX, <?php echo $_SESSION['nama']; ?>!</h2>

<p>Platform pemesanan tiket wisata, transportasi, dan penginapan.</p>

<a href="logout.php">Logout</a>

</body>
</html>