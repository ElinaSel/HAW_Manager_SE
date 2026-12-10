<?php
// Formular: neue Aufgabe anlegen (INSERT) oder bestehende bearbeiten (UPDATE).
require 'includes/login_pruefen.php';

$id = $_GET['id'] ?? 0;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $werte = [$_POST['titel'], $_POST['beschreibung'], $_POST['fach_id'],
              $_POST['kategorie_id'], $_POST['prioritaet_id'], $_POST['abgabedatum']];

    if ($id) {
        $abfrage = $db->prepare('UPDATE aufgaben SET titel = ?, beschreibung = ?, fach_id = ?, kategorie_id = ?,
                                 prioritaet_id = ?, abgabedatum = ? WHERE id = ? AND benutzer_id = ?');
        $werte[] = $id;
    } else {
        $abfrage = $db->prepare('INSERT INTO aufgaben (titel, beschreibung, fach_id, kategorie_id,
                                 prioritaet_id, abgabedatum, benutzer_id) VALUES (?, ?, ?, ?, ?, ?, ?)');
    }
    $werte[] = $benutzerId;
    $abfrage->execute($werte);

    $_SESSION['meldung'] = 'Die Aufgabe wurde gespeichert.';
    header('Location: aufgaben.php');
    exit;
}

// Leere Aufgabe für "Neu" (Priorität 2 = Normal, Datum = heute)
$aufgabe = ['titel' => '', 'beschreibung' => '', 'fach_id' => 0, 'kategorie_id' => 0,
            'prioritaet_id' => 2, 'abgabedatum' => date('Y-m-d')];

// Beim Bearbeiten: vorhandene Aufgabe laden
if ($id) {
    $abfrage = $db->prepare('SELECT * FROM aufgaben WHERE id = ? AND benutzer_id = ?');
    $abfrage->execute([$id, $benutzerId]);
    $aufgabe = $abfrage->fetch();
}

// Daten für die Dropdowns (Fremdschlüssel)
$abfrage = $db->prepare('SELECT * FROM faecher WHERE benutzer_id = ? ORDER BY name');
$abfrage->execute([$benutzerId]);
$faecher = $abfrage->fetchAll();

$abfrage = $db->prepare('SELECT * FROM kategorien WHERE benutzer_id = ? ORDER BY name');
$abfrage->execute([$benutzerId]);
$kategorien = $abfrage->fetchAll();

$prioritaeten = $db->query('SELECT * FROM prioritaeten ORDER BY rang')->fetchAll();

$titel = $id ? 'Aufgabe bearbeiten' : 'Neue Aufgabe';
include 'includes/header.php';
?>
<section class="card formular">
    <h1><?= $titel ?></h1>
    <p>Was musst du bis wann erledigen?</p>
    <form method="post">
        <label class="form-label" for="titel">Titel</label>
        <input class="form-control" id="titel" name="titel" value="<?= e($aufgabe['titel']) ?>" maxlength="120" required>

        <label class="form-label" for="fach_id">Fach</label>
        <select class="form-select" id="fach_id" name="fach_id" required>
            <option value="">Bitte auswählen</option>
            <?php foreach ($faecher as $fach): ?>
                <option value="<?= $fach['id'] ?>" <?= $fach['id'] == $aufgabe['fach_id'] ? 'selected' : '' ?>><?= e($fach['name']) ?></option>
            <?php endforeach; ?>
        </select>

        <label class="form-label" for="kategorie_id">Kategorie</label>
        <select class="form-select" id="kategorie_id" name="kategorie_id" required>
            <option value="">Bitte auswählen</option>
            <?php foreach ($kategorien as $kategorie): ?>
                <option value="<?= $kategorie['id'] ?>" <?= $kategorie['id'] == $aufgabe['kategorie_id'] ? 'selected' : '' ?>><?= e($kategorie['name']) ?></option>
            <?php endforeach; ?>
        </select>

        <label class="form-label" for="prioritaet_id">Priorität</label>
        <select class="form-select" id="prioritaet_id" name="prioritaet_id">
            <?php foreach ($prioritaeten as $prioritaet): ?>
                <option value="<?= $prioritaet['id'] ?>" <?= $prioritaet['id'] == $aufgabe['prioritaet_id'] ? 'selected' : '' ?>><?= e($prioritaet['name']) ?></option>
            <?php endforeach; ?>
        </select>

        <label class="form-label" for="abgabedatum">Abgabedatum</label>
        <input class="form-control" type="date" id="abgabedatum" name="abgabedatum" value="<?= $aufgabe['abgabedatum'] ?>" required>

        <label class="form-label" for="beschreibung">Beschreibung</label>
        <textarea class="form-control" id="beschreibung" name="beschreibung" rows="4"><?= e($aufgabe['beschreibung']) ?></textarea>

        <button type="submit" class="btn btn-primary">Speichern</button>
        <a href="aufgaben.php">Abbrechen</a>
    </form>
</section>
<?php include 'includes/footer.php'; ?>
