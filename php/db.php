<?php

$host = "localhost";

$user = "root";

$pass = "";

$dbname = "rezervacija_db";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {

    die("Greška konekcije: " . $conn->connect_error);

}

$conn->set_charset("utf8");

?>
 