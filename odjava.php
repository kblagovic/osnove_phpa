<?php
// =====================================================
// odjava.php — uništava sesiju i vraća na početnu
// =====================================================

session_start();

// Prazni session niz
$_SESSION = [];

// Uništi i sam session cookie iz browsera (higijena)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Stvarno uništi sesiju na serveru
session_destroy();

// Preusmjeri na početnu
header('Location: index.php');
exit;
?>