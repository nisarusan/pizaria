<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
vereisRol('Personnel');

// Statuswijziging verwerken (PE-03).
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    controleerCsrf();
    $orderId = (int) ($_POST['order_id'] ?? 0);
    $nieuweStatus = (int) ($_POST['status'] ?? 0);

    if ($orderId > 0 && isset(BESTEL_STATUSSEN[$nieuweStatus])) {
        wijzigBestelStatus($orderId, $nieuweStatus);
    }
    header('Location: personeel-besteldetail.php?order=' . $orderId . '&bijgewerkt=1');
    exit;
}

$orderId = (int) ($_GET['order'] ?? 0);

// Bestelling ophalen via de datalaag.
$order = haalBestelling($orderId);

$pageTitle = 'Bestelling #' . $orderId . ' · Personeelsportaal Sole Machina';
$pageDescription = 'Detail en statusbeheer van een bestelling.';
$active = 'bestellingen';

if ($order === null) {
    http_response_code(404);
    require __DIR__ . '/includes/header.php';
    echo '<div class="pagina-kop"><div class="houder"><h1>Bestelling niet gevonden</h1>'
       . '<p class="intro">Deze bestelling bestaat niet.</p>'
       . '<p><a class="knop" href="personeel-bestellingen.php">Terug naar overzicht</a></p></div></div>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

// Bestelregels ophalen via de datalaag.
$items = haalBestelRegels($orderId);

$totaal = 0.0;
foreach ($items as $it) {
    $totaal += (float) $it['prijs'] * (int) $it['aantal'];
}
$status = (int) $order['status'];
$bijgewerkt = isset($_GET['bijgewerkt']);

require __DIR__ . '/includes/header.php';
?>
    <div class="pagina-kop">
      <div class="houder">
        <nav>
          <ol class="kruimelpad">
            <li><a href="personeel-bestellingen.php">Bestellingen</a></li>
            <li>/ #<?= (int) $order['order_id'] ?></li>
          </ol>
        </nav>
        <h1>Bestelling #<?= (int) $order['order_id'] ?></h1>
        <p class="intro"><?= h(formatDatum($order['besteldatum'])) ?> · <span class="status <?= statusKlasse($status) ?>"><?= h(statusLabel($status)) ?></span></p>
      </div>
    </div>

    <section class="sectie">
      <div class="houder">
<?php if ($bijgewerkt): ?>
        <div class="melding melding-goed" role="status"><p class="geen-marge">De status is bijgewerkt.</p></div>
<?php endif; ?>
        <div class="twee-kolommen">
          <div>
            <article class="kaart">
              <h2>Bestelde items</h2>
              <ul class="regels">
<?php foreach ($items as $it): ?>
                <li class="regel">
                  <img src="images/<?= h(productAfbeelding($it['product'], '') ?? 'pizza-margherita.svg') ?>" alt="" width="56" height="56">
                  <div><strong><?= h($it['product']) ?></strong></div>
                  <span><?= (int) $it['aantal'] ?>×</span>
                  <span class="prijs"><?= euro((float) $it['prijs'] * (int) $it['aantal']) ?></span>
                </li>
<?php endforeach; ?>
              </ul>
              <ul class="overzicht ruimte-boven">
                <li class="totaal"><span>Totaal</span> <span><?= euro($totaal) ?></span></li>
              </ul>
            </article>

            <article class="kaart ruimte-boven">
              <h3>Klant- en bezorggegevens</h3>
              <ul class="overzicht">
                <li><span>Naam</span> <span><?= h($order['klant']) ?></span></li>
                <li><span>Account</span> <span><?= h($order['client_username'] ?? 'Gast (zonder account)') ?></span></li>
                <li><span>Adres</span> <span><?= h($order['adres']) ?></span></li>
                <li><span>Toegewezen aan</span> <span><?= h($order['personnel_username']) ?></span></li>
              </ul>
            </article>
          </div>

          <aside>
            <form class="formulier" method="post" action="personeel-besteldetail.php">
              <?= csrfVeld() ?>
              <input type="hidden" name="order_id" value="<?= (int) $order['order_id'] ?>">
              <fieldset>
                <legend>Status bijwerken</legend>
                <div class="veld">
                  <label for="status">Huidige status</label>
                  <select id="status" name="status">
<?php foreach (BESTEL_STATUSSEN as $nr => $info): ?>
                    <option value="<?= $nr ?>"<?= $nr === $status ? ' selected' : '' ?>><?= h($info['label']) ?></option>
<?php endforeach; ?>
                  </select>
                  <p class="tip">De klant ziet deze status direct terug bij "Mijn bestellingen".</p>
                </div>
              </fieldset>
              <div class="formulier-knoppen">
                <button class="knop knop-groen" type="submit">Status opslaan</button>
                <a href="personeel-bestellingen.php">Terug naar overzicht</a>
              </div>
            </form>
          </aside>
        </div>
      </div>
    </section>
<?php require __DIR__ . '/includes/footer.php'; ?>
