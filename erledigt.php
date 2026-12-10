<?php
// Setzt eine Aufgabe auf "erledigt" oder "offen" (UPDATE).
require 'includes/login_pruefen.php';

$erledigt = isset($_POST['erledigt']) ? 1 : 0;

$abfrage = $db->prepare('UPDATE aufgaben SET erledigt = ? WHERE id = ? AND benutzer_id = ?');
$abfrage->execute([$erledigt, $_POST['id'], $benutzerId]);

// Zurück zu der Seite, von der man gekommen ist
header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? 'index.php'));
