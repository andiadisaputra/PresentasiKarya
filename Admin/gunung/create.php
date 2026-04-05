<?php
include "../config/database.php";

if (isset($_POST['simpan'])) {

$name       = $_POST['name'] ?? '';
$height     = $_POST['height'] ?? '';
$province   = $_POST['province'] ?? '';
$island     = $_POST['island'] ?? '';
$difficulty = $_POST['difficulty'] ?? '';
$status     = $_POST['status'] ?? 'open';
$is_popular = $_POST['is_popular'] ?? 0;

  /* ===== FOTO ===== */
  $tmpName   = $_FILES['image']['tmp_name'];
  $fileName  = $_FILES['image']['name'];

  $ext = pathinfo($fileName, PATHINFO_EXTENSION);
  $imageName = uniqid('gunung_') . '.' . $ext;

  $uploadPath = "../uploads/gunung/" . $imageName;

  if (!move_uploaded_file($tmpName, $uploadPath)) {
    die("Upload foto gagal");
  }

  /* ===== INSERT KE DB (WAJIB ADA image) ===== */
$query = "INSERT INTO mountains
  (name, height, province, island, difficulty, status, is_popular, image)
  VALUES
  ('$name','$height','$province','$island','$difficulty','$status','$is_popular','$imageName')";
  if (!mysqli_query($conn, $query)) {
    die("SQL Error: " . mysqli_error($conn));
  }

  header("Location: index.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Gunung — Pendaki Admin</title>
  <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

<!-- ===== SIDEBAR ===== -->
<div class="sidebar">
  <h2>Pendaki Admin</h2>
  <a href="../index.php">Dashboard</a>
  <a href="index.php" class="active">Data Gunung</a>
</div>

<!-- ===== MAIN ===== -->
<div class="main">

  <!-- Topbar -->
  <div class="topbar">
    <div class="page-header">
      <div class="breadcrumb">
        <a href="../index.php">Dashboard</a>
        <span>›</span>
        <a href="index.php">Data Gunung</a>
        <span>›</span>
        <span>Tambah</span>
      </div>
      <h1>Tambah Gunung</h1>
    </div>
  </div>

  <!-- Form Card -->
  <div class="card">
    <form method="POST" enctype="multipart/form-data" class="form">

      <p class="form-section-title">Informasi Gunung</p>

      <!-- Nama -->
      <div class="form-group">
        <label for="name">Nama Gunung</label>
        <input type="text" id="name" name="name" placeholder="cth. Gunung Semeru" required>
      </div>

      <!-- Elevasi & Provinsi -->
      <div class="form-row">
        <div class="form-group">
          <label for="height">Elevasi (mdpl)</label>
          <input type="number" id="height" name="height" placeholder="3676" required>
        </div>
        <div class="form-group">
          <label for="province">Provinsi</label>
          <input type="text" id="province" name="province" placeholder="Jawa Timur" required>
        </div>
      </div>

<!-- Pulau, Difficulty & Status -->
<div class="form-row">

  <div class="form-group">
    <label for="island">Pulau</label>
    <select id="island" name="island" required>
      <option value="" disabled selected>— Pilih Pulau —</option>
      <option value="Jawa">Jawa</option>
      <option value="Sumatera">Sumatera</option>
      <option value="Kalimantan">Kalimantan</option>
      <option value="Sulawesi">Sulawesi</option>
      <option value="Papua">Papua</option>
    </select>
  </div>

  <div class="form-group">
    <label for="difficulty">Difficulty</label>
    <select id="difficulty" name="difficulty" required>
      <option value="" disabled selected>— Pilih Difficulty —</option>
      <option value="pemula">Pemula</option>
      <option value="menengah">Menengah</option>
      <option value="sulit">Sulit</option>
      <option value="ekstrem">Ekstrem</option>
    </select>
  </div>

  <div class="form-group">
    <label for="status">Status Pendakian</label>
    <select id="status" name="status" required>
      <option value="open">Open</option>
      <option value="closed">Closed</option>
      <option value="maint">Maintenance</option>
    </select>
  </div>

</div>
      <!-- Gunung Populer -->
<div class="form-group">
  <label for="is_popular">Gunung Populer?</label>
  <select id="is_popular" name="is_popular" required>
    <option value="0" selected>Tidak</option>
    <option value="1">Ya</option>
  </select>
</div>

      <div class="form-divider"></div>

      <p class="form-section-title">Media</p>

      <!-- Foto -->
      <div class="form-group">
        <label for="image">Foto Gunung</label>
        <div class="dropzone" id="dropzone">
          <input type="file" id="image" name="image" accept="image/*" required>
          <div class="dropzone-content" id="dropzone-content">
            <div class="dropzone-icon">
              <svg width="38" height="38" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="3" width="18" height="18" rx="3"/>
                <circle cx="8.5" cy="8.5" r="1.5"/>
                <polyline points="21 15 16 10 5 21"/>
              </svg>
            </div>
            <p class="dropzone-text">Seret foto ke sini</p>
            <p class="dropzone-hint">atau <span>klik untuk pilih file</span></p>
            <p class="dropzone-type">JPG, PNG, WEBP · Maks. 5 MB</p>
          </div>
          <div class="dropzone-preview" id="dropzone-preview" style="display:none;">
            <img id="preview-img" src="" alt="Preview">
            <div class="preview-info">
              <p id="preview-name"></p>
              <button type="button" class="preview-remove" id="preview-remove">✕ Ganti foto</button>
            </div>
          </div>
        </div>
      </div>

      <!-- Actions -->
      <div class="form-actions">
        <button type="submit" name="simpan" class="btn-primary">Simpan Gunung</button>
        <a href="index.php" class="btn-cancel">Batal</a>
      </div>

    </form>
  </div>

</div><!-- .main -->

<script>
const dropzone   = document.getElementById('dropzone');
const input      = document.getElementById('image');
const content    = document.getElementById('dropzone-content');
const preview    = document.getElementById('dropzone-preview');
const previewImg = document.getElementById('preview-img');
const previewName= document.getElementById('preview-name');
const removeBtn  = document.getElementById('preview-remove');

function showPreview(file) {
  if (!file || !file.type.startsWith('image/')) return;
  const reader = new FileReader();
  reader.onload = e => {
    previewImg.src = e.target.result;
    previewName.textContent = file.name;
    content.style.display = 'none';
    preview.style.display  = 'flex';
    dropzone.classList.add('has-file');
  };
  reader.readAsDataURL(file);
}

function resetDropzone() {
  input.value  = '';
  previewImg.src = '';
  content.style.display = 'flex';
  preview.style.display  = 'none';
  dropzone.classList.remove('has-file', 'dragging');
}

input.addEventListener('change', () => {
  if (input.files[0]) showPreview(input.files[0]);
});

removeBtn.addEventListener('click', resetDropzone);

dropzone.addEventListener('dragenter', e => {
  e.preventDefault();
  dropzone.classList.add('dragging');
});
dropzone.addEventListener('dragover', e => {
  e.preventDefault();
  dropzone.classList.add('dragging');
});
dropzone.addEventListener('dragleave', e => {
  if (!dropzone.contains(e.relatedTarget)) dropzone.classList.remove('dragging');
});
dropzone.addEventListener('drop', e => {
  e.preventDefault();
  dropzone.classList.remove('dragging');
  const file = e.dataTransfer.files[0];
  if (file) {
    const dt = new DataTransfer();
    dt.items.add(file);
    input.files = dt.files;
    showPreview(file);
  }
});
</script>
</body>
</html>