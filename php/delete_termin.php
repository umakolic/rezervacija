<?php

include "db.php";

$id = $_POST['id'] ?? '';

if (empty($id)) {

    exit("ID nije poslan.");

}

$stmt = $conn->prepare("DELETE FROM termini WHERE id = ?");

$stmt->bind_param("i", $id);

if ($stmt->execute()) {

    echo "Termin obrisan.";

} else {

    echo "Greška pri brisanju termina.";

}

?>
 