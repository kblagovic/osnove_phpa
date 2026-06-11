<?php
// =====================================================
// skladiste.php — admin dashboard (READ + CREATE)
// =====================================================

$required_role = 'admin';
require __DIR__ . '/includes/autorizacija.php';
require __DIR__ . '/config/db.php';

$errors = [];
$uspjeh = '';

// Pamtimo unesene vrijednosti za slučaj greške
$stari = ['proizvod' => '', 'opis' => '', 'kolicina' => '', 'cijena' => ''];

// =====================================================
// OBRADA POST-a (dodavanje novog proizvoda)
// =====================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $proizvod = trim($_POST['proizvod'] ?? '');
    $opis     = trim($_POST['opis'] ?? '');
    $kolicina = trim($_POST['kolicina'] ?? '');
    $cijena   = trim($_POST['cijena'] ?? '');

    $stari = ['proizvod' => $proizvod, 'opis' => $opis,
              'kolicina' => $kolicina, 'cijena' => $cijena];

    // -------- VALIDACIJA --------
    if ($proizvod === '') {
        $errors[] = 'Naziv proizvoda je obavezan.';
    } elseif (strlen($proizvod) > 100) {
        $errors[] = 'Naziv može imati najviše 100 znakova.';
    }

    // ctype_digit provjerava da string sadrži SAMO cifre (0-9).
    // Tako "12" prolazi, ali "12a" ili "-5" ili "1.5" ne.
    if ($kolicina === '') {
        $errors[] = 'Količina je obavezna.';
    } elseif (!ctype_digit($kolicina)) {
        $errors[] = 'Količina mora biti cijeli broj veći ili jednak 0.';
    }

    // is_numeric prihvaća i decimalne brojeve ("12.50" prolazi).
    if ($cijena === '') {
        $errors[] = 'Cijena je obavezna.';
    } elseif (!is_numeric($cijena) || (float)$cijena < 0) {
        $errors[] = 'Cijena mora biti broj veći ili jednak 0.';
    }

    // -------- UNOS U BAZU (samo ako nema grešaka) --------
    if (empty($errors)) {
        $stmt = $conn->prepare(
            "INSERT INTO proizvodi_sportoprema (proizvod, opis, kolicina, cijena)
             VALUES (?, ?, ?, ?)"
        );

        // Pretvaranje u prave tipove prije slanja u bazu:
        // bind_param tip "i" očekuje integer, "d" očekuje double/decimal.
        $kolicina_int = (int)$kolicina;
        $cijena_float = (float)$cijena;

        // "ssid" = string, string, integer, double
        $stmt->bind_param("ssid", $proizvod, $opis, $kolicina_int, $cijena_float);

        if ($stmt->execute()) {
            $uspjeh = 'Proizvod uspješno dodan.';
            // Isprazni formu nakon uspjeha
            $stari = ['proizvod' => '', 'opis' => '', 'kolicina' => '', 'cijena' => ''];
        } else {
            $errors[] = 'Greška pri spremanju.';
        }
        $stmt->close();
    }
}

// =====================================================
// DOHVAT SVIH PROIZVODA (READ)
// =====================================================
// Ovdje koristimo običan query() umjesto prepare(), jer NEMA korisničkog
// unosa u upitu - nema rizika od SQL injectiona. Prepared statementi su
// nužni samo kad u upitu ima podataka koji potječu od korisnika.
$result = $conn->query("SELECT * FROM proizvodi_sportoprema ORDER BY id DESC");

$page_title = 'Skladište - Admin';
include __DIR__ . '/includes/header.php';
?>

<h2>Skladište</h2>
<p>
    Prijavljen kao <strong><?= htmlspecialchars($_SESSION['k_ime']) ?></strong>
    | <a href="odjava.php">Odjava</a>
</p>

<h3>Dodaj novi proizvod</h3>

<?php
if ($uspjeh) {
    echo '<div class="success">' . htmlspecialchars($uspjeh) . '</div>';
}
if (!empty($errors)) {
    echo '<div class="error"><ul>';
    foreach ($errors as $err) {
        echo '<li>' . htmlspecialchars($err) . '</li>';
    }
    echo '</ul></div>';
}
?>

<form method="post" action="skladiste.php">
    <label for="proizvod">Naziv proizvoda:</label>
    <input type="text" id="proizvod" name="proizvod"
           value="<?= htmlspecialchars($stari['proizvod']) ?>" required>

    <label for="opis">Opis:</label>
    <textarea id="opis" name="opis" rows="3"><?= htmlspecialchars($stari['opis']) ?></textarea>

    <label for="kolicina">Količina:</label>
    <input type="number" id="kolicina" name="kolicina" min="0"
           value="<?= htmlspecialchars($stari['kolicina']) ?>" required>

    <label for="cijena">Cijena (EUR):</label>
    <input type="number" id="cijena" name="cijena" step="0.01" min="0"
           value="<?= htmlspecialchars($stari['cijena']) ?>" required>

    <button type="submit">Dodaj proizvod</button>
</form>

<h3 style="margin-top:3rem;">Popis proizvoda</h3>

<?php if ($result && $result->num_rows > 0): ?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Naziv</th>
                <th>Opis</th>
                <th>Količina</th>
                <th>Cijena</th>
                <th>Akcije</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= (int)$row['id'] ?></td>
                    <td><?= htmlspecialchars($row['proizvod']) ?></td>
                    <td><?= htmlspecialchars($row['opis']) ?></td>
                    <td><?= (int)$row['kolicina'] ?></td>
                    <td><?= number_format((float)$row['cijena'], 2) ?> €</td>
                    <td>
                        <!-- Edit: običan link s ID-em u query stringu -->
                    <a href="uredi_proizvod.php?id=<?= (int)$row['id'] ?>">Uredi</a>

        |

        <!-- Delete: forma s POST-om + JS potvrda.
             onsubmit="return confirm(...)" - ako korisnik klikne Cancel,
             confirm vraća false, forma se ne šalje. -->
                    <form method="post" action="brisi_proizvod.php" class="inline-form"
                    onsubmit="return confirm('Sigurno obrisati ovaj proizvod?');">
                    <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                    <button type="submit" class="btn-link btn-danger">Obriši</button>
                    </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>Nema proizvoda u bazi. Dodaj prvi koristeći formu iznad.</p>
<?php endif; ?>

<?php
include __DIR__ . '/includes/footer.php';
?>