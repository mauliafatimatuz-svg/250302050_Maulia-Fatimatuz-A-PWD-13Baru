<?php
// Menghubungkan PHP dengan database MySQL

mysqli_report(MYSQLI_REPORT_OFF);

//Parameter koneksi
$host       = "localhost";
$username   = "root";
$password   = "";
$database   = "db_perpustakaan_kampus";

//Membuat koneksi
$koneksi = mysqli_connect($host, $username, $password, $database );

//Memeriksa koneksi
if(!$koneksi) {
    die("Koneksi gagal" . htmlspecialchars(mysqli_connect_error()));
} 

//Mnegatur karakter
mysqli_set_charset($koneksi, "utf8mb4");

?>