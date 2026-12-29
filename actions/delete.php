<?php
session_start();
require_once __DIR__ . '/../config/db.php';

//check if user logged in
if (!isset($_SESSION['memberid'])) {
    header('location: ../index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // connexions are removed by ON DELETE CASCADE
    $pdo->prepare('DELETE FROM membres WHERE id = ?')->execute([$_SESSION['membre_id']]);
    $_SESSION = [];
    session_destroy();
    header('Location: register.php');
    exit;
}