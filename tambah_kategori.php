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

if (isset($_POST['simpan'])) {

    $nama_kategori = mysqli_real_escape_string(
        $conn,
        $_POST['nama_kategori']
    );

    mysqli_query(
        $conn,
        "INSERT INTO kategori
        (nama_kategori)
        VALUES
        ('$nama_kategori')"
    );

    header("Location: kategori.php");

    exit;
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Tambah Kategori</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<style>

body {
    background: linear-gradient(135deg, #fff0f5, #fff9d9);
}

.form-card {
    max-width: 600px;
    margin: 80px auto;
    background: white;
    padding: 40px;
    border-radius: 30px;
    box-shadow: 0 15px 30px rgba(0,0,0,.1);
}

.title {
    color: #ff7aa2;
    font-weight: bold;
}

.form-control {
    border-radius: 15px;
}

.btn-pink {
    background: #ff8fab;
    color: white;
    border: none;
    border-radius: 25px;
}

.btn-pink:hover {
    background: #ff6f98;
    color: white;
}

</style>

</head>

<body>

<div class="container">

<div class="form-card">

<h2 class="title mb-4">

🌸 Tambah Kategori

</h2>

<form method="POST">

<div class="mb-4">

<label class="form-label">

Nama Kategori

</label>

<input type="text"
name="nama_kategori"
class="form-control"
placeholder="Contoh: Buket Mawar"
required>

</div>

<div class="d-flex gap-2">

<button type="submit"
name="simpan"
class="btn btn-pink px-4">

Simpan

</button>

<a href="kategori.php"
class="btn btn-secondary rounded-pill px-4">

Batal

</a>

</div>

</form>

</div>

</div>

</body>

</html>