<?php
require_once __DIR__ . '/actions/profile.php';
require_once __DIR__ . '/healper/functions.php';
?>


<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mon profil · Espace Membre</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="shell">
    <aside><strong>Espace<br>Membre</strong><p>L’espace en ligne des membres du centre de formation.</p></aside>
    <main>
<h1>Mon profil</h1>
<?php if ($message): ?><div class="alert ok"><?= h($message) ?></div><?php endif ?>
<?php foreach ($errors as $e): ?><div class="alert error"><?= h($e) ?></div><?php endforeach ?>
<form method="post">
    <input type="hidden" name="action" value="profil">
    <div class="row">
        <label>Nom <input name="nom" value="<?= h($membre['nom']) ?>"></label>
        <label>Prénom <input name="prenom" value="<?= h($membre['prenom']) ?>"></label>
    </div>
    <label>Email <input type="email" name="email" value="<?= h($membre['email']) ?>"></label>
    <label>Formation
        <select name="formation_id">
            <?php foreach ($formations as $f): ?>
                <option value="<?= (int) $f['id'] ?>" <?= $f['id'] == $membre['formation_id'] ? 'selected' : '' ?>><?= h($f['nom']) ?></option>
            <?php endforeach ?>        </select>
    </label>
    <div class="actions">
        <button class="btn">Modifier</button>
        <a class="btn ghost" href="supprimer.php">Supprimer mon compte</a>
        <a href="./actions/logout.php">Se déconnecter</a>
    </div>
</form>
<h2>Dernières connexions</h2>
<table>
        <?php foreach ($connexions as $date): ?>
        <tr><td><?= date('d/m/Y à H:i', strtotime($date)) ?></td></tr>
    <?php endforeach ?>
</table>
<h2>Changer le mot de passe</h2>
<form method="post">
    <input type="hidden" name="action" value="mot_de_passe">
    <div class="row">
        <label>Ancien <input type="password" name="ancien" required></label>
        <label>Nouveau <input type="password" name="nouveau" required></label>
    </div>
    <button class="btn ghost">Changer le mot de passe</button>
</form>
</main></div>
</body>
</html>
