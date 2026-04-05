<?php
include "api/db.php";

$qGunung = $conn->query("SELECT COUNT(*) AS total FROM mountains");
$totalGunung = $qGunung->fetch_assoc()['total'];

$qProv = $conn->query("SELECT COUNT(DISTINCT province) AS total FROM mountains");
$totalProvinsi = $qProv->fetch_assoc()['total'];

$totalJalur = 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pendaki.id</title>
<link rel="stylesheet" href="./assets/css/style.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
  <div class="nav-container">
    <div class="logo"><a href="#">pendaki.id</a></div>
    <ul class="nav-menu">
      <li><a href="index.php">Home</a></li>
      <li><a href="gunung.php">Gunung</a></li>
      <li><a href="pulau.php">Pulau</a></li>
      <li><a href="#">Peta</a></li>
      <li><a href="#">Tentang</a></li>
      <li><a href="#" class="login-btn">Login</a></li>
    </ul>
    <div class="hamburger" onclick="toggleMenu()">
      <span></span><span></span><span></span>
    </div>
  </div>
</nav>

<!-- HOME -->
<section class="home" id="home">
  <div class="home-inner">

    <div class="welcome-tag">
      <div class="welcome-dot"></div>
      <span>Selamat datang di pendaki.id</span>
    </div>

    <h1>Temukan gunung &amp;<br><span>jalur terbaikmu</span></h1>
    <p class="subtitle">Data terkurasi dari seluruh penjuru Indonesia.<br>Akurat, lengkap, dan selalu diperbarui.</p>

    <div class="search-box">
      <input type="text" id="searchInput" placeholder="Cari gunung atau pulau...">
      <button id="searchBtn">Cari →</button>
    </div>
    <p id="searchMessage" class="search-message"></p>

    <div class="stats">
      <div class="stat-item"><h2><?= $totalGunung ?></h2><p>Gunung</p></div>
      <div class="stat-item"><h2><?= $totalJalur ?></h2><p>Jalur</p></div>
      <div class="stat-item"><h2><?= $totalProvinsi ?></h2><p>Provinsi</p></div>
    </div>

  </div>
</section>

<script>
function toggleMenu() {
  document.querySelector('.nav-menu').classList.toggle('active');
}

const input = document.getElementById("searchInput");
const btn   = document.getElementById("searchBtn");
const msg   = document.getElementById("searchMessage");

function doSearch() {
  const q = input.value.trim();
  if (q.length < 2) { msg.innerText = "Masukkan minimal 2 huruf"; return; }
  fetch("api/search.php?q=" + encodeURIComponent(q))
    .then(res => res.json())
    .then(data => {
      if (data.status === "exact") {
        if (data.type === "gunung") window.location.href = "detail.php?id=" + data.id;
        else if (data.type === "pulau") window.location.href = "pulau.php?pulau=" + encodeURIComponent(data.name);
        else if (data.type === "provinsi") window.location.href = "gunung.php?provinsi=" + encodeURIComponent(data.name);
      } else {
        window.location.href = "gunung.php?search=" + encodeURIComponent(q);
      }
    })
    .catch(() => { msg.innerText = "Terjadi kesalahan"; });
}

btn.onclick = doSearch;
input.addEventListener("keydown", e => { if (e.key === "Enter") { e.preventDefault(); doSearch(); } });
</script>

</body>
</html>