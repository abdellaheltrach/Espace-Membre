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
<form method="post">
    <input type="hidden" name="action" value="profil">
    <div class="row">
        <label>Nom <input name="nom" value="Martin"></label>
        <label>Prénom <input name="prenom" value="Léa"></label>
    </div>
    <label>Email <input type="email" name="email" value="lea.martin@example.com"></label>
    <label>Formation
        <select name="formation_id">
            <option>Développement web</option><option>Design graphique</option><option>Data</option><option>Cybersécurité</option>
        </select>
    </label>
    <div class="actions">
        <button class="btn">Modifier</button>
        <a class="btn ghost" href="supprimer.html">Supprimer mon compte</a>
        <a href="login.html">Se déconnecter</a>
    </div>
</form>
<h2>Dernières connexions</h2>
<table><tr><td>29/12/2026 à 09:42</td></tr><tr><td>24/12/2026 à 14:30</td></tr></table>
<h2>Changer le mot de passe</h2>
<form method="post">
    <input type="hidden" name="action" value="mot_de_passe">
    <div class="row">
        <label>Ancien <input type="password" name="ancien"></label>
        <label>Nouveau <input type="password" name="nouveau"></label>
    </div>
    <button class="btn ghost">Changer le mot de passe</button>
</form>
</main></div>
</body>
</html>
