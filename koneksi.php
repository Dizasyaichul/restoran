<?php
$host = "localhost";
$user = "root";
$pass = "password";
$db   = "restoran";

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
