<?php
// Zeigt EINE Aufgabe als Karte an. Vorher muss $aufgabe gesetzt sein.
// Im Wochenplan ist $details = false, dann werden weniger Infos gezeigt.
$heute = date('Y-m-d');
?>
<article class="card aufgabe <?= $aufgabe['erledigt'] ? 'erledigt' : '' ?>" style="border-left-color: <?= e($aufgabe['farbe']) ?>">
    <span class="fach"><?= e($aufgabe['fach']) ?></span>
    <h3><?= e($aufgabe['titel']) ?></h3>
    <p class="notiz"><?= e($aufgabe['beschreibung']) ?></p>

    <?php if ($details): ?>
        <p class="klein"><?= e($aufgabe['kategorie']) ?> · <?= e($aufgabe['prioritaet']) ?></p>
        <p>Abgabe: <?= date('d.m.Y', strtotime($aufgabe['abgabedatum'])) ?></p>
    <?php endif; ?>

    <?php if ($aufgabe['erledigt'] && $details): ?>
        <p class="status">Erledigt</p>
    <?php elseif (!$aufgabe['erledigt'] && $aufgabe['abgabedatum'] < $heute): ?>
        <p class="warnung">Überfällig</p>
    <?php elseif (!$aufgabe['erledigt'] && $aufgabe['abgabedatum'] == $heute && $details): ?>
        <p class="status">Heute fällig</p>
    <?php endif; ?>

    <form action="erledigt.php" method="post" class="statusformular">
        <input type="hidden" name="id" value="<?= $aufgabe['id'] ?>">
        <label><input type="checkbox" class="form-check-input" name="erledigt" value="1" <?= $aufgabe['erledigt'] ? 'checked' : '' ?>> Erledigt</label>
        <button type="submit" class="btn btn-primary btn-sm">Übernehmen</button>
    </form>
    <div class="links">
        <a href="aufgabe.php?id=<?= $aufgabe['id'] ?>">Bearbeiten</a>
        <a class="loeschen" href="loeschen.php?id=<?= $aufgabe['id'] ?>" onclick="return confirm('Aufgabe in den Papierkorb verschieben?')">Löschen</a>
    </div>
</article>
