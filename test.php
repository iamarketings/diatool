<?php
error_reporting(E_ALL);
ini_set("display_errors", 1);

$link = mysqli_connect("127.0.0.1", "testuser", "testpass", "iasoft", 3306);
if (!$link) {
    echo "Erreur de connexion: " . mysqli_connect_error();
} else {
    echo "Connexion réussie!";
    mysqli_close($link);
}
?>