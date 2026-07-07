  </main>

<?php if (isPersoneel()): ?>
  <footer class="footer">
    <div class="houder">
      <div class="footer-grid">
        <div>
          <h2>Pizzeria Sole Machina</h2>
          <p>Personeelsportaal. Vragen of storingen? Bel de manager op toestel 101.</p>
        </div>
        <div>
          <h2>Snel naar</h2>
          <ul>
            <li><a href="personeel-bestellingen.php">Bestellingen</a></li>
            <li><a href="uitloggen.php">Uitloggen</a></li>
          </ul>
        </div>
        <div>
          <h2>Locatie</h2>
          <ul>
            <li>Pizzastraat 12, 6811&nbsp;AB Arnhem</li>
            <li><a href="tel:+31263030303">026 - 303 03 03</a></li>
          </ul>
        </div>
      </div>
    </div>
    <div class="footer-bottom">
      <div class="houder">© 2026 Pizzeria Sole Machina</div>
    </div>
  </footer>
<?php else: ?>
  <footer class="footer">
    <div class="houder">
      <div class="footer-grid">
        <div>
          <h2>Pizzeria Sole Machina</h2>
          <p>Ambachtelijke Napolitaanse pizza's, vers uit de houtoven. We bezorgen met liefde en op tijd.</p>
        </div>
        <div>
          <h2>Menu</h2>
          <ul>
            <li><a href="menu.php#pizza">Pizza's</a></li>
            <li><a href="menu.php#voorgerecht">Voorgerechten</a></li>
            <li><a href="menu.php#drank">Dranken</a></li>
          </ul>
        </div>
        <div>
          <h2>Contact</h2>
          <ul>
            <li>Pizzastraat 12, 6811&nbsp;AB Arnhem</li>
            <li><a href="tel:+31263030303">026 - 303 03 03</a></li>
            <li><a href="mailto:ciao@solemachina.nl">ciao@solemachina.nl</a></li>
            <li><a href="privacy.php">Privacyverklaring</a></li>
          </ul>
        </div>
      </div>
    </div>
    <div class="footer-bottom">
      <div class="houder">© 2026 Pizzeria Sole Machina</div>
    </div>
  </footer>
<?php endif; ?>
</body>
</html>
