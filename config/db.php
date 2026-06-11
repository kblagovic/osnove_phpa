<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "osnove_phpa";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Veza je neuspješno uspostavljena: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>