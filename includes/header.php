<?php
// =====================================================
// header.php — zajednički vrh + dinamička navigacija
// =====================================================

// Pokreni sesiju da možemo provjeriti je li korisnik prijavljen.
// Provjera prvo - ako je već pokrenuta (npr. iz prijava.php),
// session_start() drugi put baca warning.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$page_title = $page_title ?? 'Sportska oprema';

// Pomoćna varijabla - kraće je $je_prijavljen nego svaki put isset() provjera
$je_prijavljen = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?></title>
    <link rel="stylesheet" href="/osnove_phpa/css/style.css">
</head>
<body>
    <header class="site-header">
        <h1><a href="/osnove_phpa/index.php">Sportska oprema</a></h1>
        <nav>
            <?php if ($je_prijavljen): ?>
                <?php if ($_SESSION['uloga'] === 'admin'): ?>
                    <a href="/osnove_phpa/skladiste.php">Skladište</a>
                <?php else: ?>
                    <a href="/osnove_phpa/popisproizvoda.php">Proizvodi</a>
                <?php endif; ?>
                <span>Bok, <?= htmlspecialchars($_SESSION['k_ime']) ?>!</span>
                <a href="/osnove_phpa/odjava.php">Odjava</a>
            <?php else: ?>
                <a href="/osnove_phpa/prijava.php">Prijava</a>
                <a href="/osnove_phpa/register.php">Registracija</a>
            <?php endif; ?>
        </nav>
    </header>
    <main class="content">