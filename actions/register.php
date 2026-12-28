<?php
require_once __DIR__ . "/../config/db.php";


$errors = [];
$formations = $pdo->query("SELECT id, nom FROM formations ORDER BY id")->fetchAll();

// vars on page load get

$errors = [];
$nom = '';
$prenom = '';
$email = '';
$formation = 0;


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    //VALIDATING 
    $nom = trim( $_POST['nom'])??"";
    $prenom =trim( $_POST['prenom'])??"";
    $email =trim( $_POST['email'])??""; 
    $password =trim( $_POST['mot_de_passe'])??"";
    $confirm =trim( $_POST['confirmation'])??"";
    $formation =(int)trim( $_POST['formation_id'])??0;



    if ($nom === '' || $prenom === '') $errors[] = 'Le nom et le prénom sont obligatoires.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email invalide.';
    if (strlen($password) < 8) $errors[] = 'Le mot de passe doit contenir au moins 8 caractères.';
    if ($password !== $confirm) $errors[] = 'Les deux mots de passe sont différents.';
    if (!in_array($formation, array_column($formations, 'id'))) $errors[] = 'Choisissez une formation.';


    if(!$errors)
        {
            try {
                $requete = $pdo->prepare('INSERT INTO membres (nom, prenom, email, mot_de_passe, formation_id)
                VALUES (?, ?, ?, ?, ?)');
                $requete->execute([$nom, $prenom, $email, password_hash($password, PASSWORD_DEFAULT), $formation]);
                header('Location: index.php');
                exit;
        } catch (PDOException $e) {
            if ($e->getCode() !== '23000') throw $e; // 23000 = UNIQUE violation here
            $errors[] = 'Cet email est déjà utilisé.';
        }

    
    }
}
