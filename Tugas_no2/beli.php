<?php
session_start();
include "koneksi.php";

$id_tiket = $_GET['id'];
$email = $_SESSION['email'];

$user = $conn->query("SELECT * FROM users WHERE email='$email'")->fetch_assoc();
$user_id = $user['id'];

$conn->query("INSERT INTO pembelian (user_id, tiket_id)
              VALUES ($user_id, $id_tiket)");

header("Location: dashboard.php");
?>