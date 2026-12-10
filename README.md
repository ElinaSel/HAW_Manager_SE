# HAW-Manager – Mein Hausaufgabenplaner

Referenzprojekt 5ek · SWP1 · WS 2026/27 · Elina & Sofia

Der HAW-Manager ist eine Website, mit der Schüler/innen ihre Hausaufgaben verwalten:
Aufgaben anlegen, im **Wochenplan** ansehen, **suchen und filtern**, als erledigt markieren,
löschen (Papierkorb) und wiederherstellen.

![Wochenplan](dokumente/screenshots/02_Wochenplan_funktional.png)

## Technik

- PHP (PDO mit Prepared Statements)
- MySQL / MariaDB (phpMyAdmin)
- Bootstrap 5 (lokal in `css/bootstrap.min.css`) mit eigenen Farben und Komponenten in `css/style.css`
- Passwörter werden mit `password_hash()` gespeichert

## Installation (XAMPP)

1. Ordner nach `C:\xampp\htdocs\HAW_Manager_xy` kopieren.
2. Im XAMPP Control Panel **Apache** und **MySQL** starten.
3. phpMyAdmin öffnen (`http://localhost/phpmyadmin`) → **Importieren** → `datenbank/haw_manager.sql` auswählen → **OK**.
4. Im Browser öffnen: `http://localhost/HAW_Manager_xy/`
5. Anmelden mit dem Demo-Konto **demo@haw.at** / **demo1234** oder selbst registrieren.

Die Zugangsdaten zur Datenbank stehen in `includes/db.php` (Standard: Benutzer `root`, kein Passwort).

## Anforderungen – wo findet man was?

| Anforderung | Umsetzung |
|-------------|-----------|
| Nutzen-Definition mit überprüfbaren Zielen | [dokumente/1_Nutzen.md](dokumente/1_Nutzen.md) |
| UML Use-Case-Diagramm (funktionale Pages hellgrün) | [dokumente/2_Use-Case-Diagramm.png](dokumente/2_Use-Case-Diagramm.png) |
| ER-Diagramm, Datenbank mit 5 Tabellen | [dokumente/3_ER-Diagramm.png](dokumente/3_ER-Diagramm.png), [datenbank/haw_manager.sql](datenbank/haw_manager.sql) |
| Bootstrap mit eigenen Farben/Komponenten | `css/style.css` (eigene Farben, `.btn-primary` in Grün, neue `.btn-gefahr`, eigene Karten) |
| **SELECT** | alle Listen, z. B. `aufgaben.php`, `index.php` |
| **INSERT** | `aufgabe.php` (neue Aufgabe), `faecher.php`, `kategorien.php`, `regist.php` |
| **UPDATE** | `aufgabe.php?id=…` (bearbeiten), `erledigt.php`, `loeschen.php`, `papierkorb.php` |
| **DELETE** | `papierkorb.php` (endgültig löschen), `faecher.php`, `kategorien.php` |
| Fremdschlüssel im Dropdown | `aufgabe.php`: Fach, Kategorie und Priorität werden als Dropdown aus der Datenbank geladen |
| Login mit Authentifizierung | `login.php`, `regist.php`, `logout.php`, Schutz aller Seiten in `includes/login_pruefen.php` |
| Funktionale Page 1 | **Wochenplan** `index.php` – JOIN über 4 Tabellen, Aufgaben nach Wochentagen, Wochen blättern, Fortschritt „x von y erledigt“ |
| Funktionale Page 2 | **Aufgaben** `aufgaben.php` – JOIN über 4 Tabellen, Suche + Filter nach Fach und Status |
| Mehrere Tabellen gleichzeitig befüllen | `regist.php` legt Benutzer **und** Start-Fächer **und** Start-Kategorien an |

## Datenbank (5 Tabellen)

| Tabelle | Inhalt | Fremdschlüssel |
|---------|--------|----------------|
| `benutzer` | Name, E-Mail, Passwort-Hash | – |
| `faecher` | Fächer mit Farbe | `benutzer_id` → benutzer |
| `kategorien` | z. B. Hausübung, Lernen, Projekt | `benutzer_id` → benutzer |
| `prioritaeten` | Niedrig, Normal, Hoch | – |
| `aufgaben` | Titel, Beschreibung, Abgabedatum, erledigt, gelöscht | `benutzer_id`, `fach_id`, `kategorie_id`, `prioritaet_id` |

![ER-Diagramm](dokumente/3_ER-Diagramm.png)

## Dateien

```
index.php           Wochenplan (funktionale Page 1)
aufgaben.php        Alle Aufgaben mit Suche/Filter (funktionale Page 2)
aufgabe.php         Formular: Aufgabe anlegen / bearbeiten
erledigt.php        Aufgabe erledigt / offen setzen
loeschen.php        Aufgabe in den Papierkorb legen
papierkorb.php      Wiederherstellen oder endgültig löschen
archiv.php          Erledigte Aufgaben
faecher.php         Fächer verwalten
kategorien.php      Kategorien verwalten
login.php, regist.php, logout.php
includes/           db.php, login_pruefen.php, header.php, footer.php, aufgabe_karte.php
css/                bootstrap.min.css, style.css
datenbank/          haw_manager.sql (Datenbank-Export)
dokumente/          Nutzen, Use-Case, ER-Diagramm, Screenshots
```

## Screenshots

| Login | Aufgaben (funktional) |
|-------|------------------------|
| ![](dokumente/screenshots/01_Login.png) | ![](dokumente/screenshots/03_Aufgaben_funktional.png) |
| **Aufgabe bearbeiten** | **Papierkorb** |
| ![](dokumente/screenshots/04_Aufgabe_bearbeiten.png) | ![](dokumente/screenshots/06_Papierkorb.png) |
