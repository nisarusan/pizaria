<?php
declare(strict_types=1);

/*
 * Bootstrap: wordt boven elke pagina ingeladen.
 * Start een veilige sessie, laadt de databaseverbinding en hulpfuncties,
 * en zet enkele defensieve HTTP-headers.
 */

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start([
        'cookie_httponly' => true,    // sessiecookie niet leesbaar via JavaScript (XSS-mitigatie)
        'cookie_samesite' => 'Strict', // cookie niet meesturen vanaf andere sites (CSRF-mitigatie)
        'use_strict_mode' => true,    // negeer niet-geïnitialiseerde sessie-id's
    ]);
}

require_once __DIR__ . '/../db_connectie.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/database.php';

// Defensieve HTTP-headers.
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: same-origin');
