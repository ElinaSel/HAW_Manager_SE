<?php
// FUNKTIONALE PAGE 2: Alle Aufgaben mit Suche und Filter
require 'includes/login_pruefen.php';

$suche = $_GET['suche'] ?? '';
$fachId = $_GET['fach'] ?? '';
$status = $_GET['status'] ?? '';

// Grund-Abfrage mit JOIN über 4 Tabellen
$sql = 'SELECT a.*, f.name AS fach, f.farbe, k.name AS kategorie, p.name AS prioritaet
        FROM aufgaben a
        JOIN faecher f ON a.fach_id = f.id
        JOIN kategorien k ON a.kategorie_id = k.id
        JOIN prioritaeten p ON a.prioritaet_id = p.id
        WHERE a.benutzer_id = ? AND a.geloescht = 0';
$werte = [$benutzerId];

// Filter nur anhängen, wenn etwas ausgewählt wurde
if ($suche != '') {
    $sql .= ' AND (a.titel LIKE ? OR a.beschreibung LIKE ?)';
    $werte[] = "%$suche%";
    $werte[] = "%$suche%";
}
if ($fachId != '') {
    $sql .= ' AND a.fach_id = ?';
    $werte[] = $fachId;
}
if ($status == 'offen') {
    $sql .= ' AND a.erledigt = 0';
}
if ($status == 'erledigt') {
    $sql .= ' AND a.erledigt = 1';
}
$sql .= ' ORDER BY a.abgabedatum, p.rang DESC';

$abfrage = $db->prepare($sql);
$abfrage->execute($werte);
$aufgaben = $abfrage->fetchAll();

// Fächer für das Filter-Dropdown
$abfrage = $db->prepare('SELECT * FROM faecher WHERE benutzer_id = ? ORDER BY name');
$abfrage->execute([$benutzerId]);
$faecher = $abfrage->fetchAll();

$details = true;
$titel = 'Meine Aufgaben';
include 'includes/header.php';
?>
<h1>Meine Aufgaben</h1>
<p>Alle Hausaufgaben auf einen Blick.</p>
<p><a class="btn btn-primary" href="aufgabe.php">+ Neue Aufgabe</a></p>

<form method="get" class="card filter">
    <div>
        <label class="form-label" for="suche">Suche</label>
        <input class="form-control" id="suche" name="suche" value="<?= e($suche) ?>" placeholder="Titel oder Beschreibung">
    </div>
    <div>
        <label class="form-label" for="fach">Fach</label>
        <select class="form-select" id="fach" name="fach">
            <option value="">Alle Fächer</option>
            <?php foreach ($faecher as $fach): ?>
                <option value="<?= $fach['id'] ?>" <?= $fach['id'] == $fachId ? 'selected' : '' ?>><?= e($fach['name']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div>
        <label class="form-label" for="status">Status</label>
        <select class="form-select" id="status" name="status">
            <option value="">Alle</option>
            <option value="offen" <?= $status == 'offen' ? 'selected' : '' ?>>Offen</option>
            <option value="erledigt" <?= $status == 'erledigt' ? 'selected' : '' ?>>Erledigt</option>
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Filtern</button>
    <a href="aufgaben.php">Zurücksetzen</a>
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
