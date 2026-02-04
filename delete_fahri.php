<?php
include 'koneksi_fahri.php';

if (!isset($_GET['id'])) {
    die("ID tidak ditemukan");
}

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM nilai_fahri WHERE id_nilai='$id'");

header("Location: read_fahri.php");
exit;
