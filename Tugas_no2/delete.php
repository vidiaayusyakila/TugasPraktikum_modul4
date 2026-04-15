<?php
include "koneksi.php";

$id = $_GET['id'];
$conn->query("DELETE FROM tiket WHERE id=$id");

header("Location: dashboard.php");
?>