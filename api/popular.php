<?php
header("Content-Type: application/json");
include "db.php";

$sql = "SELECT name, height, province, image
        FROM mountains
        WHERE is_popular = 1
        LIMIT 8";

$result = $conn->query($sql);

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);