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

$sql = "SELECT produk.*, kategori.nama_kategori
        FROM produk
        LEFT JOIN kategori
        ON produk.id_kategori = kategori.id_kategori
        ORDER BY produk.id_produk DESC";

$query = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Kelola Produk - Amelia Flower Shop</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

body {
    background: linear-gradient(135deg, #fff0f5, #fff9d9);
    color: #5c4b51;
}

.sidebar {
    min-height: 100vh;
    background: #ff8fab;
    padding: 25px 15px;
}

.sidebar h3 {
    color: white;
    font-weight: bold;
    margin-bottom: 40px;
}

.sidebar a {
    display: block;
    color: white;
    text-decoration: none;
    padding: 14px 18px;
    border-radius: 15px;
    margin-bottom: 10px;
}

.sidebar a:hover,
.sidebar a.active {
    background: white;
    color: #ff7aa2;
}

.main-content {
    padding: 35px;
}

.content-card {
    background: white;
    border-radius: 25px;
    padding: 30px;
    box-shadow: 0 10px 25px rgba(0,0,0,.08);
}

.title {
    color: #ff7aa2;
    font-weight: bold;
}

.product-image {
    width: 80px;
    height: 80px;
    object-fit: cover;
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

<div class="container-fluid">

<div class="row">

<!-- SIDEBAR -->

<div class="col-lg-3 col-xl-2 p-0">

<div class="sidebar">

<h3 class="text-center">

🌸 Amelia Flower Shop

</h3>

<a href="dashboard.php">

<i class="bi bi-speedometer2"></i>

Dashboard

</a>

<a href="produk.php" class="active">

<i class="bi bi-flower1"></i>

Kelola Produk

</a>

<a href="tambah_produk.php">

<i class="bi bi-plus-circle"></i>

Tambah Produk

</a>

<a href="../index.php">

<i class="bi bi-house"></i>

Lihat Website

</a>

<hr class="text-white">

<a href="../logout.php">

<i class="bi bi-box-arrow-right"></i>

Logout

</a>

</div>

</div>


<!-- CONTENT -->

<div class="col-lg-9 col-xl-10">

<div class="main-content">

<div class="content-card">

<div class="d-flex justify-content-between align-items-center mb-4">

<div>

<h2 class="title">

Kelola Produk 🌸

</h2>

<p class="text-muted mb-0">

Kelola semua produk bunga Amelia Flower Shop

</p>

</div>

<a href="tambah_produk.php"
class="btn btn-pink px-4">

<i class="bi bi-plus-circle"></i>

Tambah Produk

</a>

</div>


<div class="table-responsive">

<table class="table table-hover align-middle">

<thead>

<tr>

<th>No</th>

<th>Gambar</th>

<th>Nama Produk</th>

<th>Kategori</th>

<th>Harga</th>

<th>Stok</th>

<th>Aksi</th>

</tr>

</thead>

<tbody>

<?php

$no = 1;

if (mysqli_num_rows($query) > 0) {

while ($data = mysqli_fetch_assoc($query)) {

?>

<tr>

<td>

<?php echo $no++; ?>

</td>

<td>

<img src="../assets/img/produk/<?php echo $data['gambar']; ?>"
class="product-image">

</td>

<td>

<strong>

<?php echo $data['nama_produk']; ?>

</strong>

</td>

<td>

<?php echo $data['nama_kategori']; ?>

</td>

<td>

Rp <?php echo number_format(
$data['harga'],
0,
",",
"."
); ?>

</td>

<td>

<span class="badge bg-success">

<?php echo $data['stok']; ?>

</span>

</td>

<td>

<a href="edit_produk.php?id=<?php echo $data['id_produk']; ?>"
class="btn btn-warning btn-sm">

<i class="bi bi-pencil"></i>

Edit

</a>

<a href="hapus_produk.php?id=<?php echo $data['id_produk']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Yakin ingin menghapus produk ini?')">

<i class="bi bi-trash"></i>

Hapus

</a>

</td>

</tr>

<?php

}

} else {

?>

<tr>

<td colspan="7"
class="text-center py-5">

<i class="bi bi-flower1 fs-1 text-muted"></i>

<p class="mt-3">

Belum ada produk.

</p>

<a href="tambah_produk.php"
class="btn btn-pink">

Tambah Produk Pertama

</a>

</td>

</tr>

<?php

}

?>

</tbody>

</table>

</div>

</div>

</div>

</div>

</div>

</div>

</body>

</html>