<?php
require 'includes/db.php';
$fehler = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);

    // Gibt es die E-Mail schon?
    $abfrage = $db->prepare('SELECT id FROM benutzer WHERE email = ?');
    $abfrage->execute([$email]);

    if ($_POST['passwort'] != $_POST['wiederholung']) {
        $fehler = 'Die Passwörter stimmen nicht überein.';
    } elseif ($abfrage->fetch()) {
        $fehler = 'Diese E-Mail-Adresse ist bereits registriert.';
    } else {
        // 1) Benutzer speichern (Passwort nur als Hash!)
        $abfrage = $db->prepare('INSERT INTO benutzer (name, email, passwort) VALUES (?, ?, ?)');
        $abfrage->execute([$name, $email, password_hash($_POST['passwort'], PASSWORD_DEFAULT)]);
        $neueId = $db->lastInsertId();

        // 2) Start-Fächer anlegen
        $abfrage = $db->prepare('INSERT INTO faecher (benutzer_id, name) VALUES (?, ?)');
        foreach (['Deutsch', 'Englisch', 'Mathematik', 'Betriebswirtschaft', 'Programmieren'] as $fach) {
            $abfrage->execute([$neueId, $fach]);
        }

        // 3) Start-Kategorien anlegen
        $abfrage = $db->prepare('INSERT INTO kategorien (benutzer_id, name) VALUES (?, ?)');
        foreach (['Hausübung', 'Lernen', 'Projekt'] as $kategorie) {
            $abfrage->execute([$neueId, $kategorie]);
        }

        header('Location: login.php?neu=1');
        exit;
    }
}

$titel = 'Registrieren';
include 'includes/header.php';
?>
<section class="card anmeldung">
    <h1>Konto erstellen</h1>
    <p>Deine Aufgaben und dein Wochenplan gehören nur dir.</p>
    <?php if ($fehler): ?>
        <p class="alert alert-danger"><?= $fehler ?></p>
    <?php endif; ?>
    <form method="post">
        <label class="form-label" for="name">Name</label>
        <input class="form-control" id="name" name="name" value="<?= e($_POST['name'] ?? '') ?>" minlength="2" maxlength="60" required>
        <label class="form-label" for="email">E-Mail-Adresse</label>
        <input class="form-control" type="email" id="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" maxlength="190" required>
        <label class="form-label" for="passwort">Passwort (mindestens 8 Zeichen)</label>
        <input class="form-control" type="password" id="passwort" name="passwort" minlength="8" required>
        <label class="form-label" for="wiederholung">Passwort wiederholen</label>
        <input class="form-control" type="password" id="wiederholung" name="wiederholung" minlength="8" required>
        <button type="submit" class="btn btn-primary">Registrieren</button>
    </form>
    <p>Schon registriert? <a href="login.php">Zur Anmeldung</a></p>
</section>
<?php include 'includes/footer.php'; ?>
