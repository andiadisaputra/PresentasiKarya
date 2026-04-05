<?php
session_start();
include "../config/database.php";

$username = trim($_POST['username']);
$password = $_POST['password'];

$query = mysqli_prepare($conn, "SELECT * FROM admins WHERE username = ?");
mysqli_stmt_bind_param($query, "s", $username);
mysqli_stmt_execute($query);
$result = mysqli_stmt_get_result($query);

$admin = mysqli_fetch_assoc($result);

if ($admin && password_verify($password, $admin['password'])) {
    $_SESSION['admin_login'] = true;
    $_SESSION['admin_name']  = $admin['username'];
    header("Location: ../index.php");
    exit;
}

$_SESSION['error'] = "Username atau password salah!";
header("Location: login.php");
exit;