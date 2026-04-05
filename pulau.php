<?php
include "api/db.php";

/* ===== AMBIL DATA PULAU ===== */
$sql = "
SELECT 
  pulau.id,
  pulau.nama,
  pulau.latitude,
  pulau.longitude,
  COUNT(mountains.id) as jumlah_gunung
FROM pulau
LEFT JOIN mountains ON pulau.id = mountains.pulau_id
GROUP BY pulau.id
";

$query = mysqli_query($conn, $sql);

$data = [];
while($row = mysqli_fetch_assoc($query)){
  $data[] = $row;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Eksplorasi Pulau</title>

<!-- CSS -->
<link rel="stylesheet" href="assets/css/pulau.css">

<!-- LEAFLET -->
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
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
  </div>
</nav>

<div class="container">

  <!-- MAP -->
  <div id="map"></div>

  <!-- SIDEBAR -->
  <div class="sidebar">
    <h3>Daftar Pulau</h3>

    <?php foreach($data as $p): ?>
      <div class="card" 
           data-lat="<?= $p['latitude'] ?>" 
           data-lng="<?= $p['longitude'] ?>" 
           data-id="<?= $p['id'] ?>">

        <h4><?= $p['nama'] ?></h4>
        <p>🏔 <?= $p['jumlah_gunung'] ?> Gunung</p>
      </div>
    <?php endforeach; ?>

  </div>

</div>

<!-- LEAFLET JS -->
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>

/* ===== INIT MAP ===== */
const map = L.map('map').setView([-2.5, 118], 5);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
  maxZoom: 18
}).addTo(map);

/* ===== DATA DARI PHP ===== */
const data = <?php echo json_encode($data); ?>;

let markers = {};

/* ===== BUAT MARKER ===== */
data.forEach(p => {

  if(p.latitude && p.longitude){

    let marker = L.marker([p.latitude, p.longitude])
      .addTo(map)
      .bindPopup(`
        <b>${p.nama}</b><br>
        ${p.jumlah_gunung} gunung
      `);

    markers[p.id] = marker;

    /* klik marker → highlight card */
    marker.on('click', () => {
      document.querySelectorAll('.card').forEach(c => c.classList.remove('active'));
      document.querySelector(`[data-id='${p.id}']`).classList.add('active');
    });
  }

});

/* ===== KLIK CARD → PINDAH MAP ===== */
document.querySelectorAll('.card').forEach(card => {

  card.addEventListener('click', function(){

    let lat = this.dataset.lat;
    let lng = this.dataset.lng;
    let id  = this.dataset.id;

    if(lat && lng){
      map.setView([lat, lng], 7);
      markers[id].openPopup();
    }

    document.querySelectorAll('.card').forEach(c => c.classList.remove('active'));
    this.classList.add('active');

  });

});

</script>

</body>
</html>