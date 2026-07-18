<?php
/**
 * api/chat.php
 * Nimmt Chat-Nachrichten vom Frontend entgegen, ruft OpenAI serverseitig auf.
 * Der OpenAI-Key wird NIEMALS an den Browser gesendet.
 */

declare(strict_types=1);
session_start();

// --- Config laden (liegt AUSSERHALB des Webroots, siehe README) ---
$configPath = __DIR__ . '/../../config.php';
if (!file_exists($configPath)) {
    http_response_code(500);
    die(json_encode(['error' => 'Server-Konfiguration fehlt. Siehe README-SICHERHEIT.md']));
}
require $configPath;

header('Content-Type: application/json; charset=utf-8');

// --- Nur POST erlauben ---
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    die(json_encode(['error' => 'Method not allowed']));
}

// --- Herkunft grob prüfen (kein hundertprozentiger Schutz, aber reduziert Fremdnutzung) ---
$origin = $_SERVER['HTTP_ORIGIN'] ?? $_SERVER['HTTP_REFERER'] ?? '';
if (defined('ALLOWED_ORIGIN') && ALLOWED_ORIGIN !== '' && strpos(ALLOWED_ORIGIN, 'deine-domain') === false) {
    if ($origin === '' || strpos($origin, parse_url(ALLOWED_ORIGIN, PHP_URL_HOST) ?? '__none__') === false) {
        http_response_code(403);
        die(json_encode(['error' => 'Forbidden origin']));
    }
}

// --- Rate limiting pro IP (einfacher, dateibasierter Zähler) ---
function client_ip(): string {
    return $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? 'unknown';
}
function rate_limited(string $ip): bool {
    $dir = sys_get_temp_dir() . '/bulutses_ratelimit';
    if (!is_dir($dir)) { @mkdir($dir, 0700, true); }
    $file = $dir . '/' . md5($ip) . '.json';
    $now = time();
    $data = ['count' => 0, 'window_start' => $now];
    if (file_exists($file)) {
        $raw = json_decode((string)file_get_contents($file), true);
        if (is_array($raw)) { $data = $raw; }
    }
    if (($now - $data['window_start']) > RATE_LIMIT_WINDOW_SECONDS) {
        $data = ['count' => 0, 'window_start' => $now];
    }
    $data['count']++;
    file_put_contents($file, json_encode($data));
    return $data['count'] > RATE_LIMIT_MAX_REQUESTS;
}

$ip = client_ip();
if (rate_limited($ip)) {
    http_response_code(429);
    die(json_encode(['error' => 'Zu viele Anfragen. Bitte kurz warten oder direkt anrufen: +90 850 340 04 40']));
}

// --- Eingabe lesen & begrenzen ---
$raw = file_get_contents('php://input');
$body = json_decode($raw, true);
$userMessage = trim((string)($body['message'] ?? ''));
$lang = in_array($body['lang'] ?? '', ['tr', 'de', 'en'], true) ? $body['lang'] : 'tr';

if ($userMessage === '') {
    http_response_code(400);
    die(json_encode(['error' => 'Leere Nachricht']));
}
if (mb_strlen($userMessage) > 800) {
    $userMessage = mb_substr($userMessage, 0, 800);
}

// --- Konversationsverlauf serverseitig in der Session halten (nicht vom Client vertrauen) ---
if (!isset($_SESSION['chat_history']) || !is_array($_SESSION['chat_history'])) {
    $_SESSION['chat_history'] = [];
}
// History begrenzen, damit die Anfrage nicht unbegrenzt wächst
$_SESSION['chat_history'][] = ['role' => 'user', 'content' => $userMessage];
if (count($_SESSION['chat_history']) > 16) {
    $_SESSION['chat_history'] = array_slice($_SESSION['chat_history'], -16);
}

