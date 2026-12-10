<?php
require 'includes/db.php';
$fehler = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Benutzer mit dieser E-Mail suchen
    $abfrage = $db->prepare('SELECT * FROM benutzer WHERE email = ?');
    $abfrage->execute([$_POST['email']]);
    $benutzer = $abfrage->fetch();

    // Passwort mit dem gespeicherten Hash vergleichen
    if ($benutzer && password_verify($_POST['passwort'], $benutzer['passwort'])) {
        $_SESSION['benutzer_id'] = $benutzer['id'];
        $_SESSION['name'] = $benutzer['name'];
        header('Location: index.php');
        exit;
    }
    $fehler = 'E-Mail-Adresse oder Passwort ist falsch.';
}

$titel = 'Anmelden';
include 'includes/header.php';
?>
<section class="card anmeldung">
    <h1>Willkommen zurück!</h1>
    <p>Melde dich an und behalte deine Aufgaben im Blick.</p>
    <?php if (isset($_GET['neu'])): ?>
        <p class="alert alert-success">Dein Konto wurde erstellt. Du kannst dich jetzt anmelden.</p>
    <?php endif; ?>
    <?php if ($fehler): ?>
        <p class="alert alert-danger"><?= $fehler ?></p>
    <?php endif; ?>
    <form method="post">
        <label class="form-label" for="email">E-Mail-Adresse</label>
        <input class="form-control" type="email" id="email" name="email" required>
        <label class="form-label" for="passwort">Passwort</label>
        <input class="form-control" type="password" id="passwort" name="passwort" required>
        <button type="submit" class="btn btn-primary">Anmelden</button>
    </form>
    <p>Noch kein Konto? <a href="regist.php">Registrieren</a></p>
</section>
<?php include 'includes/footer.php'; ?>
