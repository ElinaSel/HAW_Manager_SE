-- HAW-Manager Datenbank
-- In phpMyAdmin: Reiter "Importieren" -> diese Datei auswählen -> OK.
-- Achtung: Die Tabellen werden neu angelegt, alte Daten gehen verloren.

SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS haw_manager CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE haw_manager;

DROP TABLE IF EXISTS aufgaben;
DROP TABLE IF EXISTS prioritaeten;
DROP TABLE IF EXISTS kategorien;
DROP TABLE IF EXISTS faecher;
DROP TABLE IF EXISTS benutzer;

-- 1) Benutzer (für den Login)
CREATE TABLE benutzer (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(60) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    passwort VARCHAR(255) NOT NULL
);

-- 2) Fächer (jeder Benutzer hat eigene Fächer)
CREATE TABLE faecher (
    id INT AUTO_INCREMENT PRIMARY KEY,
    benutzer_id INT NOT NULL,
    name VARCHAR(60) NOT NULL,
    farbe VARCHAR(7) NOT NULL DEFAULT '#6b7f62',
    FOREIGN KEY (benutzer_id) REFERENCES benutzer(id) ON DELETE CASCADE
);

-- 3) Kategorien (z. B. Hausübung, Lernen, Projekt)
CREATE TABLE kategorien (
    id INT AUTO_INCREMENT PRIMARY KEY,
    benutzer_id INT NOT NULL,
    name VARCHAR(60) NOT NULL,
    FOREIGN KEY (benutzer_id) REFERENCES benutzer(id) ON DELETE CASCADE
);

-- 4) Prioritäten (für alle gleich)
CREATE TABLE prioritaeten (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(20) NOT NULL,
    rang INT NOT NULL
);

-- 5) Aufgaben (verbindet alle anderen Tabellen)
CREATE TABLE aufgaben (
    id INT AUTO_INCREMENT PRIMARY KEY,
    benutzer_id INT NOT NULL,
    fach_id INT NOT NULL,
    kategorie_id INT NOT NULL,
    prioritaet_id INT NOT NULL,
    titel VARCHAR(120) NOT NULL,
    beschreibung TEXT,
    abgabedatum DATE NOT NULL,
    erledigt TINYINT(1) NOT NULL DEFAULT 0,
    geloescht TINYINT(1) NOT NULL DEFAULT 0,
    FOREIGN KEY (benutzer_id) REFERENCES benutzer(id) ON DELETE CASCADE,
    FOREIGN KEY (fach_id) REFERENCES faecher(id),
    FOREIGN KEY (kategorie_id) REFERENCES kategorien(id),
    FOREIGN KEY (prioritaet_id) REFERENCES prioritaeten(id)
);

-- Startdaten
INSERT INTO prioritaeten (id, name, rang) VALUES
    (1, 'Niedrig', 1),
    (2, 'Normal', 2),
    (3, 'Hoch', 3);

-- Demo-Konto: demo@haw.at / Passwort: demo1234
INSERT INTO benutzer (id, name, email, passwort) VALUES
    (1, 'Demo', 'demo@haw.at', '$2y$10$PJLDBeoBiStoGuC3LCRz0OVW28uooc3Ep.SyH7qOGiALF15o2wNga');

INSERT INTO faecher (id, benutzer_id, name, farbe) VALUES
    (1, 1, 'Deutsch', '#b5654a'),
    (2, 1, 'Englisch', '#526bb5'),
    (3, 1, 'Mathematik', '#6b7f62'),
    (4, 1, 'Betriebswirtschaft', '#a4863a'),
    (5, 1, 'Programmieren', '#7a5a9e');

INSERT INTO kategorien (id, benutzer_id, name) VALUES
    (1, 1, 'Hausübung'),
    (2, 1, 'Lernen'),
    (3, 1, 'Projekt');

-- Die Demo-Aufgaben liegen immer rund um das heutige Datum.
INSERT INTO aufgaben (benutzer_id, fach_id, kategorie_id, prioritaet_id, titel, beschreibung, abgabedatum, erledigt) VALUES
    (1, 1, 1, 2, 'Erörterung schreiben', 'Thema: Social Media, 2 Seiten', CURDATE(), 0),
    (1, 2, 2, 1, 'Vokabeln Unit 5', 'Seite 42 bis 45', CURDATE() + INTERVAL 1 DAY, 0),
    (1, 3, 1, 3, 'Übungsblatt Integrale', 'Beispiele 1 bis 8', CURDATE() - INTERVAL 1 DAY, 0),
    (1, 5, 3, 3, 'Referenzprojekt abgeben', 'GitHub, README, ER-Diagramm', CURDATE() + INTERVAL 2 DAY, 0),
    (1, 4, 2, 2, 'Bilanz lernen', '', CURDATE() - INTERVAL 2 DAY, 1);
