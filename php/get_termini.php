<?php

include "db.php";

$sql = "SELECT * FROM termini ORDER BY datum ASC, vrijeme ASC";

$result = $conn->query($sql);

$data = [];

while ($row = $result->fetch_assoc()) {

    $data[] = $row;

}

header('Content-Type: application/json');

echo json_encode($data);

?>
 