<?php
require_once "config/koneksi.php";
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Amelia Flower Shop</title>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">


<style>

/* GLOBAL */

*{
    scroll-behavior: smooth;
}

body{

    background: linear-gradient(135deg,#fff0f5,#fff9d9);

    color:#5c4b51;

}


/* NAVBAR */

.navbar{

    background:rgba(255,255,255,.8);

    backdrop-filter:blur(10px);

    box-shadow:0 5px 15px rgba(0,0,0,.08);

}


.logo{

    color:#ff7aa2 !important;

    font-size:26px;

    font-weight:bold;

}


.nav-link{

    color:#555 !important;

    font-weight:bold;

    border-radius:25px;

    padding:10px 18px !important;

    transition:.3s;

}


.nav-link:hover{

    background:#ffd6e0;

}


.login-btn{

    background:#ff8fab;

    color:white !important;

    border-radius:25px;

}


.login-btn:hover{

    background:#ff6f98;

}


/* HERO */

.hero{

    min-height:650px;

    display:flex;

    align-items:center;

}


.hero h1{

    font-size:clamp(40px,6vw,65px);

    color:#ff7aa2;

    font-weight:bold;

}


.hero p{

    font-size:18px;

    line-height:30px;

}


.btn-pink{

    background:#ff8fab;

    color:white;

    border:none;

    border-radius:30px;

    padding:13px 30px;

    font-weight:bold;

}


.btn-pink:hover{

    background:#ff6f98;

    color:white;

}


.hero-image{

    width:350px;

    height:350px;

    object-fit:cover;

    border-radius:50%;

    border:10px solid white;

    box-shadow:0 20px 30px rgba(0,0,0,.1);

}


/* SECTION */

section{

    padding:80px 0;

}


.section-title{

    color:#ff7aa2;

    font-weight:bold;

    font-size:42px;

    margin-bottom:50px;

}


/* OWNER */

.owner-image{

    width:300px;

    height:300px;

    object-fit:cover;

    border-radius:25px;

    box-shadow:0 15px 30px rgba(0,0,0,.1);

}


.owner-text{

    font-size:17px;

    line-height:30px;

}


.owner-text h2{

    color:#ff7aa2;

}


/* PRODUK */

.product-card{

    border:none;

    border-radius:20px;

    overflow:hidden;

    box-shadow:0 10px 20px rgba(0,0,0,.08);

    transition:.3s;

    height:100%;

}


.product-card:hover{

    transform:translateY(-8px);

}


.product-card img{

    height:230px;

    object-fit:cover;

}


.product-card h3{

    color:#ff7aa2;

}


.harga{

    color:#ff4d6d;

    font-size:22px;

    font-weight:bold;

}


.stok{

    color:green;

}


/* KONTAK */

.contact-card{

    background:white;

    border:none;

    border-radius:20px;

    padding:30px;

    box-shadow:0 10px 20px rgba(0,0,0,.08);

    height:100%;

}


.contact-card h3{

    color:#ff7aa2;

}


/* FOOTER */

footer{

    background:#ff8fab;

    color:white;

}


</style>

</head>


<body>


<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg sticky-top">

<div class="container">


<a class="navbar-brand logo" href="#">

🌸 Amelia Flower Shop

</a>


<button class="navbar-toggler"

type="button"

data-bs-toggle="collapse"

data-bs-target="#navbarMenu">

<span class="navbar-toggler-icon"></span>

</button>


<div class="collapse navbar-collapse" id="navbarMenu">


<ul class="navbar-nav ms-auto align-items-lg-center">


<li class="nav-item">

<a class="nav-link" href="#home">

Home

</a>

</li>


<li class="nav-item">

<a class="nav-link" href="#owner">

Meet The Owner

</a>

</li>


<li class="nav-item">

<a class="nav-link" href="#produk">

Produk

</a>

</li>


<li class="nav-item">

<a class="nav-link" href="#kontak">

Kontak

</a>

</li>


<li class="nav-item ms-lg-2 mt-2 mt-lg-0">

<a class="nav-link login-btn px-4"

href="login.php">

<i class="bi bi-person-fill"></i>

Login

</a>

</li>


</ul>


</div>

</div>

</nav>


<!-- HERO -->

<section id="home" class="hero">


<div class="container">


<div class="row align-items-center">


<div class="col-lg-6">


<h1>

Fresh Flower

<br>

For Every Moment 🌸

</h1>


<p class="mt-4">

Selamat datang di Amelia Flower Shop.

<br>

Kami menyediakan berbagai bouquet bunga untuk wisuda,

ulang tahun, anniversary, wedding dan berbagai acara

spesial lainnya.

</p>


<a href="#produk"

class="btn btn-pink mt-3">

<i class="bi bi-flower1"></i>

Lihat Produk

</a>


</div>


<div class="col-lg-6 text-center mt-5 mt-lg-0">


<img src="assets/img/toko.jpg"

class="hero-image"

alt="Amelia Flower Shop">


</div>


</div>


</div>


</section>


<!-- OWNER -->

<section id="owner">


<div class="container">


<h1 class="section-title text-center">

Meet The Owner

</h1>


<div class="row align-items-center g-5">


<div class="col-lg-5 text-center">


<img src="assets/img/owner.jpeg"

class="owner-image"

alt="Owner Amelia Flower Shop">


</div>


<div class="col-lg-7">


<div class="owner-text">


<h2>

Amelia Wulandari Ningsih

</h2>


<p class="mt-3">

Halo, saya Amelia Wulandari Ningsih, mahasiswi

Pendidikan Informatika Universitas Hamzanwadi.

Website ini saya buat sebagai media promosi toko bunga

sekaligus sebagai project mata kuliah Pemrograman Web.

Kami menyediakan berbagai bouquet dengan desain menarik,

harga terjangkau, dan kualitas bunga yang segar.

</p>


</div>


</div>


</div>


</div>


</section>


<!-- PRODUK -->

<section id="produk">


<div class="container">


<h1 class="section-title text-center">

Produk Bunga 🌸

</h1>


<div class="row g-4">


<?php


$sql = "SELECT produk.*, kategori.nama_kategori

        FROM produk

        LEFT JOIN kategori

        ON produk.id_kategori = kategori.id_kategori

        ORDER BY produk.id_produk DESC";


$query = mysqli_query($conn,$sql);


if(mysqli_num_rows($query)>0){


while($data=mysqli_fetch_assoc($query)){


?>

<div class="col-md-6 col-lg-4">


<div class="card product-card">


<img src="assets/img/produk/<?php echo $data['gambar']; ?>"

class="card-img-top"

alt="<?php echo $data['nama_produk']; ?>">


<div class="card-body p-4">


<h3>

<?php echo $data['nama_produk']; ?>

</h3>


<p>

Kategori :

<strong>

<?php echo $data['nama_kategori']; ?>

</strong>

</p>


<div class="harga">

Rp <?php echo number_format($data['harga'],0,",","."); ?>

</div>


<div class="stok mt-2">

<i class="bi bi-box-seam"></i>

Stok :

<?php echo $data['stok']; ?>

</div>


<p class="mt-3">

<?php echo $data['deskripsi']; ?>

</p>


<a href="https://wa.me/6287877091939"

target="_blank"

class="btn btn-pink mt-2">


<i class="bi bi-whatsapp"></i>

Pesan Sekarang


</a>


</div>


</div>


</div>


<?php


}


}else{


?>


<div class="col-12">


<div class="alert alert-warning text-center">


<h4>

Belum Ada Produk

</h4>


<p>

Silakan tambahkan produk melalui Dashboard Admin.

</p>


</div>


</div>


<?php


}


?>


</div>


</div>


</section>


<!-- KONTAK -->

<section id="kontak">


<div class="container">


<h1 class="section-title text-center">

Hubungi Kami

</h1>


<div class="row g-4">


<div class="col-md-4">


<div class="contact-card text-center">


<i class="bi bi-geo-alt-fill fs-1 text-danger"></i>


<h3>

Alamat

</h3>


<p>

Pesanggrahan, Lombok Timur

</p>


</div>


</div>


<div class="col-md-4">


<div class="contact-card text-center">


<i class="bi bi-whatsapp fs-1 text-success"></i>


<h3>

WhatsApp

</h3>


<p>

0878-7709-1939

</p>


<a href="https://wa.me/6287877091939"

class="btn btn-pink"

target="_blank">


<i class="bi bi-chat-dots"></i>

Chat Sekarang


</a>


</div>


</div>


<div class="col-md-4">


<div class="contact-card text-center">


<i class="bi bi-instagram fs-1 text-danger"></i>


<h3>

Instagram

</h3>


<p>

@ameliaflower.shop

</p>


<a href="https://instagram.com"

class="btn btn-pink"

target="_blank">


<i class="bi bi-instagram"></i>

Lihat Instagram


</a>


</div>


</div>


</div>


</div>


</section>


<!-- FOOTER -->


<footer class="text-center py-4">


<p class="mb-0">

© 2026 Amelia Flower Shop ❤️

</p>


</footer>


<!-- Bootstrap JS -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">

</script>


</body>

</html>