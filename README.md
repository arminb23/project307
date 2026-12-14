# Player Scouting Report – Datenfluss

Das Formular speichert einen Scouting-Bericht lokal über den vollständigen Datenfluss:

`Formular → js/scripts.js → POST/FormData → anfrage.php → db.php/PDO → scouting.db → JSON-Rückmeldung`

## Voraussetzungen

- PHP CLI mit PDO und der Erweiterung `pdo_sqlite`
- SQLite CLI (`sqlite3`)

## Datenbank einrichten

Im Ordner `formular` einmalig ausführen:

```sh
sqlite3 scouting.db < schema.sql
```

Die Datenbankdatei ist lokal und wird nicht versioniert. Nach einem frischen Klon muss sie erneut aus dem Schema erstellt werden.

## PHP-Server starten

Im Ordner `formular`:

```sh
php -S localhost:8000
```

Danach `http://localhost:8000` im Browser öffnen. Die HTML-Datei nicht direkt per Doppelklick öffnen, da PHP sonst nicht ausgeführt wird.

## Gespeicherte Berichte ansehen

```sh
sqlite3 scouting.db "SELECT id, first_name, last_name, age, position, created_at FROM players ORDER BY id DESC LIMIT 10;"
```

`schema.sql` enthält die Feldgrenzen für Alter (5–99) und Fähigkeiten (1–99). `anfrage.php` prüft alle übermittelten Werte zusätzlich serverseitig; nur gültige Berichte werden gespeichert.