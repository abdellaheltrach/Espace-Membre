<?php
require_once __DIR__ . '/actions/delete.php';
require_once __DIR__ . '/healper/functions.php';
?>

<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Supprimer mon compte · Espace Membre</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="shell">
    <aside><strong>Espace<br>Membre</strong><p>L’espace en ligne des membres du centre de formation.</p></aside>
    <main>
<h1>Supprimer mon compte ?</h1>
<p>Votre profil et votre historique de connexions seront supprimés. Cette action est définitive.</p>
<form method="post" class="actions">
    <button class="btn danger">Oui, supprimer</button>
    <a class="btn ghost" href="profil.html">Annuler</a>
</form>
</main></div>
</body>
</html>
