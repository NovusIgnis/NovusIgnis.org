<?php
/**
 * Novus Ignis · stan aplikacji OmniVox na GitHubie (aktywna albo wstrzymana), bez pisania czegokolwiek.
 *
 * GET https://novusignis.org/api/omnivox-stan.php
 * Odpowiedź JSON, np. {"aplikacja":"aktywna","formularz":"włączony","sprawdzono":"2026-11-18T21:30:00+01:00","z_pamieci":false}
 *   aplikacja:  aktywna | wstrzymana | brak-instalacji | blad
 *   formularz:  włączony | wyłączony | próbny (ustawienia z config.php, zob. tools/omnivox-config.mjs)
 *
 * Jak sprawdza: podpisuje kluczem aplikacji krótki token JWT (ważny 9 minut) i pyta GitHuba o instalację
 * (GET /app/installations/{id}, pole suspended_at). Nie wystawia tokenu instalacji, więc nie ma żadnego prawa
 * do repozytorium OmniVox i niczego tam nie zapisuje.
 * Wynik trzyma 10 minut w pliku obok config.php, żeby częste wywołania nie szły do GitHuba.
 *
 * Po co: codzienny przegląd stanu zewnętrznego (Z-34, Research/infrastruktura/STAN-ZEWNETRZNY.md); klucz aplikacji
 * jest tylko na serwerze strony. Przygotowała sesja Strona 18.11.2026 (prośba Koordynatora; teczka w16).
 */
declare(strict_types=1);

const PAMIEC_S = 600;

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: no-referrer');

function wynik(int $kod, array $dane): void {
  http_response_code($kod);
  echo json_encode($dane, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT), "\n";
  exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
  header('Allow: GET');
  wynik(405, ['aplikacja' => 'blad', 'powod' => 'tylko GET']);
}

$sciezkaCfg = getenv('OMNIVOX_CONFIG') ?: dirname(__DIR__, 2) . '/omnivox/config.php';
$cfg = is_file($sciezkaCfg) ? (include $sciezkaCfg) : null;
if (!is_array($cfg) || empty($cfg['app_id']) || empty($cfg['installation_id']) || empty($cfg['private_key'])) {
  wynik(503, ['aplikacja' => 'blad', 'powod' => 'brak konfiguracji']);
}
$formularz = empty($cfg['enabled']) ? 'wyłączony' : (!empty($cfg['dry_run']) ? 'próbny' : 'włączony');

// Pamięć wyniku (10 minut).
$plikPamieci = dirname($sciezkaCfg) . '/stan-aplikacji.json';
$teraz = time();
if (is_file($plikPamieci)) {
  $p = json_decode((string) @file_get_contents($plikPamieci), true);
  if (is_array($p) && isset($p['t'], $p['aplikacja']) && $teraz - (int) $p['t'] < PAMIEC_S) {
    wynik(200, ['aplikacja' => $p['aplikacja'], 'formularz' => $formularz, 'sprawdzono' => date('c', (int) $p['t']), 'z_pamieci' => true]);
  }
}

function b64url(string $s): string { return rtrim(strtr(base64_encode($s), '+/', '-_'), '='); }

$naglowek = b64url(json_encode(['alg' => 'RS256', 'typ' => 'JWT']));
$tresc = b64url(json_encode(['iat' => $teraz - 60, 'exp' => $teraz + 540, 'iss' => (string) $cfg['app_id']]));
$klucz = openssl_pkey_get_private((string) $cfg['private_key']);
if ($klucz === false || !openssl_sign($naglowek . '.' . $tresc, $podpis, $klucz, OPENSSL_ALGO_SHA256)) {
  wynik(500, ['aplikacja' => 'blad', 'powod' => 'podpis tokenu']);
}
$jwt = $naglowek . '.' . $tresc . '.' . b64url($podpis);

$url = 'https://api.github.com/app/installations/' . rawurlencode((string) $cfg['installation_id']);
$ch = curl_init($url);
curl_setopt_array($ch, [
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_TIMEOUT => 15,
  CURLOPT_HTTPHEADER => [
    'Accept: application/vnd.github+json',
    'Authorization: Bearer ' . $jwt,
    'X-GitHub-Api-Version: 2022-11-28',
    'User-Agent: NovusIgnis-OmniVox-stan',
  ],
]);
$odp = curl_exec($ch);
$kod = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($odp === false || $kod === 0) wynik(502, ['aplikacja' => 'blad', 'powod' => 'brak połączenia z GitHubem', 'formularz' => $formularz]);
if ($kod === 404) {
  $stan = 'brak-instalacji';
} elseif ($kod === 200) {
  $j = json_decode((string) $odp, true);
  if (!is_array($j)) wynik(502, ['aplikacja' => 'blad', 'powod' => 'nieczytelna odpowiedź GitHuba', 'formularz' => $formularz]);
  $stan = empty($j['suspended_at']) ? 'aktywna' : 'wstrzymana';
} else {
  wynik(502, ['aplikacja' => 'blad', 'powod' => 'GitHub odpowiedział kodem ' . $kod, 'formularz' => $formularz]);
}

@file_put_contents($plikPamieci, json_encode(['t' => $teraz, 'aplikacja' => $stan]), LOCK_EX);
wynik(200, ['aplikacja' => $stan, 'formularz' => $formularz, 'sprawdzono' => date('c', $teraz), 'z_pamieci' => false]);
