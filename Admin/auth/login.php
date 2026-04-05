<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Admin Login | Pendaki.id</title>
  <link rel="stylesheet" href="../assets/css/admin-login.css">
</head>
<body>

<div class="login-container">
  <div class="login-card">
    <h2>🔐 Admin Panel</h2>
    <p>Login untuk mengelola data gunung</p>

    <?php if (isset($_SESSION['error'])): ?>
      <div class="error"><?= $_SESSION['error']; ?></div>
    <?php unset($_SESSION['error']); endif; ?>

    <form method="POST" action="process.php">
      <input type="text" name="username" placeholder="Username" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Login</button>
    </form>
  </div>
</div>

</body>
</html>