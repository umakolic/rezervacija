<?php

include "db.php";

$firebase_uid = $_POST['firebase_uid'] ?? '';

if (empty($firebase_uid)) {

    header('Content-Type: application/json');

    echo json_encode([]);

    exit;

}

$userStmt = $conn->prepare("SELECT id FROM users WHERE firebase_uid = ?");

$userStmt->bind_param("s", $firebase_uid);

$userStmt->execute();

$userResult = $userStmt->get_result();

if ($userResult->num_rows === 0) {

    header('Content-Type: application/json');

    echo json_encode([]);

    exit;

}

$user = $userResult->fetch_assoc();

$user_id = $user['id'];

$stmt = $conn->prepare("

    SELECT 
reservations.id AS reservation_id,

        termini.naziv,

        termini.datum,

        termini.vrijeme

    FROM reservations

    INNER JOIN termini ON reservations.termin_id = termini.id

    WHERE reservations.user_id = ?

    ORDER BY termini.datum ASC, termini.vrijeme ASC

");

$stmt->bind_param("i", $user_id);

$stmt->execute();

$result = $stmt->get_result();

$data = [];

while ($row = $result->fetch_assoc()) {

    $data[] = $row;

}

header('Content-Type: application/json');

echo json_encode($data);

?>
 