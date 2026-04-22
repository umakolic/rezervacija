<?php

include "db.php";

$firebase_uid = $_POST['firebase_uid'] ?? '';

$termin_id = $_POST['termin_id'] ?? '';

if (empty($firebase_uid) || empty($termin_id)) {

    exit("Nedostaju podaci.");

}

$userStmt = $conn->prepare("SELECT id FROM users WHERE firebase_uid = ?");

$userStmt->bind_param("s", $firebase_uid);

$userStmt->execute();

$userResult = $userStmt->get_result();

if ($userResult->num_rows === 0) {

    exit("Korisnik nije pronađen u bazi.");

}

$user = $userResult->fetch_assoc();

$user_id = $user['id'];

$checkStmt = $conn->prepare("SELECT id FROM reservations WHERE user_id = ? AND termin_id = ?");

$checkStmt->bind_param("ii", $user_id, $termin_id);

$checkStmt->execute();

$checkResult = $checkStmt->get_result();

if ($checkResult->num_rows > 0) {

    exit("Već si rezervisala ovaj termin.");

}

$stmt = $conn->prepare("INSERT INTO reservations (user_id, termin_id) VALUES (?, ?)");

$stmt->bind_param("ii", $user_id, $termin_id);

if ($stmt->execute()) {

    echo "Termin uspješno rezervisan.";

} else {

    echo "Greška pri rezervaciji.";

}

?>
 