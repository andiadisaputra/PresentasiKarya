<?php
$conn = mysqli_connect("localhost", "root", "", "website_gunung");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>