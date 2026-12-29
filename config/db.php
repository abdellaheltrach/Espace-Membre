<?php

$HOST=getenv("DB_HOST");
$USER=getenv("DB_USER");
$PASS=getenv("DB_PASS");
$NAME=getenv("DB_NAME");
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];
try {
    $pdo = new PDO("mysql:host=$HOST;dbname=$NAME;charset=utf8mb4", $USER, $PASS, $options);
    

} catch (PDOException $ERROR) {
    die($ERROR->getMessage());    
}