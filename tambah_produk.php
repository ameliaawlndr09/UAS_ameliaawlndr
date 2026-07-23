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

$kategori = mysqli_query(
    $conn,
    "SELECT * FROM kategori ORDER BY nama_kategori ASC"
);

if (isset($_POST['simpan'])) {

    $nama_produk = mysqli_real_escape_string(
        $conn,
        $_POST['nama_produk']
    );

    $id_kategori = $_POST['id_kategori'];

    $harga = $_POST['harga'];

    $stok = $_POST['stok'];

    $deskripsi = mysqli_real_escape_string(
        $conn,
        $_POST['deskripsi']
    );


    $gambar = $_FILES['gambar']['name'];

    $tmp = $_FILES['gambar']['tmp_name'];


    $folder = "../assets/img/produk/";


    move_uploaded_file(
        $tmp,
        $folder . $gambar
    );


    $sql = "INSERT INTO produk

            (
                nama_produk,
                id_kategori,
                harga,
                stok,
                deskripsi,
                gambar
            )

            VALUES

            (
                '$nama_produk',
                '$id_kategori',
                '$harga',
                '$stok',
                '$deskripsi',
                '$gambar'
            )";


    mysqli_query($conn, $sql);


    header("Location: produk.php");

    exit;

}

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Tambah Produk</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<style>

body {
    background: linear-gradient(135deg, #fff0f5, #fff9d9);
}

.form-card {
    max-width: 800px;
    margin: 50px auto;
    background: white;
    padding: 40px;
    border-radius: 30px;
    box-shadow: 0 15px 30px rgba(0,0,0,.1);
}

.title {
    color: #ff7aa2;
    font-weight: bold;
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

.form-control,
.form-select {
    border-radius: 15px;
}

</style>

</head>

<body>

<div class="container">

<div class="form-card">

<h2 class="title mb-4">

<i class="bi bi-flower1"></i>

Tambah Produk Bunga

</h2>

<form method="POST"
enctype="multipart/form-data">


<div class="mb-3">

<label class="form-label">

Nama Produk

</label>

<input type="text"
name="nama_produk"
class="form-control"
placeholder="Contoh: Buket Mawar Pink"
required>

</div>


<div class="mb-3">

<label class="form-label">

Kategori

</label>

<select name="id_kategori"
class="form-select"
required>

<option value="">

-- Pilih Kategori --

</option>

<?php

while ($data = mysqli_fetch_assoc($kategori)) {

?>

<option value="<?php echo $data['id_kategori']; ?>">

<?php echo $data['nama_kategori']; ?>

</option>

<?php

}

?>

</select>

</div>


<div class="mb-3">

<label class="form-label">

Harga

</label>

<input type="number"
name="harga"
class="form-control"
placeholder="Contoh: 150000"
required>

</div>


<div class="mb-3">

<label class="form-label">

Stok

</label>

<input type="number"
name="stok"
class="form-control"
placeholder="Contoh: 10"
required>

</div>


<div class="mb-3">

<label class="form-label">

Deskripsi

</label>

<textarea name="deskripsi"
class="form-control"
rows="5"
placeholder="Deskripsi produk..."
required></textarea>

</div>


<div class="mb-4">

<label class="form-label">

Gambar Produk

</label>

<input type="file"
name="gambar"
class="form-control"
accept="image/*"
required>

</div>


<div class="d-flex gap-2">

<button type="submit"
name="simpan"
class="btn btn-pink px-4">

<i class="bi bi-save"></i>

Simpan Produk

</button>

<a href="produk.php"
class="btn btn-secondary rounded-pill px-4">

Batal

</a>

</div>


</form>

</div>

</div>

</body>

</html>