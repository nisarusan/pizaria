<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'Welkom op de Pizzeria Sole Machina';
$pageDescription = 'Pizzeria Sole Machina ambachtelijke Napolitaanse pizza\'s, vers uit de houtoven en snel bezorgd in Arnhem.';
$active = 'home';

require __DIR__ . '/includes/header.php';
?>
    <section class="banner">
      <div class="houder">
        <div>
          <span class="bovenkop">Vers uit de houtoven</span>
          <h1>De lekkerste pizza van Arnhem, zo bij je thuis.</h1>
          <p class="intro">Met de hand belegd, gebakken op 450&nbsp;°C en binnen 30&nbsp;minuten bezorgd. Buon appetito!</p>
          <div class="banner-knoppen">
            <a class="knop" href="menu.php">Bekijk het menu</a>
            <?php if (!isIngelogd()): ?>
              <a class="knop knop-rand" href="registreren.php">Maak een account</a>
            <?php endif; ?>
          </div>
        </div>
        <div class="banner-afbeelding">
          <img src="images/hero.svg" alt="Verse pizza Margherita met basilicums lekker joh!" width="320" height="320">
        </div>
      </div>
    </section>

    <section class="sectie">
      <div class="houder">
        <div class="sectie-kop">
          <h2>Waarom Sole Machina?</h2>
          <p>Echte Italiaanse smaak, zonder gedoe</p>
        </div>
        <div class="raster raster-3">
          <article class="kaart uitgelicht">
            <img src="images/icon-truck.svg" alt="" width="64" height="64">
            <h3>Gratis bezorgd</h3>
            <p>Gratis bezorging vanaf € 15 in heel Arnhem en omstreken.</p>
          </article>
          <article class="kaart uitgelicht">
            <img src="images/icon-clock.svg" alt="" width="64" height="64">
            <h3>Binnen 30 minuten</h3>
            <p>Vers gebakken en warm bij je aan de deur, gegarandeerd snel</p>
          </article>
          <article class="kaart uitgelicht">
            <img src="images/icon-leaf.svg" alt="" width="64" height="64">
            <h3>Verse ingrediënten</h3>
            <p>Dagelijks vers deeg, San Marzano-tomaten en echte mozzarella</p>
          </article>
        </div>
      </div>
    </section>

    <section class="sectie sectie-krap">
      <div class="houder">
        <div class="oproep-balk">
          <h2>Sneller bestellen, elke keer</h2>
          <p>Bekijk ons menu en stel je bestelling samen. Met een gratis account onthouden we je afleveradres en volg je live de status van je pizza.</p>
          <a class="knop" href="menu.php">Naar het menu</a>
        </div>
      </div>
    </section>
<?php require __DIR__ . '/includes/footer.php'; ?>
