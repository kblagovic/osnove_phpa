<?php

$required_role = 'admin';
require __DIR__ . '/includes/autorizacija.php';
require __DIR__ . '/config/db.php';


if ($_SERVER['REQUEST_METHOD'] !== 'POST') { // Brisanje SAMO preko POST-a. GET nije siguran, pali se učitavanjem URLa
    header('Location: skladiste.php');
    exit;
}

// Čitamo ID iz forme i pretvaramo ga u integer
$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

if ($id <= 0) {
    header('Location: skladiste.php');
    exit;
}
 
// bez WHERE bi obrisali SVE proizvode.
$stmt = $conn->prepare("DELETE FROM proizvodi_sportoprema WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();

// Vrati admina natrag na popis
header('Location: skladiste.php');
exit;
?>