<?php
include "../config/database.php";

$where = [];

/* ===== SEARCH ===== */
if (!empty($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $where[] = "name LIKE '%$search%'";
}

/* ===== FILTER PULAU ===== */
if (!empty($_GET['pulau_id'])) {
    $pulauId = (int) $_GET['pulau_id'];
    $where[] = "pulau_id = $pulauId";
}

/* ===== FILTER DIFFICULTY ===== */
if (!empty($_GET['difficulty'])) {
    $difficulty = mysqli_real_escape_string($conn, $_GET['difficulty']);
    $where[] = "difficulty = '$difficulty'";
}

/* ===== FILTER STATUS ===== */
if (!empty($_GET['status'])) {
    $status = mysqli_real_escape_string($conn, $_GET['status']);
    $where[] = "status = '$status'";
}

/* ===== FILTER POPULAR ===== */
if (isset($_GET['popular'])) {
    $where[] = "is_popular = 1";
}

$whereSql = $where ? "WHERE " . implode(" AND ", $where) : "";

/* ===== PAGINATION ===== */
$limit = 15;
$page = max(1, (int)($_GET['page'] ?? 1));
$start = ($page - 1) * $limit;

/* ===== DATA ===== */
$data = mysqli_query($conn, "
    SELECT * FROM mountains
    $whereSql
    ORDER BY created_at DESC
    LIMIT $start, $limit
");

/* ===== TOTAL ===== */
$totalData = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT COUNT(*) total FROM mountains $whereSql
"))['total'];
$totalPage = ceil($totalData / $limit);

/* ===== STAT ===== */
$totalAll = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) t FROM mountains"))['t'];
$totalAktif = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) t FROM mountains WHERE status='aktif'"))['t'];
$totalPopular = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) t FROM mountains WHERE is_popular=1"))['t'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Gunung — Admin</title>
<link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

<!-- ===== SIDEBAR (TETAP ADA) ===== -->
<div class="sidebar">
  <h2>Admin</h2>
  <a href="../index.php">Dashboard</a>
  <a href="index.php" class="active">Data Gunung</a>
</div>

<!-- ===== MAIN ===== -->
<div class="main">

<div class="topbar">
  <div>
    <h1>Data Gunung</h1>
    <small>Kelola data gunung</small>
  </div>
  <a href="create.php" class="btn-primary">+ Tambah Gunung</a>
</div>

<div style="display:flex; gap:15px; margin-bottom:20px;">
  <div class="card">Total Gunung: <?= $totalAll ?></div>
  <div class="card">Aktif: <?= $totalAktif ?></div>
  <div class="card">Populer: <?= $totalPopular ?></div>
</div>

<div class="card">

<form method="GET" style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom:20px;">

<input type="text" name="search" placeholder="Cari nama gunung..."
 value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">

<select name="pulau_id">
  <option value="">Semua Pulau</option>
  <option value="1" <?= ($_GET['pulau_id'] ?? '')=='1'?'selected':'' ?>>Sumatra</option>
  <option value="2" <?= ($_GET['pulau_id'] ?? '')=='2'?'selected':'' ?>>Jawa</option>
  <option value="3" <?= ($_GET['pulau_id'] ?? '')=='3'?'selected':'' ?>>Kalimantan</option>
  <option value="4" <?= ($_GET['pulau_id'] ?? '')=='4'?'selected':'' ?>>Sulawesi</option>
  <option value="5" <?= ($_GET['pulau_id'] ?? '')=='5'?'selected':'' ?>>Papua</option>
</select>

<select name="difficulty">
  <option value="">Difficulty</option>
  <option value="pemula">Pemula</option>
  <option value="menengah">Menengah</option>
  <option value="sulit">Sulit</option>
</select>

<select name="status">
  <option value="">Status</option>
  <option value="aktif">Aktif</option>
  <option value="tidak aktif">Tidak Aktif</option>
</select>

<label>
  <input type="checkbox" name="popular" <?= isset($_GET['popular'])?'checked':'' ?>>
  Populer
</label>

<button type="submit">Filter</button>
</form>

<table class="table">
<thead>
<tr>
  <th>No</th>
  <th>Pulau</th>
  <th>Nama</th>
  <th>Difficulty</th>
  <th>Populer</th>
  <th>Tinggi</th>
  <th>Provinsi</th>
  <th>Status</th>
  <th>Aksi</th>
</tr>
</thead>
<tbody>

<?php if(mysqli_num_rows($data)==0): ?>
<tr><td colspan="9">Data tidak ditemukan</td></tr>
<?php else: $no=$start+1; while($r=mysqli_fetch_assoc($data)): ?>
<tr>
<td><?= $no++ ?></td>
<td><?= $r['pulau_id'] ?></td>
<td><?= htmlspecialchars($r['name']) ?></td>
<td><?= ucfirst($r['difficulty']) ?></td>
<td><?= $r['is_popular'] ? '<span class="badge blue">Populer</span>' : '-' ?></td>
<td><?= number_format($r['height']) ?> mdpl</td>
<td><?= htmlspecialchars($r['province']) ?></td>
<td>
  <span class="badge <?= $r['status']=='aktif'?'green':'red' ?>">
    <?= ucfirst($r['status']) ?>
  </span>
</td>
<td>
  <a href="edit.php?id=<?= $r['id'] ?>" class="btn warn">Edit</a>
  <a href="delete.php?id=<?= $r['id'] ?>" class="btn danger"
     onclick="return confirm('Hapus data gunung?')">Hapus</a>
</td>
</tr>
<?php endwhile; endif; ?>

</tbody>
</table>

<div style="margin-top:20px;">
<?php for($i=1;$i<=$totalPage;$i++): ?>
<a href="?<?= http_build_query(array_merge($_GET,['page'=>$i])) ?>">
<?= $i ?>
</a>
<?php endfor; ?>
</div>

</div>
</div>

</body>
</html>