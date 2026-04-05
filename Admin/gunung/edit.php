<?php
include "../../api/db.php";

if (!isset($_GET['id'])) {
  die("ID gunung tidak ditemukan");
}

$id = (int) $_GET['id'];

$result = mysqli_query($conn, "
  SELECT m.*, p.nama AS pulau_nama
  FROM mountains m
  LEFT JOIN pulau p ON m.pulau_id = p.id
  WHERE m.id = $id
");

if (!$result || mysqli_num_rows($result) == 0) {
  die("Data gunung tidak ditemukan");
}

$row = mysqli_fetch_assoc($result);

$pulau = mysqli_query($conn, "
  SELECT id, nama FROM pulau ORDER BY nama ASC
");

if (isset($_POST['update'])) {

  $name       = $_POST['name'];
  $height     = $_POST['height'];
  $province   = $_POST['province'];
  $difficulty = $_POST['difficulty'];
  $status     = $_POST['status'];
  $is_popular = $_POST['is_popular'];
  $pulau_id   = $_POST['pulau_id'];

  $image = $_POST['old_image'];

  if (!empty($_FILES['image']['name'])) {
    $image = time() . "_" . $_FILES['image']['name'];
    move_uploaded_file(
      $_FILES['image']['tmp_name'],
      "../uploads/gunung/" . $image
    );
  }

  mysqli_query($conn, "
    UPDATE mountains SET
      name='$name',
      height='$height',
      province='$province',
      difficulty='$difficulty',
      status='$status',
      is_popular='$is_popular',
      pulau_id='$pulau_id',
      image='$image'
    WHERE id=$id
  ");

  header("Location: index.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Gunung</title>
  <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

<div class="sidebar">
  <h2>Pendaki Admin</h2>
  <a href="../index.php">Dashboard</a>
  <a href="index.php" class="active">Data Gunung</a>
</div>

<div class="main">

  <div class="card">
    <form method="POST" enctype="multipart/form-data" class="form">

      <p class="form-section-title">Edit Gunung</p>

      <div class="form-group">
        <label>Nama Gunung</label>
        <input
          type="text"
          name="name"
          value="<?= htmlspecialchars($row['name']) ?>"
          required
        >
      </div>

      <div class="form-row">
        <div class="form-group">
          <label>Elevasi (mdpl)</label>
          <input
            type="number"
            name="height"
            value="<?= $row['height'] ?>"
            required
          >
        </div>

        <div class="form-group">
          <label>Provinsi</label>
          <input
            type="text"
            name="province"
            value="<?= htmlspecialchars($row['province']) ?>"
            required
          >
        </div>
      </div>

      <div class="form-group">
        <label>Status Pendakian</label>
        <select name="status" required>
          <option value="aktif" <?= $row['status'] == 'aktif' ? 'selected' : '' ?>>
            Aktif
          </option>
          <option value="tidak aktif" <?= $row['status'] == 'tidak aktif' ? 'selected' : '' ?>>
            Tidak Aktif
          </option>
        </select>
      </div>

      <div class="form-group">
        <label>Tingkat Kesulitan</label>
        <select name="difficulty" required>
          <option value="pemula" <?= $row['difficulty'] == 'pemula' ? 'selected' : '' ?>>
            Pemula
          </option>
          <option value="menengah" <?= $row['difficulty'] == 'menengah' ? 'selected' : '' ?>>
            Menengah
          </option>
          <option value="sulit" <?= $row['difficulty'] == 'sulit' ? 'selected' : '' ?>>
            Sulit
          </option>
        </select>
      </div>

      <div class="form-group">
        <label>Pulau</label>
        <select name="pulau_id" required>
          <?php while ($p = mysqli_fetch_assoc($pulau)) : ?>
            <option
              value="<?= $p['id'] ?>"
              <?= $p['id'] == $row['pulau_id'] ? 'selected' : '' ?>
            >
              <?= htmlspecialchars($p['nama']) ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>

      <div class="form-group">
        <label>Gunung Populer?</label>
        <select name="is_popular">
          <option value="1" <?= $row['is_popular'] == 1 ? 'selected' : '' ?>>
            Ya
          </option>
          <option value="0" <?= $row['is_popular'] == 0 ? 'selected' : '' ?>>
            Tidak
          </option>
        </select>
      </div>

      <div class="form-group">
        <label>Gambar Gunung</label>

        <div class="drop-zone" id="dropZone">
          <p>
            Drag & drop gambar di sini<br>
            atau klik untuk pilih file
          </p>
          <input type="file" name="image" id="imageInput" hidden>
        </div>

        <input type="hidden" name="old_image" value="<?= $row['image'] ?>">

        <small>Gambar saat ini:</small><br>
        <img
          src="../uploads/gunung/<?= $row['image'] ?>"
          id="previewImage"
          width="120"
          style="margin-top:6px;border-radius:6px;"
        >
      </div>

      <div class="form-actions">
        <button type="submit" name="update" class="btn-primary">
          Update Gunung
        </button>
        <a href="index.php" class="btn-cancel">Batal</a>
      </div>

    </form>
  </div>

</div>

<script>
document.addEventListener("DOMContentLoaded", function () {

  const dropZone     = document.getElementById("dropZone");
  const fileInput   = document.getElementById("imageInput");
  const previewImage = document.getElementById("previewImage");

  dropZone.addEventListener("click", () => fileInput.click());

  fileInput.addEventListener("change", function () {
    if (this.files.length) {
      previewImage.src = URL.createObjectURL(this.files[0]);
    }
  });

  dropZone.addEventListener("dragover", e => {
    e.preventDefault();
    dropZone.classList.add("dragover");
  });

  dropZone.addEventListener("dragleave", () => {
    dropZone.classList.remove("dragover");
  });

  dropZone.addEventListener("drop", e => {
    e.preventDefault();
    dropZone.classList.remove("dragover");

    const files = e.dataTransfer.files;
    if (files.length) {
      fileInput.files = files;
      previewImage.src = URL.createObjectURL(files[0]);
    }
  });

});
</script>

</body>
</html>