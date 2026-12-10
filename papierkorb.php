<?php
// Papierkorb: gelöschte Aufgaben wiederherstellen oder endgültig löschen
require 'includes/login_pruefen.php';

// Wiederherstellen (UPDATE)
if (isset($_GET['wiederherstellen'])) {
    $abfrage = $db->prepare('UPDATE aufgaben SET geloescht = 0 WHERE id = ? AND benutzer_id = ?');
    $abfrage->execute([$_GET['wiederherstellen'], $benutzerId]);
    $_SESSION['meldung'] = 'Die Aufgabe wurde wiederhergestellt.';
    header('Location: papierkorb.php');
    exit;
}

// Endgültig löschen (DELETE)
if (isset($_GET['loeschen'])) {
    $abfrage = $db->prepare('DELETE FROM aufgaben WHERE id = ? AND benutzer_id = ?');
    $abfrage->execute([$_GET['loeschen'], $benutzerId]);
    $_SESSION['meldung'] = 'Die Aufgabe wurde endgültig gelöscht.';
    header('Location: papierkorb.php');
    exit;
}

$abfrage = $db->prepare('
    SELECT a.*, f.name AS fach, f.farbe, k.name AS kategorie, p.name AS prioritaet
    FROM aufgaben a
    JOIN faecher f ON a.fach_id = f.id
    JOIN kategorien k ON a.kategorie_id = k.id
    JOIN prioritaeten p ON a.prioritaet_id = p.id
    WHERE a.benutzer_id = ? AND a.geloescht = 1
    ORDER BY a.abgabedatum');
$abfrage->execute([$benutzerId]);
$aufgaben = $abfrage->fetchAll();

$titel = 'Papierkorb';
include 'includes/header.php';
?>
<h1>Papierkorb</h1>
<p>Hier findest du deine gelöschten Aufgaben. Du kannst sie wiederherstellen.</p>
<p><?= count($aufgaben) ?> gelöschte Aufgaben</p>

<div class="row g-4">
    <?php foreach ($aufgaben as $aufgabe): ?>
        <div class="col-12 col-md-6 col-lg-4">
            <article class="card aufgabe" style="border-left-color: <?= e($aufgabe['farbe']) ?>">
                <span class="fach"><?= e($aufgabe['fach']) ?></span>
                <h3><?= e($aufgabe['titel']) ?></h3>
                <p class="notiz"><?= e($aufgabe['beschreibung']) ?></p>
                <p class="klein"><?= e($aufgabe['kategorie']) ?> · <?= e($aufgabe['prioritaet']) ?></p>
                <p>Abgabe: <?= date('d.m.Y', strtotime($aufgabe['abgabedatum'])) ?></p>
                <p class="status"><?= $aufgabe['erledigt'] ? 'Erledigt' : 'Offen' ?></p>
                <div class="links">
                    <a class="btn btn-primary btn-sm" href="papierkorb.php?wiederherstellen=<?= $aufgabe['id'] ?>">Wiederherstellen</a>
                    <a class="btn btn-gefahr btn-sm" href="papierkorb.php?loeschen=<?= $aufgabe['id'] ?>" onclick="return confirm('Endgültig löschen?')">Endgültig löschen</a>
                </div>
            </article>
        </div>
    <?php endforeach; ?>
</div>
<?php if (!$aufgaben): ?>
    <p class="card">Dein Papierkorb ist leer.</p>
<?php endif; ?>
<?php include 'includes/footer.php'; ?>
