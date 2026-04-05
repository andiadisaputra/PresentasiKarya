<?php session_start(); ?>
<link rel="stylesheet" href="assets/css/style.css">

<nav class="navbar">
    <div class="container nav-wrapper">
        <div class="logo">pendaki.id</div>

        <div class="nav-right">
            <a href="gunung.php">Gunung</a>
            <a href="#">Peta Pulau</a>
            <a href="#">Artikel</a>
            <a href="#">Tentang</a>

            <?php if(isset($_SESSION['user'])) { ?>
                <div class="avatar"></div>
            <?php } else { ?>
                <a href="login.php" class="btn-login">Login</a>
            <?php } ?>
        </div>
    </div>
</nav>