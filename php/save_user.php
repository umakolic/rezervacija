<?php

include "db.php";

$email = $_POST['email'] ?? '';

$firebase_uid = $_POST['firebase_uid'] ?? '';

if (empty($email) || empty($firebase_uid)) {

    exit("Nedostaju podaci.");

}

$check = $conn->prepare("SELECT id FROM users WHERE firebase_uid = ?");

$check->bind_param("s", $firebase_uid);

$check->execute();

$result = $check->get_result();

if ($result->num_rows > 0) {

    echo "Korisnik već postoji u bazi.";

    exit;

}

$stmt = $conn->prepare("INSERT INTO users (email, firebase_uid) VALUES (?, ?)");

$stmt->bind_param("ss", $email, $firebase_uid);

if ($stmt->execute()) {

    echo "Korisnik sačuvan u bazi.";

} else {

    echo "Greška pri čuvanju korisnika.";

}

?>
 