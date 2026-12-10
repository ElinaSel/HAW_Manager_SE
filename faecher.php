<?php
// Fächer verwalten: anlegen, bearbeiten, löschen (CRUD)
require 'includes/login_pruefen.php';

$id = $_GET['id'] ?? 0;
$fehler = '';

// Speichern (INSERT oder UPDATE)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if ($id) {
        $abfrage = $db->prepare('UPDATE faecher SET name = ?, farbe = ? WHERE id = ? AND benutzer_id = ?');
        $abfrage->execute([$_POST['name'], $_POST['farbe'], $id, $benutzerId]);
    } else {
        $abfrage = $db->prepare('INSERT INTO faecher (name, farbe, benutzer_id) VALUES (?, ?, ?)');
        $abfrage->execute([$_POST['name'], $_POST['farbe'], $benutzerId]);
    }
    header('Location: faecher.php');
    exit;
}

// Löschen (DELETE) - klappt nur, wenn keine Aufgabe das Fach verwendet
if (isset($_GET['loeschen'])) {
    try {
        $abfrage = $db->prepare('DELETE FROM faecher WHERE id = ? AND benutzer_id = ?');
        $abfrage->execute([$_GET['loeschen'], $benutzerId]);
        header('Location: faecher.php');
        exit;
    } catch (PDOException $ex) {
        $fehler = 'Dieses Fach wird noch von Aufgaben verwendet.';
    }
}

// Beim Bearbeiten: Fach laden, sonst leeres Fach
$fach = ['name' => '', 'farbe' => '#6b7f62'];
if ($id) {
    $abfrage = $db->prepare('SELECT * FROM faecher WHERE id = ? AND benutzer_id = ?');
    $abfrage->execute([$id, $benutzerId]);
    $fach = $abfrage->fetch();
}

// Alle Fächer für die Liste
$abfrage = $db->prepare('SELECT * FROM faecher WHERE benutzer_id = ? ORDER BY name');
$abfrage->execute([$benutzerId]);
$alleFaecher = $abfrage->fetchAll();

$titel = 'Meine Fächer';
include 'includes/header.php';
?>
<h1>Meine Fächer</h1>
<p>Hier kannst du deine Fächer anlegen und bearbeiten.</p>
<?php if ($fehler): ?>
    <p class="alert alert-danger"><?= $fehler ?></p>
<?php endif; ?>

<div class="row g-4 align-items-start">
    <div class="col-12 col-lg-4">
        <section class="card">
            <h2>Fach <?= $id ? 'bearbeiten' : 'anlegen' ?></h2>
            <form method="post">
                <label class="form-label" for="name">Name</label>
                <input class="form-control" id="name" name="name" value="<?= e($fach['name']) ?>" maxlength="60" required>
                <label class="form-label" for="farbe">Farbe</label>
                <input class="form-control form-control-color" type="color" id="farbe" name="farbe" value="<?= e($fach['farbe']) ?>">
                <button type="submit" class="btn btn-primary">Speichern</button>
                <?php if ($id): ?><a href="faecher.php">Abbrechen</a><?php endif; ?>
            </form>
        </section>
    </div>
    <div class="col-12 col-lg-8">
        <section class="card">
            <h2>Deine Fächer</h2>
            <?php foreach ($alleFaecher as $f): ?>
                <div class="eintrag">
                    <span class="farbpunkt" style="background: <?= e($f['farbe']) ?>"></span>
                    <strong><?= e($f['name']) ?></strong>
                    <a href="faecher.php?id=<?= $f['id'] ?>">Bearbeiten</a>
                    <a class="btn btn-gefahr btn-sm" href="faecher.php?loeschen=<?= $f['id'] ?>" onclick="return confirm('Fach löschen?')">Löschen</a>
                </div>
            <?php endforeach; ?>
            <p class="klein">Fächer mit Aufgaben können nicht gelöscht werden. Das gilt auch für Aufgaben im Papierkorb.</p>
        </section>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
