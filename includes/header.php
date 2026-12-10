<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $titel ?> | HAW-Manager</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="kopfzeile">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center py-3">
            <a class="logo" href="index.php">HAW-Manager</a>
            <span class="untertitel">Mein Hausaufgabenplaner</span>
        </div>
        <nav class="d-flex flex-wrap align-items-center pb-3">
            <?php if (isset($_SESSION['benutzer_id'])): ?>
                <a href="index.php">Wochenplan</a>
                <a href="aufgaben.php">Aufgaben</a>
                <a href="archiv.php">Archiv</a>
                <a href="papierkorb.php">Papierkorb</a>
                <a href="faecher.php">Fächer</a>
                <a href="kategorien.php">Kategorien</a>
                <a class="btn btn-primary ms-auto" href="logout.php">Abmelden</a>
            <?php else: ?>
                <a href="login.php">Anmelden</a>
                <a href="regist.php">Registrieren</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="container">
    <?php if (isset($_SESSION['meldung'])): ?>
        <p class="alert alert-success"><?= $_SESSION['meldung'] ?></p>
        <?php unset($_SESSION['meldung']); ?>
    <?php endif; ?>
