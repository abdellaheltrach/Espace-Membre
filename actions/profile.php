<?php
session_start();
require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['memberid'])) {
    header('location: ../index.php');
    exit;
}
$id = $_SESSION['memberid'];
//get member data
$requete = $pdo->prepare('SELECT * FROM membres WHERE id = ?');
$requete->execute([$id]);
$membre = $requete->fetch();

if (!$membre) {
    header('Location: logout.php');
    exit;
}

//get formations

$formations = $pdo->prepare('SELECT id, nom FROM formations order by id')->fetchAll();


//get connections
$requete = $pdo->prepare('SELECT date_connexion FROM connexions WHERE membre_id = ? ORDER BY date_connexion DESC LIMIT 5');
$requete->execute([$id]);
$connexions = $requete->fetchAll(PDO::FETCH_COLUMN);

//collect errors
$errors = [];


//handle requestes

//update prfile
if ($_SERVER['REQUEST_METHOD'] == 'POST' && ($_POST['action'] ?? '') === 'profil') {
        foreach (['nom', 'prenom', 'email'] as $champ) {
        $membre[$champ] = trim($_POST[$champ] ?? '');
    }
        $membre['formation_id'] = (int) ($_POST['formation_id'] ?? 0);
        if ($membre['nom'] === '' || $membre['prenom'] === '') $errors[] = 'Le nom et le prénom sont obligatoires.';
        if (!filter_var($membre['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Email invalide.';
        if (!in_array($membre['formation_id'], array_column($formations, 'id'))) $errors[] = 'Choisissez une formation.';


    if (!$errors) {
        try {
            $pdo->prepare('UPDATE membres SET nom = ?, prenom = ?, email = ?, formation_id = ? WHERE id = ?')
                ->execute([$membre['nom'], $membre['prenom'], $membre['email'], $membre['formation_id'], $id]);
            $_SESSION['message'] = 'Profil mis à jour.';
            header('Location: profil.php');
            exit;
        } catch (PDOException $e) {
            $errors[] = 'Cet email est déjà utilisé.';
        }
    }
}


//update password
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'mot_de_passe') {
    $nouveau = $_POST['nouveau'] ?? '';
    if (!password_verify($_POST['ancien'] ?? '', $membre['mot_de_passe'])) {
        $errors[] = 'L’ancien mot de passe est incorrect.';
    } elseif (strlen($nouveau) < 8) {
        $errors[] = 'Le nouveau mot de passe doit contenir au moins 8 caractères.';
    } else {
        $pdo->prepare('UPDATE membres SET mot_de_passe = ? WHERE id = ?')
            ->execute([password_hash($nouveau, PASSWORD_DEFAULT), $id]);
        $_SESSION['message'] = 'Mot de passe modifié.';
        header('Location: ../profil.php');
        exit;
    }
}

$message = $_SESSION['message'] ?? '';
unset($_SESSION['message']);





