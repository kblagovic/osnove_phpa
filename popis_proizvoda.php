<?php
// =====================================================
// ispisproizvoda.php — user dashboard (samo READ)
// =====================================================

$required_role = 'user';
require __DIR__ . '/includes/autorizacija.php';
require __DIR__ . '/config/db.php';

// Dohvati proizvode, ovaj put posloženo abecedno po nazivu
$result = $conn->query("SELECT * FROM proizvodi_sportoprema ORDER BY proizvod ASC");

$page_title = 'Proizvodi';
include __DIR__ . '/includes/header.php';
?>

<h2>Dostupni proizvodi</h2>
<p>
    Prijavljen kao <strong><?= htmlspecialchars($_SESSION['k_ime']) ?></strong>
    | <a href="odjava.php">Odjava</a>
</p>

<?php if ($result && $result->num_rows > 0): ?>
    <table>
        <thead>
            <tr>
                <th>Naziv</th>
                <th>Opis</th>
                <th>Na stanju</th>
                <th>Cijena</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['proizvod']) ?></td>
                    <td><?= htmlspecialchars($row['opis']) ?></td>
                    <td><?= (int)$row['kolicina'] ?> kom</td>
                    <td><?= number_format((float)$row['cijena'], 2) ?> €</td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>Trenutno nema proizvoda u ponudi.</p>
<?php endif; ?>

<?php
include __DIR__ . '/includes/footer.php';
?>