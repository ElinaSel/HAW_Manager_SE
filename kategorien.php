<?php
// Kategorien verwalten: anlegen, bearbeiten, löschen (CRUD)
require 'includes/login_pruefen.php';

$id = $_GET['id'] ?? 0;
$fehler = '';

// Speichern (INSERT oder UPDATE)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if ($id) {
        $abfrage = $db->prepare('UPDATE kategorien SET name = ? WHERE id = ? AND benutzer_id = ?');
        $abfrage->execute([$_POST['name'], $id, $benutzerId]);
    } else {
        $abfrage = $db->prepare('INSERT INTO kategorien (name, benutzer_id) VALUES (?, ?)');
        $abfrage->execute([$_POST['name'], $benutzerId]);
    }
    header('Location: kategorien.php');
    exit;
}

// Löschen (DELETE) - klappt nur, wenn keine Aufgabe die Kategorie verwendet
if (isset($_GET['loeschen'])) {
    try {
        $abfrage = $db->prepare('DELETE FROM kategorien WHERE id = ? AND benutzer_id = ?');
        $abfrage->execute([$_GET['loeschen'], $benutzerId]);
        header('Location: kategorien.php');
        exit;
    } catch (PDOException $ex) {
        $fehler = 'Diese Kategorie wird noch von Aufgaben verwendet.';
    }
}

// Beim Bearbeiten: Kategorie laden, sonst leere Kategorie
$kategorie = ['name' => ''];
if ($id) {
    $abfrage = $db->prepare('SELECT * FROM kategorien WHERE id = ? AND benutzer_id = ?');
    $abfrage->execute([$id, $benutzerId]);
    $kategorie = $abfrage->fetch();
}

// Alle Kategorien für die Liste
$abfrage = $db->prepare('SELECT * FROM kategorien WHERE benutzer_id = ? ORDER BY name');
$abfrage->execute([$benutzerId]);
$alleKategorien = $abfrage->fetchAll();

$titel = 'Meine Kategorien';
include 'includes/header.php';
?>
<h1>Meine Kategorien</h1>
<p>Hier kannst du deine Kategorien anlegen und bearbeiten.</p>
<?php if ($fehler): ?>
    <p class="alert alert-danger"><?= $fehler ?></p>
<?php endif; ?>

<div class="row g-4 align-items-start">
    <div class="col-12 col-lg-4">
        <section class="card">
            <h2>Kategorie <?= $id ? 'bearbeiten' : 'anlegen' ?></h2>
            <form method="post">
                <label class="form-label" for="name">Name</label>
                <input class="form-control" id="name" name="name" value="<?= e($kategorie['name']) ?>" maxlength="60" required>
                <button type="submit" class="btn btn-primary">Speichern</button>
                <?php if ($id): ?><a href="kategorien.php">Abbrechen</a><?php endif; ?>
            </form>
        </section>
    </div>
    <div class="col-12 col-lg-8">
        <section class="card">
            <h2>Deine Kategorien</h2>
            <?php foreach ($alleKategorien as $k): ?>
                <div class="eintrag">
                    <strong><?= e($k['name']) ?></strong>
                    <a href="kategorien.php?id=<?= $k['id'] ?>">Bearbeiten</a>
                    <a class="btn btn-gefahr btn-sm" href="kategorien.php?loeschen=<?= $k['id'] ?>" onclick="return confirm('Kategorie löschen?')">Löschen</a>
                </div>
            <?php endforeach; ?>
            <p class="klein">Kategorien mit Aufgaben können nicht gelöscht werden. Das gilt auch für Aufgaben im Papierkorb.</p>
        </section>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
