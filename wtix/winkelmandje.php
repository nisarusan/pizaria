<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

/* ---------- POST-acties (Post/Redirect/Get) ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    controleerCsrf();
    $actie  = $_POST['actie'] ?? '';
    $mandje = $_SESSION['cart'] ?? [];
    $product = (string) ($_POST['product'] ?? '');

    if ($actie === 'toevoegen' || $actie === 'verhoog') {
        // Controleer via de datalaag dat het product echt bestaat.
        if (productBestaat($product)) {
            $mandje[$product] = ($mandje[$product] ?? 0) + 1;
        }
    } elseif ($actie === 'verlaag') {
        if (isset($mandje[$product])) {
            $mandje[$product]--;
            if ($mandje[$product] <= 0) {
                unset($mandje[$product]);
            }
        }
    } elseif ($actie === 'verwijder') {
        unset($mandje[$product]);
    }

    $_SESSION['cart'] = $mandje;

    if ($actie === 'plaatsen') {
        $naam  = trim($_POST['naam'] ?? '');
        $adres = trim($_POST['adres'] ?? '');
        $klantGebruikersnaam = isKlant() ? huidigeGebruiker()['username'] : null;
        $resultaat = plaatsBestelling($mandje, $klantGebruikersnaam, $naam, $adres);
        if (is_int($resultaat)) {
            $_SESSION['cart'] = [];
            header('Location: winkelmandje.php?geplaatst=' . $resultaat);
            exit;
        }
        $_SESSION['bestel_fout'] = $resultaat;
    }

    header('Location: winkelmandje.php');
    exit;
}

/* ---------- Weergave (GET) ---------- */
$geplaatstId = isset($_GET['geplaatst']) ? (int) $_GET['geplaatst'] : 0;
$mandje = mandje();

// Prijzen van de producten in het mandje ophalen via de datalaag (één query).
$prijzen = haalPrijzen(array_keys($mandje));

$totaal = 0.0;
foreach ($mandje as $product => $aantal) {
    $totaal += ($prijzen[$product] ?? 0) * $aantal;
}

// Voorvullen van het afleveradres voor ingelogde klanten.
$voorNaam = '';
$voorAdres = '';
if (isKlant()) {
    $g = huidigeGebruiker();
    $voorNaam = trim(($g['first_name'] ?? '') . ' ' . ($g['last_name'] ?? ''));
    $voorAdres = $g['address'] ?? '';
}

$bestelFout = $_SESSION['bestel_fout'] ?? '';
unset($_SESSION['bestel_fout']);

$pageTitle = 'Winkelmandje · Pizzeria Sole Machina';
$pageDescription = 'Bekijk je winkelmandje, pas aantallen aan en plaats je bestelling.';
$active = 'winkelmandje';

require __DIR__ . '/includes/header.php';
?>
    <div class="pagina-kop">
      <div class="houder">
        <nav>
          <ol class="kruimelpad">
            <li><a href="index.php">Home</a></li>
            <li>/ <a href="menu.php">Menu</a></li>
            <li>/ Winkelmandje</li>
          </ol>
        </nav>
        <h1>Je winkelmandje</h1>
      </div>
    </div>

    <section class="sectie">
      <div class="houder">
<?php if ($geplaatstId > 0): ?>
        <div class="melding melding-goed" role="status">
          <h2 class="geen-marge">Bedankt voor je bestelling!</h2>
          <p class="geen-marge">Je bestelling <strong>#<?= $geplaatstId ?></strong> is geplaatst en wordt voorbereid.</p>
        </div>
        <p class="ruimte-boven">
          <a class="knop" href="menu.php">Nog iets bestellen</a>
<?php if (isKlant()): ?>
          <a class="knop knop-rand" href="mijn-bestellingen.php">Volg je bestelling</a>
<?php endif; ?>
        </p>
<?php elseif (!$mandje): ?>
        <p class="intro">Je winkelmandje is leeg.</p>
        <p><a class="knop" href="menu.php">Bekijk het menu</a></p>
<?php else: ?>
  <?php if ($bestelFout): ?>
        <div class="melding melding-fout" role="alert"><p class="geen-marge"><?= h($bestelFout) ?></p></div>
  <?php endif; ?>
        <div class="twee-kolommen">
          <div>
            <article class="kaart">
              <h2>Je bestelling</h2>
              <ul class="regels">
<?php foreach ($mandje as $product => $aantal): ?>
  <?php
    $prijs = $prijzen[$product] ?? 0;
    $regelTotaal = $prijs * $aantal;
    $afbeelding = productAfbeelding($product, '');
  ?>
                <li class="regel">
                  <img src="images/<?= h($afbeelding ?? 'pizza-margherita.svg') ?>" alt="" width="56" height="56">
                  <div>
                    <strong><?= h($product) ?></strong><br>
                    <span class="gedempt"><?= euro($prijs) ?> per stuk</span>
                    <form method="post" action="winkelmandje.php" class="mandje-verwijder">
                      <?= csrfVeld() ?>
                      <input type="hidden" name="actie" value="verwijder">
                      <input type="hidden" name="product" value="<?= h($product) ?>">
                      <button type="submit" class="link-knop">Verwijderen</button>
                    </form>
                  </div>
                  <form method="post" action="winkelmandje.php" class="aantal">
                    <?= csrfVeld() ?>
                    <input type="hidden" name="product" value="<?= h($product) ?>">
                    <button type="submit" name="actie" value="verlaag">−</button>
                    <span><?= (int) $aantal ?></span>
                    <button type="submit" name="actie" value="verhoog">+</button>
                  </form>
                  <span class="prijs"><?= euro($regelTotaal) ?></span>
                </li>
<?php endforeach; ?>
              </ul>
              <p class="ruimte-boven geen-marge"><a href="menu.php">← Verder winkelen</a></p>
            </article>

            <form class="formulier ruimte-boven" method="post" action="winkelmandje.php">
              <?= csrfVeld() ?>
              <input type="hidden" name="actie" value="plaatsen">
              <fieldset>
                <legend>Afleveradres</legend>
<?php if (!isIngelogd()): ?>
                <p class="melding">Heb je een account? <a href="inloggen.php">Log in</a> om je gegevens automatisch in te vullen.</p>
<?php endif; ?>
                <div class="veld">
                  <label for="naam">Naam</label>
                  <input type="text" id="naam" name="naam" value="<?= h($voorNaam) ?>" autocomplete="name" required>
                </div>
                <div class="veld">
                  <label for="adres">Straat, postcode en plaats</label>
                  <input type="text" id="adres" name="adres" value="<?= h($voorAdres) ?>" autocomplete="address-line1" required>
                </div>
              </fieldset>
              <div class="formulier-knoppen">
                <button class="knop knop-groen" type="submit">Bestelling plaatsen</button>
              </div>
            </form>
          </div>

          <aside>
            <article class="kaart">
              <h2>Overzicht</h2>
              <ul class="overzicht">
                <li><span>Subtotaal</span> <span class="prijs"><?= euro($totaal) ?></span></li>
                <li><span>Bezorgkosten</span> <span class="prijs"><?= euro(0) ?></span></li>
                <li class="totaal"><span>Totaal</span> <span><?= euro($totaal) ?></span></li>
              </ul>
            </article>
          </aside>
        </div>
<?php endif; ?>
      </div>
    </section>
<?php require __DIR__ . '/includes/footer.php'; ?>
