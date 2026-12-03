<?php
session_start();

$_SESSION =[];

//Hapus cookie session (PHPSESSID) di browser.
//session_destroy() hanya menghapus data session di server.
//sedangkan cookie di browser harus dihapus sendiri.
if (ini_get("session.use_cookies")) { // cek apakah session memakai cookie
 $p = session_get_cookie_params();    // ambil pengaturan cookie session (path, domain,dll.)
 setcookie(
    session_name(),                //nama cookie, biasanya PHPSESSID
    '',                            //kosongkan isinya   
    time() - 42000,                //hapus cookie dengan memberi waktu kadaluarsa di masa lalu
    $p['path'], 
    $p['domain'],
    $p['secure'], 
    $p['httponly']
    );
 }

 session_destroy();
 header("Location: login.php");
 exit;