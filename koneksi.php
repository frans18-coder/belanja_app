<?php
$host = "localhost";
$user = "root"; // default XAMPP/Laragon
$pass = "";
$db   = "belanja_db";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>