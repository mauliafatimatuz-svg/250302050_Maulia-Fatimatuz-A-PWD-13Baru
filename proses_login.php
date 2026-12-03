<?php
session_start();
require_once "koneksi.php";

// 1. Harus post dan tombol login ditekan
if ($_SERVER["REQUEST_METHOD"] != "POST" || !isset($_POST['login'])) {
    header("Location: login.php");
    exit;
}

// 2. Ambil Input
$username = trim($_POST['username'] ?? '');
$password = ($_POST['password'] ?? '');

// if ($username === '' || $password === ''){
//      $_SESSION['login_error] = "username dan password wajib diisi.";
//      header("Location: login.php");
//      exit;
//      }

// 3. Cari user berdasarkan username
$query = "SELECT id, username, password, nama_lengkap FROM user WHERE username = ?";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

// 4. Verifikasi password (pesan errr sengaja dibuat umum)
if ($user && password_verify($password, $user['password'])) {

    // Cegah session fixation
    session_regenerate_id(true);

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['nama_lengkap'] = $user['nama_lengkap'];

    header("Location: data.php");
    exit;
}

$_SESSION['login_error'] = "Username atau password salah.";
header("Location: login.php");
exit;
?>