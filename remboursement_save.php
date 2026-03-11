<?php
require 'fonction.php';
require 'configuration.php';

if (!isset($_POST['idp']) || empty($_POST['idp'])) {
    die("ID de paiement non fourni ou invalide.");
}

$idp = mysqli_real_escape_string($linki, $_POST['idp']); // Sécurisation de la variable

// Étape 1 : Récupérer les informations du paiement
$sqlreservation = "SELECT * FROM $tbl_paiement WHERE idp='$idp'";
$resultatreserv = mysqli_query($linki, $sqlreservation);

if (!$resultatreserv) {
    die("Erreur dans la requête SELECT : " . mysqli_error($linki));
}

$ident = mysqli_fetch_array($resultatreserv);

if (!$ident) {
    die("Paiement introuvable pour l'ID : $idp.");
}

// Étape 2 : Mettre à jour la table $tbl_paiement
$sqplace = "UPDATE $tbl_paiement SET 
    st = 'E',
    nserie = 10,
    fanneefacture = 2025,
    fannee = 2025,
    paiement = 0,
    report = ".$ident['montant'].",
    rembourser = ".$ident['montant'].",
    type = 'R',
    miseajours = UNIX_TIMESTAMP()
    WHERE idp = '$idp'";

$resultplace = mysqli_query($linki, $sqplace);

if (!$resultplace) {
    die("Erreur dans la mise à jour du paiement : " . mysqli_error($linki));
}

// Étape 3 : Mettre à jour la table $tbl_fact
$sqplace2 = "UPDATE $tbl_fact SET report=".$ident['montant']." WHERE idf='".$ident['idf']."'";
$resultplace2 = mysqli_query($linki, $sqplace2);

if (!$resultplace2) {
    die("Erreur dans la mise à jour de la facture : " . mysqli_error($linki));
}

// Succès : rediriger l'utilisateur
echo "<script>alert('Remboursement enregistré avec succès !'); window.location.href = 'rembourssement.php';</script>";

// Fermer la connexion
mysqli_close($linki);
?>
