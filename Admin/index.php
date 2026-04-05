<?php
session_start();
if (!isset($_SESSION['admin_login'])) {
    header("Location: auth/login.php");
    exit;
}
include "config/database.php";

$total = mysqli_fetch_assoc(
  mysqli_query($conn,"SELECT COUNT(*) total FROM mountains")
)['total'];

$popular = mysqli_fetch_assoc(
  mysqli_query($conn,"SELECT COUNT(*) total FROM mountains WHERE is_popular=1")
)['total'];

?>
<!DOCTYPE html>
<html>
<head>
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>

<div class="sidebar">
  <h2>Admin</h2>
  <a class="active">Dashboard</a>
  <a href="gunung/index.php">Data Gunung</a>
</div>

<div class="main">
  <div class="topbar">
    <h1>Dashboard</h1>
  </div>

  <div class="cards">
    <div class="card">
      <h3>Total Gunung</h3>
      <p><?= $total ?></p>
    </div>

    <div class="card">
      <h3>Gunung Populer</h3>
      <p><?= $popular ?></p>
    </div>
  </div>
</div>

</body>
</html>