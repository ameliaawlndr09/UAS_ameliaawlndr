<?php

session_start();

require_once "config/koneksi.php";

$error = "";

if (isset($_POST['login'])) {

    $username = mysqli_real_escape_string(
        $conn,
        $_POST['username']
    );

    $password = md5($_POST['password']);

    $sql = "SELECT * FROM users
            WHERE username = '$username'
            AND password = '$password'";

    $query = mysqli_query($conn, $sql);

    if (mysqli_num_rows($query) > 0) {

        $data = mysqli_fetch_assoc($query);

        $_SESSION['login'] = true;

        $_SESSION['id_user'] = $data['id_user'];

        $_SESSION['username'] = $data['username'];

        $_SESSION['role'] = $data['role'];


        if ($data['role'] == 'admin') {

            header("Location: admin/dashboard.php");

        } else {

            header("Location: index.php");

        }

        exit;

    } else {

        $error = "Username atau password salah!";

    }

}

?>

<!DOCTYPE html>

<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Login - Amelia Flower Shop</title>


<!-- Bootstrap -->

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">


<!-- Bootstrap Icons -->

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">


<style>


*{

    scroll-behavior:smooth;

}


body{

    min-height:100vh;

    background:linear-gradient(
        135deg,
        #fff0f5,
        #fff9d9
    );

    color:#5c4b51;

}


.login-wrapper{

    min-height:100vh;

    display:flex;

    align-items:center;

    justify-content:center;

    padding:30px;

}


.login-card{

    width:100%;

    max-width:1000px;

    background:rgba(255,255,255,.8);

    backdrop-filter:blur(12px);

    border-radius:35px;

    box-shadow:0 20px 40px rgba(0,0,0,.1);

    overflow:hidden;

}


.login-left{

    background:linear-gradient(
        135deg,
        #ff8fab,
        #ffd6e0
    );

    min-height:550px;

    display:flex;

    align-items:center;

    justify-content:center;

    flex-direction:column;

    padding:40px;

    color:white;

}


.login-left h1{

    font-weight:bold;

    font-size:42px;

}


.login-left p{

    font-size:18px;

    line-height:30px;

    text-align:center;

}


.flower-icon{

    font-size:100px;

    margin-bottom:20px;

}


.login-right{

    padding:50px;

}


.login-title{

    color:#ff7aa2;

    font-weight:bold;

}


.form-control{

    border-radius:25px;

    padding:13px 20px;

    border:1px solid #ffd6e0;

}


.form-control:focus{

    border-color:#ff8fab;

    box-shadow:0 0 0 .2rem rgba(255,143,171,.25);

}


.btn-login{

    background:#ff8fab;

    color:white;

    border:none;

    border-radius:30px;

    padding:13px;

    font-weight:bold;

}


.btn-login:hover{

    background:#ff6f98;

    color:white;

}


.back-home{

    color:#ff7aa2;

    text-decoration:none;

    font-weight:bold;

}


.back-home:hover{

    color:#ff4d6d;

}


</style>

</head>


<body>


<div class="login-wrapper">


<div class="login-card">


<div class="row g-0">


<!-- BAGIAN KIRI -->

<div class="col-lg-6">


<div class="login-left">


<div class="flower-icon">

🌸

</div>


<h1>

Amelia

<br>

Flower Shop

</h1>


<p class="mt-3">

Fresh Flower

For Every Moment

🌷

</p>


</div>


</div>


<!-- BAGIAN KANAN -->

<div class="col-lg-6">


<div class="login-right">


<div class="text-center mb-4">


<h2 class="login-title">

<i class="bi bi-person-circle"></i>

Login

</h2>


<p>

Silakan login untuk masuk ke dashboard

</p>


</div>


<?php if ($error != "") { ?>


<div class="alert alert-danger text-center">

<i class="bi bi-exclamation-circle"></i>

<?php echo $error; ?>

</div>


<?php } ?>


<form method="POST">


<div class="mb-3">


<label class="form-label">

Username

</label>


<div class="input-group">


<span class="input-group-text rounded-start-pill">

<i class="bi bi-person"></i>

</span>


<input type="text"

name="username"

class="form-control rounded-end-pill"

placeholder="Masukkan username"

required>


</div>


</div>


<div class="mb-4">


<label class="form-label">

Password

</label>


<div class="input-group">


<span class="input-group-text rounded-start-pill">

<i class="bi bi-lock"></i>

</span>


<input type="password"

name="password"

class="form-control rounded-end-pill"

placeholder="Masukkan password"

required>


</div>


</div>


<button type="submit"

name="login"

class="btn btn-login w-100">


<i class="bi bi-box-arrow-in-right"></i>

Login


</button>


</form>


<div class="text-center mt-4">


<a href="index.php"

class="back-home">


<i class="bi bi-arrow-left"></i>

Kembali ke Home


</a>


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