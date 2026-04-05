<?php
include "api/db.php";

/* =========================
   DATA PROVINSI
========================= */
$provinsiData    = [
  "Sumatera" => ["Aceh","Sumatera Utara","Sumatera Barat","Riau","Kepulauan Riau","Jambi","Sumatera Selatan","Bangka Belitung","Bengkulu","Lampung"],
  "Jawa" => ["DKI Jakarta","Jawa Barat","Jawa Tengah","DI Yogyakarta","Jawa Timur","Banten"],
  "Kalimantan" => ["Kalimantan Barat","Kalimantan Tengah","Kalimantan Selatan","Kalimantan Timur","Kalimantan Utara"],
  "Sulawesi" => ["Sulawesi Utara","Gorontalo","Sulawesi Tengah","Sulawesi Barat","Sulawesi Selatan","Sulawesi Tenggara"],
  "Bali & Nusa Tenggara" => ["Bali","Nusa Tenggara Barat","Nusa Tenggara Timur"],
  "Maluku" => ["Maluku","Maluku Utara"],
  "Papua" => ["Papua","Papua Barat","Papua Barat Daya","Papua Tengah","Papua Pegunungan","Papua Selatan"]
];

$onlyPulau =
  !empty($_GET['pulau']) &&
  empty($_GET['search']) &&
  empty($_GET['provinsi']) &&
  empty($_GET['ketinggian']);

$pulauAktif = $_GET['pulau'] ?? '';
$provAktif  = $_GET['provinsi'] ?? '';

$search = $_GET['search'] ?? '';
$empty = $_GET['empty'] ?? false;
/* =========================
   BASE QUERY
========================= */
$sql = "SELECT mountains.*, pulau.nama as nama_pulau 
        FROM mountains 
        LEFT JOIN pulau ON mountains.pulau_id = pulau.id";

$where = [];

/* =========================
   FILTER
========================= */

/* SEARCH */
if (!empty($_GET['search'])) {
  $search = mysqli_real_escape_string($conn, $_GET['search']);
  $where[] = "mountains.name LIKE '%$search%'";
}

/* PULAU */
if (!empty($_GET['pulau'])) {
  $pulau = mysqli_real_escape_string($conn, $_GET['pulau']);
  $where[] = "pulau.nama = '$pulau'";
}

/* PROVINSI */
if (!empty($_GET['provinsi'])) {
  $prov = mysqli_real_escape_string($conn, $_GET['provinsi']);
  $where[] = "mountains.province = '$prov'";
}

/* KETINGGIAN */
if (!empty($_GET['ketinggian'])) {
  if ($_GET['ketinggian'] == 'tinggi') {
    $where[] = "mountains.height > 3000";
  } elseif ($_GET['ketinggian'] == 'sedang') {
    $where[] = "mountains.height BETWEEN 2000 AND 3000";
  } elseif ($_GET['ketinggian'] == 'rendah') {
    $where[] = "mountains.height < 2000";
  }
}

/* DEFAULT (tanpa filter) */
if (empty($where)) {
  $where[] = "mountains.is_popular = 1";
}

/* APPLY WHERE */
if (!empty($where)) {
  $sql .= " WHERE " . implode(" AND ", $where);
}

/* =========================
   SORT
========================= */
$order = "ORDER BY mountains.name ASC";
if (!empty($_GET['sort']) && $_GET['sort'] === 'za') {
  $order = "ORDER BY mountains.name DESC";
}

$sql .= " $order";

/* =========================
   LIMIT
========================= */

// default (tanpa filter apapun)
if (
  empty($_GET['search']) &&
  empty($_GET['pulau']) &&
  empty($_GET['provinsi']) &&
  empty($_GET['ketinggian'])
) {
  $sql .= " LIMIT 8";
}

// hanya filter pulau
elseif ($onlyPulau) {
  $sql .= " LIMIT 20";
}

/* EKSEKUSI */
$query = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Daftar Gunung - pendaki.id</title>
<link rel="stylesheet" href="./assets/css/gunung.css">
</head>
<body>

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
    <div class="hamburger">
        <span></span>
        <span></span>
        <span></span>
    </div>
  </div>
</nav>
<section class="gunung-page">
<div class="container">

  <div class="page-header">
    <h2>Jelajahi Gunung Indonesia</h2>
    <p>Temukan gunung berdasarkan pulau, provinsi, dan ketinggian.</p>
  </div>

  <!-- FILTER -->
  <form method="GET" class="filter-bar">

