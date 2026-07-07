<?php
declare(strict_types=1);

/*
 * Datalaag.
 *
 * Alle databasetoegang van de applicatie staat hier gebundeld. De pagina's
 * (presentatielaag) en de hulpfuncties (logicalaag) roepen deze functies aan
 * en bevatten zelf géén SQL meer. Zo zijn data-, logica- en presentatielaag
 * netjes gescheiden (multi-tier).
 */

/* ---------- Producten / menu ---------- */

/**
 * Alle producten met hun ingrediënten in één query (STRING_AGG, geen N+1).
 * @return array<int,array<string,mixed>>
 */
function haalProducten(): array
{
    $db = maakVerbinding();
    return $db->query(
        'SELECT p.[name] AS naam,
                p.price   AS prijs,
                p.type_id AS type,
                (SELECT STRING_AGG(pi.ingredient_name, \', \')
                   FROM Product_Ingredient pi
                  WHERE pi.product_name = p.[name]) AS ingredienten
           FROM Product p
          ORDER BY p.[name]'
    )->fetchAll();
}

/** Bestaat er een product met deze naam? */
function productBestaat(string $naam): bool
{
    $db = maakVerbinding();
    $stmt = $db->prepare('SELECT 1 FROM Product WHERE [name] = ?');
    $stmt->execute([$naam]);
    return $stmt->fetch() !== false;
}

/**
 * Prijzen van een lijst productnamen, in één query met IN (...).
 * @param array<int,string> $namen
 * @return array<string,float>  [productnaam => prijs]
 */
function haalPrijzen(array $namen): array
{
    if (!$namen) {
        return [];
    }
    $db = maakVerbinding();
    $plaatshouders = implode(',', array_fill(0, count($namen), '?'));
    $stmt = $db->prepare("SELECT [name] AS naam, price AS prijs FROM Product WHERE [name] IN ($plaatshouders)");
    $stmt->execute($namen);
    $prijzen = [];
    foreach ($stmt as $rij) {
        $prijzen[$rij['naam']] = (float) $rij['prijs'];
    }
    return $prijzen;
}

/* ---------- Gebruikers ---------- */

/** Eén gebruiker op gebruikersnaam (inclusief wachtwoord-hash), of null. */
function haalGebruiker(string $gebruikersnaam): ?array
{
    $db = maakVerbinding();
    $stmt = $db->prepare(
        'SELECT username, [password], first_name, last_name, [address], [role]
           FROM [User] WHERE username = ?'
    );
    $stmt->execute([$gebruikersnaam]);
    $rij = $stmt->fetch();
    return $rij === false ? null : $rij;
}

/** Is deze gebruikersnaam al in gebruik? */
function gebruikersnaamBestaat(string $gebruikersnaam): bool
{
    $db = maakVerbinding();
    $stmt = $db->prepare('SELECT 1 FROM [User] WHERE username = ?');
    $stmt->execute([$gebruikersnaam]);
    return $stmt->fetch() !== false;
}

/** Maak een nieuw klantaccount aan (wachtwoord moet al gehasht zijn). */
function maakKlant(string $gebruikersnaam, string $wachtwoordHash, string $voornaam, string $achternaam, ?string $adres): void
{
    $db = maakVerbinding();
    $stmt = $db->prepare(
        'INSERT INTO [User] (username, [password], first_name, last_name, [address], [role])
         VALUES (?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([$gebruikersnaam, $wachtwoordHash, $voornaam, $achternaam, $adres, 'Client']);
}

/** Werk de naam en het opgeslagen adres van een gebruiker bij. */
function wijzigProfiel(string $gebruikersnaam, string $voornaam, string $achternaam, ?string $adres): void
{
    $db = maakVerbinding();
    $stmt = $db->prepare('UPDATE [User] SET first_name = ?, last_name = ?, [address] = ? WHERE username = ?');
    $stmt->execute([$voornaam, $achternaam, $adres, $gebruikersnaam]);
}

/* ---------- Bestellingen: klant ---------- */

/**
 * Alle bestellingen van een klant, gegroepeerd met regels, totaal en aantal
 * (in één query opgehaald, geen N+1).
 * @return array<int,array<string,mixed>>
 */
function haalBestellingenVoorKlant(string $gebruikersnaam): array
{
    $db = maakVerbinding();
    $stmt = $db->prepare(
        'SELECT o.order_id, o.[datetime] AS besteldatum, o.[status] AS status,
                op.product_name AS product, op.quantity AS aantal, p.price AS prijs
           FROM Pizza_Order o
           JOIN Pizza_Order_Product op ON op.order_id = o.order_id
           JOIN Product p ON p.[name] = op.product_name
          WHERE o.client_username = ?
          ORDER BY o.[datetime] DESC, o.order_id DESC, op.product_name'
    );
    $stmt->execute([$gebruikersnaam]);

    $bestellingen = [];
    foreach ($stmt->fetchAll() as $r) {
        $id = (int) $r['order_id'];
        if (!isset($bestellingen[$id])) {
            $bestellingen[$id] = [
                'order_id' => $id,
                'datum'    => $r['besteldatum'],
                'status'   => (int) $r['status'],
                'regels'   => [],
                'totaal'   => 0.0,
                'aantal'   => 0,
            ];
        }
        $bestellingen[$id]['regels'][] = [
            'product' => $r['product'],
            'aantal'  => (int) $r['aantal'],
            'prijs'   => (float) $r['prijs'],
        ];
        $bestellingen[$id]['totaal'] += (float) $r['prijs'] * (int) $r['aantal'];
        $bestellingen[$id]['aantal'] += (int) $r['aantal'];
    }
    return array_values($bestellingen);
}

/* ---------- Bestellingen: personeel ---------- */

/**
 * Alle actieve bestellingen (status < 4) met aantal en totaal per bestelling.
 * @return array<int,array<string,mixed>>
 */
function haalActieveBestellingen(): array
{
    $db = maakVerbinding();
    return $db->query(
        "SELECT o.order_id, o.client_name AS klant, o.[datetime] AS besteldatum,
                o.[status] AS status, o.[address] AS adres,
                SUM(op.quantity) AS aantal, SUM(op.quantity * p.price) AS totaal
           FROM Pizza_Order o
           JOIN Pizza_Order_Product op ON op.order_id = o.order_id
           JOIN Product p ON p.[name] = op.product_name
          WHERE o.[status] < 4
          GROUP BY o.order_id, o.client_name, o.[datetime], o.[status], o.[address]
          ORDER BY o.[datetime] ASC"
    )->fetchAll();
}

/** Eén bestelling (de koptekst) op order_id, of null. */
function haalBestelling(int $orderId): ?array
{
    $db = maakVerbinding();
    $stmt = $db->prepare(
        'SELECT order_id, client_name AS klant, client_username, personnel_username,
                [datetime] AS besteldatum, [status] AS status, [address] AS adres
           FROM Pizza_Order WHERE order_id = ?'
    );
    $stmt->execute([$orderId]);
    $rij = $stmt->fetch();
    return $rij === false ? null : $rij;
}

/**
 * De regels (producten + aantallen + prijs) van een bestelling.
 * @return array<int,array<string,mixed>>
 */
function haalBestelRegels(int $orderId): array
{
    $db = maakVerbinding();
    $stmt = $db->prepare(
        'SELECT op.product_name AS product, op.quantity AS aantal, p.price AS prijs
           FROM Pizza_Order_Product op
           JOIN Product p ON p.[name] = op.product_name
          WHERE op.order_id = ?'
    );
    $stmt->execute([$orderId]);
    return $stmt->fetchAll();
}

/** Wijzig de status van een bestelling. */
function wijzigBestelStatus(int $orderId, int $status): void
{
    $db = maakVerbinding();
    $stmt = $db->prepare('UPDATE Pizza_Order SET [status] = ? WHERE order_id = ?');
    $stmt->execute([$status, $orderId]);
}

/**
 * Plaats een bestelling in één transactie: kies het personeelslid met de minste
 * actieve bestellingen (load-balancing), schrijf de bestelling en de regels weg.
 * Geeft het nieuwe order_id (int) terug, of een foutmelding (string).
 *
 * @param array<string,int> $mandje  [productnaam => aantal]
 */
function plaatsBestelling(array $mandje, ?string $klantGebruikersnaam, string $naam, string $adres): int|string
{
    if (empty($mandje)) {
        return 'Je winkelmandje is leeg.';
    }
    if ($naam === '' || $adres === '') {
        return 'Vul je naam en afleveradres in.';
    }

    $db = maakVerbinding();
    try {
        $db->beginTransaction();

        // Personeelslid met de minste actieve bestellingen (in één query).
        $persStmt = $db->query(
            "SELECT TOP 1 u.username
               FROM [User] u
               LEFT JOIN Pizza_Order o
                      ON o.personnel_username = u.username AND o.[status] < 4
              WHERE u.[role] = 'Personnel'
              GROUP BY u.username
              ORDER BY COUNT(o.order_id) ASC, u.username"
        );
        $personeel = $persStmt->fetchColumn();
        $persStmt->closeCursor();
        if ($personeel === false) {
            $db->rollBack();
            return 'Er is momenteel geen personeel beschikbaar om je bestelling te verwerken.';
        }

        // Bestelling invoegen; OUTPUT geeft het nieuwe order_id terug.
        $orderStmt = $db->prepare(
            'INSERT INTO Pizza_Order (client_username, client_name, personnel_username, [datetime], [status], [address])
             OUTPUT INSERTED.order_id
             VALUES (?, ?, ?, GETDATE(), 1, ?)'
        );
        $orderStmt->execute([$klantGebruikersnaam, $naam, $personeel, $adres]);
        $orderId = (int) $orderStmt->fetchColumn();
        $orderStmt->closeCursor();

        // Bestelregels invoegen (prepared statement, hergebruikt per regel).
        $regelStmt = $db->prepare(
            'INSERT INTO Pizza_Order_Product (order_id, product_name, quantity) VALUES (?, ?, ?)'
        );
        foreach ($mandje as $product => $aantal) {
            $regelStmt->execute([$orderId, $product, (int) $aantal]);
        }

        $db->commit();
        return $orderId;
    } catch (PDOException $e) {
        if ($db->inTransaction()) {
            $db->rollBack();
        }
        error_log('Bestelling plaatsen mislukt: ' . $e->getMessage());
        return 'Er ging iets mis bij het plaatsen van je bestelling. Probeer het opnieuw.';
    }
}
