<?php


require_once __DIR__ . '/includes/bootstrap.php';
vereisRol('Personnel');

// Alle actieve bestellingen ophalen via de datalaag.
$bestellingen = haalActieveBestellingen();

// Tellingen per status voor de overzichtskaarten.
$tellingen = [1 => 0, 2 => 0, 3 => 0];
foreach ($bestellingen as $b) {
    $s = (int) $b['status'];
    if (isset($tellingen[$s])) {
        $tellingen[$s]++;
    }
}

$pageTitle = 'Bestellingen beheren · Personeelsportaal Sole Machina';
$pageDescription = 'Overzicht van alle actieve bestellingen.';
$active = 'bestellingen';

require __DIR__ . '/includes/header.php';
?>
    <div class="pagina-kop">
      <div class="houder">
        <h1>Actieve bestellingen</h1>
        <p class="intro">Alle openstaande bestellingen, oudste eerst. Klik op een bestelling om de status bij te werken.</p>
      </div>
    </div>

    <section class="sectie">
      <div class="houder">
        <div class="raster raster-3">
          <article class="kaart uitgelicht">
            <p class="stat-getal"><?= $tellingen[1] ?></p>
            <p class="gedempt">Ontvangen</p>
          </article>
          <article class="kaart uitgelicht">
            <p class="stat-getal"><?= $tellingen[2] ?></p>
            <p class="gedempt">In de oven</p>
          </article>
          <article class="kaart uitgelicht">
            <p class="stat-getal"><?= $tellingen[3] ?></p>
            <p class="gedempt">Onderweg</p>
          </article>
        </div>

        <div class="tabel-houder ruimte-boven">
          <table class="bestellingen">
            <caption>Actieve bestellingen</caption>
            <thead>
              <tr>
                <th scope="col">Nr.</th>
                <th scope="col">Tijd</th>
                <th scope="col">Klant</th>
                <th scope="col">Adres</th>
                <th scope="col">Items</th>
                <th scope="col">Totaal</th>
                <th scope="col">Status</th>
                <th scope="col">Actie</th>
              </tr>
            </thead>
            <tbody>
<?php if (!$bestellingen): ?>
              <tr><td colspan="8">Er zijn op dit moment geen actieve bestellingen.</td></tr>
<?php else: ?>
<?php foreach ($bestellingen as $b): ?>
              <tr>
                <td>#<?= (int) $b['order_id'] ?></td>
                <td><?= h(formatDatum($b['besteldatum'])) ?></td>
                <td><?= h($b['klant']) ?></td>
                <td><?= h($b['adres']) ?></td>
                <td><?= (int) $b['aantal'] ?></td>
                <td><?= euro($b['totaal']) ?></td>
                <td><span class="status <?= statusKlasse((int) $b['status']) ?>"><?= h(statusLabel((int) $b['status'])) ?></span></td>
                <td><a class="knop knop-klein" href="personeel-besteldetail.php?order=<?= (int) $b['order_id'] ?>">Beheren</a></td>
              </tr>
<?php endforeach; ?>
<?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </section>
<?php require __DIR__ . '/includes/footer.php'; ?>
