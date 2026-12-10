<?php
// FUNKTIONALE PAGE 1: Wochenplan (Montag bis Sonntag)
require 'includes/login_pruefen.php';

// Welche Woche? Ohne Angabe: diese Woche
$datum = $_GET['woche'] ?? date('Y-m-d');
$montag = date('Y-m-d', strtotime('monday this week', strtotime($datum)));
$sonntag = date('Y-m-d', strtotime($montag . ' +6 days'));

// JOIN über 4 Tabellen: Aufgabe + Fach + Kategorie + Priorität
$abfrage = $db->prepare('
    SELECT a.*, f.name AS fach, f.farbe, k.name AS kategorie, p.name AS prioritaet
    FROM aufgaben a
    JOIN faecher f ON a.fach_id = f.id
    JOIN kategorien k ON a.kategorie_id = k.id
    JOIN prioritaeten p ON a.prioritaet_id = p.id
    WHERE a.benutzer_id = ? AND a.geloescht = 0 AND a.abgabedatum BETWEEN ? AND ?
    ORDER BY a.erledigt, p.rang DESC, a.titel');
$abfrage->execute([$benutzerId, $montag, $sonntag]);
$aufgaben = $abfrage->fetchAll();

// Wie viele sind schon erledigt?
$anzahlErledigt = 0;
foreach ($aufgaben as $aufgabe) {
    if ($aufgabe['erledigt']) {
        $anzahlErledigt++;
    }
}

$wochentage = ['Montag', 'Dienstag', 'Mittwoch', 'Donnerstag', 'Freitag', 'Samstag', 'Sonntag'];
$details = false; // Karten im Wochenplan kürzer anzeigen
$titel = 'Wochenplan';
include 'includes/header.php';
?>
<h1>Mein Wochenplan</h1>
<p>Hallo <?= e($_SESSION['name']) ?>! Das steht diese Woche an.</p>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <a class="btn btn-primary" href="aufgabe.php">+ Neue Aufgabe</a>
    <p class="m-0"><?= $anzahlErledigt ?> von <?= count($aufgaben) ?> Aufgaben erledigt</p>
</div>

<div class="card wochenwahl">
    <a href="index.php?woche=<?= date('Y-m-d', strtotime($montag . ' -7 days')) ?>">← Vorige Woche</a>
    <strong><?= date('d.m.Y', strtotime($montag)) ?> – <?= date('d.m.Y', strtotime($sonntag)) ?></strong>
    <a href="index.php?woche=<?= date('Y-m-d', strtotime($montag . ' +7 days')) ?>">Nächste Woche →</a>
</div>
<p><a href="index.php">Diese Woche</a> · <a href="aufgaben.php">Alle Aufgaben suchen und filtern</a></p>

<div class="row g-4">
    <?php for ($i = 0; $i < 7; $i++): ?>
        <?php $tag = date('Y-m-d', strtotime($montag . " +$i days")); ?>
        <div class="col-12 col-md-6 col-lg-4">
            <section class="tag <?= $tag == date('Y-m-d') ? 'heute' : '' ?>">
                <h2><?= $wochentage[$i] ?> <span><?= date('d.m.', strtotime($tag)) ?></span></h2>
                <?php $leer = true; ?>
                <?php foreach ($aufgaben as $aufgabe): ?>
                    <?php if ($aufgabe['abgabedatum'] == $tag): ?>
                        <?php $leer = false; ?>
                        <?php include 'includes/aufgabe_karte.php'; ?>
                    <?php endif; ?>
                <?php endforeach; ?>
                <?php if ($leer): ?>
                    <p class="leer">Keine Aufgaben</p>
                <?php endif; ?>
            </section>
        </div>
    <?php endfor; ?>
</div>
<?php include 'includes/footer.php'; ?>
