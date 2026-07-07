<?php
/*
 * Gedeelde paginakop met navigatie. De navigatie past zich aan op de
 * ingelogde gebruiker (publiek / klant / personeel).
 * Verwacht optioneel: $pageTitle, $pageDescription, $active.
 */
$active = $active ?? '';
$cartCount = mandjeAantal();
?>
<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= h($pageTitle ?? 'Pizzeria Sole Machina') ?></title>
  <meta name="description" content="<?= h($pageDescription ?? '') ?>">
  <link rel="icon" href="images/logo.svg" type="image/svg+xml">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <a class="sla-over" href="#main">Naar hoofdinhoud</a>

<?php if (isPersoneel()): ?>
  <header class="kop kop-personeel">
    <div class="houder menu-balk">
      <a class="logo" href="personeel-bestellingen.php">
        <span>Sole Machina <small>Personeelsportaal</small></span>
      </a>
      <nav>
        <ul class="menu-links">
          <li><a href="personeel-bestellingen.php">Bestellingen</a></li>
          <li class="menu-gebruiker"><span>Ingelogd: <strong><?= h(huidigeGebruiker()['first_name']) ?></strong></span> <a class="knop knop-rand knop-klein" href="uitloggen.php">Uitloggen</a></li>
        </ul>
      </nav>
    </div>
  </header>
<?php elseif (isKlant()): ?>
  <header class="kop">
    <div class="houder menu-balk">
      <a class="logo" href="index.php">
        <span>Sole Machina <small>Pizzeria · Napoletana</small></span>
      </a>
      <nav>
        <ul class="menu-links">
          <li><a href="index.php">Home</a></li>
          <li><a href="menu.php">Menu</a></li>
          <li><a class="menu-mandje" href="winkelmandje.php">Winkelmandje<?php if ($cartCount > 0): ?> <span class="menu-teller"><?= $cartCount ?></span><?php endif; ?></a></li>
          <li><a href="mijn-bestellingen.php">Mijn bestellingen</a></li>
          <li><a href="profiel.php">Profiel</a></li>
          <li class="menu-gebruiker"><span>Hoi, <strong><?= h(huidigeGebruiker()['first_name']) ?></strong></span> <a class="knop knop-rand knop-klein" href="uitloggen.php">Uitloggen</a></li>
        </ul>
      </nav>
    </div>
  </header>
<?php else: ?>
  <header class="kop">
    <div class="houder menu-balk">
      <a class="logo" href="index.php">
        <span>Sole Machina <small>Pizzeria · Napoletana</small></span>
      </a>
      <nav>
        <ul class="menu-links">
          <li><a href="index.php">Home</a></li>
          <li><a href="menu.php">Menu</a></li>
          <li><a class="menu-mandje" href="winkelmandje.php">Winkelmandje<?php if ($cartCount > 0): ?> <span class="menu-teller"><?= $cartCount ?></span><?php endif; ?></a></li>
          <li><a href="inloggen.php">Inloggen</a></li>
          <li><a class="knop knop-klein" href="registreren.php">Registreren</a></li>
        </ul>
      </nav>
    </div>
  </header>
<?php endif; ?>

  <main id="main">
