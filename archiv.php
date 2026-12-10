<?php
// Archiv: nur erledigte Aufgaben
require 'includes/login_pruefen.php';

$suche = $_GET['suche'] ?? '';

$abfrage = $db->prepare('
    SELECT a.*, f.name AS fach, f.farbe, k.name AS kategorie, p.name AS prioritaet
    FROM aufgaben a
    JOIN faecher f ON a.fach_id = f.id
    JOIN kategorien k ON a.kategorie_id = k.id
    JOIN prioritaeten p ON a.prioritaet_id = p.id
    WHERE a.benutzer_id = ? AND a.geloescht = 0 AND a.erledigt = 1 AND a.titel LIKE ?
    ORDER BY a.abgabedatum DESC');
$abfrage->execute([$benutzerId, "%$suche%"]);
$aufgaben = $abfrage->fetchAll();

$details = true;
$titel = 'Archiv';
include 'includes/header.php';
?>
<h1>Archiv</h1>
<p>Hier findest du deine erledigten Aufgaben.</p>

<form method="get" class="card filter">
    <div>
        <label class="form-label" for="suche">Suche</label>
        <input class="form-control" id="suche" name="suche" value="<?= e($suche) ?>" placeholder="Titel">
    </div>
    <button type="submit" class="btn btn-primary">Suchen</button>
    <a href="archiv.php">Zurücksetzen</a>
</form>

<p><?= count($aufgaben) ?> Aufgaben gefunden</p>
<div class="row g-4">
    <?php foreach ($aufgaben as $aufgabe): ?>
        <div class="col-12 col-md-6 col-lg-4">
            <?php include 'includes/aufgabe_karte.php'; ?>
        </div>
    <?php endforeach; ?>
</div>
<?php if (!$aufgaben): ?>
    <p class="card">Keine Aufgaben gefunden.</p>
<?php endif; ?>
<?php include 'includes/footer.php'; ?>
