<?php
// =====================================================
// register.php — registracija novog korisnika
// =====================================================

// require (ne include) jer bez baze registracija nema smisla -
// ako baza fali, bolje da skripta odmah padne s jasnom greškom.
require __DIR__ . '/config/db.php';

// Pripremamo varijable koje ćemo koristiti niže:
$errors = [];          // niz u koji skupljamo poruke o greškama
$uspjeh = false;       // postaje true ako registracija prođe

// Stare podatke pamtimo da ih vratimo u formu ako validacija padne
// (da korisnik ne mora sve ponovno tipkati). Lozinku NE pamtimo.
$stari = ['ime' => '', 'prezime' => '', 'email' => '', 'k_ime' => ''];

// $_SERVER['REQUEST_METHOD'] govori KAKO je stranica učitana:
// 'GET' = obično otvaranje, 'POST' = forma je poslana.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // -------------------------------------------------
    // 1. PREUZIMANJE PODATAKA IZ FORME
    // -------------------------------------------------
    // $_POST je superglobalni niz sa svime što je forma poslala.
    // trim() miče razmake s rubova ("  ivan  " → "ivan").
    // ?? '' = ako polje ne postoji, uzmi prazan string (sprečava warning).
    $ime            = trim($_POST['ime'] ?? '');
    $prezime        = trim($_POST['prezime'] ?? '');
    $email          = trim($_POST['email'] ?? '');
    $k_ime          = trim($_POST['k_ime'] ?? '');
    $lozinka        = $_POST['lozinka'] ?? '';
    $lozinka_potvrda = $_POST['lozinka_potvrda'] ?? '';

    // Zapamti unos (osim lozinke) za slučaj greške
    $stari = ['ime' => $ime, 'prezime' => $prezime, 'email' => $email, 'k_ime' => $k_ime];

    // -------------------------------------------------
    // 2. VALIDACIJA (server-side - NIKAD ne vjeruj klijentu!)
    // -------------------------------------------------
    if ($ime === '')     { $errors[] = 'Ime je obavezno.'; }
    if ($prezime === '') { $errors[] = 'Prezime je obavezno.'; }

    // filter_var s FILTER_VALIDATE_EMAIL vraća false ako email nije
    // ispravnog oblika (npr. "abc" ili "ivan@" nisu validni).
    if ($email === '') {
        $errors[] = 'Email je obavezan.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Email nije unesen u ispravnom formatu.';
    }

    if ($k_ime === '') {
        $errors[] = 'Korisničko ime je obavezno.';
    } elseif (strlen($k_ime) < 3) {
        $errors[] = 'Korisničko ime mora imati barem 3 znaka.';
    }

    if ($lozinka === '') {
        $errors[] = 'Lozinka je obavezna.';
    } elseif (strlen($lozinka) < 6) {
        $errors[] = 'Lozinka mora imati barem 6 znakova.';
    }

    if ($lozinka !== $lozinka_potvrda) {
        $errors[] = 'Unesene lozinke se ne podudaraju.';
    }

    // -------------------------------------------------
    // 3. PROVJERA DUPLIKATA (samo ako dosad nema grešaka)
    // -------------------------------------------------
    if (empty($errors)) {
        // PREPARED STATEMENT - srž zaštite od SQL injectiona.
        // "?" su placeholderi, prave vrijednosti predajemo posebno.
        $stmt = $conn->prepare(
            "SELECT id FROM korisnici_sportoprema WHERE email = ? OR k_ime = ?"
        );

        // bind_param vezuje vrijednosti za "?".
        // "ss" = dva stringa (s=string, i=integer, d=double/decimal).
        $stmt->bind_param("ss", $email, $k_ime);

        $stmt->execute();        // izvrši upit
        $stmt->store_result();   // spremi rezultat da možemo brojati redove

        // Ako postoji barem 1 red, email ili k_ime su već zauzeti.
        if ($stmt->num_rows > 0) {
            $errors[] = 'Korisnik s tim emailom ili korisničkim imenom već postoji.';
        }

        $stmt->close();
    }

    // -------------------------------------------------
    // 4. UNOS U BAZU (ako i dalje nema grešaka)
    // -------------------------------------------------
    if (empty($errors)) {
        // Hashiramo lozinku PRIJE spremanja.
        $hash = password_hash($lozinka, PASSWORD_DEFAULT);

        // Uloga novog korisnika je UVIJEK 'user'.
        // Admin se NE može registrirati kroz formu - to je sigurnosna odluka.
        $uloga = 'user';

        $stmt = $conn->prepare(
            "INSERT INTO korisnici_sportoprema (ime, prezime, email, k_ime, lozinka, uloga)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        // "ssssss" = šest stringova
        $stmt->bind_param("ssssss", $ime, $prezime, $email, $k_ime, $hash, $uloga);

        if ($stmt->execute()) {
            $uspjeh = true;
            $stari = ['ime' => '', 'prezime' => '', 'email' => '', 'k_ime' => ''];
        } else {
            $errors[] = 'Greška pri spremanju. Pokušajte ponovno.';
        }

        $stmt->close();
    }
}

// Tek SAD ispisujemo HTML (header).
$page_title = 'Registracija - Sportska oprema';
include __DIR__ . '/includes/header.php';
?>

<h2>Registracija</h2>

<?php
// Poruka uspjeha
if ($uspjeh) {
    echo '<div class="success">Uspješno ste registrirani! '
       . 'Sada se možete <a href="prijava.php">prijaviti</a>.</div>';
}

// Poruke o greškama (ako ih ima)
if (!empty($errors)) {
    echo '<div class="error"><strong>Molimo ispravite:</strong><ul>';
    foreach ($errors as $err) {
        echo '<li>' . htmlspecialchars($err) . '</li>';
    }
    echo '</ul></div>';
}
?>

<!--
    method="post" → podaci idu u tijelu zahtjeva (ne vide se u URL-u)
    action="register.php" → forma se šalje natrag na samu sebe
    Na value poljima koristimo htmlspecialchars da spriječimo XSS.
-->
<form method="post" action="register.php">
    <label for="ime">Ime:</label>
    <input type="text" id="ime" name="ime"
           value="<?= htmlspecialchars($stari['ime']) ?>" required>

    <label for="prezime">Prezime:</label>
    <input type="text" id="prezime" name="prezime"
           value="<?= htmlspecialchars($stari['prezime']) ?>" required>

    <label for="email">Email:</label>
    <input type="email" id="email" name="email"
           value="<?= htmlspecialchars($stari['email']) ?>" required>

    <label for="k_ime">Korisničko ime:</label>
    <input type="text" id="k_ime" name="k_ime"
           value="<?= htmlspecialchars($stari['k_ime']) ?>" required>

    <label for="lozinka">Lozinka:</label>
    <input type="password" id="lozinka" name="lozinka" required>

    <label for="lozinka_potvrda">Potvrdite lozinku:</label>
    <input type="password" id="lozinka_potvrda" name="lozinka_potvrda" required>

    <button type="submit">Registrirajte se</button>
</form>

<p style="text-align:center; margin-top:1rem;">
    Već imate račun? <a href="prijava.php">Prijavite se</a>
</p>

<?php
include __DIR__ . '/includes/footer.php';
?>