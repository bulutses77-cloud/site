<?php
/**
 * ============================================================================
 * WICHTIG - DIESE DATEI GEHÖRT NICHT IN public_html !!
 * ============================================================================
 *
 * Lege diese Datei EINE EBENE ÜBER deinem Webroot ab, z.B.:
 *
 *   /home/DEINUSER/config.php          <-- HIER (nicht öffentlich erreichbar)
 *   /home/DEINUSER/public_html/        <-- Webroot (öffentlich erreichbar)
 *   /home/DEINUSER/public_html/index.php
 *   /home/DEINUSER/public_html/api/chat.php
 *
 * In CentOS Web Panel siehst du den Pfad zu deinem Home-Verzeichnis z.B. unter
 * "File Manager" -> ganz oben in der Pfadleiste, oder unter "User Accounts".
 *
 * index.php und die api/*.php Dateien laden diese Datei über einen relativen
 * Pfad ("../config.php"), NICHT über eine URL. Ein Website-Besucher kann diese
 * Datei also niemals direkt im Browser aufrufen oder sehen - selbst wenn er
 * die Datei "erraten" würde, würde der Webserver sie gar nicht ausliefern,
 * weil sie außerhalb des Webroots liegt.
 *
 * ============================================================================
 * WICHTIG: Trage hier NEUE Keys ein, nicht die alten!
 * ============================================================================
 * Deine alte OpenAI-Key und dein Telegram-Bot-Token standen offen im
 * Frontend-Code deiner gehackten Seite - jeder Besucher konnte sie im
 * Quelltext auslesen. Sie gelten als kompromittiert. Bitte VOR dem Live-Gang:
 *
 *   1. OpenAI-Key widerrufen (platform.openai.com -> API keys -> Revoke)
 *      und einen NEUEN Key erzeugen, den du unten einträgst.
 *   2. Telegram-Bot-Token neu erzeugen: im Chat mit @BotFather den Befehl
 *      /revoke ausführen (oder /token für einen neuen Token), neuen Token
 *      unten eintragen.
 *
 * Wenn du diese Datei mit den ALTEN Keys befüllst, ist die neue Seite ab
 * Tag 1 genauso angreifbar wie die alte.
 * ============================================================================
 */

// --- OpenAI ---
define('OPENAI_API_KEY', 'DEIN-NEUER-OPENAI-KEY-HIER');
define('OPENAI_MODEL', 'gpt-4o-mini');

// --- Telegram ---
define('TELEGRAM_BOT_TOKEN', 'DEIN-NEUER-TELEGRAM-BOT-TOKEN-HIER');
define('TELEGRAM_CHAT_ID', 'DEINE-TELEGRAM-CHAT-ID-HIER');

// --- Allgemein ---
// Trage hier die exakte(n) Domain(s) ein, von denen aus dein Frontend die
// api/*.php Endpunkte aufrufen darf (verhindert, dass fremde Seiten deine
// KI/Telegram-Endpunkte für sich missbrauchen und dir die Kosten verursachen).
define('ALLOWED_ORIGIN', 'https://www.deine-domain.de');

// Einfaches Rate-Limiting: max. Anfragen pro IP pro Zeitfenster (Sekunden).
// Schützt davor, dass ein einzelner Besucher (oder Bot) deinen OpenAI-Kontingent
// leerräumt.
define('RATE_LIMIT_MAX_REQUESTS', 12);
define('RATE_LIMIT_WINDOW_SECONDS', 300); // 5 Minuten
