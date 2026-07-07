<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

// Alle producten ophalen via de datalaag (één efficiënte query, geen N+1).
$producten = haalProducten();

// Groepeer de producten per type voor de weergave.
$perType = [];
foreach ($producten as $product) {
    $perType[$product['type']][] = $product;
}

// Volgorde en weergavenamen van de categorieën.
$categorieen = [
    'Pizza'       => "Pizza's",
    'Maaltijd'    => 'Maaltijden',
    'Voorgerecht' => 'Voorgerechten',
    'Drank'       => 'Dranken',
    'Specerij'    => 'Extra’s',
];

$pageTitle = 'Menu · Pizzeria Sole Machina';
$pageDescription = 'Bekijk het volledige menu van Pizzeria Sole Machina en voeg gerechten toe aan je bestelling.';
$active = 'menu';

require __DIR__ . '/includes/header.php';
?>
    <div class="pagina-kop">
      <div class="houder">
        <nav>
          <ol class="kruimelpad">
            <li><a href="index.php">Home</a></li>
            <li>/ Menu</li>
          </ol>
        </nav>
        <h1>Ons menu</h1>
        <p class="intro">Kies je favorieten en voeg ze toe aan je winkelmandje.</p>
      </div>
    </div>

    <section class="sectie">
      <div class="houder">
<?php foreach ($categorieen as $type => $kop): ?>
  <?php if (!empty($perType[$type])): ?>
        <section class="menu-categorie" id="<?= h(mb_strtolower($type)) ?>">
          <h2><?= $kop ?></h2>
          <div class="raster raster-2">
    <?php foreach ($perType[$type] as $product): ?>
      <?php $afbeelding = productAfbeelding($product['naam'], $type); ?>
            <article class="gerecht<?= $afbeelding ? '' : ' gerecht-tekst' ?>">
      <?php if ($afbeelding): ?>
              <img src="images/<?= h($afbeelding) ?>" alt="<?= h($product['naam']) ?>" width="72" height="72">
      <?php endif; ?>
              <div>
                <h3><?= h($product['naam']) ?></h3>
        <?php if (!empty($product['ingredienten'])): ?>
                <p><?= h($product['ingredienten']) ?></p>
        <?php endif; ?>
              </div>
              <div class="gerecht-acties">
                <span class="prijs"><?= euro($product['prijs']) ?></span>
                <form method="post" action="winkelmandje.php">
                  <?= csrfVeld() ?>
                  <input type="hidden" name="actie" value="toevoegen">
                  <input type="hidden" name="product" value="<?= h($product['naam']) ?>">
                  <button class="knop knop-klein" type="submit">Toevoegen</button>
                </form>
              </div>
            </article>
    <?php endforeach; ?>
          </div>
        </section>
  <?php endif; ?>
<?php endforeach; ?>
      </div>
    </section>
<?php require __DIR__ . '/includes/footer.php'; ?>
