<?php
include "koneksi.php";

if (isset($_POST['register'])) {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $conn->query("INSERT INTO users (nama, email, password)
                  VALUES ('$nama','$email','$password')");

    echo "Registrasi berhasil <a href='login.php'>Login</a>";
}
?>

<h2>Register</h2>
<form method="POST">
    Nama: <input type="text" name="nama"><br>
    Email: <input type="email" name="email"><br>
    Password: <input type="password" name="password"><br>
    <button name="register">Daftar</button>
</form>