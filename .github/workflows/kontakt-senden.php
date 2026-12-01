<?php
// JuraDeck – Kontaktformular (klassischer Webspace mit PHP, z. B. netcup)
// Verschickt die Nachricht über den Mailserver des Hosters. Es wird nichts gespeichert.
// Auf GitHub Pages läuft diese Datei nicht.

declare(strict_types=1);

// ---- Einstellungen -------------------------------------------------------
const CONTACT_TO   = 'support@juradeck.de';       // Empfänger
const CONTACT_FROM = 'kontakt@juradeck.de';       // Absender: muss als Adresse im Hosting existieren
const FROM_NAME    = 'JuraDeck Kontaktformular';
const TOPICS       = ['Allgemeine Frage', 'Inhaltlicher Fehler', 'Technisches Problem', 'Kauf und Abo', 'Datenschutz'];
const FALLBACK     = 'Bitte schreib uns direkt an support@juradeck.de.';
// --------------------------------------------------------------------------

$wantsJson = strpos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false;

function reply(int $status, bool $ok, string $error = ''): void
{
    global $wantsJson;
    header('Cache-Control: no-store');
    if ($wantsJson) {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($ok ? ['ok' => true] : ['ok' => false, 'error' => $error], JSON_UNESCAPED_UNICODE);
    } else {
        header('Location: ' . ($ok ? 'gesendet/' : 'kontakt/?fehler=1'), true, 303);
    }
    exit;
}

function field(string $key, int $max): string
{
    $value = $_POST[$key] ?? '';
    if (!is_string($value)) {
        return '';
    }
    $value = trim(str_replace("\r", '', $value));
    return function_exists('mb_substr') ? mb_substr($value, 0, $max, 'UTF-8') : substr($value, 0, $max);
}

function one_line(string $key, int $max): string
{
    return trim((string) preg_replace('/\s+/u', ' ', field($key, $max)));
}

function encode_header(string $text): string
{
    return '=?UTF-8?B?' . base64_encode($text) . '?=';
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Method Not Allowed');
}

// Nur Anfragen von der eigenen Seite annehmen
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
if ($origin !== '') {
    $originHost = parse_url($origin, PHP_URL_HOST);
    $ownHost = strtolower((string) preg_replace('/:\d+$/', '', $_SERVER['HTTP_HOST'] ?? ''));
    if (!is_string($originHost) || strtolower($originHost) !== $ownHost) {
        reply(403, false, 'Anfrage nicht erlaubt.');
    }
}

// Spam-Schutz: verstecktes Feld ausgefüllt oder Formular in unter 3 Sekunden abgeschickt.
// Bots bekommen eine Erfolgsmeldung, es wird aber nichts versendet.
$started = (float) field('ts', 20);
if (field('website', 200) !== '' || ($started > 0 && (microtime(true) * 1000 - $started) < 3000)) {
    reply(200, true);
}

$name    = one_line('name', 100);
$email   = one_line('email', 254);
$topic   = one_line('thema', 60);
$topic   = in_array($topic, TOPICS, true) ? $topic : TOPICS[0];
$message = field('nachricht', 5000);

if (strlen($name) < 2) {
    reply(400, false, 'Bitte gib deinen Namen an.');
}
if (filter_var($email, FILTER_VALIDATE_EMAIL) === false || preg_match('/[\s<>,;]/', $email)) {
    reply(400, false, 'Bitte gib eine gültige E-Mail-Adresse an.');
}
if (strlen($message) < 10) {
    reply(400, false, 'Bitte schreib eine Nachricht mit mindestens 10 Zeichen.');
}

$body = implode("\n", [
    'Neue Nachricht über das Kontaktformular auf juradeck.de',
    '',
    'Name:   ' . $name,
    'E-Mail: ' . $email,
    'Thema:  ' . $topic,
    '',
    wordwrap($message, 900, "\n", false),
]);
$body = str_replace("\n", "\r\n", $body);

$subject = encode_header('[JuraDeck] ' . $topic . ' – ' . $name);
$headers = implode("\r\n", [
    'From: ' . encode_header(FROM_NAME) . ' <' . CONTACT_FROM . '>',
    'Reply-To: ' . $email,
    'MIME-Version: 1.0',
    'Content-Type: text/plain; charset=UTF-8',
    'Content-Transfer-Encoding: 8bit',
]);

$sent = @mail(CONTACT_TO, $subject, $body, $headers, '-f ' . CONTACT_FROM);
if (!$sent) {
    // Manche Server erlauben den Parameter -f nicht.
    $sent = @mail(CONTACT_TO, $subject, $body, $headers);
}
if (!$sent) {
    error_log('JuraDeck Kontaktformular: mail() fehlgeschlagen');
    reply(502, false, 'Die Nachricht konnte nicht gesendet werden. ' . FALLBACK);
}
reply(200, true);
