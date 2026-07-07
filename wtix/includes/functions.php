<?php
declare(strict_types=1);

/*
 * Gedeelde hulpfuncties: output-escaping, authenticatie/autorisatie,
 * CSRF-bescherming, bestelstatussen en winkelmandje.
 */

/* ---------- Output-escaping (tegen XSS) ---------- */

/** Escape een waarde voor veilige weergave in HTML. */
function h(?string $waarde): string
{
    return htmlspecialchars($waarde ?? '', ENT_QUOTES, 'UTF-8');
}

/** Formatteer een bedrag als Nederlands euro-bedrag, bv. "€ 9,99". */
function euro(float|string $bedrag): string
{
    return '€ ' . number_format((float) $bedrag, 2, ',', '.');
}

/** Formatteer een SQL Server datetime-string als "dd-mm-jjjj uu:mm". */
function formatDatum(?string $datetime): string
{
    if (!$datetime) {
        return '';
    }
    $tijd = strtotime($datetime);
    return $tijd ? date('d-m-Y H:i', $tijd) : substr($datetime, 0, 16);
}

/* ---------- Authenticatie & autorisatie (sessie) ---------- */

function isIngelogd(): bool        { return isset($_SESSION['user']); }
function huidigeGebruiker(): ?array { return $_SESSION['user'] ?? null; }
function huidigeRol(): ?string      { return $_SESSION['user']['role'] ?? null; }
function isKlant(): bool            { return huidigeRol() === 'Client'; }
function isPersoneel(): bool        { return huidigeRol() === 'Personnel'; }

/** Stuur niet-ingelogde bezoekers naar de loginpagina. */
function vereisLogin(): void
{
    if (!isIngelogd()) {
        header('Location: inloggen.php');
        exit;
    }
}

/** Sta de pagina alleen toe voor een specifieke rol ('Client' of 'Personnel'). */
function vereisRol(string $rol): void
{
    vereisLogin();
    if (huidigeRol() !== $rol) {
        http_response_code(403);
        exit('Geen toegang tot deze pagina.');
    }
}

/* ---------- CSRF-bescherming ---------- */

/** Geef (of genereer eenmalig) het CSRF-token voor deze sessie. */
function csrfToken(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

/** Verborgen invoerveld met het CSRF-token, voor in formulieren. */
function csrfVeld(): string
{
    return '<input type="hidden" name="csrf_token" value="' . h(csrfToken()) . '">';
}

/** Controleer het meegestuurde CSRF-token bij een POST. Stopt bij mismatch. */
function controleerCsrf(): void
{
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || $token === '' || !hash_equals($_SESSION['csrf'] ?? '', $token)) {
        http_response_code(400);
        exit('Ongeldig of verlopen formulier (CSRF-controle mislukt). Ga terug en probeer het opnieuw.');
    }
}

/* ---------- Bestelstatussen ---------- */

const BESTEL_STATUSSEN = [
    1 => ['label' => 'Ontvangen',  'klasse' => 'status-nieuw'],
    2 => ['label' => 'In de oven', 'klasse' => 'status-oven'],
    3 => ['label' => 'Onderweg',   'klasse' => 'status-onderweg'],
    4 => ['label' => 'Bezorgd',    'klasse' => 'status-bezorgd'],
];

function statusLabel(?int $status): string
{
    return BESTEL_STATUSSEN[$status]['label'] ?? 'Onbekend';
}

function statusKlasse(?int $status): string
{
    return BESTEL_STATUSSEN[$status]['klasse'] ?? 'status-nieuw';
}

/* ---------- Winkelmandje (in de sessie) ---------- */

/** Het mandje als array: [productnaam => aantal]. */
function mandje(): array
{
    return $_SESSION['cart'] ?? [];
}

/** Totaal aantal items in het mandje (som van de aantallen). */
function mandjeAantal(): int
{
    return array_sum($_SESSION['cart'] ?? []);
}

/* ---------- Koppeling product -> afbeelding ---------- */

/**
 * Kies een lokale afbeelding bij een product. Geeft null terug voor
 * producten zonder passende afbeelding (die krijgen de tekstvariant).
 */
function productAfbeelding(string $naam, string $type): ?string
{
    $n = mb_strtolower($naam);
    if (str_contains($n, 'margherita'))  return 'pizza-margherita.svg';
    if (str_contains($n, 'pepperoni'))   return 'pizza-pepperoni.svg';
    if (str_contains($n, 'vegetar'))     return 'pizza-funghi.svg';
    if (str_contains($n, 'hawaii'))      return 'pizza-formaggi.svg';
    if (str_contains($n, 'combinatie'))  return 'pizza-pepperoni.svg';
    if ($type === 'Pizza' || $type === 'Maaltijd') return 'pizza-margherita.svg';
    return null;
}
