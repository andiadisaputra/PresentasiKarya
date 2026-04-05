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
    ORDER BY pulau.nama ASC
";

$query  = mysqli_query($conn, $sql);
$data   = [];
while ($row = mysqli_fetch_assoc($query)) {
    $data[] = $row;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eksplorasi Pulau — pendaki.id</title>
    <link rel="stylesheet" href="assets/css/pulau.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="nav-container">
        <div class="logo"><a href="index.php">pendaki.id</a></div>
        <ul class="nav-menu" id="navMenu">
            <li><a href="index.php">Home</a></li>
            <li><a href="gunung.php">Gunung</a></li>
            <li><a href="pulau.php" class="active">Pulau</a></li>
            <li><a href="#">Peta</a></li>
            <li><a href="#">Tentang</a></li>
            <li><a href="#" class="login-btn">Login</a></li>
        </ul>
        <div class="hamburger" id="hamburger">
            <span></span><span></span><span></span>
        </div>
    </div>
</nav>

<!-- HALAMAN PULAU -->
<div class="pulau-page">

    <!-- MAP -->
    <div class="map-wrapper">
        <div id="map"></div>
        <div class="map-overlay-tag">Peta Kepulauan Indonesia</div>
    </div>

    <!-- BOTTOM: chips -->
    <div class="pulau-bottom">
        <div class="pulau-bottom-header">
            <h3>Pilih Pulau</h3>
            <span>Klik untuk lihat detail</span>
        </div>

        <div class="pulau-chips">
            <?php foreach ($data as $p): ?>
            <a href="detail_pulau.php?id=<?= $p['id'] ?>"
               class="pulau-chip"
               data-lat="<?= $p['latitude'] ?>"
               data-lng="<?= $p['longitude'] ?>"
               data-id="<?= $p['id'] ?>">
                <div class="chip-name"><?= htmlspecialchars($p['nama']) ?></div>
                <div class="chip-count"><?= $p['jumlah_gunung'] ?> gunung</div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>

</div>

<!-- LEAFLET JS -->
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script>
const pulauData = <?= json_encode($data) ?>;

/* ===== MAP ===== */
const map = L.map('map', { zoomControl: false }).setView([-2.5, 118], 5);

L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
    attribution: '&copy; OpenStreetMap &copy; CARTO',
    maxZoom: 18
}).addTo(map);

L.control.zoom({ position: 'bottomright' }).addTo(map);

/* Custom icon */
function makeIcon(active = false) {
    return L.divIcon({
        className: '',
        html: `<div style="
            width:${active ? 14 : 11}px;
            height:${active ? 14 : 11}px;
            background:${active ? '#e07c24' : '#1a3a1f'};
            border:2.5px solid #fff;
            border-radius:50%;
            box-shadow:${active ? '0 0 0 5px rgba(224,124,36,0.2)' : '0 2px 6px rgba(0,0,0,0.2)'};
            transition:all .2s;
        "></div>`,
        iconSize: [active ? 14 : 11, active ? 14 : 11],
        iconAnchor: [active ? 7 : 5.5, active ? 7 : 5.5]
    });
}

let markers = {};
let activeId = null;

pulauData.forEach(p => {
    if (!p.latitude || !p.longitude) return;

    const marker = L.marker([p.latitude, p.longitude], { icon: makeIcon() })
        .addTo(map)
        .bindPopup(`
            <div style="font-family:Poppins,sans-serif;min-width:130px;">
                <div style="font-weight:700;font-size:13px;color:#1a3a1f;margin-bottom:3px;">${p.nama}</div>
                <div style="font-size:11px;color:#8c9490;">${p.jumlah_gunung} gunung</div>
                <a href="detail_pulau.php?id=${p.id}"
                   style="display:inline-block;margin-top:8px;padding:5px 12px;background:#1a3a1f;color:#fff;border-radius:20px;font-size:11px;font-weight:600;text-decoration:none;">
                   Lihat Detail
                </a>
            </div>
        `, { maxWidth: 200 });

    markers[p.id] = marker;

    marker.on('click', () => {
        setActive(p.id);
    });
});

function setActive(id) {
    if (activeId && markers[activeId]) {
        markers[activeId].setIcon(makeIcon(false));
    }
    activeId = id;
    markers[id].setIcon(makeIcon(true));

    document.querySelectorAll('.pulau-chip').forEach(c => {
        c.classList.toggle('active', c.dataset.id == id);
    });
}

/* Chip hover → pan map */
document.querySelectorAll('.pulau-chip').forEach(chip => {
    chip.addEventListener('mouseenter', function () {
        const lat = this.dataset.lat;
        const lng = this.dataset.lng;
        const id  = this.dataset.id;
        if (lat && lng) {
            map.flyTo([lat, lng], 6, { duration: 0.8 });
            setActive(id);
            if (markers[id]) markers[id].openPopup();
        }
    });
});

/* Hamburger */
document.getElementById('hamburger').addEventListener('click', () => {
    document.getElementById('navMenu').classList.toggle('active');
});
</script>
</body>
</html>