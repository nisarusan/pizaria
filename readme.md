# Pizzeria Sole Machina

Dit is het beroepsproduct Webtechnologie voor de (fictieve) **Pizzeria Sole Machina**.
Het project bestaat uit twee delen:

- **De website (PHP)** in de map `wtix/` — de werkende webapplicatie met database.
- **Het ontwerp (statisch)** in de map `wtux-statisch/` — alleen HTML + CSS, om te bekijken.

Het project staat ook op GitHub: <https://github.com/nisarusan/pizaria>

## Wat heb je nodig?

- **SQL Server** (Microsoft).
- Een programma om de database te beheren: **Azure Data Studio** of **SQL Server Management Studio (SSMS)**.
- **PHP** met de `pdo_sqlsrv`-driver, om de website te draaien.

## Stap 1: De database importeren

De database zit kant-en-klaar in de map `SQL/`. Je hoeft hem alleen te importeren.

1. Open Azure Data Studio (of SSMS) en maak verbinding met jouw SQL Server.
2. Maak een nieuwe, lege database aan met de naam **`pizzeria`**.
3. Open het bestand **`SQL/pizzeria.sql`**.
4. Zorg dat je de database `pizzeria` hebt geselecteerd en klik op **Run** (uitvoeren).

Klaar. De tabellen en wat voorbeeldgegevens staan er nu in.

## Stap 2: De website verbinden

In het bestand `wtix/db_connectie.php` staan de verbindingsgegevens:

- **Server** (host)
- **Gebruiker**: `sa`
- **Wachtwoord**

Zorg dat deze gegevens kloppen met jouw SQL Server. Daarna kun je de map `wtix/`
openen in je PHP-omgeving, of hem starten met de ingebouwde PHP-webserver:

```bash
php -S localhost:8080 -t wtix
```

Open daarna in je browser: <http://localhost:8080/index.php>

## Inloggen (testaccounts)

Het wachtwoord voor beide accounts is: **`wachtwoord`**

| Rol       | Gebruikersnaam |
|-----------|----------------|
| Klant     | `jdoe`         |
| Personeel | `rdeboer`      |

## Het ontwerp bekijken (statische website)

Open `wtux-statisch/index.html` gewoon in je browser. Dit is het klikbare ontwerp,
zonder database (alleen HTML + CSS).

## Mappen

```
wtix/            De website (PHP) met database
wtux-statisch/   Het ontwerp (HTML + CSS)
SQL/             pizzeria.sql — de database om te importeren
```
