<?php
session_start();
include "koneksi.php";

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $data = $conn->query("SELECT * FROM users WHERE email='$email' AND password='$password'");

    if ($data->num_rows > 0) {
        $user = $data->fetch_assoc();

        $_SESSION['nama'] = $user['nama'];
        $_SESSION['email'] = $user['email']; // WAJIB

        header("Location: dashboard.php");
    } else {
        echo "Login gagal";
    }
}
?>

<h2>Login</h2>
<form method="POST">
    Email: <input type="email" name="email"><br>
    Password: <input type="password" name="password"><br>
    <button name="login">Login</button>
</form>