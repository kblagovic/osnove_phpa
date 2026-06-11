<?php
// =====================================================
// autorizacija.php — provjera prijave i uloge
// Uključuje se NA VRHU svake stranice koja zahtijeva prijavu.
// =====================================================

// session_start() je potreban da bismo čitali $_SESSION.
// Provjera prvo - session_start() dva puta baca warning.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Korak 1: je li uopće prijavljen?
if (!isset($_SESSION['user_id'])) {
    header('Location: /osnove_phpa/prijava.php');
    exit;
}

// Korak 2: ako stranica zahtijeva određenu ulogu, provjeri.
// Stranica postavlja $required_role PRIJE include-a ove datoteke.
if (isset($required_role) && $_SESSION['uloga'] !== $required_role) {
    // Prijavljen je, ali nema pravo. Šalji ga na njegov dashboard.
    if ($_SESSION['uloga'] === 'admin') {
        header('Location: /osnove_phpa/skladiste.php');
    } else {
        header('Location: /osnove_phpa/popis_proizvoda.php');
    }
    exit;
}
?>