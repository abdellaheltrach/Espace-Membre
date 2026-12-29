<?php
require_once __DIR__ . '/actions/register.php';
require __DIR__ . '/healper/functions.php';
?>



<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Créer un compte · Espace Membre</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="shell">
    <aside><strong>Espace<br>Membre</strong><p>L’espace en ligne des membres du centre de formation.</p></aside>
    <main>
<h1>Créer un compte</h1>
<?php if ($errors): ?>
    <div class="alert error"><ul><?php foreach ($errors as $e): ?><li><?= h($e) ?></li><?php endforeach ?></ul></div>
<?php endif ?>
<form novalidate method="post" action="/actions/register.php">
<div class="row">
        <label>Nom <input name="nom" value="<?= h($nom) ?>" required></label>
        <label>Prénom <input name="prenom" value="<?= h($prenom) ?>" required></label>
    </div>
    <label>Email <input type="email" name="email" value="<?= h($email) ?>" required></label>
    <div class="row">
        <label>Mot de passe <input type="password" name="mot_de_passe" required></label>
        <label>Confirmer <input type="password" name="confirmation" required></label>
    </div>
    <label>Formation
        <select name="formation_id" required>
            <option value="">Choisir…</option>
            <?php foreach ($formations as $f): ?>
                <option value="<?= (int) $f['id'] ?>" <?= $f['id'] == $formation ? 'selected' : '' ?>><?= h($f['nom']) ?></option>
            <?php endforeach ?>
        </select>
    </label>
    <div class="actions"><button class="btn">S’inscrire</button><a href="index.php">J’ai déjà un compte</a></div>

</form>
</main></div>
</body>
</html>
