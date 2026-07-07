<?php

/*
 *
 * inlog komt uit .env variabelen is veiliger
 */

$db_host     = getenv('DB_HOST') ?: 'database_server';
$db_name     = 'pizzeria';
$db_user     = getenv('DB_USER') ?: 'sa';
$db_password = getenv('SA_PASSWORD') ?: '';

try {
    $dsn = 'sqlsrv:Server=' . $db_host
         . ';Database=' . $db_name
         . ';ConnectionPooling=0;TrustServerCertificate=1';

    $verbinding = new PDO($dsn, $db_user, $db_password);

    // Fouten als exceptions, zodat ze niet stil mislukken.
    $verbinding->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Standaard associatieve arrays teruggeven.
    $verbinding->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Geen technische details naar de gebruiker lekken (beveiliging).
    error_log('DB-verbinding mislukt: ' . $e->getMessage());
    http_response_code(503);
    exit('De applicatie kan op dit moment geen verbinding maken met de database. Probeer het later opnieuw.');
}

// Wachtwoord niet langer dan nodig in het geheugen houden.
unset($db_password);

/** Geeft de gedeelde PDO-databaseverbinding terug. */
function maakVerbinding(): PDO
{
    global $verbinding;
    return $verbinding;
}
