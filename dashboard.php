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


// Menghitung jumlah produk

$query_produk = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM produk"
);

$data_produk = mysqli_fetch_assoc($query_produk);


// Menghitung jumlah kategori

$query_kategori = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM kategori"
);

$data_kategori = mysqli_fetch_assoc($query_kategori);

?>

<!DOCTYPE html>

<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Dashboard Admin - Amelia Flower Shop</title>


<!-- Bootstrap -->

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">


<!-- Bootstrap Icons -->

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">


<style>


body{

    background:linear-gradient(
        135deg,
        #fff0f5,
        #fff9d9
    );

    color:#5c4b51;

}


/* SIDEBAR */

.sidebar{

    min-height:100vh;

    background:#ff8fab;

    padding:25px 15px;

}


.sidebar h3{

    color:white;

    font-weight:bold;

    margin-bottom:40px;

}


.sidebar a{

    display:block;

    color:white;

    text-decoration:none;

    padding:14px 18px;

    border-radius:15px;

    margin-bottom:10px;

    transition:.3s;

}


.sidebar a:hover{

    background:#ff6f98;

}


.sidebar a.active{

    background:white;

    color:#ff7aa2;

}


/* CONTENT */

.main-content{

    padding:35px;

}


.topbar{

    background:white;

    border-radius:20px;

    padding:20px 25px;

    box-shadow:0 10px 20px rgba(0,0,0,.08);

}


/* CARD */

.stat-card{

    background:white;

    border:none;

    border-radius:20px;

    padding:25px;

    box-shadow:0 10px 20px rgba(0,0,0,.08);

    transition:.3s;

}


.stat-card:hover{

    transform:translateY(-5px);

}


.stat-icon{

    font-size:45px;

    color:#ff8fab;

}


.stat-card h2{

    color:#ff7aa2;

    font-weight:bold;

}


/* WELCOME */

.welcome-card{

    background:linear-gradient(
        135deg,
        #ff8fab,
        #ffd6e0
    );

    color:white;

    border-radius:25px;

    padding:35px;

    box-shadow:0 15px 30px rgba(255,143,171,.3);

}


.btn-pink{

    background:#ff8fab;

    color:white;

    border:none;

    border-radius:25px;

    padding:10px 22px;

}


.btn-pink:hover{

    background:#ff6f98;

    color:white;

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


<a href="dashboard.php"

class="active">


<i class="bi bi-speedometer2"></i>

Dashboard


</a>


<a href="produk.php">


<i class="bi bi-flower1"></i>

Kelola Produk


</a>


<a href="tambah_produk.php">


<i class="bi bi-plus-circle"></i>

Tambah Produk


</a>


<a href="kategori.php">


<i class="bi bi-tags"></i>

Kategori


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


<!-- MAIN CONTENT -->

<div class="col-lg-9 col-xl-10">


<div class="main-content">


<!-- TOPBAR -->


<div class="topbar mb-4">


<div class="d-flex justify-content-between align-items-center">


<div>


<h4 class="mb-1">

Dashboard Admin

</h4>


<p class="mb-0 text-muted">


Selamat datang,

<strong>

<?php echo $_SESSION['username']; ?>

</strong>


</p>


</div>


<div>


<i class="bi bi-person-circle fs-2"

style="color:#ff8fab;">

</i>


</div>


</div>


</div>


<!-- WELCOME -->


<div class="welcome-card mb-4">


<h2>

Selamat Datang di Dashboard 🌸

</h2>


<p>

Kelola produk bunga Amelia Flower Shop

dengan mudah melalui dashboard ini.

</p>


<a href="tambah_produk.php"

class="btn btn-light rounded-pill px-4">


<i class="bi bi-plus-circle"></i>

Tambah Produk


</a>


</div>


<!-- STATISTIK -->


<div class="row g-4 mb-4">


<div class="col-md-6">


<div class="stat-card">


<div class="row align-items-center">


<div class="col-8">


<p class="text-muted mb-2">

Total Produk

</p>


<h2>

<?php echo $data_produk['total']; ?>

</h2>


</div>


<div class="col-4 text-end">


<i class="bi bi-flower1 stat-icon">

</i>


</div>


</div>


</div>


</div>


<div class="col-md-6">


<div class="stat-card">


<div class="row align-items-center">


<div class="col-8">


<p class="text-muted mb-2">

Total Kategori

</p>


<h2>

<?php echo $data_kategori['total']; ?>

</h2>


</div>


<div class="col-4 text-end">


<i class="bi bi-tags stat-icon">

</i>


</div>


</div>


</div>


</div>


</div>


<!-- MENU CEPAT -->


<div class="row g-4">


<div class="col-md-4">


<div class="card border-0 shadow-sm rounded-4 p-4">


<h5>

<i class="bi bi-flower1"

style="color:#ff8fab;">

</i>


Kelola Produk

</h5>


<p class="text-muted">


Lihat, edit, dan hapus produk bunga.

</p>


<a href="produk.php"

class="btn btn-pink">


Kelola Produk


</a>


</div>


</div>


<div class="col-md-4">


<div class="card border-0 shadow-sm rounded-4 p-4">


<h5>

<i class="bi bi-plus-circle"

style="color:#ff8fab;">

</i>


Tambah Produk

</h5>


<p class="text-muted">


Tambahkan produk bunga baru.

</p>


<a href="tambah_produk.php"

class="btn btn-pink">


Tambah Produk


</a>


</div>


</div>


<div class="col-md-4">


<div class="card border-0 shadow-sm rounded-4 p-4">


<h5>

<i class="bi bi-globe"

style="color:#ff8fab;">

</i>


Website Toko


</h5>


<p class="text-muted">


Lihat tampilan website toko.

</p>


<a href="../index.php"

class="btn btn-pink">


Buka Website


</a>


</div>


</div>


</div>


</div>


</div>


</div>


</div>


<!-- Bootstrap JS -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">

</script>


</body>

</html>