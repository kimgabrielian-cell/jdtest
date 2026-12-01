# JuraDeck-Website

Statische Website mit Startseite, Kontakt, Impressum, Datenschutzerklärung und AGB.
Dieselben Dateien laufen als Vorschau auf GitHub Pages und später auf netcup.

## Vorschau auf GitHub Pages

1. Alle Dateien und Ordner in die oberste Ebene eines Repositorys laden
   (auch `.nojekyll` und `.htaccess`, die auf manchen Systemen unsichtbar sind,
   und den Ordner `bilder`).
2. Settings > Pages > Source: "Deploy from a branch", Branch `main`, Ordner `/ (root)`.
3. Die Seite ist danach unter `https://BENUTZERNAME.github.io/REPONAME/` erreichbar.

Einschränkungen der Vorschau:

- Das Kontaktformular versendet nichts, weil GitHub Pages kein PHP ausführt.
- `.htaccess` wird ignoriert (keine Sicherheits-Header).
- Die 404-Seite ist nur ohne Unterordner in der Adresse richtig formatiert.
- Die Datenschutzerklärung nennt netcup als Hoster. Das stimmt erst nach dem Umzug.

## Live auf netcup (Standort Nürnberg)

1. Alle Dateien in das Web-Verzeichnis der Domain laden (in der Regel `httpdocs`).
2. Im Webhosting Control Panel die Adressen `support@juradeck.de` (Empfänger)
   und `kontakt@juradeck.de` (Absender des Formulars) anlegen.
3. Unter SSL/TLS-Zertifikate Let's Encrypt installieren und danach
   "Von HTTP auf HTTPS umleiten" einschalten.
4. PHP muss für die Domain aktiv sein (PHP 7.4 oder neuer).
5. Formular unter `/kontakt/` absenden und prüfen, ob die Mail ankommt.

Kommt keine Mail an, im Control Panel unter PHP-Einstellungen bei den
zusätzlichen Direktiven eintragen:

    sendmail_path="/usr/sbin/sendmail -t -i -f kontakt@juradeck.de"

## Anpassen

- Screenshots: Dateien in `bilder/` durch neue mit gleichem Namen ersetzen
  (540 x 1174 Pixel, JPEG). Alle Bilder sind dunkel, außer `menu-hell.jpg`
  (Kopfbereich bei heller Systemeinstellung) und `lesemodus-hell.jpg`
  (Abschnitt "Hell oder dunkel").
- App-Icon: `bilder/icon-64.png` und `bilder/icon-180.png` sind aus einem
  Screenshot ausgeschnitten. Besser durch Exporte des Original-Icons ersetzen.
- Kartenzahlen und App-Store-Link: `index.html`
- Empfänger und Absender des Formulars: oben in `kontakt-senden.php`
- Rechtstexte: `impressum/`, `datenschutz/`, `agb/`
