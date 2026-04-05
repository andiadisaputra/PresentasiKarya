<?php
include "../config/database.php";

$q = mysqli_query($conn,"SELECT * FROM mountains");
$data = [];

while($row = mysqli_fetch_assoc($q)){
  $data[] = $row;
}

echo json_encode($data);