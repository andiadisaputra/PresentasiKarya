<?php
include "db.php";
header("Content-Type: application/json");

$search = $_GET['search'] ?? '';
$pulau = $_GET['pulau'] ?? '';
$provinsi = $_GET['provinsi'] ?? '';
$ketinggian = $_GET['ketinggian'] ?? '';
$sort = $_GET['sort'] ?? 'az';

$sql = "SELECT * FROM mountains WHERE 1=1";

if ($search) {
  $sql .= " AND name LIKE '%$search%'";
}
if ($pulau) {
  $sql .= " AND island='$pulau'";
}
if ($provinsi) {
  $sql .= " AND province='$provinsi'";
}
if ($ketinggian === "tinggi") {
  $sql .= " AND height > 3000";
}
if ($ketinggian === "sedang") {
  $sql .= " AND height BETWEEN 2000 AND 3000";
}
if ($ketinggian === "rendah") {
  $sql .= " AND height < 2000";
}

$order = $sort === "za" ? "DESC" : "ASC";
$sql .= " ORDER BY name $order LIMIT 8";

$result = $conn->query($sql);
$data = [];

while ($row = $result->fetch_assoc()) {
  $data[] = $row;
}

echo json_encode($data);