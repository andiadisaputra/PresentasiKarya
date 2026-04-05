<?php
include "db.php";
header("Content-Type: application/json");

$data = [];

// total gunung
$q1 = $conn->query("SELECT COUNT(*) AS total FROM mountains");
$data['gunung'] = $q1->fetch_assoc()['total'];

// total provinsi
$q2 = $conn->query("SELECT COUNT(DISTINCT province) AS total FROM mountains");
$data['provinsi'] = $q2->fetch_assoc()['total'];

// jalur (dummy dulu)
$data['jalur'] = 0;
echo json_encode($data);