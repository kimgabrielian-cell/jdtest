# JuraDeck-Website

Statische Website mit Startseite, Kontakt, Impressum, Datenschutzerklärung und AGB.
Dieselben Dateien laufen als Vorschau auf GitHub Pages und später auf netcup.
Stand der Inhalte: Dezember 2026.

## Nicht in diesem Paket

Diese Dateien aus dem bisherigen Repository unverändert behalten:

- `.github/workflows/` (Deployment)
- `.htaccess`
- `favicon.svg`
- alle Bilder in `bilder/`, die unten nicht genannt sind

## Bilder in `bilder/`

Alle Screenshots als JPEG im Seitenverhältnis 540 x 1174 (1080 x 2348 geht auch).

Ersetzen (gleicher Dateiname, neuer Screenshot vom 09.12.2026):

| Datei | Screenshot |
|---|---|
| `menu-hell.jpg` | 22.54.38 (Hauptmenü hell, komplette Liste) |
| `menu-dunkel.jpg` | 22.54.48 (Hauptmenü dunkel, komplette Liste) |
| `karte.jpg` | 22.58.08 (Karte Schuldverhältnis, Rückseite) |
| `gesetz.jpg` | 22.58.12 (§ 241 BGB) |
| `kalender.jpg` | 23.00.03 (Lernkalender dunkel) |

Neu anlegen:

| Datei | Screenshot |
|---|---|
| `menu-lerntermine.jpg` | 22.54.00 (Hauptmenü mit aufgeklappten Lernterminen) |
| `karte-vorderseite.jpg` | 22.58.04 (Schuldverhältnis, Tippen zum Umdrehen) |
| `kartenliste.jpg` | 22.58.38 (0 von 236 gelesen) |
| `lernplan-einrichten.jpg` | 23.00.14 (Lernplan: Rechtsgebiet, Lernzeiten) |
| `lerneinheit.jpg` | 23.00.48 (Lerneinheit mit Aufgaben, Schnell planen) |

Unverändert: `lesemodus.jpg`, `lesemodus-hell.jpg`, `etappen.jpg`, `intensiv.jpg`,
`session.jpg`, `abschreiben.jpg`, `schema-sortieren.jpg`, `lexikon-schema.jpg`,
`lexikon.jpg`, `gesetze.jpg`, `klausuren.jpg`, `statistik.jpg`, `favoriten.jpg`.

PNG-Screenshot auf dem Mac umwandeln und verkleinern (Beispiel):

    sips -s format jpeg -s formatOptions 82 -Z 1174 "Screenshot.png" --out bilder/kalender.jpg

App-Icon aus dem Original (`Appicon.png`, 1024 x 1024):

    sips -Z 64 Appicon.png --out bilder/icon-64.png
    sips -Z 180 Appicon.png --out bilder/icon-180.png

## Vorschau auf GitHub Pages

1. Alle Dateien und Ordner in die oberste Ebene des Repositorys laden
   (auch `.nojekyll`, das auf manchen Systemen unsichtbar ist).
2. Die Seite ist danach unter `https://BENUTZERNAME.github.io/REPONAME/` erreichbar.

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

- Kartenzahlen und App-Store-Link: `index.html` ("Bald im App Store" steht an
  zwei Stellen, im Kopfbereich und am Seitenende)
- Empfänger und Absender des Formulars: oben in `kontakt-senden.php`
- Rechtstexte: `agb/` und `datenschutz/` entsprechen `AGB.md` und
  `Datenschutzerklaerung.md` der App. Die Datenschutzerklärung enthält zusätzlich
  die "Ergänzung für die Website". Bei Änderungen in der App nachziehen.
