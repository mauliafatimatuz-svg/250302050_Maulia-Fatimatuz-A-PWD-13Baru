<?php
session_start();
require_once "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    //Pengambilan data dengan isset() dan trim()
    $no_anggota     =isset($_POST['no_anggota']) ? trim($_POST['no_anggota']) : '';
    $nama_lengkap   =isset($_POST['nama_lengkap']) ? trim($_POST['nama_lengkap']) : '';
    $email          =isset($_POST['email']) ? trim($_POST['email']) : '';
    $no_hp          =isset($_POST['no_hp']) ? trim($_POST['no_hp']) : '';
    $jenis_anggota  =isset($_POST['jenis_anggota']) ? trim($_POST['jenis_anggota']) : '';
    $alamat         =isset($_POST['alamat']) ? trim($_POST['alamat']) : '';

    $errors = [];

    //1. Validasi Nomor Anggota ( Wajib, hanya angka, maksimal 15 digit)
    if (empty($no_anggota)) {
        $errors[] = "Nomor anggota wajib diisi.";
    } elseif (!ctype_digit($no_anggota)) {
        $errors[] = "Nomor anggota hanya boleh berisi angka.";
    } elseif (strlen($no_anggota) > 15 ) {
        $errors[] = "Nomor anggota maksimal 15 digit.";
    }

    //2. Validas Nama Lengkap (Wajib, maksimal 100 karakter)
    if (empty($nama_lengkap)) {
        $errors[] = "Nama lengkap wajib diisi.";
    } elseif (strlen($nama_lengkap) > 100) {
        $errors[] = "Nama lengkap maksimal 100 karakter.";
    }

    //3. Validasi Email (Wajib, format email valid, maksimal 100 karakter)
    if (empty($email)) {
        $errors[] = "Email wajib diisi.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Format email tidak valid.";
    } elseif (strlen($email) > 100 ) {
        $errors[] = "Email maksimal 100 karakter.";
    }

    //4. Validasi Nomor HP (wajib, hanya angka, 10-13 digit)
    if (empty($no_hp)) {
        $errors[] = "Nomor HP wajib diisi.";
    } elseif (!ctype_digit($no_hp)) {
        $errors[] = "Nomor HP hanya boleh berisi angka.";
    } elseif (strlen($no_hp) < 10 || strlen($no_hp) > 13) {
        $errors[] = "Nomor HP harus terdiri dari 10 hingga 13 digit.";
    }

    //5. Validasi Jenis Anggota (Wajib dipilih: Mahasiswa, Dosen, Atau Tenaga Kependidikan)
    $pilihan_valid = ['Mahasiswa', 'Dosen', 'Tenaga Kependidikan'];
    if (empty($jenis_anggota)) {
        $errors[] = "Jenis anggota wajib dipilih.";
    } elseif (!in_array($jenis_anggota, $pilihan_valid)) {
        $errors[] = "Pilihan jenis anggota tidak valid.";
    }

    //6. Validasi Alamat (Wajib diisi)
    if (empty($alamat)) {
        $errors[] ="Alamat wajib diisi.";
    }

    //Jika terjadi error validasi, kembali ke form
    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        header("Location: form_anggota.php");
        exit();
    }

    //Penyimpangan menggunakan Prepared Statement
    $sql = "INSERT INTO anggota (no_anggota, nama_lengkap, email, no_hp, jenis_anggota, alamat) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($koneksi, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ssssss", $no_anggota, $nama_lengkap, $email, $no_hp, $jenis_anggota, $alamat);

         if (mysqli_stmt_execute($stmt)) {
            $_SESSION['sukses'] = "Pendaftaran anggota perpustakaan berhasil disimpan.";
        } else {
            $_SESSION['errors'] = ["Gagal menyimpan data ke database: " . mysqli_stmt_error($stmt)];
        }
        mysqli_stmt_close($stmt);
        } else {
            $_SESSION['errors'] = ["Gagal menyiapkan query: " . mysqli_error($koneksi)];
        }

    mysqli_close($koneksi);
    header("Location: form_anggota.php");
    exit();
} else {
    header("Location: form_anggota.php");
    exit();
}
?>