<input type="text" name="search" id="searchInput"
  placeholder="Cari nama gunung..."
  value="<?= $_GET['search'] ?? '' ?>">

    <!-- PULAU (DINAMIS DARI DB) -->
    <select name="pulau" id="pulauSelect" onchange="updateProvinsi(); this.form.submit();">
      <option value="">Semua Pulau</option>
      <?php
      $pulauQuery = mysqli_query($conn, "SELECT nama FROM pulau");
      while($p = mysqli_fetch_assoc($pulauQuery)):
      ?>
        <option value="<?= $p['nama'] ?>"
          <?= ($pulauAktif == $p['nama']) ? 'selected' : '' ?>>
          <?= $p['nama'] ?>
        </option>
      <?php endwhile; ?>
    </select>

<select name="provinsi" id="provinsiSelect" onchange="this.form.submit()">
  <option value="">Semua Provinsi</option>
</select>

    <!-- KETINGGIAN -->
    <select name="ketinggian" onchange="this.form.submit()">
      <option value="">Semua Ketinggian</option>
      <option value="tinggi" <?= ($_GET['ketinggian'] ?? '')=='tinggi'?'selected':'' ?>>
        &gt; 3000 MDPL
      </option>
      <option value="sedang" <?= ($_GET['ketinggian'] ?? '')=='sedang'?'selected':'' ?>>
        2000 - 3000 MDPL
      </option>
      <option value="rendah" <?= ($_GET['ketinggian'] ?? '')=='rendah'?'selected':'' ?>>
        &lt; 2000 MDPL
      </option>
    </select>

    <!-- SORT -->
    <select name="sort" onchange="this.form.submit()">
      <option value="az" <?= ($_GET['sort'] ?? 'az')=='az'?'selected':'' ?>>
        A - Z
      </option>
      <option value="za" <?= ($_GET['sort'] ?? '')=='za'?'selected':'' ?>>
        Z - A
      </option>
    </select>

  </form>

<?php
$pulau    = $_GET['pulau'] ?? '';
$provinsi = $_GET['provinsi'] ?? '';
$search   = $_GET['search'] ?? '';
?>

<?php if (!empty($search)): ?>

  <h4 class="h4-gunung">
    Hasil Pencarian Gunung: "<?= htmlspecialchars($search)?>"
  </h4>

<?php elseif (!empty($pulau)): ?>

  <h4 class="h4-gunung">
    Gunung di Pulau <?= htmlspecialchars($pulau) ?>
    <?php if (!empty($provinsi)): ?>
      (Provinsi <?= htmlspecialchars($provinsi) ?>)
    <?php endif; ?>
  </h4>

<?php elseif (!empty($_GET['provinsi']) || !empty($_GET['ketinggian'])): ?>

  <h4 class="h4-gunung">
    Hasil Pencarian Gunung
  </h4>

<?php else: ?>

  <h4 class="h4-gunung">
    Gunung Populer di Indonesia
  </h4>

<?php endif; ?>

  <!-- GRID -->
  <div class="gunung-grid">

  <?php if(mysqli_num_rows($query) > 0): ?>
    <?php while($m = mysqli_fetch_assoc($query)): ?>

      <a href="detail.php?id=<?= $m['id'] ?>" class="card">

        <?php if($m['is_popular']): ?>
          <span class="badge-populer">Populer</span>
        <?php endif; ?>

        <img src="Admin/uploads/gunung/<?= $m['image'] ?>" alt="<?= $m['name'] ?>">
        <h4><?= $m['name'] ?></h4>
        <p><?= $m['height'] ?> MDPL • <?= $m['province'] ?></p>

      </a>

    <?php endwhile; ?>
  <?php else: ?>
    <p style="grid-column:1/-1;text-align:center;margin-top:40px;">
      Tidak ada gunung ditemukan.
    </p>
  <?php endif; ?>

  </div>

</div>
</section>
<script>
const hamburger = document.querySelector('.hamburger');
const navMenu = document.querySelector('.nav-menu');

hamburger.addEventListener('click', () => {
    navMenu.classList.toggle('active');
});
const provinsiData = <?= json_encode($provinsiData); ?>;
</script>
<script>
const pulauSelect = document.getElementById('pulauSelect');
const provinsiSelect = document.getElementById('provinsiSelect');
const provAktif = "<?= $provAktif ?>";

function updateProvinsi() {
  const pulau = pulauSelect.value;
  provinsiSelect.innerHTML = '<option value="">Semua Provinsi</option>';

  if (provinsiData[pulau]) {
    provinsiData[pulau].forEach(p => {
      const opt = document.createElement('option');
      opt.value = p;
      opt.textContent = p;
      if (p === provAktif) opt.selected = true;
      provinsiSelect.appendChild(opt);
    });
  }
}

// load awal (saat reload)
updateProvinsi();
</script>
<script>
let timer;
document.getElementById('searchInput').addEventListener('keyup', function() {
  clearTimeout(timer);
  timer = setTimeout(() => {
    this.form.submit();
  }, 500);
});
</script>
</body>
</html>