<?php
/* autorizacija.php — na vrhu svake stranice koja zahtijeva prijavu*/

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// je li user uopće prijavljen? //
if (!isset($_SESSION['user_id'])) {
    header('Location: /osnove_phpa/prijava.php');
    exit;
}

/* provjera zahtijeva li stranica određenu ulogu */
if (isset($required_role) && $_SESSION['uloga'] !== $required_role) {
    // ovo ako je user a ne admin, tj nema pravo gledati skladiste //
    if ($_SESSION['uloga'] === 'admin') {
        header('Location: /osnove_phpa/skladiste.php');
    } else {
        header('Location: /osnove_phpa/popis_proizvoda.php');
    }
    exit;
}
?>