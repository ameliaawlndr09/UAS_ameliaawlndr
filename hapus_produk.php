<?php

session_start();

if (
    !isset($_SESSION['login']) ||
    $_SESSION['role'] != 'admin'
) {
    header("Location: ../login.php");
    exit;
}

require_once "../config/koneksi.php";


// Ambil ID produk

$id_produk = $_GET['id'];


// Ambil data gambar

$query = mysqli_query(
    $conn,
    "SELECT gambar FROM produk
     WHERE id_produk = '$id_produk'"
);

$data = mysqli_fetch_assoc($query);


// Hapus gambar dari folder

$gambar = "../assets/img/produk/" . $data['gambar'];

if (file_exists($gambar)) {

    unlink($gambar);

}


// Hapus produk dari database

mysqli_query(
    $conn,
    "DELETE FROM produk
     WHERE id_produk = '$id_produk'"
);


// Kembali ke halaman produk

header("Location: produk.php");

exit;

?>