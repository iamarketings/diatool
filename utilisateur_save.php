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

// Nettoyage et préparation des données
$u_nom = cleanInput($_POST['u_nom']);
$u_prenom = cleanInput($_POST['u_prenom']);
$u_email = cleanInput($_POST['u_email']);
$u_login = strtolower(str_replace(' ', '', cleanInput($_POST['u_login'])));
$u_pwd = md5(trim($_POST['u_pwd']));
$u_niveau = cleanInput($_POST['u_niveau']);
$titre = cleanInput($_POST['titre']);
$mobile = cleanInput($_POST['mobile']);
$statut = cleanInput($_POST['statut']);
$agence = cleanInput($_POST['agence']);
$id_nom = cleanInput($_POST['id_nom']);

// Configuration de la timezone et récupération de la date
date_default_timezone_set("Africa/Dar_es_Salaam");
$datetime = date("Y-m-d H:i:s");

// Inclusion du fichier qui définit la variable $type
require 'fonction_niveau_save.php';

// Vérification des données obligatoires
if(empty($u_nom) || empty($u_login) || empty($u_pwd)) {
    header("Location: utilisateur.php?error=missing_fields");
    exit;
}

// Vérification si le login existe déjà
$check_sql = "SELECT COUNT(*) as count FROM $tbl_utilisateur WHERE u_login = '$u_login'";
$check_result = mysqli_query($linki, $check_sql);
$check_row = mysqli_fetch_assoc($check_result);
if($check_row['count'] > 0) {
    header("Location: utilisateur.php?error=login_exists");
    exit;
}

// Préparation de la requête SQL
$sqlp = "INSERT INTO $tbl_utilisateur (
    id_nom,
    u_nom,
    u_prenom,
    u_email,
    u_login,
    u_pwd,
    u_niveau,
    type,
    titre,
    mobile,
    statut,
    agence,
    datetime,
    privileges,
    session
) VALUES (
    '$id_nom',
    '$u_nom',
    '$u_prenom',
    '$u_email',
    '$u_login',
    '$u_pwd',
    '$u_niveau',
    '$type',
    '$titre',
    '$mobile',
    '$statut',
    '$agence',
    '$datetime',
    0,
    0
)";

// Exécution de la requête avec gestion d'erreur
if(!$r = mysqli_query($linki, $sqlp)) {
    // En mode développement, afficher l'erreur
    die("Erreur SQL : " . mysqli_error($linki) . "<br>Requête : " . $sqlp);
    
    // En production, rediriger vers une page d'erreur
    // header("Location: utilisateur.php?error=save_failed");
    // exit;
}

// Fermeture de la connexion
mysqli_close($linki);

// Redirection vers la page de liste des utilisateurs
header("Location: utilisateur.php?success=save");
exit;
?>