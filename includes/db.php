<?php
// Wird von JEDER Seite eingebunden: Session starten und mit der Datenbank verbinden.
session_start();

// Bei XAMPP ist der Benutzer "root" und das Passwort leer.
$db = new PDO('mysql:host=localhost;dbname=db_haw_manager;charset=utf8mb4', 'root', '');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

// Text sicher im HTML ausgeben (schützt vor eingeschleustem HTML/JavaScript).
function e($text)
{
    return htmlspecialchars($text ?? '');
}
