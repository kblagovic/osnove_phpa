<?php
// =====================================================
// uredi_proizvod.php — UPDATE postojećeg proizvoda
// =====================================================

$required_role = 'admin';
require __DIR__ . '/includes/autorizacija.php';
require __DIR__ . '/config/db.php';

// =====================================================
// Provjera ID-a iz URL-a
// =====================================================
// $_GET['id'] dolazi iz URL-a (npr. uredi_proizvod.php?id=5).
// (int) ga pretvara u broj - ako netko upiše "?id=abc", postaje 0.
// Sve što stiže izvana tretiramo kao nepouzdano i sanitiramo.
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    // Neispravan ili nedostajući ID - šalji ga natrag na skladište
    header('Location: skladiste.php');
    exit;
}

$errors = [];
$uspjeh = false;
$proizvod_data = null;

// =====================================================
// SLUČAJ A: forma je POSLANA (POST) - spremamo izmjene
// =====================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $proizvod = trim($_POST['proizvod'] ?? '');
    $opis     = trim($_POST['opis'] ?? '');
    $kolicina = trim($_POST['kolicina'] ?? '');
    $cijena   = trim($_POST['cijena'] ?? '');

    // U formi prikazujemo upravo unesene vrijednosti 
    // (ako bude greške, korisnik vidi što je tipkao)
    $proizvod_data = [
        'proizvod' => $proizvod,
        'opis'     => $opis,
        'kolicina' => $kolicina,
        'cijena'   => $cijena
    ];

    // Validacija (ista pravila kao kod dodavanja)
    if ($proizvod === '') {
        $errors[] = 'Naziv proizvoda je obavezan.';
    } elseif (strlen($proizvod) > 100) {
        $errors[] = 'Naziv može imati najviše 100 znakova.';
    }

    if ($kolicina === '') {
        $errors[] = 'Količina je obavezna.';
    } elseif (!ctype_digit($kolicina)) {
        $errors[] = 'Količina mora biti cijeli broj veći ili jednak 0.';
    }

    if ($cijena === '') {
        $errors[] = 'Cijena je obavezna.';
    } elseif (!is_numeric($cijena) || (float)$cijena < 0) {
        $errors[] = 'Cijena mora biti broj veći ili jednak 0.';
    }

    if (empty($errors)) {
        // UPDATE - mijenjamo postojeći red.
        // WHERE id = ? je KLJUČNO - bez WHERE bi UPDATE promijenio SVE redove!
        $stmt = $conn->prepare(
            "UPDATE proizvodi_sportoprema
             SET proizvod = ?, opis = ?, kolicina = ?, cijena = ?
             WHERE id = ?"
        );

        $kolicina_int = (int)$kolicina;
        $cijena_float = (float)$cijena;

        // "ssidi" = 4 polja za SET + 1 za WHERE
        $stmt->bind_param("ssidi",
            $proizvod, $opis, $kolicina_int, $cijena_float, $id);

        if ($stmt->execute()) {
            $uspjeh = true;
        } else {
            $errors[] = 'Greška pri spremanju izmjena.';
        }
        $stmt->close();
    }
}
// =====================================================
// SLUČAJ B: prvi put otvaramo formu (GET) - dohvati podatke iz baze
// =====================================================
else {
    $stmt = $conn->prepare("SELECT * FROM proizvodi_sportoprema WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $proizvod_data = $result->fetch_assoc();
    $stmt->close();

    if (!$proizvod_data) {
        // ID iz URL-a ne odgovara nijednom proizvodu (npr. obrisan ili
        // netko tipkao random broj). Šaljemo natrag.
        header('Location: skladiste.php');
        exit;
    }
}

$page_title = 'Uredi proizvod';
include __DIR__ . '/includes/header.php';
?>

<h2>Uredi proizvod</h2>
<p><a href="skladiste.php">← Natrag na skladište</a></p>

<?php
if ($uspjeh) {
    echo '<div class="success">Proizvod je uspješno ažuriran. '
       . '<a href="skladiste.php">Povratak na popis</a></div>';
}
if (!empty($errors)) {
    echo '<div class="error"><ul>';
    foreach ($errors as $err) {
        echo '<li>' . htmlspecialchars($err) . '</li>';
    }
    echo '</ul></div>';
}
?>

<form method="post" action="uredi_proizvod.php?id=<?= $id ?>">
    <label for="proizvod">Naziv proizvoda:</label>
    <input type="text" id="proizvod" name="proizvod"
           value="<?= htmlspecialchars($proizvod_data['proizvod']) ?>" required>

    <label for="opis">Opis:</label>
    <textarea id="opis" name="opis" rows="3"><?= htmlspecialchars($proizvod_data['opis']) ?></textarea>

    <label for="kolicina">Količina:</label>
    <input type="number" id="kolicina" name="kolicina" min="0"
           value="<?= htmlspecialchars($proizvod_data['kolicina']) ?>" required>

    <label for="cijena">Cijena (EUR):</label>
    <input type="number" id="cijena" name="cijena" step="0.01" min="0"
           value="<?= htmlspecialchars($proizvod_data['cijena']) ?>" required>

    <button type="submit">Spremi izmjene</button>
</form>

<?php
include __DIR__ . '/includes/footer.php';
?>