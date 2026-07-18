<?php
/**
 * api/contact.php
 * Nimmt Kontaktformular-Absendungen entgegen, validiert sie und benachrichtigt
 * per Telegram. Das Bot-Token bleibt serverseitig, nie im Browser sichtbar.
 */

declare(strict_types=1);
session_start();

$configPath = __DIR__ . '/../../config.php';
if (!file_exists($configPath)) {
    http_response_code(500);
    die(json_encode(['error' => 'Server-Konfiguration fehlt.']));
}
require $configPath;

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    die(json_encode(['error' => 'Method not allowed']));
}

// --- Einfaches Rate-Limiting, getrennt vom Chat-Limit ---
function client_ip(): string {
    return $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? 'unknown';
}
$dir = sys_get_temp_dir() . '/bulutses_ratelimit_contact';
if (!is_dir($dir)) { @mkdir($dir, 0700, true); }
$file = $dir . '/' . md5(client_ip()) . '.json';
$now = time();
$data = ['count' => 0, 'window_start' => $now];
if (file_exists($file)) {
    $raw = json_decode((string)file_get_contents($file), true);
    if (is_array($raw)) { $data = $raw; }
}
if (($now - $data['window_start']) > 3600) { $data = ['count' => 0, 'window_start' => $now]; }
$data['count']++;
file_put_contents($file, json_encode($data));
if ($data['count'] > 5) {
    http_response_code(429);
    die(json_encode(['error' => 'Zu viele Anfragen. Bitte später erneut versuchen.']));
}

// --- Eingaben lesen ---
$body = json_decode((string)file_get_contents('php://input'), true) ?: [];

// Honeypot: unsichtbares Feld im Formular, das nur Bots ausfüllen
if (!empty($body['website'] ?? '')) {
    // Stiller Erfolg vortäuschen, damit Bots nicht merken, dass sie geblockt wurden
    echo json_encode(['ok' => true]);
    exit;
}

$name = trim((string)($body['name'] ?? ''));
$phone = trim((string)($body['phone'] ?? ''));
$email = trim((string)($body['email'] ?? ''));
$service = trim((string)($body['service'] ?? ''));
$message = trim((string)($body['message'] ?? ''));
$lang = in_array($body['lang'] ?? '', ['tr', 'de', 'en'], true) ? $body['lang'] : 'tr';

$errors = [];
if ($name === '' || mb_strlen($name) > 120) { $errors[] = 'name'; }
if ($phone === '' || !preg_match('/^[0-9+\s\-\/()]{5,25}$/', $phone)) { $errors[] = 'phone'; }
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) { $errors[] = 'email'; }

if ($errors) {
    http_response_code(422);
    die(json_encode(['error' => 'invalid_fields', 'fields' => $errors]));
}

$name = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
$phone = htmlspecialchars($phone, ENT_QUOTES, 'UTF-8');
$email = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
$service = htmlspecialchars(mb_substr($service, 0, 80), ENT_QUOTES, 'UTF-8');
$message = htmlspecialchars(mb_substr($message, 0, 800), ENT_QUOTES, 'UTF-8');

if (defined('TELEGRAM_BOT_TOKEN') && TELEGRAM_BOT_TOKEN !== '' && strpos(TELEGRAM_BOT_TOKEN, 'DEIN-NEUER') === false) {
    $text = "📋 <b>NEUE KONTAKTANFRAGE</b>\n"
        . "👤 Name: <b>{$name}</b>\n"
        . "📞 Tel: <b>{$phone}</b>\n"
        . "✉️ E-Mail: " . ($email ?: '—') . "\n"
        . "🎯 Interesse: " . ($service ?: '—') . "\n"
        . "💬 Nachricht: " . ($message ?: '—') . "\n"
        . "🌐 Sprache: " . strtoupper($lang) . "\n"
        . "⏰ " . date('d.m.Y H:i');
    @file_get_contents(
        'https://api.telegram.org/bot' . TELEGRAM_BOT_TOKEN . '/sendMessage?' . http_build_query([
            'chat_id' => TELEGRAM_CHAT_ID,
            'text' => $text,
            'parse_mode' => 'HTML',
        ])
    );
}

echo json_encode(['ok' => true]);
