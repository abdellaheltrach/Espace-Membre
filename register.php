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
<form method="post">
    <div class="row">
        <label>Nom <input name="nom"></label>
        <label>Prénom <input name="prenom"></label>
    </div>
    <label>Email <input type="email" name="email"></label>
    <div class="row">
        <label>Mot de passe <input type="password" name="mot_de_passe"></label>
        <label>Confirmer <input type="password" name="confirmation"></label>
    </div>
    <label>Formation
        <select name="formation_id">
            <option>Développement web</option><option>Design graphique</option><option>Data</option><option>Cybersécurité</option>
        </select>
    </label>
    <div class="actions"><button class="btn">S’inscrire</button><a href="login.html">J’ai déjà un compte</a></div>
</form>
</main></div>
</body>
</html>
