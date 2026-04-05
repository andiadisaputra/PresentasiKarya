<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "website_gunung";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal");
}
?>