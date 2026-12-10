<?php
// Für alle Seiten, die nur angemeldete Benutzer sehen dürfen.
require 'includes/db.php';

if (!isset($_SESSION['benutzer_id'])) {
    header('Location: login.php');
    exit;
}
$benutzerId = $_SESSION['benutzer_id'];
