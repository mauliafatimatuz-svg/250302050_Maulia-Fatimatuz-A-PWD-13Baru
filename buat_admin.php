<?php
// JALANKAN SEKALI SAJA lewat browser, lalu HAPUS file ini!
require_once "koneksi.php";

$username = "admin";
$password = "admin123"; // Ganti dengan password yang diinginkan
$nama_lengkap = "Administrator";

$hash_password = password_hash($password, PASSWORD_DEFAULT);

// 1. Ubah 'admin' menjadi 'user' sesuai nama tabel yang dibuat
$query = "INSERT INTO `user` (username, password, nama_lengkap) VALUES (?, ?, ?)";
$stmt = mysqli_prepare($koneksi, $query);

if ($stmt) {
    // 2. Gunakan variabel $hash_password (bukan $hash)
    mysqli_stmt_bind_param($stmt, "sss", $username, $hash_password, $nama_lengkap);

    if (mysqli_stmt_execute($stmt)) {
        echo "User " . htmlspecialchars($username) . " berhasil dibuat.";
    } else {
        echo "Gagal eksekusi: " . htmlspecialchars(mysqli_stmt_error($stmt));
    }
    mysqli_stmt_close($stmt);
} else {
    echo "Gagal prepare query: " . htmlspecialchars(mysqli_error($koneksi));
}
?>