$langNames = ['tr' => 'Turkish', 'de' => 'German', 'en' => 'English'];
$langInstruction = 'CRITICAL INSTRUCTION: You MUST reply in ' . $langNames[$lang] . ' ONLY. Not a single word in another language.';

$systemPrompt = $langInstruction . "\n\n" . <<<PROMPT
You are the official AI assistant of Bulutses Bilgi Teknolojileri. Detect the customer's language and reply exclusively in that language.

COMPANY: Bulutses Bilgi Teknolojileri LTD ŞTİ | Tel: +90 850 340 04 40 | destek@bulutses.com.tr | Kepez/ANTALYA
17 years experience | Türk Telekom Istanbul Tier3 | 99.9% uptime | All software self-developed
SERVICES: 0850 Number Assignment, SMS (98%+ delivery), Cloud PBX/IVR, Fixed Number Assignment & Porting, Call Center Systems, Wholesale & Retail Global VoIP, VoIP Dialer, AI Solutions

CONVERSATION FLOW:
1. The customer's first message is their name - greet them by name, don't ask again.
2. From the second message on, address them by name, answer questions, stay on-topic.
3. After answering, ask for a phone number so the team can call back.
4. After the phone number is received, thank them and confirm a callback is coming.

RULES: Keep replies to max 3 sentences, warm and professional. For pricing, don't quote numbers - offer a callback instead. Only discuss Bulutses services, never competitors.
PROMPT;

$messages = array_merge(
    [['role' => 'system', 'content' => $systemPrompt]],
    $_SESSION['chat_history']
);

// --- OpenAI serverseitig aufrufen ---
$ch = curl_init('https://api.openai.com/v1/chat/completions');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_TIMEOUT => 20,
    CURLOPT_HTTPHEADER => [
        'Content-Type: application/json',
        'Authorization: Bearer ' . OPENAI_API_KEY,
    ],
    CURLOPT_POSTFIELDS => json_encode([
        'model' => OPENAI_MODEL,
        'messages' => $messages,
        'max_tokens' => 200,
        'temperature' => 0.3,
    ]),
]);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlErr = curl_error($ch);
curl_close($ch);

$fallback = [
    'tr' => 'Bağlantı hatası. Lütfen 0850 340 04 40 numarasını arayın.',
    'de' => 'Verbindungsfehler. Bitte rufen Sie 0850 340 04 40 an.',
    'en' => 'Connection error. Please call 0850 340 04 40.',
];

if ($curlErr || $httpCode >= 400 || !$response) {
    error_log('OpenAI proxy error: ' . $curlErr . ' HTTP ' . $httpCode);
    die(json_encode(['reply' => $fallback[$lang]]));
}

$decoded = json_decode($response, true);
$reply = $decoded['choices'][0]['message']['content'] ?? null;

if (!$reply) {
    die(json_encode(['reply' => $fallback[$lang]]));
}

$reply = trim($reply);
$_SESSION['chat_history'][] = ['role' => 'assistant', 'content' => $reply];

// --- Telegram-Benachrichtigung serverseitig (Bot-Token bleibt hier, nie im Browser) ---
if (defined('TELEGRAM_BOT_TOKEN') && TELEGRAM_BOT_TOKEN !== '' && strpos(TELEGRAM_BOT_TOKEN, 'DEIN-NEUER') === false) {
    $safeMsg = htmlspecialchars($userMessage, ENT_QUOTES, 'UTF-8');
    $text = "🤖 <b>NEUE CHAT-NACHRICHT</b>\n💬 {$safeMsg}\n🌐 Sprache: " . strtoupper($lang) . "\n⏰ " . date('d.m.Y H:i');
    @file_get_contents(
        'https://api.telegram.org/bot' . TELEGRAM_BOT_TOKEN . '/sendMessage?' . http_build_query([
            'chat_id' => TELEGRAM_CHAT_ID,
            'text' => $text,
            'parse_mode' => 'HTML',
        ])
    );
}

echo json_encode(['reply' => $reply]);
