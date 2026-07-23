<?php

$host="localhost";
$user="root";
$password="";
$database="db_flower_shop";

$conn=mysqli_connect($host,$user,$password,$database);

if(!$conn){
die("Koneksi gagal");
}