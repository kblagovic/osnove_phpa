<?php
// =====================================================
// delete_proizvod.php — DELETE proizvoda
// Nema vidljivog dijela: izvrši i preusmjeri natrag.
// =====================================================

$required_role = 'admin';
require __DIR__ . '/includes/autorizacija.php';
require __DIR__ . '/config/db.php';

// Brisanje SAMO preko POST-a, nikad GET-a.
// GET se okida pukim učitavanjem URL-a (npr. iz <img src=...>),
// pa bi mogao biti zloupotrijebljen (CSRF). POST traži pravu submisiju forme.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: skladiste.php');
    exit;
}

// Čitamo ID iz forme i pretvaramo u integer
$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

if ($id <= 0) {
    header('Location: skladiste.php');
    exit;
}

// DELETE s WHERE - isto upozorenje kao i kod UPDATE-a: 
// bez WHERE bi obrisali SVE proizvode.
$stmt = $conn->prepare("DELETE FROM proizvodi_sportoprema WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();

// Vrati admina natrag na popis
header('Location: skladiste.php');
exit;
?>