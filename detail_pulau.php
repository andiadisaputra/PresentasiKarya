<?php
include "api/db.php";

/* ===== VALIDASI ID ===== */
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) { header("Location: pulau.php"); exit; }

/* ===== DATA PULAU ===== */
$sqlPulau = "
    SELECT 
        pulau.*,
        COUNT(mountains.id) as jumlah_gunung,
        COUNT(DISTINCT mountains.province) as jumlah_provinsi
    FROM pulau
    LEFT JOIN mountains ON pulau.id = mountains.pulau_id
    WHERE pulau.id = $id
    GROUP BY pulau.id
";
$resPulau = mysqli_query($conn, $sqlPulau);
$pulau    = mysqli_fetch_assoc($resPulau);

if (!$pulau) { header("Location: pulau.php"); exit; }

/* ===== DAFTAR PROVINSI DI PULAU INI ===== */
$sqlProv = "
    SELECT DISTINCT province 
    FROM mountains 
    WHERE pulau_id = $id AND province != '' 
    ORDER BY province ASC
";
$resProv   = mysqli_query($conn, $sqlProv);
$provinsis = [];
while ($row = mysqli_fetch_assoc($resProv)) {
    $provinsis[] = $row['province'];
}

/* ===== FILTER & SORT ===== */
$provFilter = $_GET['provinsi'] ?? '';
$sortBy     = $_GET['sort'] ?? 'popular';

$where = ["mountains.pulau_id = $id"];

if (!empty($provFilter)) {
    $pf      = mysqli_real_escape_string($conn, $provFilter);
    $where[] = "mountains.province = '$pf'";
}

$order = match($sortBy) {
    'az'     => "mountains.name ASC",
    'za'     => "mountains.name DESC",
    'tinggi' => "mountains.height DESC",
    default  => "mountains.is_popular DESC, mountains.name ASC"
};

$sqlMountains = "
    SELECT * FROM mountains
    WHERE " . implode(" AND ", $where) . "
    ORDER BY $order
";
$resMountains = mysqli_query($conn, $sqlMountains);
$totalGunung  = mysqli_num_rows($resMountains);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pulau['nama']) ?> — pendaki.id</title>
    <link rel="stylesheet" href="assets/css/pulau.css">
</head>
<body>

<!-- DETAIL PAGE -->
<div class="detail-page">

    <!-- HERO -->
    <div class="detail-hero">
        <a href="pulau.php" class="back-link">
            <svg viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M9 11L5 7l4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            Kembali ke Peta
        </a>

        <div class="hero-content">
            <div>
                <h1 class="hero-title">Pulau <?= htmlspecialchars($pulau['nama']) ?></h1>
                <p class="hero-sub">
                    <?= $pulau['jumlah_provinsi'] ?> provinsi
                    <?php if (!empty($provinsis)): ?>
                        &mdash; <?= implode(', ', array_slice($provinsis, 0, 3)) ?>
                        <?php if (count($provinsis) > 3): ?> dan <?= count($provinsis) - 3 ?> lainnya<?php endif; ?>
                    <?php endif; ?>
                </p>
            </div>
            <div class="hero-stats">
                <div class="hstat">
                    <div class="hstat-num"><?= $pulau['jumlah_gunung'] ?></div>
                    <div class="hstat-lbl">Gunung</div>
                </div>
                <div class="hstat">
                    <div class="hstat-num"><?= $pulau['jumlah_provinsi'] ?></div>
                    <div class="hstat-lbl">Provinsi</div>
                </div>
            </div>
        </div>
    </div>

    <!-- BODY -->
    <div class="detail-body">

        <!-- FILTER PROVINSI -->
        <?php if (!empty($provinsis)): ?>
        <div class="filter-section">
            <div class="filter-label">Filter Provinsi</div>
            <div class="prov-tags">
                <a href="?id=<?= $id ?>&sort=<?= $sortBy ?>"
                   class="prov-tag <?= empty($provFilter) ? 'active' : '' ?>">
                    Semua
                </a>
                <?php foreach ($provinsis as $prov): ?>
                <a href="?id=<?= $id ?>&provinsi=<?= urlencode($prov) ?>&sort=<?= $sortBy ?>"
                   class="prov-tag <?= ($provFilter === $prov) ? 'active' : '' ?>">
                    <?= htmlspecialchars($prov) ?>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- SORT BAR -->
        <div class="sort-bar">
            <div class="sort-bar-title">
                Daftar Gunung
                <span><?= $totalGunung ?> gunung ditemukan</span>
            </div>

            <form method="GET" id="sortForm">
                <input type="hidden" name="id" value="<?= $id ?>">
                <?php if (!empty($provFilter)): ?>
                <input type="hidden" name="provinsi" value="<?= htmlspecialchars($provFilter) ?>">
                <?php endif; ?>
                <select name="sort" class="sort-select" onchange="document.getElementById('sortForm').submit()">
                    <option value="popular" <?= $sortBy === 'popular' ? 'selected' : '' ?>>Populer</option>
                    <option value="az"      <?= $sortBy === 'az'      ? 'selected' : '' ?>>A - Z</option>
                    <option value="za"      <?= $sortBy === 'za'      ? 'selected' : '' ?>>Z - A</option>
                    <option value="tinggi"  <?= $sortBy === 'tinggi'  ? 'selected' : '' ?>>Tertinggi</option>
                </select>
            </form>
        </div>

        <!-- GRID GUNUNG -->
        <div class="gunung-grid">
            <?php if ($totalGunung > 0): ?>
                <?php while ($m = mysqli_fetch_assoc($resMountains)): ?>
                <a href="detail.php?id=<?= $m['id'] ?>" class="g-card">
                    <?php if ($m['is_popular']): ?>
                    <span class="g-card-badge">Populer</span>
                    <?php endif; ?>

                    <div class="g-card-img">
                        <img src="Admin/uploads/gunung/<?= htmlspecialchars($m['image']) ?>"
                             alt="<?= htmlspecialchars($m['name']) ?>">
                    </div>

                    <div class="g-card-body">
                        <h4><?= htmlspecialchars($m['name']) ?></h4>
                        <p>
                            <span class="mdpl"><?= number_format($m['height']) ?> MDPL</span>
                            &nbsp;&middot;&nbsp;
                            <?= htmlspecialchars($m['province']) ?>
                        </p>
                    </div>
                </a>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="empty-state">
                    Tidak ada gunung ditemukan untuk filter ini.
                </div>
            <?php endif; ?>
        </div>

    </div>
</div>

<script>
document.getElementById('hamburger').addEventListener('click', () => {
    document.getElementById('navMenu').classList.toggle('active');
});
</script>
</body>
</html>