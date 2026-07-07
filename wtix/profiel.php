<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
vereisLogin();

$melding = '';
$fout = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    controleerCsrf();
    $voornaam = trim($_POST['first_name'] ?? '');
    $achternaam = trim($_POST['last_name'] ?? '');
    $adres = trim($_POST['address'] ?? '');

    if ($voornaam === '' || $achternaam === '') {
        $fout = 'Voor- en achternaam zijn verplicht.';
    } else {
        wijzigProfiel(
            huidigeGebruiker()['username'],
            $voornaam,
            $achternaam,
            $adres !== '' ? $adres : null
        );
        // Sessie bijwerken zodat de wijziging meteen zichtbaar is.
        $_SESSION['user']['first_name'] = $voornaam;
        $_SESSION['user']['last_name'] = $achternaam;
        $_SESSION['user']['address'] = $adres !== '' ? $adres : null;
        $melding = 'Je gegevens zijn bijgewerkt.';
    }
}

$g = huidigeGebruiker();

$pageTitle = 'Mijn profiel · Pizzeria Sole Machina';
$pageDescription = 'Beheer je accountgegevens en je opgeslagen afleveradres.';
$active = 'profiel';

require __DIR__ . '/includes/header.php';
?>
    <div class="pagina-kop">
      <div class="houder">
        <nav>
          <ol class="kruimelpad">
            <li><a href="index.php">Home</a></li>
            <li>/ Profiel</li>
          </ol>
        </nav>
        <h1>Mijn profiel</h1>
        <p class="intro">Houd je gegevens up-to-date zodat bestellen snel en foutloos gaat.</p>
      </div>
    </div>

    <section class="sectie">
      <div class="houder smal">
<?php if ($melding): ?>
        <div class="melding melding-goed" role="status"><p class="geen-marge"><?= h($melding) ?></p></div>
<?php endif; ?>
<?php if ($fout): ?>
        <div class="melding melding-fout" role="alert"><p class="geen-marge"><?= h($fout) ?></p></div>
<?php endif; ?>
        <form class="formulier ruimte-boven" method="post" action="profiel.php">
          <?= csrfVeld() ?>
          <fieldset>
            <legend>Persoonlijke gegevens</legend>
            <div class="veld">
              <label for="gebruikersnaam">Gebruikersnaam</label>
              <input type="text" id="gebruikersnaam" value="<?= h($g['username']) ?>" disabled>
              <p class="tip">Je gebruikersnaam kan niet gewijzigd worden.</p>
            </div>
            <div class="veld-rij">
              <div class="veld">
                <label for="first_name">Voornaam</label>
                <input type="text" id="first_name" name="first_name" value="<?= h($g['first_name']) ?>" autocomplete="given-name" required>
              </div>
              <div class="veld">
                <label for="last_name">Achternaam</label>
                <input type="text" id="last_name" name="last_name" value="<?= h($g['last_name']) ?>" autocomplete="family-name" required>
              </div>
            </div>
          </fieldset>
          <fieldset>
            <legend>Opgeslagen afleveradres</legend>
            <div class="veld">
              <label for="address">Straat, postcode en plaats</label>
              <input type="text" id="address" name="address" value="<?= h($g['address'] ?? '') ?>" autocomplete="address-line1">
            </div>
          </fieldset>
          <div class="formulier-knoppen">
            <button class="knop" type="submit">Wijzigingen opslaan</button>
<?php if (isKlant()): ?>
            <a href="mijn-bestellingen.php">Mijn bestellingen</a>
<?php endif; ?>
          </div>
        </form>
      </div>
    </section>
<?php require __DIR__ . '/includes/footer.php'; ?>
