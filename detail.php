<?php
include "config/database.php";

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Gunung tidak ditemukan.");
}

$id = (int) $_GET['id'];

$query = mysqli_query($conn, "SELECT * FROM mountains WHERE id = $id");

if (mysqli_num_rows($query) == 0) {
    die("Data gunung tidak ada.");
}

$gunung = mysqli_fetch_assoc($query);

/* ====== SAFE DEFAULT ====== */
$name       = htmlspecialchars($gunung['name'] ?? '');
$image      = htmlspecialchars($gunung['image'] ?? 'default.jpg');
$province   = htmlspecialchars($gunung['province'] ?? '-');
$island     = htmlspecialchars($gunung['island'] ?? '-');
$height     = number_format($gunung['height'] ?? 0);
$difficulty = ucfirst($gunung['difficulty'] ?? '-');
$status     = $gunung['status'] ?? 'maintenance';
$description = nl2br(htmlspecialchars($gunung['deskripsi'] ?? '-'));
$jumlahJalur = 3; // nanti dari tabel jalur
$ratingAvg = 4.7; // nanti dari tabel review

$routes = mysqli_query($conn, "
    SELECT * FROM mountain_routes
    WHERE mountain_id = $id
    ORDER BY id ASC
");

/* ===== STATUS BADGE ===== */
$statusClass = $status === 'open' ? 'open' :
              ($status === 'closed' ? 'closed' : 'maint');

$statusText = $status === 'open' ? 'Dibuka' :
              ($status === 'closed' ? 'Ditutup' : 'Maintenance');
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $name ?> — pendaki.id</title>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@900&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/detail.css">
</head>
<body>

<!-- ================= NAVBAR ================= -->
<nav class="navbar">
    <div class="nav-container">
        <div class="logo">
            <a href="index.php">pendaki.id</a>
        </div>
        <ul class="nav-menu">
            <li><a href="index.php">Home</a></li>
            <li><a href="gunung.php">Gunung</a></li>
            <li><a href="pulau.php">Pulau</a></li>
            <li><a href="#">Peta</a></li>
            <li><a href="#">Tentang</a></li>
            <li><a href="#" class="login-btn">Login</a></li>
        </ul>
    </div>
</nav>

<!-- ================= HERO ================= -->
<section class="hero-split">

    <div class="hero-left">
        <img class="hero-img" 
             src="Admin/uploads/gunung/<?= $image ?>" 
             alt="<?= $name ?>">
    </div>

    <div class="hero-right">

        <div class="status-badge <?= $statusClass ?>">
            ● <?= $statusText ?>
        </div>

        <h1 class="gunung-name"><?= $name ?></h1>

        <p class="gunung-lokasi">
            <?= $province ?>, <?= $island ?>
        </p>

        <div class="divider"></div>

        <div class="stats-row">

            <div class="stat-item">
                <span class="stat-val"><?= $height ?> mdpl</span>
                <span class="stat-lbl">Ketinggian</span>
            </div>

            <div class="stat-item">
                <span class="stat-val"><?= $difficulty ?></span>
                <span class="stat-lbl">Level</span>
            </div>

            <div class="stat-item">
                <span class="stat-val"><?= $jumlahJalur ?></span>
                <span class="stat-lbl">Jalur</span>
            </div>

            <div class="stat-item">
                <span class="stat-val"><?= $ratingAvg ?> ★</span>
                <span class="stat-lbl">Rating</span>
            </div>

        </div>

    </div>

</section>

<!-- ================= TAB NAV ================= -->

<div class="tab-nav">
  <a href="#overview" class="tab-btn">Overview</a>
  <a href="#jalur" class="tab-btn">Jalur</a>
  <a href="#peta" class="tab-btn">Peta</a>
  <a href="#informasi" class="tab-btn">Informasi</a>
  <a href="#logistik" class="tab-btn">Logistik</a>
  <a href="#cuaca" class="tab-btn">Cuaca</a>
  <a href="#aktivitas" class="tab-btn">Aktivitas</a>
</div>

<div class="tab-wrapper">

<!-- ================= OVERVIEW ================= -->
<div id="overview" class="tab-content active">

    <div class="card">
        <div class="card-title">Tentang</div>
        <p><?= $description ?></p>
    </div>

</div>

<!-- ================= JALUR (NANTI DINAMIS) ================= -->
<div id="jalur" class="tab-content">

    <div class="card">
        <div class="card-title">Jalur Pendakian</div>

        <?php if(mysqli_num_rows($routes) > 0): ?>

            <?php while($r = mysqli_fetch_assoc($routes)): ?>

                <div class="route-card">

                    <div class="route-header">
                        <h3>Via <?= htmlspecialchars($r['name']) ?></h3>
                    </div>

                    <div class="route-stats">
                        <div>
                            <strong>Jarak</strong>
                            <span><?= $r['distance_km'] ?> km</span>
                        </div>

                        <div>
                            <strong>Elevasi</strong>
                            <span><?= $r['elevation_gain'] ?> m</span>
                        </div>

                        <div>
                            <strong>Estimasi</strong>
                            <span><?= $r['estimation_hours'] ?> jam</span>
                        </div>
                    </div>

                    <div class="route-basecamp">
                        <strong>Basecamp:</strong>
                        <?= htmlspecialchars($r['basecamp']) ?>
                    </div>
                    <div class="route-description">
                        <?= nl2br(htmlspecialchars($r['description'])) ?>
                    </div>
                    <?php if(!empty($r['maps_link'])): ?>

<a class="maps-btn"
   href="<?= htmlspecialchars($r['maps_link']) ?>"
   target="_blank">
   📍 Lihat di Google Maps
</a>

<?php endif; ?>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <p>Belum ada jalur tersedia untuk gunung ini.</p>

        <?php endif; ?>

    </div>

</div>

<!-- ================= PETA ================= -->
<div id="peta" class="tab-content">
    <div class="card">
        <div class="card-title">Peta Interaktif</div>
        <p>Integrasi Leaflet / Google Maps menggunakan koordinat gunung.</p>
    </div>
</div>

<!-- ================= INFORMASI ================= -->
<div id="informasi" class="tab-content">
    <div class="card">
        <div class="card-title">Informasi Tambahan</div>
        <p>Biaya, kuota, peraturan akan diambil dari tabel informasi.</p>
    </div>
</div>

<!-- ================= LOGISTIK ================= -->
<div id="logistik" class="tab-content">
    <div class="card">
        <div class="card-title">Logistik & Perlengkapan</div>
        <p>Checklist perlengkapan dan suhu akan dibuat dinamis.</p>
    </div>
</div>

<!-- ================= CUACA ================= -->
<div id="cuaca" class="tab-content">
    <div class="card">
        <div class="card-title">Cuaca Real-Time</div>
        <p>Integrasi API BMKG / OpenWeather berdasarkan koordinat.</p>
    </div>
</div>

<!-- ================= AKTIVITAS ================= -->
<div id="aktivitas" class="tab-content">
    <div class="card">
        <div class="card-title">Aktivitas & Review</div>
        <p>Rating dan logbook user akan muncul dari tabel reviews.</p>
    </div>
</div>

</div>
<script>

const tabs = document.querySelectorAll(".tab-btn");
const contents = document.querySelectorAll(".tab-content");

tabs.forEach(tab => {

  tab.addEventListener("click", function(e){
    e.preventDefault();

    const target = this.getAttribute("href");

    // hapus active dari semua tab
    tabs.forEach(t => t.classList.remove("active"));

    // hapus active dari semua content
    contents.forEach(c => c.classList.remove("active"));

    // aktifkan tab yg diklik
    this.classList.add("active");

    // aktifkan content target
    document.querySelector(target).classList.add("active");

  });

});

</script>
</body>
</html>