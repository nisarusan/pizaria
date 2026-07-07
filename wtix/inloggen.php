<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

// Al ingelogd? Dan niet opnieuw inloggen.
if (isIngelogd()) {
    header('Location: index.php');
    exit;
}

$fouten = [];
$gebruikersnaam = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    controleerCsrf();
    $gebruikersnaam = trim($_POST['gebruikersnaam'] ?? '');
    $wachtwoord = (string) ($_POST['wachtwoord'] ?? '');

    if ($gebruikersnaam === '' || $wachtwoord === '') {
        $fouten[] = 'Vul je gebruikersnaam en wachtwoord in.';
    } else {
        // Gebruiker ophalen via de datalaag (prepared statement, geen SQL-injectie).
        $gebruiker = haalGebruiker($gebruikersnaam);

        // Wachtwoord vergelijken met de hash (nooit plaintext vergelijken).
        if ($gebruiker !== null && password_verify($wachtwoord, $gebruiker['password'])) {
            // Sessie-fixatie voorkomen: nieuw sessie-id na inloggen.
            session_regenerate_id(true);
            unset($gebruiker['password']); // hash niet in de sessie bewaren
            $_SESSION['user'] = $gebruiker;

            header('Location: ' . (isPersoneel() ? 'personeel-bestellingen.php' : 'mijn-bestellingen.php'));
            exit;
        }
        // Eén generieke melding (geen onderscheid: voorkomt user-enumeration).
        $fouten[] = 'Onjuiste gebruikersnaam of wachtwoord.';
    }
}

$pageTitle = 'Inloggen · Pizzeria Sole Machina';
$pageDescription = 'Log in op je account bij Pizzeria Sole Machina.';
$active = 'inloggen';

require __DIR__ . '/includes/header.php';
?>
    <div class="pagina-kop">
      <div class="houder">
        <nav>
          <ol class="kruimelpad">
            <li><a href="index.php">Home</a></li>
            <li>/ Inloggen</li>
          </ol>
        </nav>
        <h1>Inloggen</h1>
        <p class="intro">Welkom terug! Log in om te bestellen of om bestellingen te beheren.</p>
      </div>
    </div>

    <section class="sectie">
      <div class="houder smal">
<?php if ($fouten): ?>
        <div class="melding melding-fout" role="alert">
          <?php foreach ($fouten as $f): ?><p class="geen-marge"><?= h($f) ?></p><?php endforeach; ?>
        </div>
<?php endif; ?>
        <form class="formulier ruimte-boven" method="post" action="inloggen.php">
          <?= csrfVeld() ?>
          <fieldset>
            <legend>Inloggen</legend>
            <div class="veld">
              <label for="gebruikersnaam">Gebruikersnaam</label>
              <input type="text" id="gebruikersnaam" name="gebruikersnaam" value="<?= h($gebruikersnaam) ?>" autocomplete="username" required>
            </div>
            <div class="veld">
              <label for="wachtwoord">Wachtwoord</label>
              <input type="password" id="wachtwoord" name="wachtwoord" autocomplete="current-password" required>
            </div>
          </fieldset>
          <div class="formulier-knoppen">
            <button class="knop" type="submit">Inloggen</button>
            <span class="gedempt">Nog geen account? <a href="registreren.php">Registreer hier</a></span>
          </div>
        </form>
      </div>
    </section>
<?php require __DIR__ . '/includes/footer.php'; ?>
