<?php
// =====================================================
// prijava.php — login postojećeg korisnika
// =====================================================

// BITNO: session_start() mora biti PRIJE ikakvog ispisa
// (echo, HTML, čak razmaka prije <?php).
// Ako se nešto ispiše prije, PHP ne može poslati session cookie
// i dobiješ "headers already sent" grešku.
session_start();

require __DIR__ . '/config/db.php';

$errors = [];
$k_ime_unos = '';  // pamtimo k_ime za vraćanje u formu nakon greške

// Ako je korisnik VEĆ prijavljen, nema smisla da gleda login formu.
// Preusmjeri ga direktno na njegov dashboard.
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['uloga'] === 'admin') {
        header('Location: skladiste.php');
    } else {
        header('Location: popis_proizvoda.php');
    }
    exit;  // exit zaustavlja izvršavanje skripte; bez njega bi se kod ispod nastavio
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $k_ime = trim($_POST['k_ime'] ?? '');
    $lozinka = $_POST['lozinka'] ?? '';
    $k_ime_unos = $k_ime;

    if ($k_ime === '' || $lozinka === '') {
        $errors[] = 'Unesite korisničko ime i lozinku.';
    }

    if (empty($errors)) {
        // Traži korisnika po k_ime - prepared statement (anti-SQL-injection)
        $stmt = $conn->prepare(
            "SELECT id, k_ime, lozinka, uloga FROM korisnici_sportoprema WHERE k_ime = ?"
        );
        $stmt->bind_param("s", $k_ime);
        $stmt->execute();
        $result = $stmt->get_result();
        $korisnik = $result->fetch_assoc();  // vraća asocijativni niz ili null
        $stmt->close();

        // BITAN SIGURNOSNI TRENUTAK:
        // Koristimo JEDNU generičku poruku za "korisnik ne postoji" i "kriva lozinka".
        // Da ih razlikujemo, napadač bi pogađao korisnička imena - kad bi pogodio
        // postojeće, dobio bi drugu poruku. To se zove username enumeration.
        if ($korisnik && password_verify($lozinka, $korisnik['lozinka'])) {
            // Uspješna prijava!

            // session_regenerate_id mijenja ID sesije nakon prijave.
            // Sprečava session fixation napad: napadač podmetne svoj
            // session ID žrtvi (npr. linkom), žrtva se prijavi, a napadač
            // tada koristi taj isti ID za pristup. Regeneracijom ID-a 
            // nakon prijave to nije moguće.
            session_regenerate_id(true);

            // U sesiju spremamo samo ono što trebamo - NIKAD lozinku (ni hash)!
            $_SESSION['user_id'] = $korisnik['id'];
            $_SESSION['k_ime']   = $korisnik['k_ime'];
            $_SESSION['uloga']   = $korisnik['uloga'];

            // Preusmjeri ovisno o ulozi
            if ($korisnik['uloga'] === 'admin') {
                header('Location: skladiste.php');
            } else {
                header('Location: popis_proizvoda.php');
            }
            exit;
        } else {
            $errors[] = 'Pogrešno korisničko ime ili lozinka.';
        }
    }
}

$page_title = 'Prijava - Sportska oprema';
include __DIR__ . '/includes/header.php';
?>

<h2>Prijava</h2>

<?php
if (!empty($errors)) {
    echo '<div class="error"><ul>';
    foreach ($errors as $err) {
        echo '<li>' . htmlspecialchars($err) . '</li>';
    }
    echo '</ul></div>';
}
?>

<form method="post" action="prijava.php">
    <label for="k_ime">Korisničko ime:</label>
    <input type="text" id="k_ime" name="k_ime"
           value="<?= htmlspecialchars($k_ime_unos) ?>" required>

    <label for="lozinka">Lozinka:</label>
    <input type="password" id="lozinka" name="lozinka" required>

    <button type="submit">Prijavite se</button>
</form>

<p style="text-align:center; margin-top:1rem;">
    Nemate račun? <a href="register.php">Registrirajte se</a>
</p>

<?php
include __DIR__ . '/includes/footer.php';
?>