<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

if (isIngelogd()) {
    header('Location: index.php');
    exit;
}

$fouten = [];
$invoer = ['username' => '', 'first_name' => '', 'last_name' => '', 'address' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    controleerCsrf();

    $invoer['username']   = trim($_POST['username'] ?? '');
    $invoer['first_name'] = trim($_POST['first_name'] ?? '');
    $invoer['last_name']  = trim($_POST['last_name'] ?? '');
    $invoer['address']    = trim($_POST['address'] ?? '');
    $wachtwoord  = (string) ($_POST['wachtwoord'] ?? '');
    $wachtwoord2 = (string) ($_POST['wachtwoord2'] ?? '');

    if ($invoer['username'] === '' || mb_strlen($invoer['username']) > 255) {
        $fouten[] = 'Vul een geldige gebruikersnaam in.';
    }
    if ($invoer['first_name'] === '') {
        $fouten[] = 'Vul je voornaam in.';
    }
    if ($invoer['last_name'] === '') {
        $fouten[] = 'Vul je achternaam in.';
    }
    if (mb_strlen($wachtwoord) < 8) {
        $fouten[] = 'Je wachtwoord moet minimaal 8 tekens lang zijn.';
    }
    if ($wachtwoord !== $wachtwoord2) {
        $fouten[] = 'De twee wachtwoorden komen niet overeen.';
    }

    if (!$fouten) {
        // Is de gebruikersnaam al in gebruik?
        if (gebruikersnaamBestaat($invoer['username'])) {
            $fouten[] = 'Deze gebruikersnaam is al in gebruik. Kies een andere.';
        } else {
            // Wachtwoord hashen (bcrypt), nooit in platte tekst opslaan.
            $hash = password_hash($wachtwoord, PASSWORD_DEFAULT);

            maakKlant(
                $invoer['username'],
                $hash,
                $invoer['first_name'],
                $invoer['last_name'],
                $invoer['address'] !== '' ? $invoer['address'] : null
            );

            // Direct inloggen na registratie.
            session_regenerate_id(true);
            $_SESSION['user'] = [
                'username'   => $invoer['username'],
                'first_name' => $invoer['first_name'],
                'last_name'  => $invoer['last_name'],
                'address'    => $invoer['address'] !== '' ? $invoer['address'] : null,
                'role'       => 'Client',
            ];
            header('Location: menu.php');
            exit;
        }
    }
}

$pageTitle = 'Registreren · Pizzeria Sole Machina';
$pageDescription = 'Maak een gratis account aan bij Pizzeria Sole Machina en bestel sneller.';
$active = 'registreren';

require __DIR__ . '/includes/header.php';
?>
    <div class="pagina-kop">
      <div class="houder">
        <nav>
          <ol class="kruimelpad">
            <li><a href="index.php">Home</a></li>
            <li>/ Registreren</li>
          </ol>
        </nav>
        <h1>Maak een account</h1>
        <p class="intro">Bewaar je gegevens en bestel de volgende keer in een paar klikken.</p>
      </div>
    </div>

    <section class="sectie">
      <div class="houder smal">
<?php if ($fouten): ?>
        <div class="melding melding-fout" role="alert">
          <?php foreach ($fouten as $f): ?><p class="geen-marge"><?= h($f) ?></p><?php endforeach; ?>
        </div>
<?php endif; ?>
        <form class="formulier ruimte-boven" method="post" action="registreren.php">
          <?= csrfVeld() ?>
          <fieldset>
            <legend>Je gegevens</legend>
            <div class="veld">
              <label for="username">Gebruikersnaam</label>
              <input type="text" id="username" name="username" value="<?= h($invoer['username']) ?>" autocomplete="username" required>
            </div>
            <div class="veld-rij">
              <div class="veld">
                <label for="first_name">Voornaam</label>
                <input type="text" id="first_name" name="first_name" value="<?= h($invoer['first_name']) ?>" autocomplete="given-name" required>
              </div>
              <div class="veld">
                <label for="last_name">Achternaam</label>
                <input type="text" id="last_name" name="last_name" value="<?= h($invoer['last_name']) ?>" autocomplete="family-name" required>
              </div>
            </div>
            <div class="veld">
              <label for="address">Afleveradres <span class="gedempt">(optioneel, voor sneller bestellen)</span></label>
              <input type="text" id="address" name="address" value="<?= h($invoer['address']) ?>" autocomplete="address-line1">
            </div>
          </fieldset>
          <fieldset>
            <legend>Wachtwoord</legend>
            <div class="veld">
              <label for="wachtwoord">Wachtwoord</label>
              <input type="password" id="wachtwoord" name="wachtwoord" autocomplete="new-password" required>
              <p class="tip">Minimaal 8 tekens.</p>
            </div>
            <div class="veld">
              <label for="wachtwoord2">Herhaal wachtwoord</label>
              <input type="password" id="wachtwoord2" name="wachtwoord2" autocomplete="new-password" required>
            </div>
          </fieldset>
          <div class="veld vinkje">
            <input type="checkbox" id="akkoord" name="akkoord" required>
            <label for="akkoord">Ik ga akkoord met de <a href="privacy.php">privacyverklaring</a>.</label>
          </div>
          <div class="formulier-knoppen">
            <button class="knop" type="submit">Account aanmaken</button>
            <span class="gedempt">Al een account? <a href="inloggen.php">Inloggen</a></span>
          </div>
        </form>
      </div>
    </section>
<?php require __DIR__ . '/includes/footer.php'; ?>
