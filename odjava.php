// odjava.php — uništava session i vraća na početnu //
<?php

session_start();

// prazni session niz //
$_SESSION = [];

// delete session cookies iz browsera//
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// stvarno uništi session na serveru//
session_destroy();

// preusmjeri na početnu//
header('Location: index.php');
exit;
?>