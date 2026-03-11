<?php
require 'session.php';
require 'fonction.php';

// Vérification du niveau d'accès
if(($_SESSION['u_niveau'] != 7)) {
    header("location:index.php?error=false");
    exit;
}

// Fonction de nettoyage des données
function cleanInput($data) {
    return trim(addslashes($data));
}

// Récupération et nettoyage des données du formulaire
$id = cleanInput($_POST['idp']);
$id_nom = cleanInput($_POST['id_nom']);
$u_nom = cleanInput($_POST['mnom']);
$u_prenom = cleanInput($_POST['mprenom']);
$u_email = cleanInput($_POST['memail']);
$u_niveau = cleanInput($_POST['mniveau']);
$titre = cleanInput($_POST['mtitre']);
$mobile = cleanInput($_POST['mmobile']);
$statut = cleanInput($_POST['mstatut']);
$agence = cleanInput($_POST['agence']);

// Configuration de la timezone et récupération de la date
date_default_timezone_set("Africa/Dar_es_Salaam");
$datetime = date("Y-m-d H:i:s");

// Inclusion du fichier qui définit la variable $type
require 'fonction_niveau_save.php';

// Vérification des données obligatoires
if(empty($u_nom) || empty($u_prenom)) { 
    header("Location: utilisateur.php?error=missing_fields"); 
    exit;
}

// Construction de la requête de mise à jour
$sqlp = "UPDATE $tbl_utilisateur SET 
    id_nom = '$id_nom',
    u_nom = '$u_nom',
    u_prenom = '$u_prenom',
    u_email = '$u_email',
    u_niveau = '$u_niveau',
    type = '$type',
    titre = '$titre',
    mobile = '$mobile',
    statut = '$statut',
    agence = '$agence',
    datetime = '$datetime'
    WHERE id_u = '$id'";

// Exécution de la requête avec gestion d'erreur
if(!$resultp = mysqli_query($linki, $sqlp)) {
    // En mode développement, afficher l'erreur
    die("Erreur SQL : " . mysqli_error($linki) . "<br>Requête : " . $sqlp);
    
    // En production, rediriger vers une page d'erreur
    // header("Location: utilisateur.php?error=update_failed");
    // exit;
}

// Fermeture de la connexion
mysqli_close($linki);

// Redirection vers la page de liste des utilisateurs
header("Location: utilisateur.php?success=update");
exit;
?>