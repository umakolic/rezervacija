<?php

include "db.php";

$id = $_POST['id'] ?? '';

if (empty($id)) {

    exit("ID rezervacije nije poslan.");

}

$stmt = $conn->prepare("DELETE FROM reservations WHERE id = ?");

$stmt->bind_param("i", $id);

if ($stmt->execute()) {

    echo "Rezervacija obrisana.";

} else {

    echo "Greška pri brisanju rezervacije.";

}

?>
 