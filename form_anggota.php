<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pendaftaran Anggota Perpustakaan</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; line-height: 1.5; }
        .error { color: #721c24; background-color: #f8d7da; border: 1px solid #f5c6cb; padding: 10px 15px; margin-bottom: 15px; border-radius: 4px; }
        .sukses { color: #155724; background-color: #d4edda; border: 1px solid #c3e6cb; padding: 10px 15px; margin-bottom: 15px; border-radius: 4px; }
        .form-group { margin-bottom: 15px; }
        label { display: inline-block; width: 160px; font-weight: bold; }
        input[type="text"], input[type="email"], select, textarea { width: 320px; padding: 6px; box-sizing: border-box; }
        button { padding: 8px 16px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background-color: #0056b3; }
    </style>
</head>
<body>

    <h2>Form Pendaftaran Anggota Perpustakaan</h2>
    <a href="data.php">Lihat Data</a>

    <?php

// Tampilkan pesan error jika ada
if (isset($_SESSION['errors']) && !empty($_SESSION['errors'])) {
    echo '<div style="color: red; background-color: #fee; padding: 10px; border: 1px solid red; margin-bottom: 10px;">';
    foreach ($_SESSION['errors'] as $error) {
        echo '<p style="margin:0;">- ' . $error . '</p>';
    }
    echo '</div>';
    unset($_SESSION['errors']); // Hapus session error agar hilang setelah di-refresh
}

// Tampilkan pesan SUKSES (Notifikasi Berhasil)
if (isset($_SESSION['sukses'])) {
    echo '<div style="color: green; background-color: #efe; padding: 10px; border: 1px solid green; margin-bottom: 10px;">';
    echo '<p style="margin:0;">' . $_SESSION['sukses'] . '</p>';
    echo '</div>';
    unset($_SESSION['sukses']); // Hapus session sukses agar hilang setelah di-refresh
}
?>

    <form action="proses_anggota.php" method="POST">
        <div class="form-group">
            <label for="no_anggota">Nomor Anggota:</label>
            <input type="text" id="no_anggota" name="no_anggota">
        </div>
        <div class="form-group">
            <label for="nama_lengkap">Nama Lengkap:</label>
            <input type="text" id="nama_lengkap" name="nama_lengkap">
        </div>
        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email">
        </div>
        <div class="form-group">
            <label for="no_hp">Nomor HP:</label>
            <input type="text" id="no_hp" name="no_hp">
        </div>
        <div class="form-group">
            <label for="jenis_anggota">Jenis Anggota:</label>
            <select id="jenis_anggota" name="jenis_anggota">
                <option value="">-- Pilih Jenis Anggota --</option>
                <option value="Mahasiswa">Mahasiswa</option>
                <option value="Dosen">Dosen</option>
                <option value="Tenaga Kependidikan">Tenaga Kependidikan</option>
            </select>
        </div>
        <div class="form-group">
            <label for="alamat">Alamat:</label>
            <textarea id="alamat" name="alamat" rows="2"></textarea>
        </div>
        <div class="form-group">
            <button type="submit">Daftar Anggota</button>
        </div>
    </form>

</body>
</html>