<?php
require_once 'koneksi.php';

// Hitung total anggota (sesuaikan $koneksi atau $conn)
$query = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM anggota");
$data  = mysqli_fetch_assoc($query);
$total = $data['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Perpustakaan</title>
    <style>
        body {
            font-family: sans-serif;
            background-color: #f1f5f9;
            margin: 0;
            color: #1e293b;
        }
        .navbar {
            background-color: #2563eb;
            padding: 20px;
            color: white;
            text-align: center;
        }
        .navbar strong {
            display: block;
            font-size: 26px;
            margin-bottom: 10px;
            letter-spacing: 1px;
        }
        .navbar a {
            color: #dbeafe;
            text-decoration: none;
            margin: 0 12px;
            font-size: 14px;
        }
        .navbar a:hover {
            color: white;
        }
        .container {
            max-width: 600px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            text-align: center;
        }
        .box-total {
            background-color: #dbeafe;
            color: #1e40af;
            padding: 20px;
            border-radius: 6px;
            margin: 20px 0;
        }
        .box-total h1 {
            margin: 5px 0 0;
            font-size: 36px;
        }
        .btn {
            display: inline-block;
            padding: 10px 18px;
            margin: 5px;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 14px;
        }
        .btn-biru { background-color: #2563eb; }
        .btn-hijau { background-color: #0d9488; }
    </style>
</head>
<body>

    <div class="navbar">
        <strong>PERPUSTAKAAN</strong>
    </div>

    <div class="container">
        <h2>Selamat Datang</h2>
        <p>Sistem Informasi Keanggotaan Perpustakaan</p>

        <div class="box-total">
            <span>Total Anggota Terdaftar</span>
            <h1><?= $total; ?></h1>
        </div>

        <a href="data.php" class="btn btn-biru">Lihat Data Anggota</a>
        <a href="form_anggota.php" class="btn btn-hijau">+ Tambah Anggota</a><br><br>
        <a href="logout.php">Logout</a>
    </div>

</body>
</html>