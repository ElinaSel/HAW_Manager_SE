<?php
// Verschiebt eine Aufgabe in den Papierkorb (geloescht = 1).
require 'includes/login_pruefen.php';

$abfrage = $db->prepare('UPDATE aufgaben SET geloescht = 1 WHERE id = ? AND benutzer_id = ?');
$abfrage->execute([$_GET['id'], $benutzerId]);

$_SESSION['meldung'] = 'Die Aufgabe wurde in den Papierkorb verschoben.';
header('Location: papierkorb.php');
