<?php
$page_title = 'Početna - Sport oprema';
include __DIR__ . '/includes/header.php';
?>

<h2>Dobrodošli u trgovinu sportske opreme</h2>

<?php if (isset($_SESSION['user_id'])): ?>
    <p>
        Bok, <strong><?= htmlspecialchars($_SESSION['k_ime']) ?></strong>! 
        Drago nam je vidjeti te ponovo.
    </p>
    <?php if ($_SESSION['uloga'] === 'admin'): ?>
        <p><a href="skladiste.php">Idi na skladište</a> za upravljanje proizvodima.</p>
    <?php else: ?>
        <p><a href="popisproizvoda.php">Pogledaj naše proizvode</a>.</p>
    <?php endif; ?>
<?php else: ?>
    <p>
        Demo aplikacija za kolegij <strong>Osnove PHP-a</strong>.
        Možete pregledati proizvode ili upravljati skladištem ovisno o ulozi.
    </p>
    <p>Što želite napraviti?</p>
    <ul>
        <li><a href="prijava.php">Prijavi se</a> - ako već imaš račun</li>
        <li><a href="register.php">Registriraj se</a> - ako si novi korisnik</li>
    </ul>
<?php endif; ?>

<?php
include __DIR__ . '/includes/footer.php';
?>