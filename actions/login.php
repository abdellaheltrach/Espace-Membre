<?php
session_start();
require_once __DIR__ . '/../config/db.php';

$erreur = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $psw = $_POST['mot_de_passe'] ?? '';

    if ($email === '') {
        $erreur = 'Email est obligatoire !';
    } elseif ($psw === '') {
        $erreur = 'Mot de passe est obligatoire !';
    } else {
        $stmt = $pdo->prepare('SELECT id, mot_de_passe FROM membres WHERE email = ?');
        $stmt->execute([$email]);
        $us = $stmt->fetch();

        if ($us && password_verify($psw, $us['mot_de_passe'])) {
            session_regenerate_id(true);
            $_SESSION['memberid'] = (int) $us['id'];

            $pdo->prepare('INSERT INTO connexions (membre_id) VALUES (?)')
                ->execute([$us['id']]);

            header('Location: ../profil.php');
            exit;
        }

        $erreur = 'Identifiants invalides.';
    }
}