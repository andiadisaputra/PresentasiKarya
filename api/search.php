<?php
include "db.php";

$q = trim($_GET['q'] ?? '');
$qLower = strtolower($q);

$response = [
  "status" => "list"
];

/* ===== 1. CEK GUNUNG ===== */
$stmt = $conn->prepare("SELECT id, name FROM mountains WHERE name = ? LIMIT 1");
$stmt->bind_param("s", $q);
$stmt->execute();
$res = $stmt->get_result();

if ($row = $res->fetch_assoc()) {
  echo json_encode([
    "status" => "exact",
    "type"   => "gunung",
    "id"     => $row['id']
  ]);
  exit;
}

/* ===== 2. DATA PULAU & PROVINSI ===== */
$provinsiData = [
  "Sumatera" => ["Aceh","Sumatera Utara","Sumatera Barat","Riau","Kepulauan Riau","Jambi","Sumatera Selatan","Bangka Belitung","Bengkulu","Lampung"],
  "Jawa" => ["DKI Jakarta","Jawa Barat","Jawa Tengah","DI Yogyakarta","Jawa Timur","Banten"],
  "Kalimantan" => ["Kalimantan Barat","Kalimantan Tengah","Kalimantan Selatan","Kalimantan Timur","Kalimantan Utara"],
  "Sulawesi" => ["Sulawesi Utara","Gorontalo","Sulawesi Tengah","Sulawesi Barat","Sulawesi Selatan","Sulawesi Tenggara"],
  "Bali & Nusa Tenggara" => ["Bali","Nusa Tenggara Barat","Nusa Tenggara Timur"],
  "Maluku" => ["Maluku","Maluku Utara"],
  "Papua" => ["Papua","Papua Barat","Papua Barat Daya","Papua Tengah","Papua Pegunungan","Papua Selatan"]
];

/* ===== 3. CEK PULAU ===== */
foreach ($provinsiData as $pulau => $provinsiList) {
  if (strtolower($pulau) === $qLower) {
    echo json_encode([
      "status" => "exact",
      "type"   => "pulau",
      "name"   => $pulau
    ]);
    exit;
  }

  /* ===== 4. CEK PROVINSI ===== */
  foreach ($provinsiList as $prov) {
    if (strtolower($prov) === $qLower) {
      echo json_encode([
        "status" => "exact",
        "type"   => "provinsi",
        "name"   => $prov
      ]);
      exit;
    }
  }
}

/* ===== DEFAULT ===== */
echo json_encode([
  "status" => "list"
]);