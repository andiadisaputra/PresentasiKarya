<?php
include "db.php";
header("Content-Type: application/json");

$data = [];

$q1 = $conn->query("SELECT COUNT(*) AS total FROM mountains");
$data['gunung'] = $q1->fetch_assoc()['total'];

$q2 = $conn->query("SELECT COUNT(DISTINCT province) AS total FROM mountains");
$data['provinsi'] = $q2->fetch_assoc()['total'];

$data['jalur'] = 0;
echo json_encode($data);