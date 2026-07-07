<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
vereisLogin();
if (isPersoneel()) {
    header('Location: personeel-bestellingen.php');
    exit;
}

// Alle bestellingen van deze klant ophalen via de datalaag (geen N+1).
$bestellingen = haalBestellingenVoorKlant(huidigeGebruiker()['username']);
$huidige = $bestellingen[0] ?? null;
$eerdere = array_slice($bestellingen, 1);

$pageTitle = 'Mijn bestellingen · Pizzeria Sole Machina';
$pageDescription = 'Bekijk de status van je huidige bestelling en je eerdere bestellingen.';
$active = 'bestellingen';

require __DIR__ . '/includes/header.php';
?>
    <div class="pagina-kop">
      <div class="houder">
        <nav>
          <ol class="kruimelpad">
            <li><a href="index.php">Home</a></li>
            <li>/ Mijn bestellingen</li>
          </ol>
        </nav>
        <h1>Mijn bestellingen</h1>
        <p class="intro">Volg je huidige bestelling en bekijk je eerdere bestellingen.</p>
      </div>
    </div>

    <section class="sectie">
      <div class="houder">
<?php if (!$huidige): ?>
        <p class="intro">Je hebt nog geen bestellingen geplaatst.</p>
        <p><a class="knop" href="menu.php">Plaats je eerste bestelling</a></p>
<?php else: ?>
        <h2>Laatste bestelling</h2>
        <article class="kaart">
          <div class="twee-kolommen">
            <div>
              <p class="geen-marge"><strong>Bestelling #<?= $huidige['order_id'] ?></strong> · <?= h(formatDatum($huidige['datum'])) ?></p>
              <p><span class="status <?= statusKlasse($huidige['status']) ?>"><?= h(statusLabel($huidige['status'])) ?></span></p>
              <ol class="stappen">
<?php foreach (BESTEL_STATUSSEN as $nr => $info): ?>
                <li class="<?= $huidige['status'] > $nr ? 'klaar' : ($huidige['status'] === $nr ? 'huidig' : '') ?>"><?= h($info['label']) ?></li>
<?php endforeach; ?>
              </ol>
            </div>
            <div>
              <h3>Inhoud</h3>
              <ul class="overzicht">
<?php foreach ($huidige['regels'] as $regel): ?>
                <li><span><?= $regel['aantal'] ?>× <?= h($regel['product']) ?></span> <span class="prijs"><?= euro($regel['prijs'] * $regel['aantal']) ?></span></li>
<?php endforeach; ?>
                <li class="totaal"><span>Totaal</span> <span><?= euro($huidige['totaal']) ?></span></li>
              </ul>
            </div>
          </div>
        </article>

<?php if ($eerdere): ?>
        <h2 class="ruimte-boven">Eerdere bestellingen</h2>
        <div class="tabel-houder">
          <table class="bestellingen">
            <caption>Jouw bestelgeschiedenis</caption>
            <thead>
              <tr>
                <th scope="col">Bestelling</th>
                <th scope="col">Datum</th>
                <th scope="col">Items</th>
                <th scope="col">Totaal</th>
                <th scope="col">Status</th>
              </tr>
            </thead>
            <tbody>
<?php foreach ($eerdere as $b): ?>
              <tr>
                <td>#<?= $b['order_id'] ?></td>
                <td><?= h(formatDatum($b['datum'])) ?></td>
                <td><?= $b['aantal'] ?></td>
                <td><?= euro($b['totaal']) ?></td>
                <td><span class="status <?= statusKlasse($b['status']) ?>"><?= h(statusLabel($b['status'])) ?></span></td>
              </tr>
<?php endforeach; ?>
            </tbody>
          </table>
        </div>
<?php endif; ?>

        <p class="ruimte-boven"><a class="knop" href="menu.php">Opnieuw bestellen</a></p>
<?php endif; ?>
      </div>
    </section>
<?php require __DIR__ . '/includes/footer.php'; ?>
