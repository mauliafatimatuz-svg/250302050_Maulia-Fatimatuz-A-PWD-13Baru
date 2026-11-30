<?php
require_once 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $id            = $_POST['id'];
    $no_anggota    = $_POST['no_anggota'];
    $nama_lengkap  = $_POST['nama_lengkap'];
    $email         = $_POST['email'];
    $no_hp         = $_POST['no_hp'];
    $jenis_anggota = $_POST['jenis_anggota'];
    $alamat        = $_POST['alamat'];

    // Query update data ke tabel anggota menggunakan prepared statement
    $stmt = $koneksi->prepare("UPDATE anggota SET no_anggota = ?, nama_lengkap = ?, email = ?, no_hp = ?, jenis_anggota = ?, alamat = ? WHERE id = ?");
    $stmt->bind_param("ssssssi", $no_anggota, $nama_lengkap, $email, $no_hp, $jenis_anggota, $alamat, $id);

    if ($stmt->execute()) {
        header("Location: data.php");
        exit;
    } else {
        echo "Gagal mengupdate data: " . $koneksi->error;
    }

    $stmt->close();
} else {
    header("Location: data.php");
    exit;
}

$koneksi->close();
?>