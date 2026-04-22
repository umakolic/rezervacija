<?php

include "db.php";

$naziv = $_POST['naziv'] ?? '';

$datum = $_POST['datum'] ?? '';

$vrijeme = $_POST['vrijeme'] ?? '';

if (empty($naziv) || empty($datum) || empty($vrijeme)) {

    exit("Sva polja su obavezna.");

}

$stmt = $conn->prepare("INSERT INTO termini (naziv, datum, vrijeme) VALUES (?, ?, ?)");

$stmt->bind_param("sss", $naziv, $datum, $vrijeme);

if ($stmt->execute()) {

    echo "Termin uspješno dodat.";

} else {

    echo "Greška pri dodavanju termina.";

}

?>
 