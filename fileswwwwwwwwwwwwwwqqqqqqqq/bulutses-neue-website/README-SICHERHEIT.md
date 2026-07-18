# Setup-Anleitung: Bulutses Website (neu & abgesichert)

## 1. Dateistruktur

```
/home/DEINUSER/config.php                  <-- NICHT im Webroot! (Secrets)
/home/DEINUSER/public_html/index.php
/home/DEINUSER/public_html/.htaccess
/home/DEINUSER/public_html/api/chat.php
/home/DEINUSER/public_html/api/contact.php
```

Aus dem Zip/den Dateien, die ich dir gebe:
- `secure-config-outside-webroot/config.php` → hochladen nach `/home/DEINUSER/config.php` (also **eine Ebene über** `public_html`, NICHT hinein)
- `index.php`, `.htaccess`, `api/`, `assets/` → alles nach `/home/DEINUSER/public_html/`

`assets/logo-nav.png` und `assets/logo.png` sind dein Logo, freigestellt (transparenter Hintergrund) und zugeschnitten. Ohne diesen Ordner fehlt das Logo in Navigation und Footer.

In CWP: File Manager öffnen, im Home-Verzeichnis (nicht in public_html) die `config.php` ablegen. Falls dein Hosting keinen Zugriff oberhalb von `public_html` erlaubt, alternativ einen Unterordner mit eigenem `.htaccess`-Sperrblock verwenden (der mitgelieferte `.htaccess` blockt `config.php` zusätzlich zur Sicherheit, aber "außerhalb des Webroots" ist immer die bessere Lösung).

## 2. Vor dem Live-Gang: Keys erneuern

Deine alten Keys standen im Frontend-Code offen sichtbar und gelten als kompromittiert:

1. **OpenAI**: platform.openai.com → API Keys → alten Key löschen/widerrufen → neuen erzeugen
2. **Telegram**: Chat mit `@BotFather` → `/revoke` bzw. `/token` für neuen Bot-Token

Beide neuen Werte in `config.php` eintragen. Zusätzlich `ALLOWED_ORIGIN` auf deine echte Domain setzen.

## 3. Dateiberechtigungen (per CWP File Manager oder SSH)

```
config.php           640  (nur Owner + Gruppe lesbar, kein "world")
*.php                644
Ordner                755
```
Niemals `777` verwenden.

## 4. Malware-Bereinigung — vor dem Hochladen der neuen Dateien

Falls noch nicht geschehen (siehe vorheriger Chat-Verlauf):
- Alle Passwörter (CWP, FTP, MySQL, SSH) ändern
- Server nach `akam60800` und ähnlichem Schadcode durchsuchen und alte, befallene Dateien vollständig löschen — nicht nur überschreiben
- Cronjobs in CWP prüfen und unbekannte Einträge entfernen
- Unbekannte FTP-/CWP-/DB-Nutzer entfernen

Am saubersten: kompletten `public_html`-Inhalt löschen und ausschließlich mit den neuen, geprüften Dateien neu befüllen.

## 5. Nach dem Upload

- SSL/HTTPS in CWP aktivieren (Let's Encrypt ist meist kostenlos integriert) — die `.htaccess` erzwingt HTTPS, das SSL-Zertifikat muss aber vorher aktiv sein, sonst gibt's eine Redirect-Schleife
- CSF/Firewall und, falls verfügbar, ModSecurity in CWP aktivieren
- 2FA fürs CWP-Login aktivieren
- Automatische Backups in CWP einrichten (falls noch nicht vorhanden)
- Seite testen: Chat-Widget, Kontaktformular, Sprachumschaltung (TR/DE/EN), mobile Ansicht

## 6. Laufender Schutz (empfohlen, wiederkehrend)

- PHP-Version aktuell halten (CWP → PHP Version Selector)
- Regelmäßig (z. B. monatlich) `grep -rl "eval(base64_decode" public_html/` laufen lassen, um erneuten Befall früh zu erkennen
- Rate-Limit-Werte in `config.php` bei Bedarf anpassen, falls z. B. viele legitime Anfragen geblockt werden
- OpenAI-Nutzung im OpenAI-Dashboard im Auge behalten (ungewöhnliche Kostenspitzen = möglicher Missbrauch trotz Absicherung)

## 7. Was sich technisch geändert hat (kurz)

- Der OpenAI-Key und das Telegram-Bot-Token liegen jetzt ausschließlich in `config.php` außerhalb des Webroots — der Browser sieht sie nie
- Chat und Kontaktformular laufen über eigene Endpunkte (`api/chat.php`, `api/contact.php`), die serverseitig validieren, ratenlimitieren und erst dann an OpenAI/Telegram weiterreichen
- Ein Honeypot-Feld im Kontaktformular fängt einfache Bots ab
- Security-Header (CSP, X-Frame-Options etc.) und HTTPS-Zwang sind über `.htaccess` aktiv
- Design ist komplett neu (Signal/Voice-Ästhetik statt generischem Corporate-Blau), Inhalte/Struktur inhaltlich gleich geblieben (Leistungen, Kontakt, KI-Chat, Mehrsprachigkeit TR/DE/EN)
