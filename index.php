<?php
require_once __DIR__ . '/actions/login.php';
require_once __DIR__ . '/healper/functions.php';
?>

<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Se connecter · Espace Membre</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="shell">
    <aside><strong>Espace<br>Membre</strong><p>L’espace en ligne des membres du centre de formation.</p></aside>
    <main>
        <?php if ($erreur): ?><div class="alert error"><?= h($erreur) ?></div><?php endif ?>
<h1>Se connecter</h1>
<form method="post" >
    <label>Email <input type="email" name="email" value="<?= h($email) ?>" required></label>
    <label>Mot de passe <input type="password" name="mot_de_passe" required></label>
    <div class="actions"><button class="btn">Se connecter</button><a href="register.php">Créer un compte</a></div>
</form>
</main></div>
</body>
</html>
