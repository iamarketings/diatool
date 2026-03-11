<?php

require 'fonction.php';


// Récupération et nettoyage des données POST
$date = mysqli_real_escape_string($linki, $_POST['date']);
$service = mysqli_real_escape_string($linki, $_POST['service']);
$Nature = mysqli_real_escape_string($linki, $_POST['Nature']);
$Motif = mysqli_real_escape_string($linki, $_POST['Motif']);
$Montant = mysqli_real_escape_string($linki, $_POST['Montant']);
$id_nom = mysqli_real_escape_string($linki, $_POST['id_nom']);

// var_dump($_POST);

// Insertion dans la base de données
$sqlp = "INSERT INTO $tbl_appaut (id_nom, service, Nature, Motif, Montant, date, niveau) 
         VALUES ('$id_nom', '$service', '$Nature', '$Motif', $Montant, '$date', 0)";

        //  var_dump($sqlp);
        //  die();

$r = mysqli_query($linki, $sqlp)
    or die(mysqli_error($linki));

// Redirection
header("location: app_aut.php");
?>