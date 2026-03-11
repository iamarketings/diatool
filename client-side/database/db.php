<?php
$host = 'localhost';
$dbname = 'iasoft';
$username = 'phpmyadmin';
$password = 'serveurweb';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    if (!$pdo) {
        die("Échec de la connexion à la base de données.");
    }
    
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Erreur de connexion à la base de données: " . $e->getMessage();
}
?>
